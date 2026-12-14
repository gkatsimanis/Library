<?php
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/response.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') send_json(405, ['ok' => false]);
require_user();
require_csrf();
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
session_destroy();
send_json(200, ['ok' => true]);
