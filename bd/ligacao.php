<?php
// Ligação à base de dados ($bd).

$ficheiroBD = __DIR__ . '/reservas.db';

// Sem isto, o PDO criava uma base vazia
if (!file_exists($ficheiroBD)) {
    throw new RuntimeException('A base de dados ainda não foi criada. Corra bd/criar-bd.php.');
}

$bd = new PDO('sqlite:' . $ficheiroBD);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // erros SQL viram exceções
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // cada linha como ['coluna' => valor]
$bd->exec('PRAGMA foreign_keys = ON');  // o SQLite só verifica as FOREIGN KEY se lho pedirmos