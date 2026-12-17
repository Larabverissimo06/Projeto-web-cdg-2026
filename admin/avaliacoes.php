<?php
// Avaliações: filtro por estrelas (GET) e apagar (POST → PRG).

require __DIR__ . '/inc/so-admin.php';

// Para voltar com os mesmos filtros depois de uma ação.
$filtrosUrl = $_SERVER['QUERY_STRING'] ?? '';

$paginaAtual = 'avaliacoes';
$titulo      = 'Avaliações';

$erroBd     = '';
$avaliacoes = [];

try {
    require __DIR__ . '/inc/ligacao.php';
} catch (RuntimeException $e) {
    $erroBd = $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    try {
        $consulta = $bd->prepare('SELECT nome FROM avaliacoes WHERE id = :id');
        $consulta->execute(['id' => $id === false ? 0 : $id]);
        $nome = $consulta->fetchColumn();

        if ($nome === false || ($_POST['acao'] ?? '') !== 'apagar') {
            $_SESSION['flash_erro'] = 'Avaliação não encontrada. Pode já ter sido apagada.';
        } else {
            $consulta = $bd->prepare('DELETE FROM avaliacoes WHERE id = :id');
            $consulta->execute(['id' => $id]);
            $_SESSION['flash'] = 'Avaliação de ' . $nome . ' apagada.';
        }
    } catch (PDOException $e) {
        $_SESSION['flash_erro'] = 'Erro na base de dados. ' . $e->getMessage();
    }

    header('Location: avaliacoes.php' . ($filtrosUrl !== '' ? '?' . $filtrosUrl : ''));
    exit;
}

$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

$estrelas = filter_var($_GET['estrelas'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]) ?: '';

if ($erroBd === '') {
    try {
        $sql = 'SELECT v.*, a.nome AS alojamento_nome
                FROM avaliacoes v LEFT JOIN alojamentos a ON a.id = v.alojamento_id';
        $valores = [];
        if ($estrelas !== '') {
            $sql .= ' WHERE v.classificacao = :estrelas';
            $valores['estrelas'] = $estrelas;
        }
        $sql .= ' ORDER BY v.criado_em DESC';

        $consulta = $bd->prepare($sql);
        $consulta->execute($valores);
        $avaliacoes = $consulta->fetchAll();
    } catch (PDOException $e) {
        $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
    }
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

      <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
          <h1 class="sr-only">Avaliações</h1>
          <?php if ($erroBd === ''): ?>
            <p class="text-texto-suave"><?= count($avaliacoes) ?> avaliação(ões)</p>
          <?php endif; ?>
        </div>

        <form action="avaliacoes.php" method="get" class="flex items-end gap-2 text-sm">
          <label class="flex flex-col gap-1.5 text-texto-suave">
            Estrelas
            <select name="estrelas" class="border border-borda bg-white px-2.5 py-2 text-texto focus:border-primaria focus:outline-none">
              <option value="">Todas</option>
              <?php for ($n = 5; $n >= 1; $n--): ?>
                <option value="<?= $n ?>" <?= $estrelas === $n ? 'selected' : '' ?>><?= str_repeat('★', $n) ?></option>
              <?php endfor; ?>
            </select>
          </label>
          <button type="submit" class="border border-primaria bg-white px-4 py-2 text-xs tracking-widest text-primaria hover:bg-fundo-alt">VER</button>
        </form>
      </div>

      <?php require __DIR__ . '/inc/mensagens.php'; ?>

      <?php if ($erroBd === '' && count($avaliacoes) === 0): ?>
        <p class="mt-6 text-texto-suave">Ainda não há avaliações<?= $estrelas !== '' ? ' com ' . $estrelas . ' estrela(s)' : '' ?>.</p>
      <?php elseif ($erroBd === ''): ?>
        <ul class="mt-6 flex flex-col gap-3">
          <?php foreach ($avaliacoes as $v): ?>
            <li class="flex flex-col gap-3 border border-borda bg-white p-4 sm:flex-row sm:items-start sm:justify-between">
              <div class="grid gap-1">
                <strong class="text-primaria-escura">
                  <span aria-label="<?= $v['classificacao'] ?> em 5 estrelas"><?= str_repeat('★', $v['classificacao']) . str_repeat('☆', 5 - $v['classificacao']) ?></span>
                  · <?= htmlspecialchars($v['nome']) ?>
                </strong>
                <span class="text-sm text-texto-suave">
                  <?= htmlspecialchars($v['alojamento_nome'] ?? '—') ?> · <?= date('d/m/Y', strtotime($v['criado_em'])) ?>
                </span>
                <?php if ($v['comentario'] !== ''): ?>
                  <p class="mt-1"><?= htmlspecialchars($v['comentario']) ?></p>
                <?php endif; ?>
              </div>

              <form action="avaliacoes.php?<?= htmlspecialchars($filtrosUrl) ?>" method="post"
                    data-apagar="a avaliação de <?= htmlspecialchars($v['nome']) ?>">
                <input type="hidden" name="acao" value="apagar">
                <input type="hidden" name="id" value="<?= $v['id'] ?>">
                <button type="submit" class="border border-erro-escuro bg-white px-2.5 py-1.5 text-xs text-erro-escuro transition-colors hover:bg-erro-escuro hover:text-white">
                  Apagar<span class="sr-only"> a avaliação de <?= htmlspecialchars($v['nome']) ?></span>
                </button>
              </form>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

    </div>
  </main>

  <?php require __DIR__ . '/inc/confirmar.php'; ?>

</body>
</html>
