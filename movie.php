<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/omdb.php';
$idParam = trim($_GET['id'] ?? '');
$isOmdbMovie = false;
$filmId = 0;
$film = null;
$actors = [];
$reviews = [];
$avgRating = 0;
$message = '';
$omdbError = null;

if (ctype_digit($idParam) && (int)$idParam > 0) {
    $filmId = (int)$idParam;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
        $action = $_POST['action'] ?? '';
        if ($action === 'add_list') {
            $listType = trim($_POST['list_type'] ?? 'watchlist');
            if (!in_array($listType, ['watchlist', 'watched', 'favorites'], true)) {
                $listType = 'watchlist';
            }
            $userId = $_SESSION['user']['user_id'];
            $check = $pdo->prepare('SELECT * FROM user_lists WHERE user_id = :user_id AND film_id = :film_id AND list_type = :list_type');
            $check->execute(['user_id' => $userId, 'film_id' => $filmId, 'list_type' => $listType]);
            if ($check->fetch()) {
                $message = 'Этот фильм уже добавлен в выбранный список.';
            } else {
                $insert = $pdo->prepare('INSERT INTO user_lists (user_id, film_id, list_type) VALUES (:user_id, :film_id, :list_type)');
                $insert->execute(['user_id' => $userId, 'film_id' => $filmId, 'list_type' => $listType]);
                $message = 'Фильм добавлен в список.';
            }
        }
    }

    $stmt = $pdo->prepare('SELECT f.*, g.genre_name, d.first_name AS director_first, d.last_name AS director_last FROM films f JOIN genres g ON f.genre_id = g.genre_id JOIN directors d ON f.director_id = d.director_id WHERE f.film_id = :id LIMIT 1');
    $stmt->execute(['id' => $filmId]);
    $film = $stmt->fetch();
    if (!$film) {
        header('Location: films.php');
        exit;
    }

    $actorsStmt = $pdo->prepare('SELECT a.first_name, a.last_name FROM actors a JOIN film_actor fa ON a.actor_id = fa.actor_id WHERE fa.film_id = :id');
    $actorsStmt->execute(['id' => $filmId]);
    $actors = $actorsStmt->fetchAll();

    $reviewsStmt = $pdo->prepare('SELECT r.*, u.login FROM reviews r JOIN users u ON r.user_id = u.user_id WHERE r.film_id = :id ORDER BY r.created_at DESC');
    $reviewsStmt->execute(['id' => $filmId]);
    $reviews = $reviewsStmt->fetchAll();

    $average = $pdo->prepare('SELECT AVG(rating) AS rating FROM reviews WHERE film_id = :id');
    $average->execute(['id' => $filmId]);
    $avgRating = $average->fetchColumn();
} elseif (preg_match('/^tt\d+$/', $idParam)) {
    $isOmdbMovie = true;
    $filmId = $idParam;
    $detail = fetchOmdbJson(['i' => $filmId, 'plot' => 'full'], $omdbError);
    if (empty($detail['Response']) || $detail['Response'] !== 'True') {
        header('Location: films.php');
        exit;
    }
    $film = [
        'film_id' => $detail['imdbID'] ?? $filmId,
        'title' => $detail['Title'] ?? 'Фильм',
        'release_year' => substr($detail['Year'] ?? '', 0, 4),
        'poster_url' => ($detail['Poster'] ?? '') !== 'N/A' ? $detail['Poster'] : '',
        'genre_name' => $detail['Genre'] ?? '',
        'director_first' => $detail['Director'] ?? '',
        'director_last' => '',
        'description' => $detail['Plot'] ?? '',
    ];
    if (!empty($detail['Actors'])) {
        $actors = array_map('trim', explode(',', $detail['Actors']));
    }
    $reviews = [];
    $avgRating = 0;
} else {
    header('Location: films.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — <?= htmlspecialchars($film['title']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/movie.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main class="movie-page">
    <div class="movie-container">
      <div class="movie-poster" id="posterWrap">
        <img src="<?= htmlspecialchars(posterSrc($film['poster_url'] ?? '')) ?>" alt="<?= htmlspecialchars($film['title']) ?>" />
      </div>

      <div class="movie-info">
        <h1 id="title"><?= htmlspecialchars($film['title']) ?> (<?= htmlspecialchars($film['release_year']) ?>)</h1>
        <div class="meta-row" id="metaRow">
          <div class="movie-rating">⭐ <?= $avgRating ? round($avgRating, 1) : '—' ?></div>
          <div class="movie-runtime"><?= htmlspecialchars($film['release_year']) ?></div>
          <div class="movie-genre"><?= htmlspecialchars($film['genre_name']) ?></div>
        </div>
        <p class="plot" id="plot"><?= nl2br(htmlspecialchars($film['description'])) ?></p>

        <?php if ($message): ?>
          <div style="padding:12px 16px;background:#271313;color:#ffdede;border-radius:10px;margin-bottom:16px;"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (isLoggedIn() && !$isOmdbMovie): ?>
          <form method="post" action="movie.php?id=<?= $filmId ?>" style="margin-bottom:22px;">
            <input type="hidden" name="action" value="add_list" />
            <label style="display:block;margin-bottom:8px;color:#fff;font-weight:700;">Добавить в список</label>
            <select name="list_type" style="width:100%;height:44px;border-radius:10px;padding:0 14px;margin-bottom:12px;border:1px solid #333;background:#111;color:#fff;">
              <option value="watchlist">Смотреть позже</option>
              <option value="watched">Просмотрено</option>
              <option value="favorites">Любимые</option>
            </select>
            <button class="submit-btn" type="submit">Добавить</button>
          </form>
        <?php elseif (isLoggedIn()): ?>
          <div style="margin-bottom:22px;color:#cfcfcf;">Этот фильм загружен из внешнего сервиса и пока не может быть добавлен в ваши списки.</div>
        <?php else: ?>
          <div style="margin-bottom:22px;color:#cfcfcf;">Чтобы сохранять фильмы в списки, <a href="auth.php">войдите в аккаунт</a>.</div>
        <?php endif; ?>

        <div class="details-grid">
          <div class="detail-item"><strong>Режиссёр:</strong> <span><?= htmlspecialchars($film['director_first'] . ' ' . $film['director_last']) ?></span></div>
          <div class="detail-item"><strong>Жанр:</strong> <span><?= htmlspecialchars($film['genre_name']) ?></span></div>
          <div class="detail-item"><strong>Год:</strong> <span><?= htmlspecialchars($film['release_year']) ?></span></div>
          <div class="detail-item"><strong>Актёры:</strong> <span><?= htmlspecialchars(implode(', ', array_map(fn($a) => is_array($a) ? ($a['first_name'] . ' ' . $a['last_name']) : $a, $actors))) ?></span></div>
          <div class="detail-item"><strong>Средний рейтинг:</strong> <span><?= $avgRating ? round($avgRating, 1) : 'Нет оценок' ?></span></div>
          <div class="detail-item"><strong>IMDb ID:</strong> <span><?= htmlspecialchars($film['film_id']) ?></span></div>
        </div>
      </div>
    </div>

    <section style="max-width:1440px;margin:32px auto 0;padding:0;">
      <div style="margin-bottom:18px;color:#fff;font-size:22px;font-weight:700;">Отзывы</div>
      <?php if (empty($reviews)): ?>
        <div style="color:#aaa;">Пока нет отзывов.</div>
      <?php else: ?>
        <?php foreach ($reviews as $review): ?>
          <div style="background:#161616;border:1px solid #2a2a2a;border-radius:22px;padding:22px;margin-bottom:14px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <div style="font-weight:700;color:#fff;"><?= htmlspecialchars($review['login']) ?></div>
              <div style="color:#f5c518;font-weight:700;">Оценка: <?= (int)$review['rating'] ?>/10</div>
            </div>
            <div style="color:#dcdcdc;line-height:1.7;"><?= nl2br(htmlspecialchars($review['content'])) ?></div>
            <div style="margin-top:16px;color:#888;font-size:13px;"><?= htmlspecialchars($review['created_at']) ?></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
