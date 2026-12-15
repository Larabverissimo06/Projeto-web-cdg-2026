<?php
// Nazaré.
require __DIR__ . '/inc/funcoes.php';

$titulo      = 'Nazaré | Apartamentos 7 Saias';
$descricao   = 'Descubra a Nazaré: a praia, o Sítio, as ondas gigantes e a lenda.';
$paginaAtual = 'nazare';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main id="conteudo">
    <!-- Topo da página -->
    <section class="relative min-h-[75svh] bg-[url('imagens/geral/nazare-topo.jpg')] bg-cover bg-center">
      <div class="absolute inset-0 bg-black/40"></div>
      <div class="absolute bottom-16 left-6 right-6 text-white md:left-20 lg:left-24 xl:left-32 2xl:left-40">
        <p class="mb-5 text-xs tracking-[0.3em]" data-idiomas="naz.kicker">APARTAMENTOS 7 SAIAS</p>
        <h1 class="mb-5 font-['Georgia',serif] text-5xl leading-none md:text-7xl" data-idiomas="naz.titulo">Nazaré</h1>
        <p class="max-w-xl text-base leading-relaxed md:text-lg" data-idiomas="naz.sub">Entre o mar, a tradição e a história.</p>
      </div>
    </section>

    <!-- A vila -->
    <section class="mx-auto max-w-screen-2xl grid items-center gap-10 px-6 py-12 md:grid-cols-2 md:gap-16 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <div>
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria" data-idiomas="naz.intro_pequeno">A VILA</p>
        <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl whitespace-pre-line" data-idiomas="naz.intro_titulo">Uma vila com
