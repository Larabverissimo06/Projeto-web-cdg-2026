<?php
// No topo das páginas protegidas: sem login concluído, vai para entrar.php.

require __DIR__ . '/sessao.php';

if (empty($_SESSION['admin'])) {
    header('Location: ' . ADMIN_URL . 'entrar.php');
    exit;
}
