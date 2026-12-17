<?php
// Funções do site.

date_default_timezone_set('Europe/Lisbon');

// Máximo de pessoas por tipo
const MAXIMO_PESSOAS = ['Quarto' => 4, 'T1' => 4, 'T2' => 6, 'T3' => 8, 'T4' => 8];

const DESCONTO_HABITUAL = 10; // % para clientes que já reservaram

const INDICATIVOS = ['PT' => '+351', 'ES' => '+34', 'FR' => '+33', 'GB' => '+44', 'DE' => '+49', 'IT' => '+39', 'NL' => '+31',
                     'BE' => '+32', 'CH' => '+41', 'LU' => '+352', 'US' => '+1', 'BR' => '+55', 'AO' => '+244'];

// Texto seguro no HTML
function h($texto) {
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function euros($valor) {
    return number_format((float) $valor, 2, ',', ' ') . ' €';
}

function dataCurta($iso) {
    return date('d/m/Y', strtotime($iso));
}

// Número com a palavra no singular ou no plural: plural(3, 'noite', 'noites') → "3 noites"
function plural($n, $singular, $plural) {
    return $n . ' ' . ($n == 1 ? $singular : $plural);
}

// Devolve o erro, ou '' se as datas estiverem certas
function validarDatas($entrada, $saida) {
    $a = DateTime::createFromFormat('!Y-m-d', $entrada);
    $b = DateTime::createFromFormat('!Y-m-d', $saida);

    if (!$a || !$b || $a->format('Y-m-d') !== $entrada || $b->format('Y-m-d') !== $saida || $b <= $a) {
        return 'Selecione datas de entrada e saída válidas.';
    }
    if ($entrada < date('Y-m-d')) {
        return 'A data de entrada não pode ser anterior a hoje.';
    }
    if ($saida > date('Y-m-d', strtotime('+1 year'))) {
        return 'Só é possível reservar até um ano de antecedência.';
    }
    return '';
}

// Devolve o erro, ou '' se o telefone estiver certo (o telefone é opcional)
function validarTelefone($indicativo, $telefone) {
    $numeros = str_replace(' ', '', $telefone);

    if ($numeros === '') {
        return '';
    }
    if (!in_array($indicativo, INDICATIVOS, true)) {
        return 'Escolha o indicativo do país.';
    }
    if (preg_match('/^(\d)\1+$/', $numeros)) {
        return 'Indique um número de telefone verdadeiro.';
    }
    if ($indicativo === '+351' && !preg_match('/^(9[1236]\d{7}|2\d{8})$/', $numeros)) {
        return 'O número português tem 9 algarismos e começa por 91, 92, 93, 96 ou 2.';
    }
    if (!preg_match('/^\d{6,15}$/', $numeros)) {
        return 'O telefone tem de ter entre 6 e 15 algarismos.';
    }
    return '';
}

function calcularNoites($entrada, $saida) {
    return (new DateTime($entrada))->diff(new DateTime($saida))->days;
}

function epocaDoMes($mes) {
    if (in_array($mes, [7, 8, 9])) return 'alta';
    if (in_array($mes, [4, 5, 6, 10])) return 'media';
    return 'baixa';
}

// Soma o preço de cada noite conforme a época
function calcularTotalPorEpoca($alojamento, $entrada, $saida) {
    $precos = [
        'baixa' => $alojamento['preco_baixa'] ?? $alojamento['preco_noite'],
        'media' => $alojamento['preco_media'] ?? $alojamento['preco_noite'],
        'alta'  => $alojamento['preco_alta'] ?? $alojamento['preco_noite'],
    ];

    $data = new DateTime($entrada);
    $fim = new DateTime($saida);
    $total = 0;

    while ($data < $fim) {
        $total += $precos[epocaDoMes((int) $data->format('n'))];
        $data->modify('+1 day');
    }
    return round($total, 2);
}

// Lista guardada em JSON
function lerLista($json) {
    $lista = json_decode($json ?: '[]', true);
    return is_array($lista) ? $lista : [];
}

function procurarCodigo($bd, $codigo) {
    $consulta = $bd->prepare("SELECT * FROM codigos
        WHERE codigo = :codigo AND ativo = 1 AND (valido_ate IS NULL OR valido_ate = '' OR valido_ate >= :hoje)");
    $consulta->execute(['codigo' => mb_strtoupper(trim($codigo)), 'hoje' => date('Y-m-d')]);
    return $consulta->fetch();
}

// Referência da reserva (ex.: 7S-K4M9QX)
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