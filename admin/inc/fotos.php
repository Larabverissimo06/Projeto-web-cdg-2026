<?php
// Funções das fotografias: carregar, gravar (grande + miniatura) e apagar.
// Ficheiros em imagens/alojamentos/uploads/<id>.jpg e <id>-mini.jpg. Precisa da extensão GD.

const PASTA_UPLOADS   = __DIR__ . '/../../imagens/alojamentos/uploads';
const CAMINHO_UPLOADS = '/imagens/alojamentos/uploads/';
const FOTO_MAX_BYTES  = 2 * 1024 * 1024;
const FOTO_MAX_PIXEIS = 25_000_000;      // 25 megapíxeis: acima disto o GD pode esgotar a memória
const FOTO_MAX_LADO   = 1200;
const MINI_LARGURA    = 400;
const MINI_ALTURA     = 300;
const QUALIDADE_JPEG  = 82;

// Valida e grava UMA fotografia.
// Devolve o id da fotografia, ou a mensagem de erro.
function carregarFoto(PDO $bd, int $alojamentoId, array $ficheiro): int|string
{
    if (!function_exists('imagecreatetruecolor')) {
        return 'o servidor não tem a extensão GD ativa (no php.ini: extension=gd).';
    }
    if ($ficheiro['error'] === UPLOAD_ERR_INI_SIZE || $ficheiro['error'] === UPLOAD_ERR_FORM_SIZE) {
        return 'tem mais de 2 MB.';
    }
    if ($ficheiro['error'] === UPLOAD_ERR_PARTIAL) {
        return 'o envio ficou a meio.';
    }
    if ($ficheiro['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($ficheiro['tmp_name'])) {
        return 'não foi possível receber o ficheiro (erro ' . $ficheiro['error'] . ').';
    }
    if ($ficheiro['size'] > FOTO_MAX_BYTES) {
        return 'tem mais de 2 MB.';
    }
    $info = getimagesize($ficheiro['tmp_name']); // tipo REAL, lido do conteúdo
    if ($info === false || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return 'tem de ser uma imagem JPEG, PNG ou WebP.';
    }
    if ($info[0] * $info[1] > FOTO_MAX_PIXEIS) {
        return 'tem demasiados píxeis (' . $info[0] . ' × ' . $info[1] . ').';
    }

    // Linha na base + ficheiro numa transação: se o ficheiro falhar, o rollBack() apaga a linha.
    $novaFoto = null;
    $bd->beginTransaction();
    try {
        $consulta = $bd->prepare('SELECT COALESCE(MAX(ordem), 0) + 1 FROM fotografias_alojamento WHERE alojamento_id = :id');
        $consulta->execute(['id' => $alojamentoId]);
        $ordem = (int) $consulta->fetchColumn();

        // O caminho só se sabe depois de ter o id: entra um provisório (único) e corrige-se a seguir.
        $consulta = $bd->prepare('INSERT INTO fotografias_alojamento (alojamento_id, caminho, divisao, ordem)
                                  VALUES (:id, :caminho, :divisao, :ordem)');
        $consulta->execute([
            'id'      => $alojamentoId,
            'caminho' => 'a-carregar-' . bin2hex(random_bytes(8)),
            'divisao' => 'Fotografia ' . $ordem,
            'ordem'   => $ordem,
        ]);
        $novaFoto = (int) $bd->lastInsertId();
        $caminho  = CAMINHO_UPLOADS . $novaFoto . '.jpg';

        $bd->prepare('UPDATE fotografias_alojamento SET caminho = :caminho WHERE id = :foto')
           ->execute(['caminho' => $caminho, 'foto' => $novaFoto]);

        // A primeira fotografia de um alojamento sem capa passa a ser a capa.
        $bd->prepare("UPDATE alojamentos SET imagem = :caminho WHERE id = :id AND imagem = ''")
           ->execute(['caminho' => $caminho, 'id' => $alojamentoId]);

        if (!gravarFoto($ficheiro['tmp_name'], $info['mime'], $novaFoto)) {
            throw new RuntimeException('ficheiro');
        }

        $bd->commit();
        return $novaFoto;
    } catch (RuntimeException $e) {
        $bd->rollBack();
        if ($novaFoto !== null) {
            apagarFicheiro(CAMINHO_UPLOADS . $novaFoto . '.jpg');
        }
        return 'não foi possível guardar.';
    }
}

// Grava <id>.jpg (cabe em 1200 × 1200) e <id>-mini.jpg (400 × 300, cortada ao centro).
function gravarFoto(string $temporario, string $tipo, int $id): bool
{
    if (!is_dir(PASTA_UPLOADS) && !mkdir(PASTA_UPLOADS, 0755, true)) {
        return false;
    }

    $imagem = match ($tipo) {
        'image/jpeg' => imagecreatefromjpeg($temporario),
        'image/png'  => imagecreatefrompng($temporario),
        'image/webp' => imagecreatefromwebp($temporario),
    };
    if ($imagem === false) {
        return false;
    }

    // Endireitar fotografias de telemóvel (EXIF).
    if ($tipo === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($temporario);
        $imagem = match ($exif['Orientation'] ?? 1) {
            3       => imagerotate($imagem, 180, 0),
            6       => imagerotate($imagem, -90, 0),
            8       => imagerotate($imagem, 90, 0),
            default => $imagem,
        };
    }

    $largura = imagesx($imagem);
    $altura  = imagesy($imagem);
    $branco  = 0xFFFFFF;

    // Grande: o menor fator (cabe) e nunca aumenta.
    $fator       = min(FOTO_MAX_LADO / $largura, FOTO_MAX_LADO / $altura, 1);
    $larguraNova = (int) round($largura * $fator);
    $alturaNova  = (int) round($altura * $fator);
    $grande = imagecreatetruecolor($larguraNova, $alturaNova);
    imagefill($grande, 0, 0, $branco);
    imagecopyresampled($grande, $imagem, 0, 0, 0, 0, $larguraNova, $alturaNova, $largura, $altura);

    // Miniatura: o maior fator (cobre) e corta ao centro.
    $fator        = max(MINI_LARGURA / $largura, MINI_ALTURA / $altura);
    $larguraUsada = (int) round(MINI_LARGURA / $fator);
    $alturaUsada  = (int) round(MINI_ALTURA / $fator);
    $x            = (int) (($largura - $larguraUsada) / 2);
    $y            = (int) (($altura - $alturaUsada) / 2);
    $mini = imagecreatetruecolor(MINI_LARGURA, MINI_ALTURA);
    imagefill($mini, 0, 0, $branco);
    imagecopyresampled($mini, $imagem, 0, 0, $x, $y, MINI_LARGURA, MINI_ALTURA, $larguraUsada, $alturaUsada);

    return imagejpeg($grande, PASTA_UPLOADS . "/$id.jpg", QUALIDADE_JPEG)
        && imagejpeg($mini, PASTA_UPLOADS . "/$id-mini.jpg", QUALIDADE_JPEG);
}

// Apaga os ficheiros de uma fotografia, só se for da pasta uploads/:
// as originais do site também são usadas nas páginas estáticas.
function apagarFicheiro(string $caminho): void
{
    if (!str_starts_with($caminho, CAMINHO_UPLOADS)) {
        return;
    }
    $id = basename($caminho, '.jpg');
    foreach (["$id.jpg", "$id-mini.jpg"] as $nome) {
        if (file_exists(PASTA_UPLOADS . '/' . $nome)) {
            unlink(PASTA_UPLOADS . '/' . $nome);
        }
    }
}

// Miniatura para as listas do admin (as fotografias originais do site não têm).
function miniatura(string $caminho): string
{
    if (str_starts_with($caminho, CAMINHO_UPLOADS)) {
        return substr($caminho, 0, -4) . '-mini.jpg';
    }
    return $caminho;
}
