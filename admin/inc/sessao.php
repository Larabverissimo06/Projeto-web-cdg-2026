<?php
// Inicia a sessão do admin e define ADMIN_URL e RAIZ_URL.
// O servidor tem de ser arrancado na pasta do projeto (php -S localhost:8000).

date_default_timezone_set('Europe/Lisbon');

$pastaAdmin    = realpath(__DIR__ . '/..');
$pastaServidor = realpath($_SERVER['DOCUMENT_ROOT']);
$caminhoAdmin  = str_replace('\\', '/', substr($pastaAdmin, strlen($pastaServidor)));

define('ADMIN_URL', rtrim($caminhoAdmin, '/') . '/');
define('RAIZ_URL', rtrim(str_replace('\\', '/', dirname(ADMIN_URL)), '/') . '/');

session_name('admin_7saias');
session_set_cookie_params([
    'path'     => ADMIN_URL,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
