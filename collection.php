<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/omdb.php';

$message = '';
$messageType = 'error';
$formTitle = '';
$formDescription = '';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$collectionId = (int)($_GET['id'] ?? $_POST['collection_id'] ?? 0);
$movieQuery = trim($_GET['movie_q'] ?? '');
$omdbResults = [];
$omdbError = null;

function collectionOmdbValue(?string $value, ?string $fallback = ''): ?string
{
    $value = trim((string)$value);
    return $value === '' || $value === 'N/A' ? $fallback : $value;
}

function collectionGenreId(PDO $pdo, string $genreName): int
{
    $genreName = collectionOmdbValue(explode(',', $genreName)[0] ?? '', 'Драма');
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

function collectionDirectorId(PDO $pdo, string $director): int
{
    $director = collectionOmdbValue(explode(',', $director)[0] ?? '', 'OMDb');
    $parts = preg_split('/\s+/', trim($director)) ?: [];
    $lastName = count($parts) > 1 ? array_pop($parts) : '';
    $firstName = count($parts) > 0 ? implode(' ', $parts) : $director;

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

function collectionImportOmdbFilm(PDO $pdo, string $imdbId, ?string &$error = null): int
{
    $detail = fetchOmdbJson(['i' => $imdbId, 'plot' => 'full'], $error);
    if (($detail['Response'] ?? '') !== 'True') {
        throw new RuntimeException($error ?: 'Не удалось загрузить фильм из OMDb.');
    }

    $title = collectionOmdbValue($detail['Title'] ?? '', 'Фильм из OMDb');
    $year = (int)substr(collectionOmdbValue($detail['Year'] ?? '', '0'), 0, 4);
    if ($year <= 0) {
        $year = (int)date('Y');
    }

    $existing = $pdo->prepare('SELECT film_id FROM films WHERE title = :title AND release_year = :year LIMIT 1');
    $existing->execute(['title' => $title, 'year' => $year]);
    $filmId = $existing->fetchColumn();
    if ($filmId) {
        return (int)$filmId;
    }

    $insert = $pdo->prepare(
        'INSERT INTO films (title, release_year, description, poster_url, genre_id, director_id)
         VALUES (:title, :release_year, :description, :poster_url, :genre_id, :director_id)'
    );
    $insert->execute([
        'title' => $title,
        'release_year' => $year,
        'description' => collectionOmdbValue($detail['Plot'] ?? '', null),
        'poster_url' => collectionOmdbValue($detail['Poster'] ?? '', null),
        'genre_id' => collectionGenreId($pdo, $detail['Genre'] ?? ''),
        'director_id' => collectionDirectorId($pdo, $detail['Director'] ?? ''),
    ]);

    return (int)$pdo->lastInsertId();
}

function userOwnsCollection(PDO $pdo, int $collectionId): bool
{
    if (!isLoggedIn()) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT 1 FROM collections WHERE collection_id = :id AND user_id = :user_id LIMIT 1');
    $stmt->execute(['id' => $collectionId, 'user_id' => $_SESSION['user']['user_id']]);
    return (bool)$stmt->fetchColumn();
}

if ($movieQuery !== '') {
    $searchData = fetchOmdbJson(['s' => $movieQuery, 'type' => 'movie'], $omdbError);
    if (($searchData['Response'] ?? '') === 'True' && !empty($searchData['Search'])) {
        $omdbResults = array_slice($searchData['Search'], 0, 6);
    }
}

if ($requestMethod === 'POST') {
    if (!isLoggedIn()) {
        $message = 'Чтобы управлять подборками, войдите в аккаунт.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_collection') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if ($title === '') {
                $message = 'Введите название подборки.';
                $formTitle = $title;
                $formDescription = $description;
            } else {
                $insert = $pdo->prepare('INSERT INTO collections (title, description, user_id) VALUES (:title, :description, :user_id)');
                $insert->execute([
                    'title' => $title,
                    'description' => $description,
                    'user_id' => $_SESSION['user']['user_id'],
                ]);

                header('Location: collection.php?id=' . (int)$pdo->lastInsertId() . '&created=1');
                exit;
            }
        }

        if ($action === 'add_movie') {
            $filmRef = trim($_POST['film_ref'] ?? '');
            if ($collectionId <= 0 || !userOwnsCollection($pdo, $collectionId)) {
                $message = 'Вы можете добавлять фильмы только в свои подборки.';
            } elseif ($filmRef === '') {
                $message = 'Выберите фильм для добавления.';
            } else {
                try {
                    if (str_starts_with($filmRef, 'omdb:')) {
                        $filmId = collectionImportOmdbFilm($pdo, substr($filmRef, 5), $omdbError);
                    } else {
                        $filmId = (int)$filmRef;
                    }

                    if ($filmId <= 0) {
                        throw new RuntimeException('Фильм не найден.');
                    }

                    $insert = $pdo->prepare('INSERT IGNORE INTO collection_film (collection_id, film_id) VALUES (:collection_id, :film_id)');
                    $insert->execute(['collection_id' => $collectionId, 'film_id' => $filmId]);
                    header('Location: collection.php?id=' . $collectionId . '&added=1');
                    exit;
                } catch (Throwable $e) {
                    $message = $e->getMessage();
                }
            }
        }

        if ($action === 'remove_movie') {
            $filmId = (int)($_POST['film_id'] ?? 0);
            if ($collectionId > 0 && $filmId > 0 && userOwnsCollection($pdo, $collectionId)) {
                $delete = $pdo->prepare('DELETE FROM collection_film WHERE collection_id = :collection_id AND film_id = :film_id');
                $delete->execute(['collection_id' => $collectionId, 'film_id' => $filmId]);
                header('Location: collection.php?id=' . $collectionId . '&removed=1');
                exit;
            }
        }
    }
}

