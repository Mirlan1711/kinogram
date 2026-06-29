<?php
require_once __DIR__ . '/includes/db.php';

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$threadId = (int)($_GET['thread_id'] ?? $_POST['thread_id'] ?? 0);
$search = trim($_GET['q'] ?? '');
$message = '';
$messageType = 'error';

function forumTableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table'
    );
    $stmt->execute(['table' => $table]);
    return (int)$stmt->fetchColumn() > 0;
}

function forumEnsureSchema(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS forum_threads (
            thread_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            content LONGTEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_user (user_id),
            INDEX idx_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS forum_comments (
            comment_id INT AUTO_INCREMENT PRIMARY KEY,
            thread_id INT NOT NULL,
            user_id INT NOT NULL,
            content LONGTEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_thread (thread_id),
            INDEX idx_user (user_id),
            INDEX idx_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    if (!forumTableExists($pdo, 'forum_topics') || !forumTableExists($pdo, 'forum_posts')) {
        return;
    }

    $threadCount = (int)$pdo->query('SELECT COUNT(*) FROM forum_threads')->fetchColumn();
    if ($threadCount > 0) {
        return;
    }

    $legacyTopics = $pdo->query(
        'SELECT t.*, u.user_id
         FROM forum_topics t
         JOIN users u ON t.user_id = u.user_id
         ORDER BY t.created_at ASC'
    )->fetchAll();

    foreach ($legacyTopics as $legacyTopic) {
        $firstPost = $pdo->prepare(
            'SELECT content
             FROM forum_posts
             WHERE topic_id = :topic_id
             ORDER BY created_at ASC
             LIMIT 1'
        );
        $firstPost->execute(['topic_id' => $legacyTopic['topic_id']]);
        $content = $firstPost->fetchColumn() ?: 'Первое сообщение темы.';

        $insertThread = $pdo->prepare(
            'INSERT INTO forum_threads (user_id, title, content, created_at, updated_at)
             VALUES (:user_id, :title, :content, :created_at, :updated_at)'
        );
        $insertThread->execute([
            'user_id' => $legacyTopic['user_id'],
            'title' => $legacyTopic['title'],
            'content' => $content,
            'created_at' => $legacyTopic['created_at'],
            'updated_at' => $legacyTopic['created_at'],
        ]);
        $newThreadId = (int)$pdo->lastInsertId();

        $legacyPosts = $pdo->prepare(
            'SELECT *
             FROM forum_posts
             WHERE topic_id = :topic_id
             ORDER BY created_at ASC
             LIMIT 18446744073709551615 OFFSET 1'
        );
        $legacyPosts->execute(['topic_id' => $legacyTopic['topic_id']]);

        foreach ($legacyPosts->fetchAll() as $legacyPost) {
            $insertComment = $pdo->prepare(
                'INSERT INTO forum_comments (thread_id, user_id, content, created_at, updated_at)
                 VALUES (:thread_id, :user_id, :content, :created_at, :updated_at)'
            );
            $insertComment->execute([
                'thread_id' => $newThreadId,
                'user_id' => $legacyPost['user_id'],
                'content' => $legacyPost['content'],
                'created_at' => $legacyPost['created_at'],
                'updated_at' => $legacyPost['created_at'],
            ]);
        }
    }
}

function forumCurrentUserId(PDO $pdo): ?int
{
    $userId = (int)($_SESSION['user']['user_id'] ?? 0);
    if ($userId <= 0) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE user_id = :user_id LIMIT 1');
    $stmt->execute(['user_id' => $userId]);
    if (!$stmt->fetchColumn()) {
        unset($_SESSION['user']);
        return null;
    }

    return $userId;
}

function forumOwnsThread(PDO $pdo, int $threadId): bool
{
    $userId = forumCurrentUserId($pdo);
    if ($userId === null) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT 1 FROM forum_threads WHERE thread_id = :thread_id AND user_id = :user_id LIMIT 1');
    $stmt->execute(['thread_id' => $threadId, 'user_id' => $userId]);
    return (bool)$stmt->fetchColumn();
}

function forumOwnsComment(PDO $pdo, int $commentId): bool
{
    $userId = forumCurrentUserId($pdo);
    if ($userId === null) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT 1 FROM forum_comments WHERE comment_id = :comment_id AND user_id = :user_id LIMIT 1');
    $stmt->execute(['comment_id' => $commentId, 'user_id' => $userId]);
    return (bool)$stmt->fetchColumn();
}

forumEnsureSchema($pdo);
$forumUserId = forumCurrentUserId($pdo);

if ($requestMethod === 'POST') {
    if ($forumUserId === null) {
        $message = 'Чтобы писать на форуме, войдите в аккаунт.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'new_thread') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');

            if (mb_strlen($title) < 5 || mb_strlen($content) < 10) {
                $message = 'Название должно быть от 5 символов, сообщение от 10 символов.';
            } else {
                try {
                    $insert = $pdo->prepare(
                        'INSERT INTO forum_threads (user_id, title, content)
                         VALUES (:user_id, :title, :content)'
                    );
                    $insert->execute([
                        'user_id' => $forumUserId,
                        'title' => $title,
                        'content' => $content,
                    ]);
                    header('Location: forum.php?thread_id=' . (int)$pdo->lastInsertId() . '&created=1');
                    exit;
                } catch (Throwable $e) {
                    $message = 'Не удалось создать тему: ' . $e->getMessage();
                }
            }
        }

        if ($action === 'reply') {
            $content = trim($_POST['content'] ?? '');
            $exists = $pdo->prepare('SELECT 1 FROM forum_threads WHERE thread_id = :thread_id LIMIT 1');
            $exists->execute(['thread_id' => $threadId]);

            if ($threadId <= 0 || !$exists->fetchColumn()) {
                $message = 'Тема не найдена.';
            } elseif (mb_strlen($content) < 2) {
                $message = 'Введите текст ответа.';
            } else {
                try {
                    $insert = $pdo->prepare(
                        'INSERT INTO forum_comments (thread_id, user_id, content)
                         VALUES (:thread_id, :user_id, :content)'
                    );
                    $insert->execute([
                        'thread_id' => $threadId,
                        'user_id' => $forumUserId,
                        'content' => $content,
                    ]);
                    header('Location: forum.php?thread_id=' . $threadId . '&replied=1#comments');
                    exit;
                } catch (Throwable $e) {
                    $message = 'Не удалось отправить ответ: ' . $e->getMessage();
                }
            }
        }

        if ($action === 'delete_comment') {
            $commentId = (int)($_POST['comment_id'] ?? 0);
            if ($commentId > 0 && forumOwnsComment($pdo, $commentId)) {
                $delete = $pdo->prepare('DELETE FROM forum_comments WHERE comment_id = :comment_id');
                $delete->execute(['comment_id' => $commentId]);
                header('Location: forum.php?thread_id=' . $threadId . '&deleted=1#comments');
                exit;
            }
            $message = 'Можно удалять только свои ответы.';
        }

        if ($action === 'delete_thread') {
            if ($threadId > 0 && forumOwnsThread($pdo, $threadId)) {
                $pdo->beginTransaction();
                $deleteComments = $pdo->prepare('DELETE FROM forum_comments WHERE thread_id = :thread_id');
                $deleteComments->execute(['thread_id' => $threadId]);
                $deleteThread = $pdo->prepare('DELETE FROM forum_threads WHERE thread_id = :thread_id');
                $deleteThread->execute(['thread_id' => $threadId]);
                $pdo->commit();
                header('Location: forum.php?removed=1');
                exit;
            }
            $message = 'Можно удалять только свои темы.';
        }
    }
}

