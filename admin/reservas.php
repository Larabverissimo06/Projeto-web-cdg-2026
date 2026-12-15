<?php
// Reservas: filtros (GET) e cancelar, reativar, apagar (POST → PRG).

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/../email/email.php';

// Para voltar com os mesmos filtros depois de uma ação.
$filtrosUrl = $_SERVER['QUERY_STRING'] ?? '';

$paginaAtual = str_starts_with($_GET['estado'] ?? '', 'cancelada') ? 'canceladas' : 'reservas';
$titulo      = $paginaAtual === 'canceladas' ? 'Reservas canceladas' : 'Reservas';

const ESTADOS = [
    'confirmada'           => 'Confirmada',
    'cancelada'            => 'Cancelada',
    'cancelada_cliente'    => 'Cancelada pelo cliente',
    'cancelada_alojamento' => 'Cancelada pelo alojamento',
];

$erroBd = '';

try {
    require __DIR__ . '/inc/ligacao.php';
} catch (RuntimeException $e) {
    $erroBd = $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $acao = $_POST['acao'] ?? '';
    $id   = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    try {
        $reserva = false;
        if ($id !== false) {
            $consulta = $bd->prepare('SELECT r.*, a.nome AS alojamento_nome
                                      FROM reservas r LEFT JOIN alojamentos a ON a.id = r.alojamento_id
                                      WHERE r.id = :id');
            $consulta->execute(['id' => $id]);
            $reserva = $consulta->fetch();
        }

        if ($reserva === false) {
            $_SESSION['flash_erro'] = 'Reserva não encontrada. Pode já ter sido apagada.';

        } elseif ($acao === 'cancelada_cliente' || $acao === 'cancelada_alojamento') {
            if ($reserva['estado'] !== 'confirmada') {
                $_SESSION['flash_erro'] = 'A reserva n.º ' . $id . ' já estava cancelada.';
            } else {
                $consulta = $bd->prepare('UPDATE reservas SET estado = :estado WHERE id = :id');
                $consulta->execute(['estado' => $acao, 'id' => $id]);

                $reserva['estado'] = $acao;
                $enviado = enviarEmailCancelamento($reserva);
                $_SESSION['flash'] = 'Reserva n.º ' . $id . ': ' . mb_strtolower(ESTADOS[$acao]) . '.'
                                   . ($enviado ? ' O cliente foi avisado por e-mail.' : ' O e-mail não foi enviado.');
            }

        } elseif ($acao === 'reativar') {
            // Há outra reserva confirmada do mesmo alojamento nessas datas?
            $consulta = $bd->prepare("SELECT id FROM reservas
                                      WHERE id != :id AND alojamento_id = :alojamento AND estado = 'confirmada'
                                        AND check_in < :saida AND check_out > :entrada
                                      LIMIT 1");
            $consulta->execute([
                'id'         => $id,
                'alojamento' => $reserva['alojamento_id'],
                'saida'      => $reserva['check_out'],
                'entrada'    => $reserva['check_in'],
            ]);

            if ($consulta->fetch()) {
                $_SESSION['flash_erro'] = 'Não é possível reativar a reserva n.º ' . $id . ': existe outra reserva confirmada nessas datas.';
            } else {
                $bd->prepare("UPDATE reservas SET estado = 'confirmada' WHERE id = :id")->execute(['id' => $id]);
                $_SESSION['flash'] = 'Reserva n.º ' . $id . ' reativada.';
            }

        } elseif ($acao === 'apagar') {
            if ($reserva['estado'] === 'confirmada') {
                $_SESSION['flash_erro'] = 'Uma reserva confirmada não se apaga: cancele-a primeiro.';
            } else {
                $bd->prepare('DELETE FROM reservas WHERE id = :id')->execute(['id' => $id]);
                $_SESSION['flash'] = 'Reserva n.º ' . $id . ' de ' . $reserva['nome'] . ' apagada.';
            }
        }
    } catch (PDOException $e) {
        $_SESSION['flash_erro'] = 'Erro na base de dados. ' . $e->getMessage();
    }

    header('Location: reservas.php' . ($filtrosUrl !== '' ? '?' . $filtrosUrl : ''));
    exit;
}

$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

// Sem estado no endereço: confirmadas.
$filtroEstado     = $_GET['estado'] ?? 'confirmada';
if ($filtroEstado !== 'todas' && !isset(ESTADOS[$filtroEstado])) {
    $filtroEstado = 'confirmada';
}
$filtroAlojamento = filter_var($_GET['alojamento'] ?? '', FILTER_VALIDATE_INT) ?: '';
$filtroTexto      = trim($_GET['texto'] ?? '');

$reservas    = [];
$alojamentos = [];

if ($erroBd === '') {
    try {
        $alojamentos = $bd->query('SELECT id, nome FROM alojamentos ORDER BY nome')->fetchAll();

        $sql     = 'SELECT r.*, a.nome AS alojamento_nome
                    FROM reservas r LEFT JOIN alojamentos a ON a.id = r.alojamento_id
                    WHERE 1 = 1';
        $valores = [];

        if ($filtroEstado === 'cancelada') {
            $sql .= " AND r.estado LIKE 'cancelada%'";
        } elseif ($filtroEstado !== 'todas') {
            $sql .= ' AND r.estado = :estado';
            $valores['estado'] = $filtroEstado;
        }
        if ($filtroAlojamento !== '') {
            $sql .= ' AND r.alojamento_id = :alojamento';
            $valores['alojamento'] = $filtroAlojamento;
        }
        if ($filtroTexto !== '') {
            $sql .= ' AND (r.nome LIKE :texto OR r.email LIKE :texto OR r.referencia LIKE :texto)';
            $valores['texto'] = '%' . $filtroTexto . '%';
        }
        $sql .= ' ORDER BY r.check_in DESC, r.id DESC';

        $consulta = $bd->prepare($sql);
        $consulta->execute($valores);
        $reservas = $consulta->fetchAll();
    } catch (PDOException $e) {
        $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
    }
}

$totalConfirmadas = array_sum(array_column(array_filter($reservas, fn($r) => $r['estado'] === 'confirmada'), 'preco_total'));

function euros(float $valor): string
{
    return number_format($valor, 2, ',', ' ') . ' €';
}

function dataPT(string $iso): string
{
    return date('d/m/Y', strtotime($iso));
}

$classesBotao  = 'border border-primaria bg-white px-2.5 py-1.5 text-xs text-primaria transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura';
$classesPerigo = 'border border-erro-escuro bg-white px-2.5 py-1.5 text-xs text-erro-escuro transition-colors hover:bg-erro-escuro hover:text-white';
$classesCampo  = 'border border-borda bg-white px-2.5 py-2 text-texto focus:border-primaria focus:outline-none';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<?php require __DIR__ . '/inc/cabeca.php'; ?>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">

  <?php require __DIR__ . '/inc/topo.php'; ?>

  <main id="conteudo" class="mx-auto max-w-[1200px] px-4 pb-20 pt-8 md:px-6">
    <div>

      <?php require __DIR__ . '/inc/menu.php'; ?>

      <h1 class="sr-only"><?= $titulo ?></h1>

      <?php require __DIR__ . '/inc/mensagens.php'; ?>

      <!-- Filtros por GET: ficam no endereço -->
      <form action="reservas.php" method="get" data-filtros class="mb-3 flex flex-wrap items-end gap-4 text-sm text-texto-suave">
        <label class="grid gap-1">Estado
          <select name="estado" class="<?= $classesCampo ?> sm:min-w-[180px]">
            <?php foreach (['todas' => 'Todas', 'confirmada' => 'Confirmadas', 'cancelada' => 'Canceladas (todas)',
                            'cancelada_cliente' => 'Canceladas pelo cliente', 'cancelada_alojamento' => 'Canceladas pelo alojamento'] as $valor => $nome): ?>
              <option value="<?= $valor ?>" <?= $filtroEstado === $valor ? 'selected' : '' ?>><?= $nome ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="grid gap-1">Alojamento
          <select name="alojamento" class="<?= $classesCampo ?> sm:min-w-[180px]">
            <option value="">Todos</option>
            <?php foreach ($alojamentos as $a): ?>
              <option value="<?= $a['id'] ?>" <?= $filtroAlojamento == $a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="grid gap-1">Procurar
          <input type="search" name="texto" value="<?= htmlspecialchars($filtroTexto) ?>" placeholder="Nome ou e-mail" class="<?= $classesCampo ?> sm:min-w-[180px]">
        </label>
        <button type="submit" class="border border-primaria bg-white px-4 py-2 text-primaria hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">Procurar</button>
      </form>

      <?php if ($erroBd === ''): ?>
        <p class="mb-3 text-texto-suave">
          <?= count($reservas) ?> reserva(s) · valor das confirmadas: <?= euros($totalConfirmadas) ?>
        </p>

          <div class="overflow-x-auto bg-white">
            <table class="w-full text-sm">
              <thead class="whitespace-nowrap bg-primaria text-left text-white">
                <tr>
                  <th scope="col" class="px-3 py-2.5 font-semibold">N.º</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold">Cliente</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold">Alojamento</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold">Entrada</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold">Saída</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold">Hóspedes</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold">Total</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold">Estado</th>
                  <th scope="col" class="px-3 py-2.5 font-semibold"><span class="sr-only">Ações</span></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-borda border-b border-borda">
                <?php if (count($reservas) === 0): ?>
                  <tr><td colspan="9" class="px-3 py-2.5">Sem reservas para mostrar.</td></tr>
                <?php endif; ?>
                <?php foreach ($reservas as $r): ?>
                  <?php $confirmada = ($r['estado'] === 'confirmada'); ?>
                  <tr class="align-top <?= $confirmada ? '' : 'bg-fundo-alt text-texto-suave' ?>">
                    <td class="px-3 py-2.5">
                      <?= $r['id'] ?>
                      <?php if ($r['referencia']): ?>
                        <span class="block whitespace-nowrap text-xs text-texto-suave"><?= htmlspecialchars($r['referencia']) ?></span>
                      <?php endif; ?>
                    </td>
                    <td class="px-3 py-2.5">
                      <strong><?= htmlspecialchars($r['nome']) ?></strong>
                      <span class="block"><?= htmlspecialchars($r['email']) ?></span>
                      <span class="block"><?= htmlspecialchars($r['telefone']) ?></span>
                      <?php if ($r['notas'] !== ''): ?>
                        <em class="block"><?= htmlspecialchars($r['notas']) ?></em>
                      <?php endif; ?>
                    </td>
                    <td class="px-3 py-2.5"><?= htmlspecialchars($r['alojamento_nome'] ?? '—') ?></td>
                    <td class="whitespace-nowrap px-3 py-2.5"><?= dataPT($r['check_in']) ?></td>
                    <td class="whitespace-nowrap px-3 py-2.5"><?= dataPT($r['check_out']) ?></td>
                    <td class="px-3 py-2.5"><?= $r['hospedes'] ?></td>
                    <td class="whitespace-nowrap px-3 py-2.5">
                      <?= euros($r['preco_total']) ?>
                      <?php if ($r['codigo']): ?>
                        <span class="block text-xs text-sucesso-escuro"><?= htmlspecialchars(mb_strtolower($r['codigo'])) ?> (−<?= euros($r['desconto']) ?>)</span>
                      <?php endif; ?>
                    </td>
                    <td class="px-3 py-2.5">
                      <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs <?= $confirmada ? 'bg-sucesso-fundo text-sucesso-escuro' : 'bg-erro-fundo text-erro-escuro' ?>">
                        <?= ESTADOS[$r['estado']] ?? htmlspecialchars($r['estado']) ?>
                      </span>
                    </td>
                    <td class="px-3 py-2.5">
                      <div class="flex flex-col gap-1.5">
                        <?php if ($confirmada): ?>
                          <form action="reservas.php?<?= htmlspecialchars($filtrosUrl) ?>" method="post">
                            <input type="hidden" name="acao" value="cancelada_cliente">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="<?= $classesBotao ?> w-full whitespace-nowrap">Cliente cancelou</button>
                          </form>
                          <form action="reservas.php?<?= htmlspecialchars($filtrosUrl) ?>" method="post">
                            <input type="hidden" name="acao" value="cancelada_alojamento">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="<?= $classesBotao ?> w-full whitespace-nowrap">Alojamento cancelou</button>
                          </form>
                        <?php else: ?>
                          <form action="reservas.php?<?= htmlspecialchars($filtrosUrl) ?>" method="post">
                            <input type="hidden" name="acao" value="reativar">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="<?= $classesBotao ?> w-full">Reativar</button>
                          </form>
                          <form action="reservas.php?<?= htmlspecialchars($filtrosUrl) ?>" method="post"
                                data-apagar="a reserva n.º <?= $r['id'] ?> de <?= htmlspecialchars($r['nome']) ?>">
                            <input type="hidden" name="acao" value="apagar">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <button type="submit" class="<?= $classesPerigo ?> w-full">Apagar</button>
                          </form>
                        <?php endif; ?>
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
