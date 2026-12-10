<?php
require __DIR__ . '/ligacao.php';
require __DIR__ . '/email.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    erro(405, 'METODO', 'Método não permitido.');
}

$b = corpoJson();

$nome = texto($b['nome'] ?? '');
$email = texto($b['email'] ?? '');
$telefone = texto($b['telefone'] ?? '');
$notas = mb_substr(texto($b['notas'] ?? ''), 0, 500);
$idioma = ($b['idioma'] ?? '') === 'en' ? 'en' : 'pt';
$entrada = $b['check_in'] ?? null;
$saida = $b['check_out'] ?? null;
$idAlojamento = idValido($b['alojamento_id'] ?? null);
$hospedes = idValido($b['hospedes'] ?? null);

if ($nome === '' || $email === '' || !$entrada || !$saida || empty($b['alojamento_id']) || !isset($b['hospedes']) || $b['hospedes'] === '') {
    erro(400, 'CAMPOS', 'Preenche todos os campos obrigatórios.');
}

if (mb_strlen($nome) > 120 || mb_strlen($telefone) > 40 || mb_strlen($email) > 160) {
    erro(400, 'CAMPOS', 'Preenche todos os campos obrigatórios.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    erro(400, 'EMAIL', 'O e-mail indicado não é válido.');
}

$erroDatas = validarDatas($entrada, $saida);

if ($erroDatas) {
    erro(400, $erroDatas, MENSAGENS[$erroDatas]);
}

if (!$idAlojamento || !$hospedes) {
    erro(400, 'HOSPEDES_INVALIDOS', 'O alojamento ou o número de hóspedes é inválido.');
}

// Não se reserva um alojamento arquivado
$consulta = $bd->prepare('SELECT * FROM alojamentos WHERE id = :id AND arquivado_em IS NULL');
$consulta->execute(['id' => $idAlojamento]);
$alojamento = $consulta->fetch();

if (!$alojamento) {
    erro(404, 'NAO_ENCONTRADO', 'Alojamento não encontrado.');
}

if ($hospedes > $alojamento['capacidade']) {
    erro(400, 'CAPACIDADE', 'O alojamento não tem capacidade para tantos hóspedes.');
}

$noites = calcularNoites($entrada, $saida);
$precoTotal = calcularTotalPorEpoca($alojamento, $entrada, $saida);

// Código promocional (opcional)
$codigoUsado = null;
$percentagem = 0;
$textoCodigo = texto($b['codigo'] ?? '');

if ($textoCodigo !== '') {
    $codigo = procurarCodigo($bd, $textoCodigo);

    if (!$codigo) {
        erro(400, 'CODIGO_INVALIDO', 'Este código não é válido ou já expirou.');
    }

    $codigoUsado = $codigo['codigo'];
    $percentagem = (int) $codigo['percentagem'];
}

// Cliente habitual
$anteriores = $bd->prepare("SELECT COUNT(*) FROM reservas WHERE LOWER(email) = LOWER(:email) AND estado = 'confirmada'");
$anteriores->execute(['email' => $email]);

// Fica o maior desconto
if ($anteriores->fetchColumn() > 0 && DESCONTO_HABITUAL > $percentagem) {
    $codigoUsado = 'CLIENTE HABITUAL';
    $percentagem = DESCONTO_HABITUAL;
}

$desconto = round($precoTotal * $percentagem / 100, 2);
$precoTotal = round($precoTotal - $desconto, 2);
$referencia = gerarReferencia($bd);
// Só insere se, no mesmo instante, ninguém tiver reservado essas datas (WHERE NOT EXISTS)
$inserir = $bd->prepare("INSERT INTO reservas
    (nome, email, telefone, alojamento_id, check_in, check_out, hospedes, preco_total, estado, notas, idioma, criado_em, codigo, desconto, referencia)
    SELECT :nome, :email, :telefone, :alojamento, :entrada, :saida, :hospedes, :preco_total, 'confirmada', :notas, :idioma, :criado_em, :codigo, :desconto, :referencia
    WHERE NOT EXISTS (
        SELECT 1 FROM reservas
        WHERE alojamento_id = :alojamento AND estado = 'confirmada' AND check_in < :saida AND check_out > :entrada
    )");

$inserir->execute([
    'nome'        => $nome,
    'email'       => $email,
    'telefone'    => $telefone,
    'alojamento'  => $idAlojamento,
    'entrada'     => $entrada,
    'saida'       => $saida,
    'hospedes'    => $hospedes,
    'preco_total' => $precoTotal,
    'notas'       => $notas,
    'idioma'      => $idioma,
    'criado_em'   => date('c'),
    'codigo'      => $codigoUsado,
    'desconto'    => $desconto,
    'referencia'  => $referencia,
]);

if ($inserir->rowCount() === 0) {
    erro(409, 'INDISPONIVEL', 'O alojamento já está reservado para essas datas.');
}

// E-mail de confirmação
$emailEnviado = enviarEmailReserva([
    'referencia' => $referencia,
    'nome' => $nome,
    'email' => $email,
    'idioma' => $idioma,
    'alojamento' => $alojamento['nome'],
    'check_in' => $entrada,
    'check_out' => $saida,
    'noites' => $noites,
    'hospedes' => $hospedes,
    'desconto' => $desconto,
    'preco_total' => $precoTotal
]);

responder([
    'mensagem' => 'Reserva registada com sucesso!',
    'referencia' => $referencia,
    'alojamento' => $alojamento['nome'],
    'noites' => $noites,
    'preco_total' => $precoTotal,
    'email_real' => $emailEnviado,
    'codigo' => $codigoUsado,
    'percentagem' => $percentagem,
    'desconto' => $desconto,
], 201);