<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/omdb.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = trim($_GET['action'] ?? $_POST['action'] ?? '');
$response = ['success' => false, 'message' => '', 'data' => null];

if (!isLoggedIn()) {
    http_response_code(401);
    $response['message'] = 'Необходимо войти в аккаунт.';
    echo json_encode($response);
    exit;
}

$userId = $_SESSION['user']['user_id'];

switch ($action) {
    case 'create':
        if ($method !== 'POST') {
            http_response_code(400);
            $response['message'] = 'Недопустимый метод.';
            break;
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($title === '') {
            $response['message'] = 'Название подборки обязательно.';
            break;
        }

        try {
            $insert = $pdo->prepare('INSERT INTO collections (title, description, user_id) VALUES (:title, :description, :user_id)');
            $insert->execute(['title' => $title, 'description' => $description, 'user_id' => $userId]);
            $collectionId = (int)$pdo->lastInsertId();

            $response['success'] = true;
            $response['message'] = 'Подборка создана успешно.';
            $response['data'] = ['collection_id' => $collectionId];
        } catch (Exception $e) {
            http_response_code(500);
            $response['message'] = 'Ошибка при создании подборки.';
        }
        break;

    case 'search_movies':
        if ($method !== 'GET') {
            http_response_code(400);
            $response['message'] = 'Недопустимый метод.';
            break;
        }

        $query = trim($_GET['q'] ?? '');
        $source = trim($_GET['source'] ?? 'all');

        if (strlen($query) < 2) {
            $response['message'] = 'Введите минимум 2 символа для поиска.';
            break;
        }

        try {
            $results = [];

            if (in_array($source, ['all', 'local'])) {
                $stmt = $pdo->prepare(
                    'SELECT f.film_id, f.title, f.release_year, f.poster_url, g.genre_name
                     FROM films f
                     LEFT JOIN genres g ON f.genre_id = g.genre_id
                     WHERE f.title LIKE :query
                     LIMIT 10'
                );
                $stmt->execute(['query' => "%$query%"]);
                foreach ($stmt->fetchAll() as $film) {
                    $results[] = [
                        'id' => $film['film_id'],
                        'title' => $film['title'],
                        'year' => $film['release_year'],
                        'poster' => posterSrc($film['poster_url'] ?? ''),
                        'genre' => $film['genre_name'] ?? 'Не указан',
                        'type' => 'local',
                    ];
                }
            }

            if (in_array($source, ['all', 'omdb']) && count($results) < 10) {
                $error = null;
                $searchData = fetchOmdbJson(['s' => $query, 'type' => 'movie'], $error);
                if (($searchData['Response'] ?? '') === 'True' && !empty($searchData['Search'])) {
                    $omdbItems = array_slice($searchData['Search'], 0, 10 - count($results));
                    foreach ($omdbItems as $movie) {
                        if (!empty($movie['imdbID'])) {
                            $results[] = [
                                'id' => 'omdb:' . $movie['imdbID'],
                                'title' => $movie['Title'] ?? '',
                                'year' => !empty($movie['Year']) ? substr($movie['Year'], 0, 4) : '',
                                'poster' => posterSrc($movie['Poster'] ?? ''),
                                'genre' => $movie['Type'] ?? 'movie',
                                'type' => 'omdb',
                            ];
                        }
                    }
                }
            }

            $response['success'] = true;
            $response['data'] = $results;
        } catch (Exception $e) {
            http_response_code(500);
            $response['message'] = 'Ошибка при поиске фильмов.';
        }
        break;

    case 'add_movie':
        if ($method !== 'POST') {
            http_response_code(400);
            $response['message'] = 'Недопустимый метод.';
            break;
        }

        $collectionId = (int)($_POST['collection_id'] ?? 0);
        $filmRef = trim($_POST['film_ref'] ?? '');

        if ($collectionId <= 0) {
            $response['message'] = 'Некорректный ID подборки.';
            break;
        }

        if ($filmRef === '') {
            $response['message'] = 'Укажите фильм для добавления.';
            break;
        }

        try {
            $stmt = $pdo->prepare('SELECT collection_id FROM collections WHERE collection_id = :id AND user_id = :user_id LIMIT 1');
            $stmt->execute(['id' => $collectionId, 'user_id' => $userId]);
            if (!$stmt->fetchColumn()) {
                http_response_code(403);
                $response['message'] = 'Вы можете редактировать только свои подборки.';
                break;
            }

            $filmId = null;

            if (str_starts_with($filmRef, 'omdb:')) {
                $imdbId = substr($filmRef, 5);

                $error = null;
                $detail = fetchOmdbJson(['i' => $imdbId, 'plot' => 'full'], $error);
                if (($detail['Response'] ?? '') !== 'True') {
                    throw new RuntimeException('Не удалось загрузить данные фильма из OMDb.');
                }

                $title = trim($detail['Title'] ?? 'Фильм из OMDb');
                $year = (int)substr($detail['Year'] ?? '', 0, 4);
                if ($year <= 0) $year = (int)date('Y');

                $existing = $pdo->prepare('SELECT film_id FROM films WHERE title = :title AND release_year = :year LIMIT 1');
                $existing->execute(['title' => $title, 'year' => $year]);
                $filmId = $existing->fetchColumn();

                if (!$filmId) {
                    $genreName = trim(explode(',', $detail['Genre'] ?? 'Драма')[0] ?? 'Драма');
                    $genreStmt = $pdo->prepare('SELECT genre_id FROM genres WHERE genre_name = :genre LIMIT 1');
                    $genreStmt->execute(['genre' => $genreName]);
                    $genreId = $genreStmt->fetchColumn();

                    if (!$genreId) {
                        $insertGenre = $pdo->prepare('INSERT INTO genres (genre_name) VALUES (:genre)');
                        $insertGenre->execute(['genre' => $genreName]);
                        $genreId = (int)$pdo->lastInsertId();
                    }

                    $directorName = trim(explode(',', $detail['Director'] ?? 'OMDb')[0] ?? 'OMDb');
                    $directorParts = preg_split('/\s+/', $directorName) ?: [];
                    $directorLast = count($directorParts) > 1 ? array_pop($directorParts) : '';
                    $directorFirst = implode(' ', $directorParts) ?: $directorName;

                    $directorStmt = $pdo->prepare('SELECT director_id FROM directors WHERE first_name = :first AND last_name = :last LIMIT 1');
                    $directorStmt->execute(['first' => $directorFirst, 'last' => $directorLast]);
                    $directorId = $directorStmt->fetchColumn();

                    if (!$directorId) {
                        $insertDirector = $pdo->prepare('INSERT INTO directors (first_name, last_name) VALUES (:first, :last)');
                        $insertDirector->execute(['first' => $directorFirst, 'last' => $directorLast]);
                        $directorId = (int)$pdo->lastInsertId();
                    }

                    $posterUrl = ($detail['Poster'] ?? '') !== 'N/A' ? $detail['Poster'] : null;
                    $description = trim($detail['Plot'] ?? '');

                    $insertFilm = $pdo->prepare(
                        'INSERT INTO films (title, release_year, description, poster_url, genre_id, director_id)
                         VALUES (:title, :year, :description, :poster, :genre, :director)'
                    );
                    $insertFilm->execute([
                        'title' => $title,
                        'year' => $year,
                        'description' => $description ?: null,
                        'poster' => $posterUrl,
                        'genre' => $genreId,
                        'director' => $directorId,
                    ]);
                    $filmId = (int)$pdo->lastInsertId();
                }
            } else {
                $filmId = (int)$filmRef;
                if ($filmId <= 0) {
                    throw new RuntimeException('Некорректный ID фильма.');
                }
            }

            $checkExists = $pdo->prepare('SELECT 1 FROM collection_film WHERE collection_id = :collection_id AND film_id = :film_id LIMIT 1');
            $checkExists->execute(['collection_id' => $collectionId, 'film_id' => $filmId]);
            if ($checkExists->fetchColumn()) {
                $response['message'] = 'Этот фильм уже в подборке.';
                break;
            }

            $addFilm = $pdo->prepare('INSERT INTO collection_film (collection_id, film_id) VALUES (:collection_id, :film_id)');
            $addFilm->execute(['collection_id' => $collectionId, 'film_id' => $filmId]);

            $response['success'] = true;
            $response['message'] = 'Фильм добавлен в подборку.';
            $response['data'] = ['film_id' => $filmId];
        } catch (Exception $e) {
            http_response_code(500);
            $response['message'] = $e->getMessage() ?: 'Ошибка при добавлении фильма.';
        }
        break;

    case 'remove_movie':
        if ($method !== 'POST') {
            http_response_code(400);
            $response['message'] = 'Недопустимый метод.';
            break;
        }

        $collectionId = (int)($_POST['collection_id'] ?? 0);
        $filmId = (int)($_POST['film_id'] ?? 0);

        if ($collectionId <= 0 || $filmId <= 0) {
            $response['message'] = 'Некорректные параметры.';
            break;
        }

        try {
            $stmt = $pdo->prepare('SELECT collection_id FROM collections WHERE collection_id = :id AND user_id = :user_id LIMIT 1');
            $stmt->execute(['id' => $collectionId, 'user_id' => $userId]);
            if (!$stmt->fetchColumn()) {
                http_response_code(403);
                $response['message'] = 'Вы можете редактировать только свои подборки.';
                break;
            }

            $delete = $pdo->prepare('DELETE FROM collection_film WHERE collection_id = :collection_id AND film_id = :film_id');
            $delete->execute(['collection_id' => $collectionId, 'film_id' => $filmId]);

            $response['success'] = true;
            $response['message'] = 'Фильм удален из подборки.';
        } catch (Exception $e) {
            http_response_code(500);
            $response['message'] = 'Ошибка при удалении фильма.';
        }
        break;

    case 'get_collection':
        if ($method !== 'GET') {
            http_response_code(400);
            $response['message'] = 'Недопустимый метод.';
            break;
        }

        $collectionId = (int)($_GET['id'] ?? 0);

        if ($collectionId <= 0) {
            $response['message'] = 'Некорректный ID подборки.';
            break;
        }

        try {
            $stmt = $pdo->prepare(
                'SELECT c.*, u.login, COUNT(cf.film_id) AS film_count
                 FROM collections c
                 JOIN users u ON c.user_id = u.user_id
                 LEFT JOIN collection_film cf ON c.collection_id = cf.collection_id
                 WHERE c.collection_id = :id
                 GROUP BY c.collection_id
                 LIMIT 1'
            );
            $stmt->execute(['id' => $collectionId]);
            $collection = $stmt->fetch();

            if (!$collection) {
                http_response_code(404);
                $response['message'] = 'Подборка не найдена.';
                break;
            }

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
            $films = $filmsStmt->fetchAll();

            $response['success'] = true;
            $response['data'] = [
                'collection' => $collection,
                'films' => $films,
                'is_owner' => $collection['user_id'] == $userId,
            ];
        } catch (Exception $e) {
            http_response_code(500);
            $response['message'] = 'Ошибка при получении данных подборки.';
        }
        break;

    default:
        http_response_code(400);
        $response['message'] = 'Неизвестное действие.';
}

echo json_encode($response);