alma de mar.</h2>
        <p class="mb-6 text-lg leading-loose text-texto-suave" data-idiomas="naz.intro_p">A Nazaré é uma das vilas piscatórias mais conhecidas de Portugal. Combina uma grande praia, bairros tradicionais, gastronomia assente no peixe e no marisco, e um ambiente que muda ao ritmo das estações.</p>
        <p class="text-lg leading-loose text-texto-suave">A vila divide-se em três zonas: a Praia, junto ao mar, onde ficam os nossos apartamentos; o Sítio, no alto da falésia; e a Pederneira, o núcleo mais antigo.</p>
      </div>
      <img src="imagens/geral/imagem_2.jpg" alt="Vista do Sítio sobre a vila e a praia da Nazaré" width="1200" height="1680" loading="lazy" class="w-full rounded-3xl object-cover object-bottom aspect-[4/3]">
    </section>

    <!-- Em números -->
    <section class="mx-auto max-w-screen-2xl px-6 md:px-16 lg:px-20 xl:px-28">
      <div class="grid grid-cols-2 border-y border-borda md:grid-cols-4">
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] text-4xl text-primaria-escura md:text-5xl">3</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">zonas: Praia, Sítio e Pederneira</span>
      </div>
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] text-4xl text-primaria-escura md:text-5xl">1889</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">ano do Ascensor da Nazaré</span>
      </div>
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] text-4xl text-primaria-escura md:text-5xl">out – mar</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">época das ondas gigantes</span>
      </div>
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] whitespace-nowrap text-3xl text-primaria-escura md:text-5xl">7</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">saias da tradição</span>
      </div>
    </div>
    </section>

    <!-- O que conhecer -->
    <section class="mx-auto max-w-screen-2xl px-6 py-12 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">O QUE CONHECER</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Do Sítio à Praia do Norte.</h2>
      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <article class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white">
          <div class="overflow-hidden">
            <img src="imagens/geral/ondas.jpg" alt="Surfista numa onda gigante" width="800" height="1200" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="px-6 pb-7 pt-6">
            <h3 class="mb-3 font-['Georgia',serif] text-2xl text-primaria-escura" data-idiomas="naz.c1_titulo">Ondas gigantes</h3>
            <p class="leading-relaxed text-texto-suave" data-idiomas="naz.c1_p">Na Praia do Norte, junto ao Forte de São Miguel Arcanjo, formam-se algumas das maiores ondas surfáveis do mundo, sobretudo entre o outono e o inverno.</p>
          </div>
        </article>
        <article class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white">
          <div class="overflow-hidden">
            <img src="imagens/geral/imagem_1.jpg" alt="Pescadores no miradouro do Sítio" width="1200" height="1680" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="px-6 pb-7 pt-6">
            <h3 class="mb-3 font-['Georgia',serif] text-2xl text-primaria-escura" data-idiomas="naz.c2_titulo">O Sítio</h3>
            <p class="leading-relaxed text-texto-suave" data-idiomas="naz.c2_p">O bairro alto da vila, com vista sobre a praia, o Santuário de Nossa Senhora da Nazaré e o Elevador (funicular) que liga o Sítio à praia.</p>
          </div>
        </article>
        <article class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white">
          <div class="overflow-hidden">
            <img src="imagens/geral/nazare.jpg" alt="Forte de São Miguel Arcanjo e o farol" width="1920" height="1021" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="px-6 pb-7 pt-6">
            <h3 class="mb-3 font-['Georgia',serif] text-2xl text-primaria-escura">O Forte e o Farol</h3>
            <p class="leading-relaxed text-texto-suave">No promontório do Sítio, o forte guarda o farol da Nazaré e uma exposição sobre as ondas gigantes. É o melhor lugar para as ver.</p>
          </div>
        </article>
        <article class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white">
          <div class="overflow-hidden">
            <img src="imagens/geral/imagem_3.jpg" alt="Barco tradicional na praia da Nazaré" width="1200" height="800" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="px-6 pb-7 pt-6">
            <h3 class="mb-3 font-['Georgia',serif] text-2xl text-primaria-escura" data-idiomas="naz.c4_titulo">Tradições</h3>
            <p class="leading-relaxed text-texto-suave" data-idiomas="naz.c4_p">As mulheres da Nazaré são célebres pelas sete saias, tradição que inspira o nome dos nossos apartamentos.</p>
          </div>
        </article>
      </div>
    </section>

    <!-- A lenda -->
    <section class="mx-auto max-w-screen-2xl px-6 md:px-16 lg:px-20 xl:px-28">
      <div class="border-t border-borda py-12 text-center md:py-16">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">A LENDA DA NAZARÉ</p>
      <blockquote class="mx-auto max-w-3xl font-['Georgia',serif] text-2xl leading-snug text-primaria-escura md:text-4xl">“Em 1182, numa manhã de nevoeiro, D. Fuas Roupinho perseguia um veado até à beira da falésia. Pediu ajuda a Nossa Senhora e o cavalo parou mesmo à beira do precipício.”</blockquote>
      <p class="mx-auto mt-6 max-w-xl leading-relaxed text-texto-suave">No local foi construída a Ermida da Memória, que ainda hoje pode visitar no Sítio.</p>
    </div>
    </section>

    <!-- Sabores -->
    <section class="grid bg-primaria-escura text-white md:grid-cols-2">
      <div class="flex flex-col justify-center px-6 py-12 md:px-10 lg:px-12 xl:px-16 2xl:px-20">
        <p class="mb-6 text-xs tracking-[0.25em] text-acento-claro">SABORES DA NAZARÉ</p>
        <h2 class="mb-6 font-['Georgia',serif] text-4xl leading-tight lg:text-5xl" data-idiomas="naz.c3_titulo">Gastronomia</h2>
        <p class="mb-10 text-lg leading-loose text-white/75" data-idiomas="naz.c3_p">Peixe grelhado, caldeirada e peixe seco ao sol, uma imagem de marca da praia da Nazaré.</p>
        <ul class="flex flex-col gap-5">
          <li class="border-b border-white/20 pb-5">
            <h3 class="mb-1 font-['Georgia',serif] text-2xl">Caldeirada</h3>
            <p class="leading-relaxed text-white/75">Peixe e marisco cozinhados em camadas com batata, tomate e pimento.</p>
          </li>
          <li class="border-b border-white/20 pb-5">
            <h3 class="mb-1 font-['Georgia',serif] text-2xl">Peixe seco</h3>
            <p class="leading-relaxed text-white/75">Carapau e outros peixes secos ao sol na areia, como se faz há gerações.</p>
          </li>
          <li class="border-b border-white/20 pb-5">
            <h3 class="mb-1 font-['Georgia',serif] text-2xl">Peixe grelhado</h3>
            <p class="leading-relaxed text-white/75">Sardinha, robalo ou dourada, acabados de chegar do mar.</p>
          </li>
        </ul>
      </div>
      <img src="imagens/alojamentos/espacos_comuns_millennium/6.jpeg" alt="Praia da Nazaré vista de um terraço" width="1200" height="794" loading="lazy" class="aspect-[4/3] w-full object-cover md:h-full">
    </section>

    <!-- Quando visitar -->
    <section class="mx-auto max-w-screen-2xl px-6 py-12 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">QUANDO VISITAR</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Uma vila para todo o ano.</h2>
      <ol class="grid gap-10 md:grid-cols-3">
        <li class="border-t border-borda pt-6">
          <p class="text-xs uppercase tracking-[0.2em] text-acento">junho a setembro</p>
          <h3 class="mb-3 mt-2 font-['Georgia',serif] text-2xl text-primaria-escura">Verão</h3>
          <p class="leading-relaxed text-texto-suave">Dias longos de praia, passeios à beira-mar e esplanadas. Em setembro, as Festas de Nossa Senhora da Nazaré enchem o Sítio de procissões, música e feira.</p>
        </li>
        <li class="border-t border-borda pt-6">
          <p class="text-xs uppercase tracking-[0.2em] text-acento">outubro a março</p>
          <h3 class="mb-3 mt-2 font-['Georgia',serif] text-2xl text-primaria-escura">Outono e inverno</h3>
          <p class="leading-relaxed text-texto-suave">A época das ondas gigantes na Praia do Norte. Os dias de grande ondulação atraem surfistas e curiosos de todo o mundo.</p>
        </li>
        <li class="border-t border-borda pt-6">
          <p class="text-xs uppercase tracking-[0.2em] text-acento">fevereiro ou março</p>
          <h3 class="mb-3 mt-2 font-['Georgia',serif] text-2xl text-primaria-escura">Carnaval</h3>
          <p class="leading-relaxed text-texto-suave">Um dos carnavais mais animados do país, com desfiles, máscaras e muita gente na rua durante vários dias.</p>
        </li>
      </ol>
    </section>

    <!-- Perto da Nazaré -->
    <section class="mx-auto max-w-screen-2xl grid gap-10 border-t border-borda px-6 py-12 md:grid-cols-[1fr_1.4fr] md:gap-16 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <div>
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria">PERTO DA NAZARÉ</p>
        <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Passeios de um dia.</h2>
        <p class="text-lg leading-loose text-texto-suave">A Nazaré fica no centro do país, perto de alguns dos monumentos mais importantes de Portugal. Os tempos são aproximados, de carro.</p>
      </div>
      <ul>
        <li class="flex items-baseline justify-between gap-4 border-b border-borda py-5">
          <div>
            <h3 class="font-semibold text-primaria-escura">Alcobaça</h3>
            <p class="text-sm text-texto-suave">Mosteiro de Alcobaça, Património Mundial.</p>
          </div>
          <span class="shrink-0 text-sm text-acento">15 min</span>
        </li>
        <li class="flex items-baseline justify-between gap-4 border-b border-borda py-5">
          <div>
            <h3 class="font-semibold text-primaria-escura">São Martinho do Porto</h3>
            <p class="text-sm text-texto-suave">Baía em forma de concha, de águas calmas.</p>
          </div>
          <span class="shrink-0 text-sm text-acento">20 min</span>
        </li>
        <li class="flex items-baseline justify-between gap-4 border-b border-borda py-5">
          <div>
            <h3 class="font-semibold text-primaria-escura">Batalha</h3>
            <p class="text-sm text-texto-suave">Mosteiro da Batalha, Património Mundial.</p>
          </div>
          <span class="shrink-0 text-sm text-acento">30 min</span>
        </li>
        <li class="flex items-baseline justify-between gap-4 border-b border-borda py-5">
          <div>
            <h3 class="font-semibold text-primaria-escura">Óbidos</h3>
            <p class="text-sm text-texto-suave">Vila medieval dentro de muralhas.</p>
          </div>
          <span class="shrink-0 text-sm text-acento">40 min</span>
        </li>
        <li class="flex items-baseline justify-between gap-4 border-b border-borda py-5">
          <div>
            <h3 class="font-semibold text-primaria-escura">Fátima</h3>
            <p class="text-sm text-texto-suave">Santuário de Fátima.</p>
          </div>
          <span class="shrink-0 text-sm text-acento">45 min</span>
        </li>
      </ul>
    </section>

    <!-- Reservar -->
    <section class="flex flex-col items-center bg-primaria px-6 py-12 text-center text-white md:py-16">
      <p class="mb-6 text-xs tracking-[0.25em]">APARTAMENTOS 7 SAIAS</p>
      <h2 class="mb-8 max-w-3xl font-['Georgia',serif] text-4xl leading-snug lg:text-6xl lg:leading-tight" data-idiomas="naz.cta_titulo">Fique perto de tudo.</h2>
      <a href="reservar.php" class="border border-white px-9 py-4 text-xs tracking-[0.2em] transition-colors hover:border-acento-claro hover:text-acento-claro" data-idiomas="naz.cta_botao">RESERVAR AGORA</a>
    </section>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
