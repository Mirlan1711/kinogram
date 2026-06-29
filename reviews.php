<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/omdb.php';

$message = '';
$messageType = 'error';
$movieQuery = trim($_GET['movie_q'] ?? '');
$omdbResults = [];
$omdbError = null;

function normalizeOmdbValue(?string $value, ?string $fallback = ''): ?string
{
    $value = trim((string)$value);
    return $value === '' || $value === 'N/A' ? $fallback : $value;
}

function findOrCreateGenre(PDO $pdo, string $genreName): int
{
    $genreName = normalizeOmdbValue(explode(',', $genreName)[0] ?? '', 'Драма');
    $stmt = $pdo->prepare('SELECT genre_id FROM genres WHERE genre_name = :genre LIMIT 1');
    $stmt->execute(['genre' => $genreName]);
    $genreId = $stmt->fetchColumn();
    if ($genreId) {
        return (int)$genreId;
    }

    $insert = $pdo->prepare('INSERT INTO genres (genre_name) VALUES (:genre)');
    $insert->execute(['genre' => $genreName]);
    return (int)$pdo->lastInsertId();
}

function splitDirectorName(string $director): array
{
    $director = normalizeOmdbValue(explode(',', $director)[0] ?? '', 'OMDb');
    $parts = preg_split('/\s+/', trim($director)) ?: [];
    if (count($parts) <= 1) {
        return [$director, ''];
    }

    $lastName = array_pop($parts);
    return [implode(' ', $parts), $lastName];
}

function findOrCreateDirector(PDO $pdo, string $director): int
{
    [$firstName, $lastName] = splitDirectorName($director);
    $stmt = $pdo->prepare('SELECT director_id FROM directors WHERE first_name = :first_name AND last_name = :last_name LIMIT 1');
    $stmt->execute(['first_name' => $firstName, 'last_name' => $lastName]);
    $directorId = $stmt->fetchColumn();
    if ($directorId) {
        return (int)$directorId;
    }

    $insert = $pdo->prepare('INSERT INTO directors (first_name, last_name) VALUES (:first_name, :last_name)');
    $insert->execute(['first_name' => $firstName, 'last_name' => $lastName]);
    return (int)$pdo->lastInsertId();
}

function findOrImportOmdbFilm(PDO $pdo, string $imdbId, ?string &$error = null): int
{
    $detail = fetchOmdbJson(['i' => $imdbId, 'plot' => 'full'], $error);
    if (($detail['Response'] ?? '') !== 'True') {
        throw new RuntimeException($error ?: 'Не удалось загрузить фильм из OMDb.');
    }

    $title = normalizeOmdbValue($detail['Title'] ?? '', 'Фильм из OMDb');
    $year = (int)substr(normalizeOmdbValue($detail['Year'] ?? '', '0'), 0, 4);
    if ($year <= 0) {
        $year = (int)date('Y');
    }

    $existing = $pdo->prepare('SELECT film_id FROM films WHERE title = :title AND release_year = :year LIMIT 1');
    $existing->execute(['title' => $title, 'year' => $year]);
    $filmId = $existing->fetchColumn();
    if ($filmId) {
        return (int)$filmId;
    }

    $genreId = findOrCreateGenre($pdo, $detail['Genre'] ?? '');
    $directorId = findOrCreateDirector($pdo, $detail['Director'] ?? '');
    $insert = $pdo->prepare(
        'INSERT INTO films (title, release_year, description, poster_url, genre_id, director_id)
         VALUES (:title, :release_year, :description, :poster_url, :genre_id, :director_id)'
    );
    $insert->execute([
        'title' => $title,
        'release_year' => $year,
        'description' => normalizeOmdbValue($detail['Plot'] ?? '', null),
        'poster_url' => normalizeOmdbValue($detail['Poster'] ?? '', null),
        'genre_id' => $genreId,
        'director_id' => $directorId,
    ]);

    return (int)$pdo->lastInsertId();
}