if (($_GET['created'] ?? '') === '1') {
    $message = 'Тема создана.';
    $messageType = 'success';
} elseif (($_GET['replied'] ?? '') === '1') {
    $message = 'Ответ опубликован.';
    $messageType = 'success';
} elseif (($_GET['deleted'] ?? '') === '1') {
    $message = 'Ответ удален.';
    $messageType = 'success';
} elseif (($_GET['removed'] ?? '') === '1') {
    $message = 'Тема удалена.';
    $messageType = 'success';
}

$thread = null;
$comments = [];
$threads = [];
$popularThreads = [];

if ($threadId > 0) {
    $stmt = $pdo->prepare(
        'SELECT t.*, u.login,
                (SELECT COUNT(*) FROM forum_comments c WHERE c.thread_id = t.thread_id) AS comment_count
         FROM forum_threads t
         JOIN users u ON t.user_id = u.user_id
         WHERE t.thread_id = :thread_id
         LIMIT 1'
    );
    $stmt->execute(['thread_id' => $threadId]);
    $thread = $stmt->fetch();

    if ($thread) {
        $commentsStmt = $pdo->prepare(
            'SELECT c.*, u.login
             FROM forum_comments c
             JOIN users u ON c.user_id = u.user_id
             WHERE c.thread_id = :thread_id
             ORDER BY c.created_at ASC'
        );
        $commentsStmt->execute(['thread_id' => $threadId]);
        $comments = $commentsStmt->fetchAll();
    }
}

