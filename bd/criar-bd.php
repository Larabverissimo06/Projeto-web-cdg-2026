<?php
// Cria a base de dados a partir de esquema.sql e dados.sql: php bd/criar-bd.php
// ATENÇÃO: apaga as reservas, avaliações e códigos que existirem.

$ficheiroBD = __DIR__ . '/reservas.db';

try {
    // Se o ficheiro não existir, o SQLite cria-o
    $bd = new PDO('sqlite:' . $ficheiroBD);
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bd->exec('PRAGMA foreign_keys = ON');

    $bd->exec(file_get_contents(__DIR__ . '/esquema.sql'));
    $bd->exec(file_get_contents(__DIR__ . '/dados.sql'));

    // Contar o que ficou
    $alojamentos = $bd->query('SELECT COUNT(*) FROM alojamentos')->fetchColumn();
    $fotografias = $bd->query('SELECT COUNT(*) FROM fotografias_alojamento')->fetchColumn();

    $mensagem = "Base de dados criada: $alojamentos alojamentos e $fotografias fotografias.";
} catch (PDOException $erro) {
    http_response_code(500);
    $mensagem = 'Erro ao criar a base de dados: ' . $erro->getMessage();
}

// Resultado
if (PHP_SAPI === 'cli') {
    echo $mensagem . PHP_EOL;
} else {
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Criar base de dados</title>';
    echo '<p>' . htmlspecialchars($mensagem) . '</p>';
}