if ($movieQuery !== '') {
    $searchData = fetchOmdbJson(['s' => $movieQuery, 'type' => 'movie'], $omdbError);
    if (($searchData['Response'] ?? '') === 'True' && !empty($searchData['Search'])) {
        $omdbResults = array_slice($searchData['Search'], 0, 5);
    }
}

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($requestMethod === 'POST') {
    if (!isLoggedIn()) {
        $message = 'Чтобы написать рецензию, войдите в аккаунт.';
    } elseif (($_POST['action'] ?? '') === 'add_review') {
        $filmRef = trim($_POST['film_ref'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $rating = (int)($_POST['rating'] ?? 0);
        $content = trim($_POST['content'] ?? '');

        if ($filmRef === '' || $title === '' || $rating < 1 || $rating > 10 || mb_strlen($content) < 20) {
            $message = 'Выберите фильм, добавьте заголовок, оценку и текст рецензии минимум 20 символов.';
        } else {
            try {
                if (str_starts_with($filmRef, 'omdb:')) {
                    $filmId = findOrImportOmdbFilm($pdo, substr($filmRef, 5), $omdbError);
                } else {
                    $filmId = (int)$filmRef;
                }

                if ($filmId <= 0) {
                    throw new RuntimeException('Выбранный фильм не найден.');
                }

                $insert = $pdo->prepare(
                    'INSERT INTO reviews (title, content, rating, user_id, film_id)
                     VALUES (:title, :content, :rating, :user_id, :film_id)'
                );
                $insert->execute([
                    'title' => $title,
                    'content' => $content,
                    'rating' => $rating,
                    'user_id' => $_SESSION['user']['user_id'],
                    'film_id' => $filmId,
                ]);

                header('Location: reviews.php?posted=1');
                exit;
            } catch (Throwable $e) {
                $message = $e->getMessage();
            }
        }
    }
}

if (($_GET['posted'] ?? '') === '1') {
    $message = 'Рецензия опубликована.';
    $messageType = 'success';
}

$films = $pdo->query('SELECT film_id, title, release_year, poster_url FROM films ORDER BY title')->fetchAll();
$reviews = $pdo->query(
    'SELECT r.*, u.login, f.title AS film_title, f.poster_url, f.release_year
     FROM reviews r
     JOIN users u ON r.user_id = u.user_id
     JOIN films f ON r.film_id = f.film_id
     ORDER BY r.created_at DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Рецензии</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/reviews.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <div class="page-header">
      <div class="page-title-line"></div>
      <h1 class="page-title">РЕЦЕНЗИИ ПОЛЬЗОВАТЕЛЕЙ</h1>
    </div>

    <div class="main-layout">
      <section class="reviews-list">
        <?php if ($message): ?>
          <div class="notice <?= $messageType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (empty($reviews)): ?>
          <div class="grid-message">Пока нет рецензий. Будьте первым, кто поделится мнением.</div>
        <?php else: ?>
          <?php foreach ($reviews as $review): ?>
            <article class="review-card">
              <a class="review-poster-link" href="movie.php?id=<?= (int)$review['film_id'] ?>">
                <img class="review-poster" src="<?= htmlspecialchars(posterSrc($review['poster_url'] ?? '')) ?>" alt="<?= htmlspecialchars($review['film_title']) ?>" />
              </a>
              <div class="review-body">
                <div class="review-top">
                  <div>
                    <a class="review-film-title" href="movie.php?id=<?= (int)$review['film_id'] ?>"><?= htmlspecialchars($review['film_title']) ?></a>
                    <div class="review-author">Автор: <?= htmlspecialchars($review['login']) ?> · <?= htmlspecialchars($review['created_at']) ?></div>
                  </div>
                  <div class="verdict <?= (int)$review['rating'] >= 7 ? 'positive' : 'negative' ?>">ОЦЕНКА: <?= (int)$review['rating'] ?>/10</div>
                </div>
                <h2 class="review-headline"><?= htmlspecialchars($review['title']) ?></h2>
                <p class="review-text"><?= nl2br(htmlspecialchars($review['content'])) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>

      <aside class="sidebar">
        <section class="widget">
          <div class="widget-header">
            <div class="widget-line"></div>
            <div class="widget-title">НАПИСАТЬ РЕЦЕНЗИЮ</div>
          </div>

          <?php if (isLoggedIn()): ?>
            <form class="movie-search" method="get" action="reviews.php">
              <label class="field-label" for="movie_q">Поиск фильма в OMDb</label>
              <div class="search-row">
                <input class="field-input" id="movie_q" name="movie_q" value="<?= htmlspecialchars($movieQuery) ?>" placeholder="Например, Matrix" />
                <button class="icon-btn" type="submit">НАЙТИ</button>
              </div>
              <?php if ($movieQuery !== '' && empty($omdbResults) && $omdbError): ?>
                <div class="small-error">OMDb: <?= htmlspecialchars($omdbError) ?></div>
              <?php endif; ?>
            </form>

            <form class="review-form" method="post" action="reviews.php<?= $movieQuery !== '' ? '?movie_q=' . urlencode($movieQuery) : '' ?>">
              <input type="hidden" name="action" value="add_review" />

              <label class="field-label" for="film_ref">Фильм</label>
              <select class="field-input" id="film_ref" name="film_ref" required>
                <option value="">Выберите фильм</option>
                <?php if (!empty($omdbResults)): ?>
                  <optgroup label="Найдено в OMDb">
                    <?php foreach ($omdbResults as $movie): ?>
                      <option value="omdb:<?= htmlspecialchars($movie['imdbID']) ?>">
                        <?= htmlspecialchars($movie['Title'] ?? 'Фильм') ?><?= !empty($movie['Year']) ? ' (' . htmlspecialchars($movie['Year']) . ')' : '' ?>
                      </option>
                    <?php endforeach; ?>
                  </optgroup>
                <?php endif; ?>
                <optgroup label="Фильмы из базы">
                  <?php foreach ($films as $film): ?>
                    <option value="<?= (int)$film['film_id'] ?>"><?= htmlspecialchars($film['title']) ?> (<?= htmlspecialchars($film['release_year']) ?>)</option>
                  <?php endforeach; ?>
                </optgroup>
              </select>

              <label class="field-label" for="title">Заголовок</label>
              <input class="field-input" id="title" name="title" maxlength="200" required placeholder="Коротко о впечатлении" />

              <label class="field-label" for="rating">Оценка</label>
              <select class="field-input" id="rating" name="rating" required>
                <?php for ($i = 10; $i >= 1; $i--): ?>
                  <option value="<?= $i ?>"><?= $i ?>/10</option>
                <?php endfor; ?>
              </select>

              <label class="field-label" for="content">Текст рецензии</label>
              <textarea class="field-input textarea" id="content" name="content" rows="7" required minlength="20" placeholder="Что понравилось, что не сработало, кому стоит смотреть"></textarea>

              <button class="submit-btn" type="submit">ОПУБЛИКОВАТЬ</button>
            </form>
          <?php else: ?>
            <div class="login-note">
              Чтобы добавлять рецензии и оценки, <a href="auth.php">войдите в аккаунт</a>.
            </div>
          <?php endif; ?>
        </section>
      </aside>
    </div>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
