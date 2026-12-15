<?php
// Início.
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';

// Alojamentos em destaque
$destaques = $bd->query('SELECT * FROM alojamentos
    WHERE id IN (70, 42, 66) AND arquivado_em IS NULL
    ORDER BY CASE id WHEN 70 THEN 1 WHEN 42 THEN 2 ELSE 3 END')->fetchAll();

$titulo      = 'Apartamentos 7 Saias | Nazaré';
$descricao   = 'Apartamentos e quartos no centro da Nazaré, a poucos passos da praia. Reserve diretamente connosco.';
$paginaAtual = 'inicio';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main id="conteudo">

    <!-- Hero -->
    <section class="relative min-h-svh bg-[url('imagens/geral/nazare.jpg')] bg-cover bg-center">
      <div class="absolute inset-0 bg-black/40"></div>
      <div class="absolute bottom-16 left-6 right-6 text-white md:left-20 lg:left-24 xl:left-32 2xl:left-40">
        <p class="mb-5 text-xs tracking-[0.3em]" data-idiomas="inicio.hero_kicker">APARTAMENTOS 7 SAIAS</p>
        <h1 class="mb-8 whitespace-pre-line font-['Georgia',serif] text-5xl leading-tight md:text-7xl md:leading-none" data-idiomas="inicio.hero_titulo">Viva a Nazaré<br>a sua maneira.</h1>
        <a href="#descobrir" class="inline-flex items-center gap-2 text-xs tracking-[0.25em] transition-colors hover:text-acento-claro"><span data-idiomas="inicio.descobrir">DESCOBRIR</span><span class="icone icone-abaixo size-4"></span></a>
      </div>
    </section>

    <!-- Descobrir -->
    <section id="descobrir" class="grid md:grid-cols-2">
      <div class="flex flex-col justify-center px-6 py-12 md:px-10 lg:px-12 xl:px-16 2xl:px-20">
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria" data-idiomas="inicio.desc_pequeno">DESCUBRA OS 7 SAIAS</p>
        <h2 class="mb-8 whitespace-pre-line font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl lg:leading-none" data-idiomas="inicio.desc_titulo">Uma estadia com<br>identidade.</h2>
        <p class="mb-6 text-lg leading-relaxed text-texto-suave" data-idiomas="inicio.desc_p1">Os Apartamentos 7 Saias são o ponto de partida perfeito para descobrir a Nazaré.</p>
        <p class="mb-6 text-lg leading-relaxed text-texto-suave" data-idiomas="inicio.desc_p2">Criámos espaços confortáveis e acolhedores, pensados para que possa aproveitar a vila, o mar e tudo o que a Nazaré tem para oferecer.</p>
        <a href="experiencia.php" class="mt-5 inline-flex w-fit items-center gap-2 border-b border-primaria pb-2.5 text-xs tracking-[0.2em] text-primaria transition-colors hover:border-acento hover:text-acento"><span data-idiomas="inicio.desc_link">DESCOBRIR MAIS</span><span class="icone icone-seta size-4"></span></a>
      </div>
      <img src="imagens/geral/imagem_1.jpg" alt="Paisagem da Nazaré" width="1200" height="1680" loading="lazy" class="aspect-[4/3] w-full object-cover object-[50%_70%] md:h-full">
    </section>

    <!-- Experiência -->
    <section id="experiencia" class="grid border-t border-borda md:grid-cols-2">
      <img src="imagens/geral/imagem_2.jpg" alt="Vista da Nazaré" width="1200" height="1680" loading="lazy" class="order-last aspect-[4/3] w-full object-cover object-bottom md:order-first md:h-full">      
      <div class="flex flex-col justify-center px-6 py-12 md:px-10 lg:px-12 xl:px-16 2xl:px-20">
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria" data-idiomas="inicio.exp_pequeno">A EXPERIÊNCIA</p>
        <h2 class="mb-8 whitespace-pre-line font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl lg:leading-none" data-idiomas="inicio.exp_titulo">Mais do que<br>uma estadia.</h2>
        <p class="mb-6 text-lg leading-relaxed text-texto-suave" data-idiomas="inicio.exp_p">Quer esteja na Nazaré para descansar, conhecer a cultura local ou simplesmente aproveitar o mar, os nossos apartamentos foram pensados para tornar a sua estadia simples e confortável.</p>
        <a href="experiencia.php" class="mt-5 inline-flex w-fit items-center gap-2 border-b border-primaria pb-2.5 text-xs tracking-[0.2em] text-primaria transition-colors hover:border-acento hover:text-acento"><span data-idiomas="inicio.exp_link">CONHECER A EXPERIÊNCIA</span><span class="icone icone-seta size-4"></span></a>
      </div>
    </section>

    <!-- Alojamentos em destaque -->
    <section id="alojamentos" class="mx-auto max-w-screen-2xl border-t border-borda px-6 py-16 text-center md:py-12 md:px-16 lg:px-20 xl:px-28">
      <div class="mx-auto mb-8 max-w-3xl">
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria" data-idiomas="inicio.dest_pequeno">ALOJAMENTOS EM DESTAQUE</p>
        <h2 class="mb-4 whitespace-pre-line font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl lg:leading-none" data-idiomas="inicio.dest_titulo">Encontre o seu<br>espaço na Nazaré.</h2>
        <p class="text-lg leading-relaxed text-texto-suave" data-idiomas="inicio.dest_p">Conheça alguns dos espaços onde poderá ficar durante a sua estadia.</p>
      </div>

      <div id="destaques-grid" class="grid gap-8 text-left md:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($destaques as $alojamento): ?>
          <?php require __DIR__ . '/inc/cartao-alojamento.php'; ?>
        <?php endforeach; ?>
      </div>
      <a href="alojamentos.php" class="mt-8 inline-block border-b border-primaria pb-2.5 text-xs tracking-[0.2em] text-primaria transition-colors hover:border-acento hover:text-acento" data-idiomas="inicio.dest_todos">VER TODOS OS ALOJAMENTOS</a>
    </section>

    <!-- Nazaré -->
    <section id="nazare" class="grid border-t border-borda md:grid-cols-2">
      <div class="flex flex-col justify-center px-6 py-12 md:px-10 lg:px-12 xl:px-16 2xl:px-20">
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria" data-idiomas="inicio.naz_pequeno">A NAZARÉ</p>
        <h2 class="mb-8 whitespace-pre-line font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl lg:leading-none" data-idiomas="inicio.naz_titulo">Entre o mar, a tradição e a história.</h2>
        <p class="mb-6 text-lg leading-relaxed text-texto-suave" data-idiomas="inicio.naz_p">Descubra uma das vilas mais emblemáticas de Portugal, conhecida pelas suas praias, tradições, gastronomia e pelas famosas ondas gigantes.</p>
        <a href="nazare.php" class="mt-5 inline-flex w-fit items-center gap-2 border-b border-primaria pb-2.5 text-xs tracking-[0.2em] text-primaria transition-colors hover:border-acento hover:text-acento"><span data-idiomas="inicio.naz_link">SABER MAIS SOBRE A NAZARÉ</span><span class="icone icone-seta size-4"></span></a>
      </div>
      <img src="imagens/geral/imagem_3.jpg" alt="Barco tradicional na praia da Nazaré" width="1200" height="800" loading="lazy" class="aspect-[4/3] w-full object-cover object-center md:h-full">    
    </section>

    <!-- Reservar -->
    <section class="flex flex-col items-center bg-primaria px-6 py-12 text-center text-white">
      <p class="mb-6 text-xs tracking-[0.25em]" data-idiomas="inicio.cta_pequeno">APARTAMENTOS 7 SAIAS</p>
      <h2 class="mb-8 max-w-3xl whitespace-pre-line font-['Georgia',serif] text-4xl leading-snug lg:text-5xl" data-idiomas="inicio.cta_titulo">Comece a planear
  a sua estadia.</h2>
      <a href="reservar.php" class="border border-white px-9 py-4 text-xs tracking-[0.2em] transition-colors hover:border-acento-claro hover:text-acento-claro" data-idiomas="inicio.cta_botao">RESERVAR AGORA</a>
    </section>

  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>