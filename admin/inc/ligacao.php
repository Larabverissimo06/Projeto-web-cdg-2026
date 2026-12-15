<?php
// Ligação à base de dados ($bd).

$caminhoBd = __DIR__ . '/../../bd/reservas.db';

// Sem isto, o PDO criava uma base vazia.
if (!file_exists($caminhoBd)) {
    throw new RuntimeException('A base de dados não existe. Corra bd/criar-bd.php.');
}

$bd = new PDO('sqlite:' . $caminhoBd, null, null, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$bd->exec('PRAGMA foreign_keys = ON');
