<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/recaptcha.php';
$message = '';
$activeTab = $_GET['tab'] ?? 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $email = trim($_POST['loginEmail'] ?? '');
        $password = $_POST['loginPassword'] ?? '';
        $recaptcha = $_POST['g-recaptcha-response'] ?? '';
        $activeTab = 'login';

        if ($email === '' || $password === '') {
            $message = 'Заполните все поля для входа.';
        } elseif (!verifyRecaptcha($recaptcha, $RECAPTCHA_SECRET_KEY)) {
            $message = 'Подтвердите, что вы не робот.';
        } else {
            $stmt = $pdo->prepare('SELECT user_id, login, email, password_hash, role_id FROM users WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            $legacyAdminLogin = $user
                && (int)$user['role_id'] === 3
                && $user['password_hash'] === 'admin_hash'
                && $password === 'admin';

            if ($user && (password_verify($password, $user['password_hash']) || $legacyAdminLogin)) {
                if ($legacyAdminLogin) {
                    $upgrade = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE user_id = :user_id');
                    $upgrade->execute([
                        'hash' => password_hash($password, PASSWORD_DEFAULT),
                        'user_id' => $user['user_id'],
                    ]);
                }
                $_SESSION['user'] = [
                    'user_id' => $user['user_id'],
                    'login' => $user['login'],
                    'email' => $user['email'],
                    'role_id' => $user['role_id'],
                ];
                header('Location: index.php');
                exit;
            }

            $message = 'Неверный email или пароль.';
        }
    }

    if ($action === 'register') {
        $name = trim($_POST['regName'] ?? '');
        $email = trim($_POST['regEmail'] ?? '');
        $password = $_POST['regPassword'] ?? '';
        $password2 = $_POST['regPassword2'] ?? '';
        $activeTab = 'register';

        if ($name === '' || $email === '' || $password === '' || $password2 === '') {
            $message = 'Заполните все поля для регистрации.';
        } elseif ($password !== $password2) {
            $message = 'Пароли не совпадают.';
        } elseif (strlen($password) < 8) {
            $message = 'Пароль должен быть не менее 8 символов.';
        } else {
            $check = $pdo->prepare('SELECT user_id FROM users WHERE email = :email OR login = :login LIMIT 1');
            $check->execute(['email' => $email, 'login' => $name]);
            if ($check->fetch()) {
                $message = 'Пользователь с таким email или логином уже существует.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('INSERT INTO users (login, email, password_hash, role_id) VALUES (:login, :email, :password_hash, 2)');
                $insert->execute(['login' => $name, 'email' => $email, 'password_hash' => $hash]);
                $message = 'Регистрация прошла успешно. Войдите в систему.';
                $activeTab = 'login';
            }
        }
    }
}
?><!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KinoGram — Вход</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One+SC&family=Inter:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/auth.css" />
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main>
    <div class="auth-card">
      <div class="tabs">
        <button class="tab-btn <?= $activeTab === 'login' ? 'active' : '' ?>" id="tabLogin" onclick="switchTab('login')">ВХОД</button>
        <button class="tab-btn <?= $activeTab === 'register' ? 'active' : '' ?>" id="tabRegister" onclick="switchTab('register')">РЕГИСТРАЦИЯ</button>
      </div>

      <?php if ($message): ?>
        <div class="auth-message" style="margin-bottom:18px;color:#e60000;font-weight:700;"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <div class="form-panel <?= $activeTab === 'login' ? 'active' : '' ?>" id="panelLogin">
        <div class="auth-form">
          <form method="post" action="auth.php?tab=login">
            <input type="hidden" name="action" value="login" />
            <div class="field">
              <label class="field-label" for="loginEmail">Электронная почта</label>
              <input class="field-input" id="loginEmail" name="loginEmail" type="email" placeholder="example@mail.com" required value="<?= htmlspecialchars($_POST['loginEmail'] ?? '') ?>" />
            </div>
            <div class="field">
              <label class="field-label" for="loginPassword">Пароль</label>
              <input class="field-input" id="loginPassword" name="loginPassword" type="password" placeholder="" required />
            </div>
            <div class="remember-row">
              <input class="remember-checkbox" type="checkbox" id="rememberMe" name="rememberMe" />
              <label class="remember-label" for="rememberMe">Запомнить на этом устройстве</label>
            </div>
            <div class="captcha-row">
              <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($RECAPTCHA_SITE_KEY) ?>"></div>
            </div>
            <button class="submit-btn" type="submit">ВОЙТИ</button>
            <a class="forgot-link" href="#">Забыли пароль?</a>
          </form>
        </div>
      </div>

      <div class="form-panel <?= $activeTab === 'register' ? 'active' : '' ?>" id="panelRegister">
        <div class="auth-form">
          <form method="post" action="auth.php?tab=register">
            <input type="hidden" name="action" value="register" />
            <div class="field">
              <label class="field-label" for="regName">Имя пользователя</label>
              <input class="field-input" id="regName" name="regName" type="text" placeholder="Ваш никнейм" required value="<?= htmlspecialchars($_POST['regName'] ?? '') ?>" />
            </div>
            <div class="field">
              <label class="field-label" for="regEmail">Электронная почта</label>
              <input class="field-input" id="regEmail" name="regEmail" type="email" placeholder="example@mail.com" required value="<?= htmlspecialchars($_POST['regEmail'] ?? '') ?>" />
            </div>
            <div class="field">
              <label class="field-label" for="regPassword">Пароль</label>
              <input class="field-input" id="regPassword" name="regPassword" type="password" placeholder="Не менее 8 символов" required />
            </div>
            <div class="field" style="margin-bottom:28px">
              <label class="field-label" for="regPassword2">Повторите пароль</label>
              <input class="field-input" id="regPassword2" name="regPassword2" type="password" placeholder="" required />
            </div>
            <button class="submit-btn" type="submit">ЗАРЕГИСТРИРОВАТЬСЯ</button>
            <a class="forgot-link" href="auth.php?tab=login">Уже есть аккаунт? Войти</a>
          </form>
        </div>
      </div>
    </div>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
  <script>
    function switchTab(tab) {
      window.location.href = 'auth.php?tab=' + tab;
    }
  </script>
</body>
</html>
