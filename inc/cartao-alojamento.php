<?php
// Cartão de um alojamento ($alojamento).
?>
<article data-id="<?= $alojamento['id'] ?>" data-tipologia="<?= h($alojamento['tipologia']) ?>" class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">
  <div class="relative overflow-hidden">
    <img src="<?= h(ltrim($alojamento['imagem'], '/')) ?>" alt="<?= h($alojamento['nome']) ?>" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
  </div>
  <div class="flex grow flex-col px-6 pb-7 pt-6">
    <div class="mb-4 flex min-h-[4.125rem] items-center justify-between gap-3">
      <h3 class="min-w-0 font-['Georgia',serif] text-2xl leading-snug text-primaria-escura"><?= h($alojamento['nome']) ?></h3>
      <span class="shrink-0 rounded-full bg-fundo-alt px-3 py-1.5 text-xs text-primaria-escura"><?= h($alojamento['tipologia']) ?></span>
    </div>
    <div class="mb-6 mt-auto flex flex-wrap items-center gap-x-5 gap-y-3 text-sm text-texto-suave">
      <span class="inline-flex items-center gap-2"><span class="icone icone-hospedes size-5 text-primaria-escura" aria-hidden="true"></span><?= plural($alojamento['capacidade'], 'hóspede', 'hóspedes') ?></span>
      <span class="inline-flex items-center gap-2"><span class="icone icone-quartos size-5 text-primaria-escura" aria-hidden="true"></span><?= plural($alojamento['quartos'], 'quarto', 'quartos') ?></span>
    </div>
    <p class="mb-6 font-semibold text-primaria-escura">Desde <?= euros($alojamento['preco_baixa'] ?? $alojamento['preco_noite']) ?> / noite</p>
    <a href="alojamento.php?id=<?= $alojamento['id'] ?>" class="inline-flex w-fit items-center gap-2 border-b border-primaria-escura pb-1 text-xs tracking-wider text-primaria-escura transition-all hover:gap-3.5 hover:border-acento hover:text-acento">VER DETALHES</a>
  </div>
</article>