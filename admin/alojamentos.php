<?php
// Alojamentos: lista e arquivar, reativar, apagar (POST → PRG).

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/fotos.php';

$paginaAtual = 'alojamentos';
$titulo      = 'Alojamentos';

$erroBd      = '';
$alojamentos = [];

try {
    require __DIR__ . '/inc/ligacao.php';
} catch (RuntimeException $e) {
    $erroBd = $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $acao = $_POST['acao'] ?? '';
    $id   = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    try {
        $alojamento = false;
        if ($id !== false) {
            $consulta = $bd->prepare('SELECT a.nome,
                                             (SELECT COUNT(*) FROM reservas r WHERE r.alojamento_id = a.id)   AS total_reservas,
                                             (SELECT COUNT(*) FROM avaliacoes v WHERE v.alojamento_id = a.id) AS total_avaliacoes
                                      FROM alojamentos a WHERE a.id = :id');
            $consulta->execute(['id' => $id]);
            $alojamento = $consulta->fetch();
        }

        if ($alojamento === false) {
            $_SESSION['flash_erro'] = 'Alojamento não encontrado. Pode já ter sido apagado.';

        } elseif ($acao === 'arquivar') {
            // "AND arquivado_em IS NULL": se já estava arquivado, não substitui a data.
            $consulta = $bd->prepare("UPDATE alojamentos SET arquivado_em = datetime('now', 'localtime')
                                      WHERE id = :id AND arquivado_em IS NULL");
            $consulta->execute(['id' => $id]);
            if ($consulta->rowCount() === 1) {
                $_SESSION['flash'] = 'Alojamento "' . $alojamento['nome'] . '" arquivado. Deixa de aparecer no site.';
            } else {
                $_SESSION['flash_erro'] = 'O alojamento "' . $alojamento['nome'] . '" já estava arquivado.';
            }

        } elseif ($acao === 'reativar') {
            $consulta = $bd->prepare('UPDATE alojamentos SET arquivado_em = NULL
                                      WHERE id = :id AND arquivado_em IS NOT NULL');
            $consulta->execute(['id' => $id]);
            if ($consulta->rowCount() === 1) {
                $_SESSION['flash'] = 'Alojamento "' . $alojamento['nome'] . '" reativado. Volta a aparecer no site.';
            } else {
                $_SESSION['flash_erro'] = 'O alojamento "' . $alojamento['nome'] . '" já estava ativo.';
            }

        } elseif ($acao !== 'apagar') {
            $_SESSION['flash_erro'] = 'Ação desconhecida.';
        } elseif ($alojamento['total_reservas'] > 0 || $alojamento['total_avaliacoes'] > 0) {
            $_SESSION['flash_erro'] = 'Não é possível apagar "' . $alojamento['nome'] . '": tem reservas ou avaliações associadas. Pode arquivá-lo.';
        } else {
            $consulta = $bd->prepare('SELECT caminho FROM fotografias_alojamento WHERE alojamento_id = :id');
            $consulta->execute(['id' => $id]);
            $caminhos = $consulta->fetchAll(PDO::FETCH_COLUMN);

            // Primeiro as fotografias: a FOREIGN KEY não deixa apagar o alojamento antes.
            $bd->beginTransaction();
            $bd->prepare('DELETE FROM fotografias_alojamento WHERE alojamento_id = :id')->execute(['id' => $id]);
            $bd->prepare('DELETE FROM alojamentos WHERE id = :id')->execute(['id' => $id]);
            $bd->commit();

            foreach ($caminhos as $caminho) {
                apagarFicheiro($caminho);
            }
            $_SESSION['flash'] = 'Alojamento "' . $alojamento['nome'] . '" apagado'
                               . (count($caminhos) > 0 ? ', com ' . count($caminhos) . ' fotografia(s).' : '.');
        }
    } catch (PDOException $e) {
        if ($bd->inTransaction()) {
            $bd->rollBack();
        }
        $_SESSION['flash_erro'] = 'Erro na base de dados. ' . $e->getMessage();
    }

    header('Location: alojamentos.php');
    exit;
}

$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

if ($erroBd === '') {
    try {
        // Subconsultas (e não JOINs), porque vários LEFT JOIN multiplicavam as contagens.
        // Ativos primeiro, arquivados no fim.
        $alojamentos = $bd->query("SELECT a.id, a.nome, a.tipologia, a.capacidade, a.quartos, a.imagem, a.arquivado_em,
                                          COALESCE(a.preco_baixa, a.preco_noite) AS preco_baixa,
                                          COALESCE(a.preco_alta, a.preco_noite)  AS preco_alta,
                                          (SELECT COUNT(*) FROM fotografias_alojamento f WHERE f.alojamento_id = a.id) AS total_fotos,
                                          (SELECT COUNT(*) FROM reservas r WHERE r.alojamento_id = a.id)   AS total_reservas,
                                          (SELECT COUNT(*) FROM avaliacoes v WHERE v.alojamento_id = a.id) AS total_avaliacoes
                                   FROM alojamentos a
                                   ORDER BY a.arquivado_em IS NOT NULL, CASE a.tipologia WHEN 'Quarto' THEN 0 ELSE 1 END, a.tipologia, a.nome")->fetchAll();
    } catch (PDOException $e) {
        $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
    }
}

$totalArquivados = count(array_filter($alojamentos, fn($a) => $a['arquivado_em'] !== null));
$totalAtivos     = count($alojamentos) - $totalArquivados;

$jaMostrouSeparador = false;

function euros(float $valor): string
{
    return number_format($valor, 0, ',', ' ') . ' €';
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<?php require __DIR__ . '/inc/cabeca.php'; ?>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">

  <?php require __DIR__ . '/inc/topo.php'; ?>

  <main id="conteudo" class="mx-auto max-w-[1200px] px-4 pb-20 pt-8 md:px-6">
    <div>

      <?php require __DIR__ . '/inc/menu.php'; ?>

      <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-primaria-escura">Alojamentos</h1>
        <a href="alojamento.php" class="border border-primaria bg-primaria px-5 py-3 text-xs tracking-[0.2em] text-white transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">
          + NOVO ALOJAMENTO
        </a>
      </div>
      <?php if ($erroBd === ''): ?>
        <p class="mt-1 text-texto-suave">
          <?= $totalAtivos ?> <?= $totalAtivos == 1 ? 'ativo' : 'ativos' ?> ·
          <?= $totalArquivados ?> <?= $totalArquivados == 1 ? 'arquivado' : 'arquivados' ?>
          <span>— os arquivados não aparecem no site, mas não foram apagados.</span>
        </p>
      <?php endif; ?>

      <?php require __DIR__ . '/inc/mensagens.php'; ?>

      <?php if ($erroBd === '' && count($alojamentos) === 0): ?>
        <p class="mt-6 text-texto-suave">Ainda não há alojamentos.</p>

      <?php elseif ($erroBd === ''): ?>
        <div class="mt-6 overflow-x-auto border border-borda bg-white">
          <table class="w-full text-sm">
            <thead class="whitespace-nowrap bg-primaria text-left text-white">
              <tr>
                <th scope="col" class="px-3 py-2.5 font-semibold"><span class="sr-only">Capa</span></th>
                <th scope="col" class="px-3 py-2.5 font-semibold">Nome</th>
                <th scope="col" class="px-3 py-2.5 font-semibold">Tipologia</th>
                <th scope="col" class="px-3 py-2.5 text-right font-semibold">Hóspedes</th>
                <th scope="col" class="px-3 py-2.5 text-right font-semibold">Preço / noite</th>
                <th scope="col" class="px-3 py-2.5 text-right font-semibold">Fotos</th>
                <th scope="col" class="px-3 py-2.5 text-right font-semibold">Reservas</th>
                <th scope="col" class="px-3 py-2.5 font-semibold"><span class="sr-only">Ações</span></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-borda">
              <?php foreach ($alojamentos as $a): ?>
                <?php
                  $arquivado  = ($a['arquivado_em'] !== null);
                  $podeApagar = ($a['total_reservas'] == 0 && $a['total_avaliacoes'] == 0);
                ?>

                <?php if ($arquivado && !$jaMostrouSeparador): ?>
                  <?php $jaMostrouSeparador = true; ?>
                  <tr class="bg-fundo-alt">
                    <th scope="colgroup" colspan="8" class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider text-texto-suave">
                      Arquivados
                    </th>
                  </tr>
                <?php endif; ?>

                <tr class="<?= $arquivado ? 'text-texto-suave' : 'hover:bg-fundo-alt' ?>">
                  <td class="py-2 pl-3">
                    <a href="galeria.php?id=<?= $a['id'] ?>" class="block" title="Fotografias de <?= htmlspecialchars($a['nome']) ?>">
                      <?php if ($a['imagem'] !== ''): ?>
                        <img src="<?= RAIZ_URL . ltrim(miniatura($a['imagem']), '/') ?>" alt="" width="56" height="40" loading="lazy" class="h-10 w-14 max-w-none object-cover <?= $arquivado ? 'opacity-50' : '' ?>">
                      <?php else: ?>
                        <div class="h-10 w-14 bg-fundo-alt" title="Sem fotografias"></div>
                      <?php endif; ?>
                    </a>
                  </td>
                  <td class="px-3 py-3">
                    <span class="font-semibold <?= $arquivado ? '' : 'text-primaria-escura' ?>"><?= htmlspecialchars($a['nome']) ?></span>
                    <?php if ($arquivado): ?>
                      <span class="block text-xs">Arquivado a <?= date('d/m/Y', strtotime($a['arquivado_em'])) ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="px-3 py-3"><?= htmlspecialchars($a['tipologia']) ?></td>
                  <td class="px-3 py-3 text-right"><?= $a['capacidade'] ?></td>
                  <td class="whitespace-nowrap px-3 py-3 text-right"><?= euros($a['preco_baixa']) ?> – <?= euros($a['preco_alta']) ?></td>
                  <td class="px-3 py-3 text-right">
                    <a href="galeria.php?id=<?= $a['id'] ?>" class="text-primaria hover:underline">
                      <?= $a['total_fotos'] ?><span class="sr-only"> fotografias de <?= htmlspecialchars($a['nome']) ?></span>
                    </a>
                  </td>
                  <td class="px-3 py-3 text-right"><?= $a['total_reservas'] ?></td>
                  <td class="whitespace-nowrap px-3 py-3">
                    <div class="flex items-center justify-end gap-4">
                      <a href="alojamento.php?id=<?= $a['id'] ?>" class="text-primaria hover:underline">
                        Editar<span class="sr-only"> <?= htmlspecialchars($a['nome']) ?></span>
                      </a>
                      <a href="galeria.php?id=<?= $a['id'] ?>" class="text-primaria hover:underline">
                        Fotografias<span class="sr-only"> de <?= htmlspecialchars($a['nome']) ?></span>
                      </a>
                      <!-- Arquivar sem confirmação: desfaz-se com um clique -->
                      <form action="alojamentos.php" method="post" class="w-16">
                        <input type="hidden" name="acao" value="<?= $arquivado ? 'reativar' : 'arquivar' ?>">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button type="submit" class="text-primaria hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-foco">
                          <?= $arquivado ? 'Reativar' : 'Arquivar' ?><span class="sr-only"> <?= htmlspecialchars($a['nome']) ?></span>
                        </button>
                      </form>

                      <!-- Apagar: só sem reservas nem avaliações -->
                      <div class="w-14">
                        <?php if ($podeApagar): ?>
                          <form action="alojamentos.php" method="post" data-apagar="<?= htmlspecialchars($a['nome']) ?> e as suas fotografias">
                            <input type="hidden" name="acao" value="apagar">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
                            <button type="submit" class="text-erro-escuro hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-foco">
                              Apagar<span class="sr-only"> <?= htmlspecialchars($a['nome']) ?></span>
                            </button>
                          </form>
                        <?php else: ?>
                          <span class="text-borda" title="Tem reservas ou avaliações: não se pode apagar (pode arquivar)">—</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

    </div>
  </main>

  <?php require __DIR__ . '/inc/confirmar.php'; ?>

</body>
</html>
