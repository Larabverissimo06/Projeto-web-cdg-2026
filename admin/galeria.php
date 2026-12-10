<?php
// Fotografias de um alojamento (galeria.php?id=3): carregar, tornar capa, apagar.

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/fotos.php';

$paginaAtual = 'alojamentos';

$erroBd     = '';
$alojamento = null;
$fotos      = [];

try {
    require __DIR__ . '/inc/ligacao.php';
} catch (RuntimeException $e) {
    $erroBd = $e->getMessage();
}

if (!isset($_GET['id'])) {
    header('Location: alojamentos.php');
    exit;
}
$id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($erroBd === '' && $id !== false) {
    $consulta = $bd->prepare('SELECT id, nome, imagem, arquivado_em FROM alojamentos WHERE id = :id');
    $consulta->execute(['id' => $id]);
    $alojamento = $consulta->fetch() ?: null;
}

$naoEncontrado = ($erroBd === '' && $alojamento === null);
if ($naoEncontrado) {
    http_response_code(404);
}

if ($alojamento !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao   = $_POST['acao'] ?? '';
    $fotoId = filter_var($_POST['foto'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    try {
        // Envio maior do que o post_max_size: o PHP deita fora todo o $_POST.
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $_SESSION['flash_erro'] = 'O envio é demasiado grande e o servidor recusou-o (máximo '
                                    . ini_get('post_max_size') . ' no total). Carregue menos fotografias de cada vez.';

        } elseif ($acao === 'carregar_uma') {
            $ficheiro = $_FILES['foto'] ?? ['error' => UPLOAD_ERR_NO_FILE];

            if ($ficheiro['error'] === UPLOAD_ERR_NO_FILE) {
                $_SESSION['flash_erro'] = 'Escolha uma fotografia.';
            } else {
                $resultado = carregarFoto($bd, $alojamento['id'], $ficheiro);
                if (is_int($resultado)) {
                    $_SESSION['flash'] = 'Fotografia carregada.';
                } else {
                    $_SESSION['flash_erro'] = $ficheiro['name'] . ': ' . $resultado;
                }
            }

        } elseif ($acao === 'carregar_varias') {
            $campo      = $_FILES['fotos'] ?? ['name' => []];
            $carregadas = 0;
            $falhas     = [];

            // $_FILES['fotos'] tem uma lista por campo: junta-se o que cada uma tem na posição $i.
            foreach (array_keys($campo['name']) as $i) {
                $ficheiro = [
                    'name'     => $campo['name'][$i],
                    'tmp_name' => $campo['tmp_name'][$i],
                    'error'    => $campo['error'][$i],
                    'size'     => $campo['size'][$i],
                ];
                if ($ficheiro['error'] === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                // Cada fotografia é independente: se uma falhar, as outras continuam.
                $resultado = carregarFoto($bd, $alojamento['id'], $ficheiro);
                if (is_int($resultado)) {
                    $carregadas++;
                } else {
                    $falhas[] = $ficheiro['name'] . ': ' . $resultado;
                }
            }

            if ($carregadas === 0 && count($falhas) === 0) {
                $_SESSION['flash_erro'] = 'Escolha pelo menos uma fotografia.';
            }
            if ($carregadas > 0) {
                $_SESSION['flash'] = $carregadas . ($carregadas === 1 ? ' fotografia carregada.' : ' fotografias carregadas.');
            }
            // O PHP ignora, sem avisar, os ficheiros acima de max_file_uploads.
            $limite = (int) ini_get('max_file_uploads');
            if (count($campo['name']) >= $limite) {
                $falhas[] = "o servidor só recebe $limite ficheiros de cada vez; se escolheu mais, os restantes foram ignorados";
            }
            if (count($falhas) > 0) {
                $_SESSION['flash_erro'] = 'Não foram carregadas: ' . implode(' · ', $falhas);
            }

        } elseif ($acao === 'capa' && $fotoId !== false) {
            // "AND alojamento_id": a fotografia tem de ser DESTE alojamento.
            $consulta = $bd->prepare('UPDATE alojamentos SET imagem =
                                        (SELECT caminho FROM fotografias_alojamento WHERE id = :foto AND alojamento_id = :id)
                                      WHERE id = :id
                                        AND EXISTS (SELECT 1 FROM fotografias_alojamento WHERE id = :foto AND alojamento_id = :id)');
            $consulta->execute(['foto' => $fotoId, 'id' => $alojamento['id']]);

            if ($consulta->rowCount() === 1) {
                $_SESSION['flash'] = 'Capa alterada. É esta fotografia que aparece nos cartões do site.';
            } else {
                $_SESSION['flash_erro'] = 'Fotografia não encontrada.';
            }

        } elseif ($acao === 'apagar' && $fotoId !== false) {
            $consulta = $bd->prepare('SELECT caminho FROM fotografias_alojamento WHERE id = :foto AND alojamento_id = :id');
            $consulta->execute(['foto' => $fotoId, 'id' => $alojamento['id']]);
            $caminho = $consulta->fetchColumn();

            if ($caminho === false) {
                $_SESSION['flash_erro'] = 'Fotografia não encontrada. Pode já ter sido apagada.';
            } else {
                $bd->beginTransaction();
                $bd->prepare('DELETE FROM fotografias_alojamento WHERE id = :foto')->execute(['foto' => $fotoId]);

                // Se era a capa, passa a ser a primeira que sobrar.
                if ($caminho === $alojamento['imagem']) {
                    $bd->prepare("UPDATE alojamentos SET imagem = COALESCE(
                                     (SELECT caminho FROM fotografias_alojamento WHERE alojamento_id = :id ORDER BY ordem LIMIT 1), '')
                                  WHERE id = :id")
                       ->execute(['id' => $alojamento['id']]);
                }
                $bd->commit();

                // O ficheiro só depois de a base confirmar.
                apagarFicheiro($caminho);
                $_SESSION['flash'] = 'Fotografia apagada.';
            }
        }
    } catch (PDOException $e) {
        if ($bd->inTransaction()) {
            $bd->rollBack();
        }
        $_SESSION['flash_erro'] = 'Erro na base de dados. ' . $e->getMessage();
    }

    header('Location: galeria.php?id=' . $alojamento['id']);
    exit;
}

$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

if ($alojamento !== null) {
    try {
        $consulta = $bd->prepare('SELECT id, caminho FROM fotografias_alojamento WHERE alojamento_id = :id ORDER BY ordem, id');
        $consulta->execute(['id' => $alojamento['id']]);
        $fotos = $consulta->fetchAll();
    } catch (PDOException $e) {
        $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
    }
}

$titulo          = $alojamento !== null ? 'Fotografias de ' . $alojamento['nome'] : 'Fotografias';
$limiteFicheiros = (int) ini_get('max_file_uploads');
$classesFicheiro = 'block w-full text-sm text-texto-suave file:mr-4 file:border-0 file:bg-fundo-alt file:px-4 file:py-2 file:text-primaria hover:file:bg-azul-claro';
$classesBotao    = 'shrink-0 border border-primaria bg-primaria px-5 py-2.5 text-xs tracking-widest text-white transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura focus:outline-none focus-visible:ring-2 focus-visible:ring-foco';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<?php require __DIR__ . '/inc/cabeca.php'; ?>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">

  <?php require __DIR__ . '/inc/topo.php'; ?>

  <main id="conteudo" class="mx-auto max-w-[1200px] px-4 pb-20 pt-8 md:px-6">
    <div>

      <?php require __DIR__ . '/inc/menu.php'; ?>

      <h1 class="text-2xl font-bold text-primaria-escura">
        <?= $alojamento !== null ? 'Fotografias · ' . htmlspecialchars($alojamento['nome']) : 'Fotografias' ?>
      </h1>
      <p class="mt-1 text-sm">
        <a href="alojamentos.php" class="text-primaria hover:underline">← Voltar aos alojamentos</a>
        <?php if ($alojamento !== null): ?>
          <span class="text-texto-suave">·</span>
          <a href="alojamento.php?id=<?= $alojamento['id'] ?>" class="text-primaria hover:underline">Editar os dados do alojamento</a>
          <?php if ($alojamento['arquivado_em'] !== null): ?>
            <span class="text-texto-suave">· arquivado: não aparece no site</span>
          <?php endif; ?>
        <?php endif; ?>
      </p>

      <?php require __DIR__ . '/inc/mensagens.php'; ?>

      <?php if ($naoEncontrado): ?>
        <p class="mt-8 border border-borda bg-white px-4 py-3" role="alert">
          Alojamento não encontrado. Pode ter sido apagado, ou o endereço está incompleto.
        </p>

      <?php elseif ($alojamento !== null): ?>
        <div class="mt-6 grid gap-4 lg:grid-cols-2">

          <!-- Uma: $_FILES['foto'] -->
          <form action="galeria.php?id=<?= $alojamento['id'] ?>" method="post" enctype="multipart/form-data"
                class="border border-borda bg-white p-5">
            <input type="hidden" name="acao" value="carregar_uma">
            <label for="foto" class="font-['Georgia',serif] text-xl text-primaria-escura">Uma fotografia</label>
            <p class="mb-3 text-sm text-texto-suave">JPEG, PNG ou WebP, até 2 MB.</p>
            <div class="flex items-center gap-3">
              <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="<?= $classesFicheiro ?>">
              <button type="submit" class="<?= $classesBotao ?>">CARREGAR</button>
            </div>
            <div data-pre-visualizacao="foto" class="mt-3 flex flex-wrap gap-2"></div>
          </form>

          <!-- Várias: name="fotos[]" + multiple → $_FILES['fotos'] -->
          <form action="galeria.php?id=<?= $alojamento['id'] ?>" method="post" enctype="multipart/form-data"
                class="border border-borda bg-white p-5">
            <input type="hidden" name="acao" value="carregar_varias">
            <label for="fotos" class="font-['Georgia',serif] text-xl text-primaria-escura">Várias de uma vez</label>
            <p class="mb-3 text-sm text-texto-suave">
              Até 2 MB cada, até <?= $limiteFicheiros ?> ficheiros e <?= ini_get('post_max_size') ?> no total.
              Escolha várias com Ctrl ou Shift.
            </p>
            <div class="flex items-center gap-3">
              <input type="file" id="fotos" name="fotos[]" multiple accept="image/jpeg,image/png,image/webp" class="<?= $classesFicheiro ?>">
              <button type="submit" class="<?= $classesBotao ?>">CARREGAR</button>
            </div>
            <div data-pre-visualizacao="fotos" class="mt-3 flex flex-wrap gap-2"></div>
          </form>
        </div>

        <h2 class="mt-10 font-['Georgia',serif] text-2xl text-primaria-escura">
          <?= count($fotos) === 1 ? '1 fotografia' : count($fotos) . ' fotografias' ?>
        </h2>
        <?php if (count($fotos) === 0): ?>
          <p class="mt-2 text-texto-suave">Ainda não há fotografias deste alojamento. A primeira que carregar fica a ser a capa.</p>
        <?php else: ?>
          <ul class="mt-4 grid grid-cols-[repeat(auto-fill,minmax(14rem,1fr))] gap-4">
            <?php foreach ($fotos as $posicao => $foto): ?>
              <?php
                $src       = RAIZ_URL . ltrim($foto['caminho'], '/');
                $srcMini   = RAIZ_URL . ltrim(miniatura($foto['caminho']), '/');
                $eCapa     = ($foto['caminho'] === $alojamento['imagem']);
                $descricao = 'a fotografia ' . ($posicao + 1);
              ?>
              <li class="overflow-hidden border border-borda bg-white">
                <div class="relative">
                  <a href="<?= htmlspecialchars($src) ?>" target="_blank">
                    <img src="<?= htmlspecialchars($srcMini) ?>" alt="Fotografia <?= $posicao + 1 ?> de <?= htmlspecialchars($alojamento['nome']) ?>"
                         width="400" height="300" loading="lazy" class="aspect-[4/3] w-full object-cover">
                  </a>
                  <?php if ($eCapa): ?>
                    <span class="absolute left-2 top-2 bg-primaria px-2 py-0.5 text-xs tracking-widest text-white">CAPA</span>
                  <?php endif; ?>
                </div>

                <div class="flex items-center gap-3 p-3 text-sm">
                  <span class="text-xs text-texto-suave"><?= $posicao + 1 ?></span>
                  <div class="ml-auto flex items-center gap-3">
                    <?php if (!$eCapa): ?>
                      <form action="galeria.php?id=<?= $alojamento['id'] ?>" method="post">
                        <input type="hidden" name="acao" value="capa">
                        <input type="hidden" name="foto" value="<?= $foto['id'] ?>">
                        <button type="submit" class="text-primaria hover:underline">Tornar capa</button>
                      </form>
                    <?php endif; ?>
                    <form action="galeria.php?id=<?= $alojamento['id'] ?>" method="post" data-apagar="<?= $descricao ?>">
                      <input type="hidden" name="acao" value="apagar">
                      <input type="hidden" name="foto" value="<?= $foto['id'] ?>">
                      <button type="submit" class="text-erro-escuro hover:underline">
                        Apagar<span class="sr-only"> <?= $descricao ?></span>
                      </button>
                    </form>
                  </div>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      <?php endif; ?>

    </div>
  </main>

  <?php require __DIR__ . '/inc/confirmar.php'; ?>

</body>
</html>
