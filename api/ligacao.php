<?php
// Ligação à base de dados e funções partilhadas pela API do site (respostas em JSON).
// Cada ficheiro da API faz:  require __DIR__ . '/ligacao.php';  e passa a ter $bd.

date_default_timezone_set('Europe/Lisbon');
header('Content-Type: application/json; charset=utf-8');

// Desconto para clientes habituais (%)
const DESCONTO_HABITUAL = 10;

const MENSAGENS = [
    'DATAS_INVALIDAS' => 'Seleciona datas de entrada e saída válidas.',
    'DATA_PASSADA' => 'A data de entrada não pode ser anterior a hoje.'
];

$ficheiroBD = __DIR__ . '/../bd/reservas.db';

// Sem esta verificação, o PDO criava um ficheiro vazio no lugar da base
if (!file_exists($ficheiroBD)) {
    http_response_code(500);
    echo json_encode(['erro' => 'A base de dados ainda não foi criada. Corra bd/criar-bd.php.', 'codigo' => 'SEM_BD'], JSON_UNESCAPED_UNICODE);
    exit;
}

$bd = new PDO('sqlite:' . $ficheiroBD);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$bd->exec('PRAGMA foreign_keys = ON');  // o SQLite só verifica as FOREIGN KEY se lho pedirmos

// Qualquer erro não tratado responde em JSON, sem mostrar detalhes ao visitante
set_exception_handler(function ($e) {
    error_log($e->getMessage());
    erro(500, 'ERRO', 'Erro interno do servidor.');
});

function responder($dados, $estado = 200) {
    http_response_code($estado);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function erro($estado, $codigo, $mensagem) {
    responder(['erro' => $mensagem, 'codigo' => $codigo], $estado);
}

function corpoJson() {
    $dados = json_decode(file_get_contents('php://input'), true);
    return is_array($dados) ? $dados : [];
}

function idValido($valor) {
    $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function texto($valor) {
    return is_string($valor) ? trim($valor) : '';
}

function validarDatas($entrada, $saida) {
    if (!is_string($entrada) || !is_string($saida)) {
        return 'DATAS_INVALIDAS';
    }

    $a = DateTime::createFromFormat('!Y-m-d', $entrada);
    $b = DateTime::createFromFormat('!Y-m-d', $saida);

    if (!$a || !$b || $a->format('Y-m-d') !== $entrada || $b->format('Y-m-d') !== $saida || $b <= $a) {
        return 'DATAS_INVALIDAS';
    }

    if ($entrada < date('Y-m-d')) {
        return 'DATA_PASSADA';
    }

    return null;
}

function calcularNoites($entrada, $saida) {
    return (new DateTime($entrada))->diff(new DateTime($saida))->days;
}

function epocaDoMes($mes) {
    if (in_array($mes, [7, 8, 9])) return 'alta';
    if (in_array($mes, [4, 5, 6, 10])) return 'media';
    return 'baixa';
}

function calcularTotalPorEpoca($alojamento, $entrada, $saida) {
    $precos = [
        'baixa' => $alojamento['preco_baixa'] ?? $alojamento['preco_noite'],
        'media' => $alojamento['preco_media'] ?? $alojamento['preco_noite'],
        'alta' => $alojamento['preco_alta'] ?? $alojamento['preco_noite']
    ];

    $data = new DateTime($entrada);
    $fim = new DateTime($saida);
    $centimos = 0;

    while ($data < $fim) {
        $centimos += round($precos[epocaDoMes((int) $data->format('n'))] * 100);
        $data->modify('+1 day');
    }

    return $centimos / 100;
}

function lerLista($json) {
    $lista = json_decode($json ?: '[]', true);
    return is_array($lista) ? $lista : [];
}

function prepararAlojamento($alojamento) {
    $alojamento['comodidades'] = lerLista($alojamento['comodidades']);
    $alojamento['detalhes'] = lerLista($alojamento['detalhes']);
    return $alojamento;
}

// Procurar código promocional
function procurarCodigo($bd, $codigo) {
    $consulta = $bd->prepare("SELECT * FROM codigos
        WHERE codigo = :codigo AND ativo = 1 AND (valido_ate IS NULL OR valido_ate = '' OR valido_ate >= :hoje)");
    $consulta->execute(['codigo' => mb_strtoupper(trim($codigo)), 'hoje' => date('Y-m-d')]);
    return $consulta->fetch();
}

// Referência da reserva (ex: 7S-K4M9QX)
function gerarReferencia($bd) {
    $letras = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // sem I, O, 0 e 1, que se confundem
    $existe = $bd->prepare('SELECT 1 FROM reservas WHERE referencia = :referencia');

    do {
        $referencia = '7S-';

        for ($i = 0; $i < 6; $i++) {
            $referencia .= $letras[random_int(0, strlen($letras) - 1)];
        }

        $existe->execute(['referencia' => $referencia]);
    } while ($existe->fetch());

    return $referencia;
}