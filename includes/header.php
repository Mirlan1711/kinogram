<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$user = $_SESSION['user'] ?? null;
$nav = [
    'index.php' => 'ГЛАВНАЯ',
    'films.php' => 'ФИЛЬМЫ',
    'reviews.php' => 'РЕЦЕНЗИИ',
    'collection.php' => 'ПОДБОРКИ',
    'forum.php' => 'ФОРУМ',
];

if (($user['role_id'] ?? null) == 3) {
    $nav['admin.php'] = 'ADMIN';
}
?>
<link rel="stylesheet" href="css/header-common.css?v=1" />
<header>
  <div class="header-logo">
    <img src="img/logo.png" alt="KinoGram logo" />
    <div class="header-logo-text">
      <span class="red">Kino</span><span class="white">gram</span>
    </div>
  </div>

  <nav>
    <?php foreach ($nav as $page => $label): ?>
      <a href="<?= $page ?>" class="<?= $currentPage === $page ? 'active' : '' ?>"><?= htmlspecialchars($label) ?></a>
    <?php endforeach; ?>
  </nav>

  <div class="header-icons">
    <form class="header-search" method="get" action="films.php">
      <input type="search" name="q" placeholder="Поиск фильма" />
      <button type="submit" aria-label="Поиск">
        <img src="img/Search.png" alt="Поиск" />
      </button>
    </form>

    <?php if ($user): ?>
      <span style="color:#fff;margin-right:12px;"><?= htmlspecialchars($user['login']) ?></span>
      <a href="logout.php" style="color:#e60000;font-weight:700;margin-right:14px;text-decoration:none;">Выйти</a>
      <a href="lists.php"><img src="img/User Male.png" alt="Профиль" /></a>
    <?php else: ?>
      <a href="auth.php"><img src="img/User Male.png" alt="Профиль" /></a>
    <?php endif; ?>
  </div>
</header>
