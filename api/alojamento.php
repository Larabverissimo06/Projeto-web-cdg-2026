<?php
require __DIR__ . '/ligacao.php';

$id = idValido($_GET['id'] ?? null);

if (!$id) {
    erro(400, 'ID_INVALIDO', 'O identificador do alojamento é inválido.');
}

// Um alojamento arquivado responde como não encontrado
$consulta = $bd->prepare('SELECT * FROM alojamentos WHERE id = :id AND arquivado_em IS NULL');
$consulta->execute(['id' => $id]);
$alojamento = $consulta->fetch();

if (!$alojamento) {
    erro(404, 'NAO_ENCONTRADO', 'Alojamento não encontrado.');
}

responder(prepararAlojamento($alojamento));