if (!$thread) {
    $params = [];
    $where = '';
    if ($search !== '') {
        $where = 'WHERE t.title LIKE :search OR t.content LIKE :search';
        $params['search'] = '%' . $search . '%';
    }

    $threadsStmt = $pdo->prepare(
        'SELECT t.*, u.login,
                COUNT(c.comment_id) AS comment_count,
                MAX(COALESCE(c.created_at, t.created_at)) AS last_activity,
                (
                    SELECT u2.login
                    FROM forum_comments c2
                    JOIN users u2 ON c2.user_id = u2.user_id
                    WHERE c2.thread_id = t.thread_id
                    ORDER BY c2.created_at DESC
                    LIMIT 1
                ) AS last_author
         FROM forum_threads t
         JOIN users u ON t.user_id = u.user_id
         LEFT JOIN forum_comments c ON t.thread_id = c.thread_id
         ' . $where . '
         GROUP BY t.thread_id
         ORDER BY last_activity DESC'
    );
    $threadsStmt->execute($params);
    $threads = $threadsStmt->fetchAll();

    $popularThreads = $pdo->query(
        'SELECT t.thread_id, t.title, COUNT(c.comment_id) AS comment_count
         FROM forum_threads t
         LEFT JOIN forum_comments c ON t.thread_id = c.thread_id
         GROUP BY t.thread_id
         ORDER BY comment_count DESC, t.created_at DESC
         LIMIT 5'
    )->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Форум</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/forum.css?v=2" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main class="forum-page">
    <section class="forum-title">
      <div class="title-left">
        <div class="title-line"></div>
        <div>
          <h1><?= $thread ? htmlspecialchars($thread['title']) : 'ОБСУЖДЕНИЕ И ФОРУМ' ?></h1>
          <p><?= $thread ? 'Тема, ответы и мнения участников KinoGram' : 'Создавайте темы, обсуждайте фильмы и делитесь находками' ?></p>
        </div>
      </div>
      <?php if ($thread): ?>
        <a class="new-topic" href="forum.php">К СПИСКУ ТЕМ</a>
      <?php else: ?>
        <a class="new-topic" href="#newThread">НОВАЯ ТЕМА</a>
      <?php endif; ?>
    </section>

    <?php if ($message): ?>
      <div class="notice <?= $messageType === 'success' ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($threadId > 0 && !$thread): ?>
      <section class="empty-panel">
        <h2>Тема не найдена</h2>
        <p>Возможно, она была удалена автором.</p>
        <a class="new-topic" href="forum.php">Вернуться к форуму</a>
      </section>
    <?php elseif ($thread): ?>
      <section class="thread-layout">
        <div class="thread-main">
          <article class="post-card first-post">
            <div class="post-author">
              <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($thread['login'], 0, 1))) ?></div>
              <div>
                <div class="author-name"><?= htmlspecialchars($thread['login']) ?></div>
                <div class="post-date"><?= htmlspecialchars($thread['created_at']) ?></div>
              </div>
            </div>
            <div class="post-content"><?= nl2br(htmlspecialchars($thread['content'])) ?></div>
            <?php if (forumOwnsThread($pdo, (int)$thread['thread_id'])): ?>
              <form method="post" action="forum.php?thread_id=<?= (int)$thread['thread_id'] ?>" class="danger-form">
                <input type="hidden" name="action" value="delete_thread" />
                <input type="hidden" name="thread_id" value="<?= (int)$thread['thread_id'] ?>" />
                <button type="submit">УДАЛИТЬ ТЕМУ</button>
              </form>
            <?php endif; ?>
          </article>

          <section id="comments" class="comments-section">
            <h2>Ответы: <?= (int)$thread['comment_count'] ?></h2>
            <?php if (empty($comments)): ?>
              <div class="empty-inline">Ответов пока нет. Можно начать обсуждение первым.</div>
            <?php else: ?>
              <?php foreach ($comments as $comment): ?>
                <article class="post-card">
                  <div class="post-author">
                    <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($comment['login'], 0, 1))) ?></div>
                    <div>
                      <div class="author-name"><?= htmlspecialchars($comment['login']) ?></div>
                      <div class="post-date"><?= htmlspecialchars($comment['created_at']) ?></div>
                    </div>
                  </div>
                  <div class="post-content"><?= nl2br(htmlspecialchars($comment['content'])) ?></div>
                  <?php if (forumOwnsComment($pdo, (int)$comment['comment_id'])): ?>
                    <form method="post" action="forum.php?thread_id=<?= (int)$thread['thread_id'] ?>" class="danger-form">
                      <input type="hidden" name="action" value="delete_comment" />
                      <input type="hidden" name="thread_id" value="<?= (int)$thread['thread_id'] ?>" />
                      <input type="hidden" name="comment_id" value="<?= (int)$comment['comment_id'] ?>" />
                      <button type="submit">УДАЛИТЬ ОТВЕТ</button>
                    </form>
                  <?php endif; ?>
                </article>
              <?php endforeach; ?>
            <?php endif; ?>
          </section>

          <section class="forum-form-panel">
            <h2>Ответить в теме</h2>
            <?php if (isLoggedIn()): ?>
              <form method="post" action="forum.php?thread_id=<?= (int)$thread['thread_id'] ?>">
                <input type="hidden" name="action" value="reply" />
                <input type="hidden" name="thread_id" value="<?= (int)$thread['thread_id'] ?>" />
                <label class="field-label" for="content">Ваш ответ</label>
                <textarea class="field-input field-textarea" id="content" name="content" required placeholder="Напишите ответ..."></textarea>
                <button class="submit-btn" type="submit">ОТПРАВИТЬ ОТВЕТ</button>
              </form>
            <?php else: ?>
              <div class="login-note">Чтобы отвечать на темы, <a href="auth.php">войдите в аккаунт</a>.</div>
            <?php endif; ?>
          </section>
        </div>

        <aside class="thread-sidebar">
          <div class="info-card">
            <div class="info-number"><?= (int)$thread['comment_count'] ?></div>
            <div class="info-label">ответов</div>
          </div>
          <div class="info-card">
            <div class="info-number"><?= htmlspecialchars($thread['login']) ?></div>
            <div class="info-label">автор темы</div>
          </div>
        </aside>
      </section>
    <?php else: ?>
      <section class="forum-tools">
        <form method="get" action="forum.php" class="search-form">
          <input class="field-input" type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Поиск по форуму" />
          <button class="submit-btn compact" type="submit">НАЙТИ</button>
        </form>
      </section>

      <section class="forum-layout">
        <div class="threads-list">
          <?php if (empty($threads)): ?>
            <div class="empty-panel">
              <h2>Тем пока нет</h2>
              <p><?= $search !== '' ? 'По вашему запросу ничего не найдено.' : 'Создайте первую тему и начните обсуждение.' ?></p>
            </div>
          <?php else: ?>
            <?php foreach ($threads as $item): ?>
              <article class="thread-row">
                <a class="thread-link" href="forum.php?thread_id=<?= (int)$item['thread_id'] ?>">
                  <h2><?= htmlspecialchars($item['title']) ?></h2>
                  <p><?= htmlspecialchars(mb_strimwidth($item['content'], 0, 180, '...')) ?></p>
                </a>
                <div class="thread-meta">
                  <span>Автор: <?= htmlspecialchars($item['login']) ?></span>
                  <span><?= htmlspecialchars($item['created_at']) ?></span>
                </div>
                <div class="thread-stats">
                  <div>
                    <strong><?= (int)$item['comment_count'] ?></strong>
                    <span>ответов</span>
                  </div>
                  <div>
                    <strong><?= htmlspecialchars($item['last_author'] ?: $item['login']) ?></strong>
                    <span>последний ответ</span>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <aside class="forum-sidebar">
          <section class="side-card">
            <h2>Популярные темы</h2>
            <?php if (empty($popularThreads)): ?>
              <div class="side-empty">Пока нет тем.</div>
            <?php else: ?>
              <?php foreach ($popularThreads as $popular): ?>
                <a class="popular-link" href="forum.php?thread_id=<?= (int)$popular['thread_id'] ?>">
                  <span><?= htmlspecialchars($popular['title']) ?></span>
                  <strong><?= (int)$popular['comment_count'] ?></strong>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </section>
        </aside>
      </section>

      <section id="newThread" class="forum-form-panel create-thread-panel">
        <h2>Создать новую тему</h2>
        <?php if (isLoggedIn()): ?>
          <form method="post" action="forum.php#newThread">
            <input type="hidden" name="action" value="new_thread" />
            <label class="field-label" for="title">Название темы</label>
            <input class="field-input" id="title" name="title" type="text" maxlength="255" required placeholder="Например, какой фильм посмотреть вечером?" />
            <label class="field-label" for="new_content">Первое сообщение</label>
            <textarea class="field-input field-textarea" id="new_content" name="content" required placeholder="Опишите тему обсуждения..."></textarea>
            <button class="submit-btn" type="submit">СОЗДАТЬ ТЕМУ</button>
          </form>
        <?php else: ?>
          <div class="login-note">Чтобы создавать темы, <a href="auth.php">войдите или зарегистрируйтесь</a>.</div>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
