<?php
// Códigos promocionais: criar, ativar/desativar e apagar (POST → PRG).

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'codigos';
$titulo      = 'Códigos promocionais';

$erroBd  = '';
$codigos = [];
$novo    = ['codigo' => '', 'percentagem' => '10', 'valido_ate' => ''];
$erros   = [];

try {
    require __DIR__ . '/inc/ligacao.php';
} catch (RuntimeException $e) {
    $erroBd = $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $acao = $_POST['acao'] ?? '';

    try {
        if ($acao === 'criar') {
            $novo = [
                'codigo'      => mb_strtoupper(trim($_POST['codigo'] ?? '')),
                'percentagem' => trim($_POST['percentagem'] ?? ''),
                'valido_ate'  => trim($_POST['valido_ate'] ?? ''),
            ];

            if (!preg_match('/^[A-Z0-9]{3,20}$/', $novo['codigo'])) {
                $erros['codigo'] = 'O código tem 3 a 20 letras ou números, sem espaços.';
            } else {
                $consulta = $bd->prepare('SELECT 1 FROM codigos WHERE codigo = :codigo');
                $consulta->execute(['codigo' => $novo['codigo']]);
                if ($consulta->fetch()) {
                    $erros['codigo'] = 'Já existe um código com esse nome.';
                }
            }

            $percentagem = filter_var($novo['percentagem'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 90]]);
            if ($percentagem === false) {
                $erros['percentagem'] = 'O desconto é entre 1% e 90%.';
            }

            $data = DateTime::createFromFormat('!Y-m-d', $novo['valido_ate']);
            if ($novo['valido_ate'] !== '' && ($data === false || $data->format('Y-m-d') !== $novo['valido_ate'])) {
                $erros['valido_ate'] = 'A data de validade não é válida.';
            } elseif ($novo['valido_ate'] !== '' && $novo['valido_ate'] < date('Y-m-d')) {
                $erros['valido_ate'] = 'A data de validade já passou.';
            }

            // Com erros, a página mostra o formulário outra vez com eles.
            if (count($erros) === 0) {
                $consulta = $bd->prepare('INSERT INTO codigos (codigo, percentagem, valido_ate, ativo, criado_em)
                                         VALUES (:codigo, :percentagem, :valido_ate, 1, :criado_em)');
                $consulta->execute([
                    'codigo'      => $novo['codigo'],
                    'percentagem' => $percentagem,
                    'valido_ate'  => $novo['valido_ate'] ?: null,
                    'criado_em'   => date('c'),
                ]);
                $_SESSION['flash'] = 'Código ' . $novo['codigo'] . ' criado.';
                header('Location: codigos.php');
                exit;
            }

        } else {
            $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $consulta = $bd->prepare('SELECT codigo, ativo FROM codigos WHERE id = :id');
            $consulta->execute(['id' => $id === false ? 0 : $id]);
            $codigo = $consulta->fetch();

            if ($codigo === false) {
                $_SESSION['flash_erro'] = 'Código não encontrado. Pode já ter sido apagado.';
            } elseif ($acao === 'ativar' || $acao === 'desativar') {
                $consulta = $bd->prepare('UPDATE codigos SET ativo = :ativo WHERE id = :id');
                $consulta->execute(['ativo' => $acao === 'ativar' ? 1 : 0, 'id' => $id]);
                $_SESSION['flash'] = 'Código ' . $codigo['codigo'] . ($acao === 'ativar' ? ' ativado.' : ' desativado.');
            } elseif ($acao === 'apagar') {
                $consulta = $bd->prepare('DELETE FROM codigos WHERE id = :id');
                $consulta->execute(['id' => $id]);
                $_SESSION['flash'] = 'Código ' . $codigo['codigo'] . ' apagado.';
            }

            header('Location: codigos.php');
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['flash_erro'] = 'Erro na base de dados. ' . $e->getMessage();
        header('Location: codigos.php');
        exit;
    }
}

$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

if ($erroBd === '') {
    try {
        $codigos = $bd->query('SELECT * FROM codigos ORDER BY id DESC')->fetchAll();
    } catch (PDOException $e) {
        $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
    }
}

$hoje = date('Y-m-d');

function classesCampo(bool $temErro): string
{
    return 'border px-2.5 py-2 text-texto focus:border-primaria focus:outline-none ' . ($temErro ? 'border-erro bg-erro-fundo' : 'border-borda bg-white');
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

      <h1 class="sr-only">Códigos promocionais</h1>

      <?php require __DIR__ . '/inc/mensagens.php'; ?>

      <?php if ($erroBd === ''): ?>
        <form action="codigos.php" method="post" novalidate class="flex flex-wrap items-start gap-4 border border-borda bg-white p-4 text-sm text-texto-suave">
          <input type="hidden" name="acao" value="criar">

          <div class="flex flex-col gap-1.5">
            <label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" maxlength="20" placeholder="VERAO10" value="<?= htmlspecialchars($novo['codigo']) ?>"
                   class="uppercase <?= classesCampo(isset($erros['codigo'])) ?>" <?= isset($erros['codigo']) ? 'aria-invalid="true" aria-describedby="erro-codigo"' : '' ?>>
            <?php if (isset($erros['codigo'])): ?><p id="erro-codigo" class="max-w-56 text-erro-escuro"><?= htmlspecialchars($erros['codigo']) ?></p><?php endif; ?>
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="percentagem">Desconto (%)</label>
            <input type="number" id="percentagem" name="percentagem" min="1" max="90" value="<?= htmlspecialchars($novo['percentagem']) ?>"
                   class="w-24 <?= classesCampo(isset($erros['percentagem'])) ?>" <?= isset($erros['percentagem']) ? 'aria-invalid="true" aria-describedby="erro-percentagem"' : '' ?>>
            <?php if (isset($erros['percentagem'])): ?><p id="erro-percentagem" class="max-w-56 text-erro-escuro"><?= htmlspecialchars($erros['percentagem']) ?></p><?php endif; ?>
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="valido_ate">Válido até (opcional)</label>
            <input type="date" id="valido_ate" name="valido_ate" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($novo['valido_ate']) ?>"
                   class="<?= classesCampo(isset($erros['valido_ate'])) ?>" <?= isset($erros['valido_ate']) ? 'aria-invalid="true" aria-describedby="erro-valido_ate"' : '' ?>>
            <?php if (isset($erros['valido_ate'])): ?><p id="erro-valido_ate" class="max-w-56 text-erro-escuro"><?= htmlspecialchars($erros['valido_ate']) ?></p><?php endif; ?>
          </div>

          <button type="submit" class="mt-6 border border-primaria bg-primaria px-5 py-2.5 text-xs tracking-widest text-white transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">
            CRIAR CÓDIGO
          </button>
        </form>

        <?php if (count($codigos) === 0): ?>
          <p class="mt-6 text-texto-suave">Ainda não há códigos.</p>
        <?php else: ?>
          <ul class="mt-6 flex flex-col gap-3">
            <?php foreach ($codigos as $c): ?>
              <?php
                $expirado = ($c['valido_ate'] !== null && $c['valido_ate'] < $hoje);
                $valido   = ($c['ativo'] && !$expirado);
              ?>
              <li class="flex flex-col gap-3 border border-borda bg-white p-4 sm:flex-row sm:items-center sm:justify-between <?= $valido ? '' : 'text-texto-suave' ?>">
                <div class="flex flex-wrap items-center gap-3">
                  <strong class="font-mono text-lg <?= $valido ? 'text-primaria-escura' : '' ?>"><?= htmlspecialchars($c['codigo']) ?></strong>
                  <span>−<?= $c['percentagem'] ?>%</span>
                  <span class="text-sm"><?= $c['valido_ate'] ? 'até ' . date('d/m/Y', strtotime($c['valido_ate'])) : 'sem data de fim' ?></span>
                  <span class="rounded-full px-2.5 py-0.5 text-xs <?= $valido ? 'bg-sucesso-fundo text-sucesso-escuro' : 'bg-erro-fundo text-erro-escuro' ?>">
                    <?= $expirado ? 'Expirado' : ($c['ativo'] ? 'Ativo' : 'Desativado') ?>
                  </span>
                </div>

                <div class="flex gap-2">
                  <form action="codigos.php" method="post">
                    <input type="hidden" name="acao" value="<?= $c['ativo'] ? 'desativar' : 'ativar' ?>">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit" class="border border-primaria bg-white px-2.5 py-1.5 text-xs text-primaria transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">
                      <?= $c['ativo'] ? 'Desativar' : 'Ativar' ?><span class="sr-only"> <?= htmlspecialchars($c['codigo']) ?></span>
                    </button>
                  </form>
                  <form action="codigos.php" method="post" data-apagar="o código <?= htmlspecialchars($c['codigo']) ?>">
                    <input type="hidden" name="acao" value="apagar">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit" class="border border-erro-escuro bg-white px-2.5 py-1.5 text-xs text-erro-escuro transition-colors hover:bg-erro-escuro hover:text-white">
                      Apagar<span class="sr-only"> <?= htmlspecialchars($c['codigo']) ?></span>
                    </button>
                  </form>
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
