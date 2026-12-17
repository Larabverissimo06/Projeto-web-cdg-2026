<?php
// Estatísticas. O período escolhe-se no endereço: index.php?ano=2026

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'estatisticas';
$titulo      = 'Estatísticas';

$erroBd     = '';
$reservas   = [];
$avaliacoes = [];

try {
    require __DIR__ . '/inc/ligacao.php';

    $reservas = $bd->query('SELECT r.*, a.nome AS alojamento_nome, a.tipologia
                            FROM reservas r
                            LEFT JOIN alojamentos a ON a.id = r.alojamento_id')->fetchAll();
    $avaliacoes = $bd->query('SELECT classificacao FROM avaliacoes')->fetchAll(PDO::FETCH_COLUMN);
} catch (RuntimeException $e) {
    $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
}

// Anos com reservas (para escolher o período)
$anos = [];
foreach ($reservas as $r) {
    $anos[] = substr($r['check_in'], 0, 4);
}
$anos = array_unique($anos);
rsort($anos);
$ano = $_GET['ano'] ?? '';
if (!in_array($ano, $anos, true)) {
    $ano = '';
}

// Reservas do ano escolhido (ou de todos)
$doPeriodo   = [];
$confirmadas = [];
foreach ($reservas as $r) {
    if ($ano !== '' && substr($r['check_in'], 0, 4) !== $ano) {
        continue;
    }
    $doPeriodo[] = $r;
    if ($r['estado'] === 'confirmada') {
        $confirmadas[] = $r;
    }
}
$canceladas = count($doPeriodo) - count($confirmadas);

$receita = 0;
$noites  = 0;
foreach ($confirmadas as $r) {
    $receita += $r['preco_total'];
    $noites  += (int) round((strtotime($r['check_out']) - strtotime($r['check_in'])) / 86400);
}
$notaMedia = count($avaliacoes) > 0 ? array_sum($avaliacoes) / count($avaliacoes) : 0;

function euros(float $valor): string
{
    return number_format($valor, 2, ',', ' ') . ' €';
}

$indicadores = [
    ['Reservas confirmadas', count($confirmadas), $noites . ' noites reservadas'],
    ['Receita', euros($receita), count($confirmadas) > 0 ? 'média de ' . euros($receita / count($confirmadas)) . ' por reserva' : '—'],
    ['Cancelamentos', $canceladas, count($doPeriodo) > 0 ? round($canceladas / count($doPeriodo) * 100) . '% das reservas' : '—'],
    ['Nota média', $notaMedia > 0 ? number_format($notaMedia, 1, ',', '') : '—', count($avaliacoes) . ' avaliações · em 5'],
];

$meses  = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
$porMes = array_fill(0, 12, 0);
foreach ($confirmadas as $r) {
    $porMes[(int) substr($r['check_in'], 5, 2) - 1]++;
}
$maximoMes = max(max($porMes), 1);

$receitaTipo = ['Quarto' => 0, 'T1' => 0, 'T2' => 0, 'T3' => 0, 'T4' => 0];
foreach ($confirmadas as $r) {
    if (isset($receitaTipo[$r['tipologia']])) {
        $receitaTipo[$r['tipologia']] += $r['preco_total'];
    }
}
$maximoTipo = max(max($receitaTipo), 1);

$contagem = [];
foreach ($confirmadas as $r) {
    $nome = $r['alojamento_nome'] ?? '—';
    $contagem[$nome] = ($contagem[$nome] ?? 0) + 1;
}
arsort($contagem);
$top = array_slice($contagem, 0, 5, true);
$maximoTop = max($top ?: [1]);

$descontos = [];
foreach ($confirmadas as $r) {
    if (!empty($r['codigo'])) {
        $descontos[$r['codigo']]['reservas'] = ($descontos[$r['codigo']]['reservas'] ?? 0) + 1;
        $descontos[$r['codigo']]['total']    = ($descontos[$r['codigo']]['total'] ?? 0) + $r['desconto'];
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
          <h1 class="font-['Georgia',serif] text-3xl text-primaria-escura">Estatísticas</h1>
          <p class="mt-1 text-texto-suave">Resumo das reservas e avaliações.</p>
        </div>

        <form action="index.php" method="get" class="flex items-end gap-2 text-sm">
          <label class="flex flex-col gap-1.5 text-texto-suave">
            Período
            <select name="ano" class="border border-borda bg-white px-2.5 py-2 text-texto focus:border-primaria focus:outline-none">
              <option value="">Todo o período</option>
              <?php foreach ($anos as $a): ?>
                <option value="<?= $a ?>" <?= $a === $ano ? 'selected' : '' ?>><?= $a ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button type="submit" class="border border-primaria bg-white px-4 py-2 text-xs tracking-widest text-primaria hover:bg-fundo-alt">VER</button>
        </form>
      </div>

      <?php require __DIR__ . '/inc/mensagens.php'; ?>

      <?php if ($erroBd === ''): ?>

        <dl class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
          <?php foreach ($indicadores as [$nome, $valor, $nota]): ?>
            <div class="border border-borda bg-white p-4">
              <dt class="text-xs uppercase tracking-wider text-texto-suave"><?= $nome ?></dt>
              <dd class="mt-1 font-['Georgia',serif] text-3xl text-primaria-escura"><?= $valor ?></dd>
              <dd class="text-xs text-texto-suave"><?= $nota ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>

        <section class="mt-6 border border-borda bg-white p-5">
          <h2 class="mb-4 font-['Georgia',serif] text-xl text-primaria-escura">Reservas confirmadas por mês</h2>
          <div class="flex h-48 items-end gap-1.5 sm:gap-3">
            <?php foreach ($porMes as $i => $total): ?>
              <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                <span class="text-xs tabular-nums text-texto-suave"><?= $total ?: '' ?></span>
                <div class="w-full bg-primaria h-[<?= round($total / $maximoMes * 100) ?>%]" title="<?= $total ?> reserva(s)"></div>
                <span class="text-xs uppercase text-texto-suave"><?= $meses[$i] ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">

          <section class="border border-borda bg-white p-5">
            <h2 class="mb-4 font-['Georgia',serif] text-xl text-primaria-escura">Receita por tipologia</h2>
            <ul class="flex flex-col gap-3 text-sm">
              <?php foreach ($receitaTipo as $tipo => $valor): ?>
                <li class="grid grid-cols-[6rem_1fr_auto] items-center gap-3">
                  <span><?= $tipo === 'Quarto' ? 'Quartos' : $tipo ?></span>
                  <span class="h-3 bg-fundo-alt"><span class="block h-3 bg-primaria w-[<?= round($valor / $maximoTipo * 100) ?>%]"></span></span>
                  <span class="text-right tabular-nums text-texto-suave"><?= euros($valor) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>

          <section class="border border-borda bg-white p-5">
            <h2 class="mb-4 font-['Georgia',serif] text-xl text-primaria-escura">Alojamentos mais reservados</h2>
            <?php if (count($top) === 0): ?>
              <p class="text-sm text-texto-suave">Ainda não há reservas neste período.</p>
            <?php else: ?>
              <ul class="flex flex-col gap-3 text-sm">
                <?php foreach ($top as $nome => $total): ?>
                  <li class="grid grid-cols-[9rem_1fr_auto] items-center gap-3">
                    <span class="truncate"><?= htmlspecialchars($nome) ?></span>
                    <span class="h-3 bg-fundo-alt"><span class="block h-3 bg-primaria w-[<?= round($total / $maximoTop * 100) ?>%]"></span></span>
                    <span class="text-right tabular-nums text-texto-suave"><?= $total ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </section>
        </div>

        <section class="mt-6 border border-borda bg-white p-5">
          <h2 class="mb-4 font-['Georgia',serif] text-xl text-primaria-escura">Descontos usados</h2>
          <table class="w-full text-sm">
            <thead class="text-left text-xs uppercase tracking-wider text-texto-suave">
              <tr>
                <th scope="col" class="pb-2 pr-3 font-normal">Código</th>
                <th scope="col" class="pb-2 pr-3 text-right font-normal">Reservas</th>
                <th scope="col" class="pb-2 text-right font-normal">Total descontado</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-fundo-alt">
              <?php foreach ($descontos as $codigo => $d): ?>
                <tr>
                  <td class="py-2 pr-3"><?= $codigo === 'CLIENTE HABITUAL' ? 'Cliente habitual' : htmlspecialchars($codigo) ?></td>
                  <td class="py-2 pr-3 text-right tabular-nums"><?= $d['reservas'] ?></td>
                  <td class="py-2 text-right tabular-nums"><?= euros($d['total']) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (count($descontos) === 0): ?>
                <tr><td colspan="3" class="py-2 text-texto-suave">Nenhum desconto usado neste período.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </section>

      <?php endif; ?>
    </div>
  </main>

</body>
</html>
