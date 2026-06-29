<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/omdb.php';
requireLogin();

$user = currentUser();
$userId = (int)$user['user_id'];
$activeTab = $_GET['tab'] ?? 'lists';
$activeTab = in_array($activeTab, ['lists', 'reviews'], true) ? $activeTab : 'lists';

$listLabels = [
    'watchlist' => 'Буду смотреть',
    'watched' => 'Просмотрено',
    'favorites' => 'Любимые',
];

$listStmt = $pdo->prepare(
    'SELECT ul.list_type, f.*
     FROM user_lists ul
     JOIN films f ON ul.film_id = f.film_id
     WHERE ul.user_id = :user_id
     ORDER BY FIELD(ul.list_type, "watchlist", "watched", "favorites"), f.title'
);
$listStmt->execute(['user_id' => $userId]);
$listRows = $listStmt->fetchAll();

$groupedLists = [];
foreach ($listLabels as $type => $label) {
    $groupedLists[$type] = [];
}
foreach ($listRows as $item) {
    $groupedLists[$item['list_type']][] = $item;
}

$reviewsStmt = $pdo->prepare(
    'SELECT r.*, f.title AS film_title, f.release_year, f.poster_url
     FROM reviews r
     JOIN films f ON r.film_id = f.film_id
     WHERE r.user_id = :user_id
     ORDER BY r.created_at DESC'
);
$reviewsStmt->execute(['user_id' => $userId]);
$reviews = $reviewsStmt->fetchAll();

$collectionsStmt = $pdo->prepare(
    'SELECT c.*, COUNT(cf.film_id) AS film_count
     FROM collections c
     LEFT JOIN collection_film cf ON c.collection_id = cf.collection_id
     WHERE c.user_id = :user_id
     GROUP BY c.collection_id
     ORDER BY c.created_at DESC'
);
$collectionsStmt->execute(['user_id' => $userId]);
$collections = $collectionsStmt->fetchAll();

$totalListItems = count($listRows);
$totalReviews = count($reviews);
$avatarLetter = mb_strtoupper(mb_substr($user['login'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Личный кабинет</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/profile.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main class="profile-page">
    <section class="profile-card">
      <div class="profile-top">
        <div class="profile-avatar"><?= htmlspecialchars($avatarLetter) ?></div>
        <h1><?= htmlspecialchars($user['login'] ?? 'Пользователь') ?></h1>
        <div class="profile-line"></div>

        <div class="profile-stats">
          <div>
            <strong><?= $totalListItems ?></strong>
            <span>Фильмов в списках</span>
          </div>
          <div>
            <strong><?= $totalReviews ?></strong>
            <span>Рецензий</span>
          </div>
        </div>

        <nav class="profile-tabs">
          <a class="<?= $activeTab === 'lists' ? 'active' : '' ?>" href="lists.php?tab=lists">МОИ СПИСКИ</a>
          <a class="<?= $activeTab === 'reviews' ? 'active' : '' ?>" href="lists.php?tab=reviews">МОИ РЕЦЕНЗИИ</a>
        </nav>
      </div>

      <?php if ($activeTab === 'lists'): ?>
        <section class="profile-section">
          <div class="section-heading">
            <div class="section-line"></div>
            <h2>СИСТЕМНЫЕ СПИСКИ</h2>
          </div>

          <div class="list-summary-grid">
            <?php foreach ($listLabels as $type => $label): ?>
              <a class="summary-card" href="#<?= htmlspecialchars($type) ?>">
                <strong><?= htmlspecialchars($label) ?></strong>
                <span><?= count($groupedLists[$type]) ?> фильмов</span>
              </a>
            <?php endforeach; ?>
          </div>

          <?php foreach ($listLabels as $type => $label): ?>
            <section id="<?= htmlspecialchars($type) ?>" class="movie-list-block">
              <h3><?= htmlspecialchars($label) ?></h3>
              <?php if (empty($groupedLists[$type])): ?>
                <div class="empty-state">В этом списке пока нет фильмов.</div>
              <?php else: ?>
                <div class="movie-strip">
                  <?php foreach ($groupedLists[$type] as $film): ?>
                    <a class="movie-mini-card" href="movie.php?id=<?= (int)$film['film_id'] ?>">
                      <img src="<?= htmlspecialchars(posterSrc($film['poster_url'] ?? '')) ?>" alt="<?= htmlspecialchars($film['title']) ?>" />
                      <strong><?= htmlspecialchars($film['title']) ?></strong>
                      <span><?= htmlspecialchars($film['release_year']) ?></span>
                    </a>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </section>
          <?php endforeach; ?>

          <section class="profile-section compact">
            <div class="section-heading">
              <div class="section-line"></div>
              <h2>ПОЛЬЗОВАТЕЛЬСКИЕ ПОДБОРКИ</h2>
            </div>

            <?php if (empty($collections)): ?>
              <div class="empty-state">Вы пока не создали подборки.</div>
            <?php else: ?>
              <div class="collection-grid">
                <?php foreach ($collections as $collection): ?>
                  <a class="summary-card collection-card" href="collection.php?id=<?= (int)$collection['collection_id'] ?>">
                    <strong><?= htmlspecialchars($collection['title']) ?></strong>
                    <span><?= (int)$collection['film_count'] ?> фильмов</span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </section>
        </section>
      <?php else: ?>
        <section class="profile-section">
          <div class="section-heading">
            <div class="section-line"></div>
            <h2>МОИ РЕЦЕНЗИИ</h2>
          </div>

          <?php if (empty($reviews)): ?>
            <div class="empty-state">Вы пока не написали рецензии.</div>
          <?php else: ?>
            <div class="reviews-list">
              <?php foreach ($reviews as $review): ?>
                <article class="review-card">
                  <a href="movie.php?id=<?= (int)$review['film_id'] ?>">
                    <img src="<?= htmlspecialchars(posterSrc($review['poster_url'] ?? '')) ?>" alt="<?= htmlspecialchars($review['film_title']) ?>" />
                  </a>
                  <div class="review-body">
                    <div class="review-top">
                      <div>
                        <a class="review-film" href="movie.php?id=<?= (int)$review['film_id'] ?>"><?= htmlspecialchars($review['film_title']) ?></a>
                        <span><?= htmlspecialchars($review['created_at']) ?></span>
                      </div>
                      <strong><?= (int)$review['rating'] ?>/10</strong>
                    </div>
                    <h3><?= htmlspecialchars($review['title']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($review['content'])) ?></p>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
