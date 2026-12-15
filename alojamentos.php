<?php
// Alojamentos: lista com filtros e favoritos.
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';

// Alojamentos ativos (sem os arquivados)
$alojamentos = $bd->query('SELECT * FROM alojamentos WHERE arquivado_em IS NULL ORDER BY id')->fetchAll();

$titulo      = 'Alojamentos | Apartamentos 7 Saias';
$descricao   = 'Quartos e apartamentos T1 a T4 na Nazaré, com preços, fotografias e disponibilidade.';
$paginaAtual = 'alojamentos';
$scripts     = ['js/alojamentos.js'];
require __DIR__ . '/inc/cabecalho.php';

$classeFiltro = 'shrink-0 whitespace-nowrap border-b-2 border-transparent pb-3 text-xs tracking-[0.15em] text-texto-suave transition-colors hover:text-primaria-escura aria-pressed:border-primaria-escura aria-pressed:text-primaria-escura';
?>
  <main id="conteudo">

    <!-- Topo da página -->
    <section class="relative flex min-h-[50svh] items-center justify-center bg-[url('imagens/geral/imagem_alojamentos.jpg')] bg-cover bg-center px-6 pb-12 pt-32 text-center text-white">
      <div class="absolute inset-0 bg-black/40"></div>
      <div class="relative max-w-3xl">
        <p class="mb-5 text-xs tracking-[0.3em]" data-idiomas="aloj.kicker">APARTAMENTOS 7 SAIAS</p>
        <h1 class="mb-5 font-['Georgia',serif] text-5xl leading-none" data-idiomas="aloj.titulo">Alojamentos</h1>
        <p class="text-sm leading-relaxed" data-idiomas="aloj.sub">Descubra os nossos apartamentos, perfeitos para uma estadia inesquecível na Nazaré.</p>
      </div>
    </section>

    <!-- Lista de alojamentos -->
    <section id="alojamentos" class="mx-auto max-w-screen-2xl px-5 pb-20 pt-10 md:pb-16 md:pt-14 md:px-16 lg:px-20 xl:px-28">
      <h2 class="sr-only">Lista de alojamentos</h2>

      <!-- Filtros -->
      <div id="filtros" role="group" aria-label="Filtrar por tipo" class="mb-8 flex gap-6 overflow-x-auto border-b border-borda md:mb-11 md:gap-11">
        <button type="button" data-filtro="todos" aria-pressed="true" class="<?= $classeFiltro ?>" data-idiomas="aloj.filtro_todos">Todos</button>
        <button type="button" data-filtro="Quarto" aria-pressed="false" class="<?= $classeFiltro ?>" data-idiomas="aloj.filtro_quartos">Quartos</button>
        <?php foreach (['T1', 'T2', 'T3', 'T4'] as $tipologia): ?>
          <button type="button" data-filtro="<?= $tipologia ?>" aria-pressed="false" class="<?= $classeFiltro ?>"><?= $tipologia ?></button>
        <?php endforeach; ?>
        <button type="button" data-filtro="favoritos" aria-pressed="false" class="inline-flex items-center gap-1.5 <?= $classeFiltro ?>">
          <span class="icone icone-coracao size-4" aria-hidden="true"></span>
          <span data-idiomas="aloj.filtro_favoritos">Favoritos</span>
        </button>
      </div>

      <!-- Cartões -->
      <div id="alojamentos-grid" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($alojamentos as $alojamento): ?>
          <?php require __DIR__ . '/inc/cartao-alojamento.php'; ?>
        <?php endforeach; ?>

        <!-- Só aparece no filtro "Quartos" -->
        <article id="cartao-espacos-comuns" class="group hidden flex-col overflow-hidden rounded-3xl border border-borda bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <div class="overflow-hidden">
            <img src="imagens/alojamentos/espacos_comuns_millennium/4.jpeg" alt="Terraço dos Espaços Comuns do Millennium" width="1200" height="794" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="flex grow flex-col px-6 pb-7 pt-6">
            <h3 class="mb-4 font-['Georgia',serif] text-2xl leading-snug text-primaria-escura">Espaços Comuns (Cozinha e Terraço)</h3>
            <p class="mb-6 text-sm leading-relaxed text-texto-suave">Acesso exclusivo aos hóspedes de alojamentos selecionados.</p>
            <a href="espacos-comuns-millennium.php" class="mt-auto inline-flex w-fit items-center gap-2 border-b border-primaria-escura pb-1 text-xs tracking-wider text-primaria-escura transition-all hover:gap-3.5 hover:border-acento hover:text-acento">VER ESPAÇOS</a>
          </div>
        </article>
      </div>
      <p id="mensagem-lista" class="py-10 text-center text-texto-suave" hidden></p>
    </section>

  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>