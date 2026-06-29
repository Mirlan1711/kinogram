<?php
require_once __DIR__ . '/includes/db.php';

function isAdmin(): bool
{
    return isLoggedIn() && (int)($_SESSION['user']['role_id'] ?? 0) === 3;
}

if (!isAdmin()) {
    header('Location: auth.php');
    exit;
}

$message = '';
$messageType = 'success';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function tableNames(PDO $pdo, string $type): array
{
    $stmt = $pdo->prepare(
        'SELECT TABLE_NAME
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = :type
         ORDER BY TABLE_NAME'
    );
    $stmt->execute(['type' => $type]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function columnsFor(PDO $pdo, string $table): array
{
    $stmt = $pdo->prepare(
        'SELECT COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table
         ORDER BY ORDINAL_POSITION'
    );
    $stmt->execute(['table' => $table]);
    return $stmt->fetchAll();
}

function primaryKeysFor(PDO $pdo, string $table): array
{
    $stmt = $pdo->prepare(
        'SELECT COLUMN_NAME
         FROM information_schema.KEY_COLUMN_USAGE
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND CONSTRAINT_NAME = "PRIMARY"
         ORDER BY ORDINAL_POSITION'
    );
    $stmt->execute(['table' => $table]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function safeIdent(string $identifier): string
{
    return '`' . str_replace('`', '``', $identifier) . '`';
}

function normalizeAdminValue($value, array $column)
{
    if ($value === '' && $column['IS_NULLABLE'] === 'YES') {
        return null;
    }
    return $value;
}

$tables = tableNames($pdo, 'BASE TABLE');
$views = tableNames($pdo, 'VIEW');
$activeTable = $_GET['table'] ?? ($tables[0] ?? '');
$activeView = $_GET['view'] ?? '';

if ($activeTable && !in_array($activeTable, $tables, true)) {
    $activeTable = $tables[0] ?? '';
}
if ($activeView && !in_array($activeView, $views, true)) {
    $activeView = '';
}

if ($requestMethod === 'POST') {
    $action = $_POST['action'] ?? '';
    $table = $_POST['table'] ?? '';

    if (!in_array($table, $tables, true)) {
        $message = 'Таблица не найдена.';
        $messageType = 'error';
    } else {
        $activeTable = $table;
        $columns = columnsFor($pdo, $table);
        $columnsByName = [];
        foreach ($columns as $column) {
            $columnsByName[$column['COLUMN_NAME']] = $column;
        }
        $primaryKeys = primaryKeysFor($pdo, $table);

        try {
            if ($action === 'create') {
                $insertColumns = [];
                $params = [];
                foreach ($columns as $column) {
                    $name = $column['COLUMN_NAME'];
                    if (stripos($column['EXTRA'], 'auto_increment') !== false) {
                        continue;
                    }
                    if (!array_key_exists($name, $_POST['row'] ?? [])) {
                        continue;
                    }
                    $insertColumns[] = $name;
                    $params[$name] = normalizeAdminValue($_POST['row'][$name], $column);
                }

                if ($insertColumns) {
                    $sql = 'INSERT INTO ' . safeIdent($table)
                        . ' (' . implode(', ', array_map('safeIdent', $insertColumns)) . ') VALUES ('
                        . implode(', ', array_map(fn($c) => ':' . $c, $insertColumns)) . ')';
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $message = 'Запись добавлена.';
                }
            }

            if ($action === 'update') {
                if (!$primaryKeys) {
                    throw new RuntimeException('У таблицы нет первичного ключа.');
                }
                $setColumns = [];
                $params = [];
                foreach ($columns as $column) {
                    $name = $column['COLUMN_NAME'];
                    if (in_array($name, $primaryKeys, true)) {
                        continue;
                    }
                    if (!array_key_exists($name, $_POST['row'] ?? [])) {
                        continue;
                    }
                    $setColumns[] = safeIdent($name) . ' = :set_' . $name;
                    $params['set_' . $name] = normalizeAdminValue($_POST['row'][$name], $column);
                }
                $where = [];
                foreach ($primaryKeys as $pk) {
                    $where[] = safeIdent($pk) . ' = :pk_' . $pk;
                    $params['pk_' . $pk] = $_POST['pk'][$pk] ?? null;
                }
                if ($setColumns) {
                    $sql = 'UPDATE ' . safeIdent($table) . ' SET ' . implode(', ', $setColumns) . ' WHERE ' . implode(' AND ', $where);
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $message = 'Запись обновлена.';
                }
            }

            if ($action === 'delete') {
                if (!$primaryKeys) {
                    throw new RuntimeException('У таблицы нет первичного ключа.');
                }
                $where = [];
                $params = [];
                foreach ($primaryKeys as $pk) {
                    $where[] = safeIdent($pk) . ' = :pk_' . $pk;
                    $params['pk_' . $pk] = $_POST['pk'][$pk] ?? null;
                }
                $stmt = $pdo->prepare('DELETE FROM ' . safeIdent($table) . ' WHERE ' . implode(' AND ', $where));
                $stmt->execute($params);
                $message = 'Запись удалена.';
            }
        } catch (Throwable $e) {
            $message = $e->getMessage();
            $messageType = 'error';
        }
    }
}

$activeColumns = $activeTable ? columnsFor($pdo, $activeTable) : [];
$activePrimaryKeys = $activeTable ? primaryKeysFor($pdo, $activeTable) : [];
$rows = [];
if ($activeTable) {
    $rows = $pdo->query('SELECT * FROM ' . safeIdent($activeTable) . ' LIMIT 200')->fetchAll();
}

$viewRows = [];
$viewColumns = [];
if ($activeView) {
    $viewColumns = columnsFor($pdo, $activeView);
    $viewRows = $pdo->query('SELECT * FROM ' . safeIdent($activeView) . ' LIMIT 200')->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/admin.css" />
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main class="admin-page">
    <section class="admin-title">
      <div class="title-line"></div>
      <div>
        <h1>АДМИН ПАНЕЛЬ</h1>
        <p>Управление таблицами базы данных и просмотр представлений</p>
      </div>
    </section>

    <?php if ($message): ?>
      <div class="notice <?= $messageType === 'error' ? 'error' : 'success' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="admin-layout">
      <aside class="admin-sidebar">
        <h2>Таблицы</h2>
        <?php foreach ($tables as $table): ?>
          <a class="<?= $table === $activeTable && !$activeView ? 'active' : '' ?>" href="admin.php?table=<?= urlencode($table) ?>"><?= htmlspecialchars($table) ?></a>
        <?php endforeach; ?>

        <h2>Представления</h2>
        <?php if (empty($views)): ?>
          <span class="empty-link">Нет представлений</span>
        <?php else: ?>
          <?php foreach ($views as $view): ?>
            <a class="<?= $view === $activeView ? 'active' : '' ?>" href="admin.php?view=<?= urlencode($view) ?>"><?= htmlspecialchars($view) ?></a>
          <?php endforeach; ?>
        <?php endif; ?>
      </aside>

      <section class="admin-content">
        <?php if ($activeView): ?>
          <h2>Просмотр: <?= htmlspecialchars($activeView) ?></h2>
          <div class="table-wrap">
            <table>
              <thead><tr><?php foreach ($viewColumns as $column): ?><th><?= htmlspecialchars($column['COLUMN_NAME']) ?></th><?php endforeach; ?></tr></thead>
              <tbody>
                <?php foreach ($viewRows as $row): ?>
                  <tr><?php foreach ($viewColumns as $column): ?><td><?= htmlspecialchars((string)($row[$column['COLUMN_NAME']] ?? '')) ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php elseif ($activeTable): ?>
          <h2>Таблица: <?= htmlspecialchars($activeTable) ?></h2>

          <details class="create-panel">
            <summary>Добавить запись</summary>
            <form method="post" class="admin-form">
              <input type="hidden" name="action" value="create" />
              <input type="hidden" name="table" value="<?= htmlspecialchars($activeTable) ?>" />
              <div class="form-grid">
                <?php foreach ($activeColumns as $column): ?>
                  <?php if (stripos($column['EXTRA'], 'auto_increment') !== false) continue; ?>
                  <label>
                    <span><?= htmlspecialchars($column['COLUMN_NAME']) ?></span>
                    <input name="row[<?= htmlspecialchars($column['COLUMN_NAME']) ?>]" placeholder="<?= htmlspecialchars($column['COLUMN_TYPE']) ?>" />
                  </label>
                <?php endforeach; ?>
              </div>
              <button type="submit">Добавить</button>
            </form>
          </details>

          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <?php foreach ($activeColumns as $column): ?><th><?= htmlspecialchars($column['COLUMN_NAME']) ?></th><?php endforeach; ?>
                  <th>Действия</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($rows as $rowIndex => $row): ?>
                  <?php $rowFormId = 'admin-row-' . $rowIndex; ?>
                  <tr>
                    <?php foreach ($activeColumns as $column): ?>
                      <?php $name = $column['COLUMN_NAME']; ?>
                      <td>
                        <?php if ($name === ($activeColumns[0]['COLUMN_NAME'] ?? '')): ?>
                          <form id="<?= $rowFormId ?>" method="post"></form>
                          <input form="<?= $rowFormId ?>" type="hidden" name="table" value="<?= htmlspecialchars($activeTable) ?>" />
                          <?php foreach ($activePrimaryKeys as $pk): ?>
                            <input form="<?= $rowFormId ?>" type="hidden" name="pk[<?= htmlspecialchars($pk) ?>]" value="<?= htmlspecialchars((string)$row[$pk]) ?>" />
                          <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if (in_array($name, $activePrimaryKeys, true)): ?>
                          <span class="pk-value"><?= htmlspecialchars((string)($row[$name] ?? '')) ?></span>
                        <?php else: ?>
                          <input form="<?= $rowFormId ?>" name="row[<?= htmlspecialchars($name) ?>]" value="<?= htmlspecialchars((string)($row[$name] ?? '')) ?>" />
                        <?php endif; ?>
                      </td>
                    <?php endforeach; ?>
                    <td class="actions">
                      <button form="<?= $rowFormId ?>" name="action" value="update" type="submit">Сохранить</button>
                      <button form="<?= $rowFormId ?>" name="action" value="delete" type="submit" class="danger">Удалить</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