if (($_GET['created'] ?? '') === '1') {
    $message = 'Подборка создана. Теперь добавьте фильмы.';
    $messageType = 'success';
} elseif (($_GET['added'] ?? '') === '1') {
    $message = 'Фильм добавлен в подборку.';
    $messageType = 'success';
} elseif (($_GET['removed'] ?? '') === '1') {
    $message = 'Фильм удален из подборки.';
    $messageType = 'success';
}

$localFilms = $pdo->query('SELECT film_id, title, release_year FROM films ORDER BY title')->fetchAll();
$collection = null;
$collectionFilms = [];
$isOwner = false;

if ($collectionId > 0) {
    $stmt = $pdo->prepare(
        'SELECT c.*, u.login
         FROM collections c
         JOIN users u ON c.user_id = u.user_id
         WHERE c.collection_id = :id
         LIMIT 1'
    );
    $stmt->execute(['id' => $collectionId]);
    $collection = $stmt->fetch();

    if ($collection) {
        $isOwner = userOwnsCollection($pdo, $collectionId);
        $filmsStmt = $pdo->prepare(
            'SELECT f.*, g.genre_name, d.first_name AS director_first, d.last_name AS director_last
             FROM collection_film cf
             JOIN films f ON cf.film_id = f.film_id
             JOIN genres g ON f.genre_id = g.genre_id
             JOIN directors d ON f.director_id = d.director_id
             WHERE cf.collection_id = :id
             ORDER BY f.title'
        );
        $filmsStmt->execute(['id' => $collectionId]);
        $collectionFilms = $filmsStmt->fetchAll();
    }
}

