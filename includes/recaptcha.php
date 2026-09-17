<?php
$RECAPTCHA_SITE_KEY = '';
$RECAPTCHA_SECRET_KEY = '';

$recaptchaConfigPath = __DIR__ . '/recaptcha.config.php';
if (is_file($recaptchaConfigPath)) {
    require $recaptchaConfigPath;
}

function verifyRecaptcha(string $token, string $secretKey): bool
{
    if ($token === '' || $secretKey === '') {
        return false;
    }

    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = http_build_query([
        'secret' => $secretKey,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $data,
            'timeout' => 10,
        ],
    ]);

    $response = file_get_contents($url, false, $context);
    if ($response === false) {
        return false;
    }

    $result = json_decode($response, true);

    return !empty($result['success']);
}
