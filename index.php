<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/omdb.php';

$recentMovies = [
    [
        'film_id' => 'tt16311594',
        'title' => 'F1: The Movie',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BNGI0MDI4NjEtOWU3ZS00ODQyLWFhYTgtNGYxM2ZkM2Q2YjE3XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg',
    ],
    [
        'film_id' => 'tt5950044',
        'title' => 'Superman',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BOGMwZGJiM2EtMzEwZC00YTYzLWIxNzYtMmJmZWNlZjgxZTMwXkEyXkFqcGc@._V1_QL75_UY562_CR35,0,380,562_.jpg',
    ],
    [
        'film_id' => 'tt31036941',
        'title' => 'Jurassic World: Rebirth',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BNjg2NTcwYWQtYzk4NS00MTJhLWEzZjItMzIxNjk3YzlkYzU0XkEyXkFqcGc@._V1_QL75_UY562_CR0,0,380,562_.jpg',
    ],
    [
        'film_id' => 'tt9603208',
        'title' => 'Mission: Impossible - The Final Reckoning',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BZGQ5NGEyYTItMjNiMi00Y2EwLTkzOWItMjc5YjJiMjMyNTI0XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg',
    ],
    [
        'film_id' => 'tt20969586',
        'title' => 'Thunderbolts*',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BNDIzNGUwZmYtODM0Yy00NjA3LTgxOGUtOTY0ZGM5MjBkM2I3XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg',
    ],
    [
        'film_id' => 'tt10548174',
        'title' => '28 Years Later',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BNjgwYTI0YjctMWYzNS00MmI1LWI5YTctNmE1YjBkNDFlNWMxXkEyXkFqcGc@._V1_QL75_UY562_CR35,0,380,562_.jpg',
    ],
    [
        'film_id' => 'tt31193180',
        'title' => 'Sinners',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BNjIwZWY4ZDEtMmIxZS00NDA4LTg4ZGMtMzUwZTYyNzgxMzk5XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg',
    ],
    [
        'film_id' => 'tt3566834',
        'title' => 'A Minecraft Movie',
        'release_year' => '2025',
        'poster_url' => 'https://m.media-amazon.com/images/M/MV5BYzFjMzNjOTktNDBlNy00YWZhLWExYTctZDcxNDA4OWVhOTJjXkEyXkFqcGc@._V1_SX300.jpg',
    ],
];

$films = [];
$omdbError = null;

foreach ($recentMovies as $movie) {
    $imdbId = $movie['film_id'];
    $detail = fetchOmdbJson(['i' => $imdbId, 'plot' => 'short'], $omdbError);
    if (($detail['Response'] ?? '') !== 'True') {
        continue;
    }

    $films[] = [
        'film_id' => $detail['imdbID'] ?? $imdbId,
        'title' => $detail['Title'] ?? '',
        'release_year' => substr($detail['Year'] ?? '', 0, 4),
        'poster_url' => $detail['Poster'] ?? '',
    ];
}

if (empty($films)) {
    $films = $recentMovies;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Клуб кинолюбителей</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/index.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>
  <section class="hero-wrapper">
    <div class="hero">
      <div class="hero-text">
        <h1 class="hero-title">Добро пожаловать в клуб кинолюбителей</h1>
        <p class="hero-desc">Оценивайте новые релизы, пишите подробные рецензии, создавайте уникальные подборки и обсуждайте шедевры мирового кинематографа на нашем форуме.</p>
      </div>
      <div class="hero-image">
        <img src="img/image 23.png" alt="Коллекция фильмов" />
      </div>
    </div>
  </section>

  <section class="section">
    <div class="section-header">
      <div class="section-line"></div>
      <h2 class="section-title">НОВИНКИ КИНО</h2>
    </div>
    <div class="movie-grid">
      <?php if (empty($films)): ?>
        <div class="grid-message">Фильмы не найдены.</div>
      <?php else: ?>
        <?php foreach ($films as $film): ?>
          <div class="movie-card" onclick="window.location.href='movie.php?id=<?= $film['film_id'] ?>'">
            <div class="movie-poster-wrap">
              <img class="movie-poster" src="<?= htmlspecialchars(posterSrc($film['poster_url'] ?? '')) ?>" alt="<?= htmlspecialchars($film['title']) ?>" loading="lazy" />
            </div>
            <div class="movie-title"><?= htmlspecialchars($film['title']) ?></div>
            <div class="movie-meta">
              <div class="movie-year"><?= htmlspecialchars($film['release_year']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
