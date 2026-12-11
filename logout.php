<?php
require_once __DIR__ . '/includes/helpers.php';

// 4-shart: Sessiya va foydalanuvchi kukilarini xavfsiz tugatish
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
setcookie('barber_last_user', '', time() - 3600, '/');
setcookie('barber_user_name', '', time() - 3600, '/');
session_destroy();

header('Location: auth.php');
exit;
