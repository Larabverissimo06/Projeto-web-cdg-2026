<?php
// Avaliações: média, barras por estrelas e lista.
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';

// Avaliações, das mais recentes para as mais antigas
$avaliacoes = $bd->query('SELECT v.*, a.nome AS alojamento_nome
    FROM avaliacoes v
    JOIN alojamentos a ON a.id = v.alojamento_id
    ORDER BY v.id DESC')->fetchAll();

$total = count($avaliacoes);
$media = $total > 0 ? array_sum(array_column($avaliacoes, 'classificacao')) / $total : 0;

// Quantas há de cada número de estrelas
$porEstrelas = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
foreach ($avaliacoes as $avaliacao) {
    $porEstrelas[$avaliacao['classificacao']]++;
}

$titulo      = 'Avaliações | Apartamentos 7 Saias';
$descricao   = 'O que dizem os hóspedes que já ficaram nos Apartamentos 7 Saias.';
$paginaAtual = 'avaliacoes';
$scripts     = ['js/avaliacoes.js'];
require __DIR__ . '/inc/cabecalho.php';
?>

  <main id="conteudo">
    <!-- Topo da página -->
    <section class="relative min-h-[75svh] bg-[url('imagens/geral/avaliacoes-topo.jpg')] bg-cover bg-center">
      <div class="absolute inset-0 bg-black/40"></div>
      <div class="absolute bottom-16 left-6 right-6 text-white md:left-20 lg:left-24 xl:left-32 2xl:left-40">
        <p class="mb-5 text-xs tracking-[0.3em]">APARTAMENTOS 7 SAIAS</p>
        <h1 class="mb-5 font-['Georgia',serif] text-5xl leading-none md:text-7xl">Avaliações</h1>
        <p class="max-w-xl text-base leading-relaxed md:text-lg">O que dizem os nossos hóspedes sobre a sua estadia na Nazaré.</p>
      </div>
    </section>

        <?php if ($total > 0): ?>
      <!-- Resumo -->
      <section class="mx-auto max-w-screen-2xl grid gap-12 px-6 py-12 md:grid-cols-[1fr_1.4fr] md:items-center md:gap-16 md:py-16 md:px-16 lg:px-20 xl:px-28">
        <div>
          <p class="mb-6 text-xs tracking-[0.25em] text-primaria">A OPINIÃO DOS HÓSPEDES</p>
          <p class="flex items-end gap-4">
            <span class="font-['Georgia',serif] text-7xl leading-none text-primaria-escura md:text-8xl"><?= number_format($media, 1, ',', '') ?></span>
            <span class="pb-2 text-texto-suave">em 5</span>
          </p>
          <p class="mt-4 flex gap-1 text-acento" aria-label="<?= round($media) ?> em 5 estrelas">
            <?php for ($n = 1; $n <= 5; $n++): ?>
              <span class="icone <?= $n <= round($media) ? 'icone-estrela-cheia' : 'icone-estrela' ?> size-7" aria-hidden="true"></span>
            <?php endfor; ?>
          </p>
          <p class="mt-2 text-texto-suave"><?= $total ?> <?= $total === 1 ? 'avaliação' : 'avaliações' ?></p>
        </div>
        <div>
          <ul id="barras-avaliacoes" class="flex flex-col gap-1">
            <?php foreach ($porEstrelas as $estrelas => $quantas): ?>
              <li>
                <button type="button" data-estrelas="<?= $estrelas ?>" aria-pressed="false" <?= $quantas === 0 ? 'disabled' : '' ?> class="grid w-full grid-cols-[2.5rem_1fr_2rem] items-center gap-4 rounded-full px-4 py-2 text-left text-sm text-primaria-escura transition-colors hover:bg-white aria-pressed:bg-white disabled:opacity-40 disabled:hover:bg-transparent">
                  <span class="inline-flex items-center gap-1"><?= $estrelas ?> <span class="icone icone-estrela-cheia size-3.5" aria-hidden="true"></span></span>
                  <span class="h-2 overflow-hidden rounded-full bg-borda"><span class="block h-full rounded-full bg-acento w-[<?= round($quantas / $total * 100) ?>%]"></span></span>
                  <span class="text-right text-texto-suave"><?= $quantas ?></span>
                </button>
              </li>
            <?php endforeach; ?>
          </ul>
          <p class="mt-4 px-4 text-sm text-texto-suave">Clique numa linha para ver só essas avaliações.</p>
        </div>
      </section>
    <?php endif; ?>

    <!-- Lista de avaliações -->
    <section class="mx-auto max-w-screen-2xl border-t border-borda px-6 py-12 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">COMENTÁRIOS</p>
      <h2 class="mb-10 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Estadias na primeira pessoa.</h2>

      <?php if ($total === 0): ?>
        <p class="text-lg leading-loose text-texto-suave">Ainda não há avaliações. Seja o primeiro a contar como foi a sua estadia!</p>
      <?php endif; ?>

      <ul id="lista-avaliacoes" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($avaliacoes as $avaliacao): ?>
          <li data-estrelas="<?= $avaliacao['classificacao'] ?>" class="flex flex-col gap-3 rounded-3xl border border-borda bg-white p-6">
            <div class="flex items-center justify-between gap-3">
              <strong class="text-primaria-escura"><?= h($avaliacao['nome']) ?></strong>
              <span class="flex shrink-0 gap-0.5 text-acento" aria-label="<?= $avaliacao['classificacao'] ?> em 5 estrelas">
                <?php for ($n = 1; $n <= 5; $n++): ?>
                  <span class="icone <?= $n <= $avaliacao['classificacao'] ? 'icone-estrela-cheia' : 'icone-estrela' ?> size-5" aria-hidden="true"></span>
                <?php endfor; ?>
              </span>
            </div>
            <a href="alojamento.php?id=<?= $avaliacao['alojamento_id'] ?>" class="w-fit text-sm text-primaria underline underline-offset-4 transition-colors hover:text-acento"><?= h($avaliacao['alojamento_nome']) ?></a>
            <?php if ($avaliacao['comentario'] !== ''): ?>
              <p class="leading-relaxed text-texto-suave"><?= h($avaliacao['comentario']) ?></p>
            <?php endif; ?>
            <span class="text-xs text-texto-suave"><?= date('d/m/Y', strtotime($avaliacao['criado_em'])) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <!-- Deixar avaliação -->
    <section class="flex flex-col items-center bg-primaria px-6 py-12 text-center text-white md:py-16">
      <p class="mb-6 text-xs tracking-[0.25em]">JÁ FICOU CONNOSCO?</p>
      <h2 class="mb-6 max-w-3xl font-['Georgia',serif] text-4xl leading-snug lg:text-6xl lg:leading-tight">Conte-nos como foi.</h2>
      <p class="mb-10 max-w-xl text-lg leading-loose text-white/75">Abra a página do alojamento onde ficou, desça até às avaliações e deixe a sua opinião. Ajuda outros hóspedes a escolher.</p>
      <a href="alojamentos.php" class="border border-white px-9 py-4 text-xs tracking-[0.2em] transition-colors hover:border-acento-claro hover:text-acento-claro">ESCOLHER ALOJAMENTO</a>
    </section>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>