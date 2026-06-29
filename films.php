<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/omdb.php';
$search = trim($_GET['q'] ?? '');
$genre = trim($_GET['genre'] ?? '');
$year = trim($_GET['year'] ?? '');
$sort = trim($_GET['sort'] ?? 'new');
$params = [];
$where = [];
$films = [];
$omdbError = null;
$hasSearchCriteria = $search !== '' || $genre !== '' || $year !== '';

function buildOmdbFilm(array $item): array
{
    $poster = ($item['Poster'] ?? '') !== 'N/A' ? $item['Poster'] : '';
    return [
        'film_id' => $item['imdbID'] ?? '',
        'title' => $item['Title'] ?? ($item['Title'] ?? ''),
        'release_year' => strlen($item['Year'] ?? '') ? substr($item['Year'], 0, 4) : '',
        'poster_url' => $poster,
        'genre_name' => $item['Genre'] ?? '',
        'director_first' => $item['Director'] ?? '',
        'director_last' => '',
    ];
}

if ($search !== '') {
    $searchData = fetchOmdbJson(['type' => 'movie', 's' => $search], $omdbError);
    if (!empty($searchData['Search']) && $searchData['Response'] === 'True') {
        foreach ($searchData['Search'] as $result) {
            if (empty($result['imdbID'])) {
                continue;
            }
            $detail = fetchOmdbJson(['i' => $result['imdbID'], 'plot' => 'short'], $omdbError);
            if (!empty($detail['Response']) && $detail['Response'] === 'True') {
                $films[] = buildOmdbFilm($detail);
            }
        }
    }
}

if (empty($films) && $hasSearchCriteria) {
    if ($search !== '') {
        $where[] = 'f.title LIKE :search';
        $params['search'] = "%$search%";
    }
    if ($genre !== '') {
        $where[] = 'g.genre_name = :genre';
        $params['genre'] = $genre;
    }
    if ($year !== '') {
        $where[] = 'f.release_year = :year';
        $params['year'] = $year;
    }
    $featuredStmt = $pdo->query('SELECT film_id FROM films ORDER BY created_at DESC LIMIT 8');
    $featuredIds = $featuredStmt->fetchAll(PDO::FETCH_COLUMN);
    if (!empty($featuredIds)) {
        $excludeKeys = [];
        foreach ($featuredIds as $idx => $id) {
            $key = ':exclude' . $idx;
            $excludeKeys[] = $key;
            $params['exclude' . $idx] = $id;
        }
        $where[] = 'f.film_id NOT IN (' . implode(',', $excludeKeys) . ')';
    }
    $order = 'f.created_at DESC';
    if ($sort === 'year_desc') {
        $order = 'f.release_year DESC';
    } elseif ($sort === 'year_asc') {
        $order = 'f.release_year ASC';
    } elseif ($sort === 'title_asc') {
        $order = 'f.title ASC';
    }
    $sql = 'SELECT f.*, g.genre_name, d.first_name AS director_first, d.last_name AS director_last FROM films f JOIN genres g ON f.genre_id = g.genre_id JOIN directors d ON f.director_id = d.director_id';
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= " ORDER BY $order";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $films = $stmt->fetchAll();
}

$genres = $pdo->query('SELECT genre_name FROM genres ORDER BY genre_name')->fetchAll(PDO::FETCH_COLUMN);
$years = $pdo->query('SELECT DISTINCT release_year FROM films ORDER BY release_year DESC')->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Каталог фильмов</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/films.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>
  <div class="page-header">
    <div class="page-title-line"></div>
    <h1 class="page-title">КАТАЛОГ ФИЛЬМОВ</h1>
  </div>
  <div class="search-block">
    <form method="get" action="films.php">
      <div class="search-row">
        <input type="text" name="q" class="search-input" placeholder="Введите название" autocomplete="off" value="<?= htmlspecialchars($search) ?>" />
        <button class="search-btn" type="submit">НАЙТИ</button>
      </div>
      <div class="filters-row">
        <div class="filter-group">
          <div class="filter-label">Жанр</div>
          <select class="filter-select" name="genre">
            <option value="">Все жанры</option>
            <?php foreach ($genres as $g): ?>
              <option value="<?= htmlspecialchars($g) ?>" <?= $g === $genre ? 'selected' : '' ?>><?= htmlspecialchars($g) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="filter-group">
          <div class="filter-label">Год выпуска</div>
          <select class="filter-select" name="year">
            <option value="">Любой год</option>
            <?php foreach ($years as $y): ?>
              <option value="<?= $y ?>" <?= (string)$y === $year ? 'selected' : '' ?>><?= $y ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="filter-group">
          <div class="filter-label">Сортировка</div>
          <select class="filter-select" name="sort">
            <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>По умолчанию</option>
            <option value="year_desc" <?= $sort === 'year_desc' ? 'selected' : '' ?>>Год (новые)</option>
            <option value="year_asc" <?= $sort === 'year_asc' ? 'selected' : '' ?>>Год (старые)</option>
            <option value="title_asc" <?= $sort === 'title_asc' ? 'selected' : '' ?>>Название А–Я</option>
          </select>
        </div>
      </div>
    </form>
  </div>

  <div class="section">
    <div class="movie-grid">
      <?php if (empty($films) && $hasSearchCriteria): ?>
        <div class="grid-message">
          По заданным параметрам ничего не найдено.
          <?php if ($search !== '' && $omdbError): ?>
            <br><span class="accent">OMDb: <?= htmlspecialchars($omdbError) ?></span>
          <?php endif; ?>
        </div>
      <?php elseif (!empty($films)): ?>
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
  </div>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
