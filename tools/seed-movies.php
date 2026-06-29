<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/omdb.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo "Run this script from the command line.\n";
    exit(1);
}

$movieIds = [
    'tt0111161', 'tt0068646', 'tt0468569', 'tt0071562', 'tt0050083',
    'tt0108052', 'tt0167260', 'tt0110912', 'tt0120737', 'tt0060196',
    'tt0109830', 'tt0137523', 'tt1375666', 'tt0167261', 'tt0080684',
    'tt0133093', 'tt0099685', 'tt0073486', 'tt0047478', 'tt0114369',
    'tt0102926', 'tt0317248', 'tt0118799', 'tt0120815', 'tt0110413',
    'tt0245429', 'tt0816692', 'tt0120689', 'tt6751668', 'tt0172495',
    'tt0407887', 'tt0482571', 'tt0088763', 'tt1853728', 'tt0993846',
    'tt2582802', 'tt7286456', 'tt4154796', 'tt4154756', 'tt4633694',
    'tt2380307', 'tt0910970', 'tt5311514', 'tt4154664', 'tt0848228',
    'tt0361748', 'tt0110357', 'tt0435761', 'tt0266697', 'tt0090605',
];

$limit = null;
foreach ($argv as $arg) {
    if (str_starts_with($arg, '--limit=')) {
        $limit = max(1, (int) substr($arg, 8));
    }
}

if ($limit !== null) {
    $movieIds = array_slice($movieIds, 0, $limit);
}

function splitPersonName(string $name): array
{
    $name = trim(preg_replace('/\s+/', ' ', $name));
    if ($name === '' || $name === 'N/A') {
        return ['', null];
    }

    $parts = explode(' ', $name, 2);
    return [$parts[0], $parts[1] ?? null];
}

function getOrCreateGenre(PDO $pdo, string $name): int
{
    $name = trim($name) !== '' && $name !== 'N/A' ? trim($name) : 'Unknown';

    $select = $pdo->prepare('SELECT genre_id FROM genres WHERE genre_name = :name LIMIT 1');
    $select->execute(['name' => $name]);
    $id = $select->fetchColumn();
    if ($id) {
        return (int) $id;
    }

    $insert = $pdo->prepare('INSERT INTO genres (genre_name) VALUES (:name)');
    $insert->execute(['name' => $name]);
    return (int) $pdo->lastInsertId();
}

function getOrCreatePerson(PDO $pdo, string $table, string $firstName, ?string $lastName): int
{
    $idColumn = $table === 'directors' ? 'director_id' : 'actor_id';
    $firstName = trim($firstName) !== '' ? trim($firstName) : 'Unknown';
    $lastName = $lastName !== null && trim($lastName) !== '' ? trim($lastName) : null;

    $select = $pdo->prepare(
        "SELECT $idColumn FROM $table
         WHERE first_name = :first_name
         AND (last_name <=> :last_name)
         LIMIT 1"
    );
    $select->execute(['first_name' => $firstName, 'last_name' => $lastName]);
    $id = $select->fetchColumn();
    if ($id) {
        return (int) $id;
    }

    $insert = $pdo->prepare("INSERT INTO $table (first_name, last_name) VALUES (:first_name, :last_name)");
    $insert->execute(['first_name' => $firstName, 'last_name' => $lastName]);
    return (int) $pdo->lastInsertId();
}

function upsertFilm(PDO $pdo, array $movie, int $genreId, int $directorId): int
{
    $title = trim((string) ($movie['Title'] ?? ''));
    $year = (int) substr((string) ($movie['Year'] ?? '0'), 0, 4);
    $description = ($movie['Plot'] ?? '') !== 'N/A' ? (string) $movie['Plot'] : '';
    $poster = ($movie['Poster'] ?? '') !== 'N/A' ? (string) $movie['Poster'] : '';

    $select = $pdo->prepare('SELECT film_id FROM films WHERE title = :title AND release_year = :year LIMIT 1');
    $select->execute(['title' => $title, 'year' => $year]);
    $filmId = $select->fetchColumn();

    if ($filmId) {
        $update = $pdo->prepare(
            'UPDATE films
             SET description = :description,
                 poster_url = :poster_url,
                 genre_id = :genre_id,
                 director_id = :director_id
             WHERE film_id = :film_id'
        );
        $update->execute([
            'description' => $description,
            'poster_url' => $poster,
            'genre_id' => $genreId,
            'director_id' => $directorId,
            'film_id' => $filmId,
        ]);
        return (int) $filmId;
    }

    $insert = $pdo->prepare(
        'INSERT INTO films (title, release_year, description, poster_url, genre_id, director_id)
         VALUES (:title, :year, :description, :poster_url, :genre_id, :director_id)'
    );
    $insert->execute([
        'title' => $title,
        'year' => $year ?: null,
        'description' => $description,
        'poster_url' => $poster,
        'genre_id' => $genreId,
        'director_id' => $directorId,
    ]);

    return (int) $pdo->lastInsertId();
}

$stats = [
    'movies' => 0,
    'actors' => 0,
    'links' => 0,
    'skipped' => 0,
];

foreach ($movieIds as $imdbId) {
    $error = null;
    $movie = fetchOmdbJson(['i' => $imdbId, 'plot' => 'full'], $error);

    if (($movie['Response'] ?? '') !== 'True' || empty($movie['Title'])) {
        $stats['skipped']++;
        echo "Skip $imdbId: " . ($error ?: 'movie not found') . "\n";
        continue;
    }

    $genreName = trim(explode(',', (string) ($movie['Genre'] ?? 'Unknown'))[0]);
    $genreId = getOrCreateGenre($pdo, $genreName);

    $directorName = trim(explode(',', (string) ($movie['Director'] ?? 'Unknown'))[0]);
    [$directorFirst, $directorLast] = splitPersonName($directorName);
    $directorId = getOrCreatePerson($pdo, 'directors', $directorFirst, $directorLast);

    $pdo->beginTransaction();
    try {
        $filmId = upsertFilm($pdo, $movie, $genreId, $directorId);

        $actorNames = array_slice(array_map('trim', explode(',', (string) ($movie['Actors'] ?? ''))), 0, 6);
        foreach ($actorNames as $actorName) {
            [$actorFirst, $actorLast] = splitPersonName($actorName);
            if ($actorFirst === '') {
                continue;
            }

            $actorId = getOrCreatePerson($pdo, 'actors', $actorFirst, $actorLast);
            $stats['actors']++;

            $link = $pdo->prepare('INSERT IGNORE INTO film_actor (film_id, actor_id) VALUES (:film_id, :actor_id)');
            $link->execute(['film_id' => $filmId, 'actor_id' => $actorId]);
            if ($link->rowCount() > 0) {
                $stats['links']++;
            }
        }

        $pdo->commit();
        $stats['movies']++;
        echo "Seeded: {$movie['Title']} ({$movie['Year']})\n";
    } catch (Throwable $e) {
        $pdo->rollBack();
        $stats['skipped']++;
        echo "Skip {$movie['Title']}: {$e->getMessage()}\n";
    }
}

echo "\nDone.\n";
echo "Movies processed: {$stats['movies']}\n";
echo "Actor rows reused/created: {$stats['actors']}\n";
echo "Film-actor links created: {$stats['links']}\n";
echo "Skipped: {$stats['skipped']}\n";