$collections = $pdo->query(
    'SELECT c.*, u.login, COUNT(cf.film_id) AS film_count,
            SUBSTRING_INDEX(GROUP_CONCAT(f.poster_url ORDER BY f.created_at DESC SEPARATOR "||"), "||", 1) AS cover_poster
     FROM collections c
     JOIN users u ON c.user_id = u.user_id
     LEFT JOIN collection_film cf ON c.collection_id = cf.collection_id
     LEFT JOIN films f ON cf.film_id = f.film_id
     GROUP BY c.collection_id
     ORDER BY c.created_at DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Подборки</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/collection.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main class="page-content">
    <section class="hero-wrapper">
      <div class="hero-header">
        <div class="hero-label"></div>
        <h1 class="hero-title"><?= $collection ? htmlspecialchars($collection['title']) : 'АВТОРСКИЕ ПОДБОРКИ' ?></h1>
      </div>
      <a class="hero-button" href="<?= $collection ? 'collection.php' : '#newCollection' ?>"><?= $collection ? 'ВСЕ ПОДБОРКИ' : 'СОЗДАТЬ ПОДБОРКУ' ?></a>
    </section>

    <?php if ($message): ?>
      <div class="notice <?= $messageType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($collection): ?>
      <section class="collection-detail">
        <div class="detail-info">
          <div class="detail-meta">Автор: <?= htmlspecialchars($collection['login']) ?> · <?= htmlspecialchars($collection['created_at']) ?></div>
          <p><?= htmlspecialchars($collection['description'] ?: 'Описание пока не добавлено.') ?></p>
        </div>

        <div class="detail-layout">
          <section class="movie-grid">
            <?php if (empty($collectionFilms)): ?>
              <div class="empty-state">В этой подборке пока нет фильмов.</div>
            <?php else: ?>
              <?php foreach ($collectionFilms as $film): ?>
                <article class="movie-card">
                  <a href="movie.php?id=<?= (int)$film['film_id'] ?>">
                    <img class="movie-poster" src="<?= htmlspecialchars(posterSrc($film['poster_url'] ?? '')) ?>" alt="<?= htmlspecialchars($film['title']) ?>" />
                  </a>
                  <div class="movie-title"><?= htmlspecialchars($film['title']) ?></div>
                  <div class="movie-meta"><?= htmlspecialchars($film['release_year']) ?> · <?= htmlspecialchars($film['genre_name']) ?></div>
                  <?php if ($isOwner): ?>
                    <form method="post" action="collection.php?id=<?= $collectionId ?>" class="remove-form">
                      <input type="hidden" name="action" value="remove_movie" />
                      <input type="hidden" name="collection_id" value="<?= $collectionId ?>" />
                      <input type="hidden" name="film_id" value="<?= (int)$film['film_id'] ?>" />
                      <button type="submit">УДАЛИТЬ</button>
                    </form>
                  <?php endif; ?>
                </article>
              <?php endforeach; ?>
            <?php endif; ?>
          </section>

          <aside class="sidebar">
            <?php if ($isOwner): ?>
              <section class="widget">
                <div class="widget-header">
                  <div class="widget-line"></div>
                  <div class="widget-title">ДОБАВИТЬ ФИЛЬМ</div>
                </div>

                <form class="movie-search" method="get" action="collection.php">
                  <input type="hidden" name="id" value="<?= $collectionId ?>" />
                  <label class="field-label" for="movie_q">Поиск в OMDb</label>
                  <div class="search-row">
                    <input class="field-input" id="movie_q" name="movie_q" value="<?= htmlspecialchars($movieQuery) ?>" placeholder="Например, Matrix" />
                    <button class="small-btn" type="submit">НАЙТИ</button>
                  </div>
                  <?php if ($movieQuery !== '' && empty($omdbResults) && $omdbError): ?>
                    <div class="small-error">OMDb: <?= htmlspecialchars($omdbError) ?></div>
                  <?php endif; ?>
                </form>

                <form class="collection-form" method="post" action="collection.php?id=<?= $collectionId ?><?= $movieQuery !== '' ? '&movie_q=' . urlencode($movieQuery) : '' ?>">
                  <input type="hidden" name="action" value="add_movie" />
                  <input type="hidden" name="collection_id" value="<?= $collectionId ?>" />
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
                      <?php foreach ($localFilms as $film): ?>
                        <option value="<?= (int)$film['film_id'] ?>"><?= htmlspecialchars($film['title']) ?> (<?= htmlspecialchars($film['release_year']) ?>)</option>
                      <?php endforeach; ?>
                    </optgroup>
                  </select>
                  <button class="submit-btn" type="submit">ДОБАВИТЬ</button>
                </form>
              </section>
            <?php else: ?>
              <section class="widget muted-widget">Добавлять фильмы может только автор подборки.</section>
            <?php endif; ?>
          </aside>
        </div>
      </section>
    <?php else: ?>
      <section class="collection-grid">
        <?php if (empty($collections)): ?>
          <div class="empty-state">Подборок пока нет.</div>
        <?php else: ?>
          <?php foreach ($collections as $item): ?>
            <a class="collection-card" href="collection.php?id=<?= (int)$item['collection_id'] ?>">
              <div class="card-image" style="background-image:url('<?= htmlspecialchars(posterSrc($item['cover_poster'] ?? '')) ?>')"></div>
              <div class="card-body">
                <h2 class="card-title"><?= htmlspecialchars($item['title']) ?></h2>
                <p class="card-text"><?= htmlspecialchars($item['description'] ?: 'Описание пока не добавлено.') ?></p>
              </div>
              <div class="card-meta">
                <span>От: <?= htmlspecialchars($item['login']) ?></span>
                <span><?= (int)$item['film_count'] ?> фильмов</span>
              </div>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>

<section id="newCollection" class="create-section">
    <div class="create-section-inner">

        <header class="create-header">
            <div class="create-header-accent"></div>

            <div class="create-header-text">
                <h2 class="create-title">
                    СОЗДАЙТЕ СВОЮ КИНОКОЛЛЕКЦИЮ
                </h2>

                <p class="create-subtitle">
                    Соберите лучшие фильмы в авторскую подборку.
                    Делитесь рекомендациями, создавайте тематические коллекции
                    и помогайте другим зрителям находить достойное кино.
                </p>
            </div>
        </header>

        <?php if (isLoggedIn()): ?>

        <div class="create-card">

            <form class="create-form"
                  method="post"
                  action="collection.php#newCollection">

                <input type="hidden"
                       name="action"
                       value="create_collection">

                <div class="create-form-grid">

                    <div class="create-form-main">

                        <div class="create-field-box">

                            <div class="field-label-row">
                                <label class="field-label" for="title">
                                    Название подборки
                                </label>

                                <span class="char-counter"
                                      id="titleCounter">
                                    0 / 120
                                </span>
                            </div>

                            <input
                                class="field-input field-input-lg"
                                id="title"
                                name="title"
                                type="text"
                                maxlength="120"
                                required
                                value="<?= htmlspecialchars($formTitle) ?>"
                                placeholder="Например: Лучшие фильмы для зимнего вечера">

                            <span class="field-hint">
                                Придумайте яркое название, которое сразу объясняет идею подборки.
                            </span>

                        </div>

                        <div class="create-field-box">

                            <div class="field-label-row">
                                <label class="field-label" for="description">
                                    Описание подборки
                                </label>

                                <span class="char-counter"
                                      id="descCounter">
                                    0 / 500
                                </span>
                            </div>

                            <textarea
                                class="field-input textarea create-textarea"
                                id="description"
                                name="description"
                                maxlength="500"
                                placeholder="Опишите настроение, тематику или причину, по которой вы объединили эти фильмы в одну коллекцию..."
                            ><?= htmlspecialchars($formDescription) ?></textarea>

                            <span class="field-hint">
                                Хорошее описание поможет другим пользователям понять ценность вашей подборки.
                            </span>

                        </div>

                    </div>

                    <aside class="create-tips">

                        <div class="create-tips-header">
                            <div class="widget-line"></div>
                            <div class="create-tips-title">
                                РЕКОМЕНДАЦИИ
                            </div>
                        </div>

                        <ol class="create-tips-list">
                            <li>
                                Выберите интересную тему или настроение.
                            </li>

                            <li>
                                После создания добавьте фильмы из базы или через OMDb.
                            </li>

                            <li>
                                Используйте описание, чтобы рассказать идею подборки.
                            </li>

                            <li>
                                Чем качественнее подборка, тем чаще её будут открывать.
                            </li>
                        </ol>

                    </aside>

                </div>

                <div class="create-form-actions">

                    <button
                        class="submit-btn create-submit-btn"
                        type="submit">

                        СОЗДАТЬ ПОДБОРКУ
                    </button>

                </div>

            </form>

        </div>

        <?php else: ?>

        <div class="create-login-card">

            <div class="create-login-accent"></div>

            <p class="create-login-text">
                Чтобы создавать собственные подборки,
                необходимо войти в аккаунт KinoGram.
            </p>

            <a class="create-login-btn"
               href="auth.php">
                ВОЙТИ В АККАУНТ
            </a>

        </div>

        <?php endif; ?>

    </div>
</section>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script>
    (function () {
      function bindCounter(input, counterEl, max, warnAt) {
        if (!input || !counterEl) return;

        function update() {
          var len = input.value.length;
          counterEl.textContent = len + ' / ' + max;
          counterEl.classList.toggle('near-limit', len >= warnAt);
        }

        input.addEventListener('input', update);
        update();
      }

      bindCounter(document.getElementById('title'), document.getElementById('titleCounter'), 120, 100);
      bindCounter(document.getElementById('description'), document.getElementById('descCounter'), 500, 450);
    })();
  </script>
</body>
</html>