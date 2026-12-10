<?php
// Termina a sessão (só por POST).

require __DIR__ . '/inc/sessao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . ADMIN_URL);
    exit;
}

$_SESSION = [];
$p = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $p['path']);
session_destroy();

header('Location: entrar.php?saiu=1');
exit;
