<?php
// A Experiência.
require __DIR__ . '/inc/funcoes.php';

$titulo      = 'A Experiência | Apartamentos 7 Saias';
$descricao   = 'Comodidades, informações úteis e como reservar nos Apartamentos 7 Saias.';
$paginaAtual = 'experiencia';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main id="conteudo">
    <!-- Topo da página -->
    <section class="relative min-h-[75svh] bg-[url('imagens/geral/exp-topo.jpg')] bg-cover bg-center">
      <div class="absolute inset-0 bg-black/55"></div>
      <div class="absolute bottom-16 left-6 right-6 text-white md:left-20 lg:left-24 xl:left-32 2xl:left-40">
        <p class="mb-5 text-xs tracking-[0.3em]" data-idiomas="exp.kicker">APARTAMENTOS 7 SAIAS</p>
        <h1 class="mb-5 font-['Georgia',serif] text-5xl leading-none md:text-7xl" data-idiomas="exp.titulo">A Experiência</h1>
        <p class="max-w-xl text-base leading-relaxed md:text-lg" data-idiomas="exp.sub">Mais do que uma estadia: a Nazaré vivida com calma, conforto e liberdade.</p>
      </div>
    </section>

    <!-- Introdução -->
    <section class="mx-auto max-w-3xl px-6 py-12 text-center md:py-16">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria" data-idiomas="exp.s1_pequeno">FIQUE COMO EM CASA</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl whitespace-pre-line" data-idiomas="exp.s1_titulo">Espaços pensados<br>para si.</h2>
      <p class="mb-5 text-lg leading-loose text-texto-suave" data-idiomas="exp.s1_p1">Cada apartamento foi preparado para que se sinta em casa: espaços acolhedores, cozinha para fazer as suas refeições e a privacidade de quem quer descansar ao seu ritmo.</p>
      <p class="text-lg leading-loose text-texto-suave" data-idiomas="exp.s1_p2">Reserve diretamente no nosso website, sem intermediários, e escolha o alojamento que melhor se adapta ao seu grupo.</p>
    </section>

    <!-- Em números -->
    <section class="mx-auto max-w-screen-2xl px-6 md:px-16 lg:px-20 xl:px-28">
      <div class="grid grid-cols-2 border-y border-borda md:grid-cols-4">
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] text-5xl text-primaria-escura md:text-6xl">47</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">alojamentos</span>
      </div>
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] text-5xl text-primaria-escura md:text-6xl">17</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">quartos</span>
      </div>
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] text-5xl text-primaria-escura md:text-6xl">30</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">apartamentos <span class="whitespace-nowrap">T1 a T4</span></span>
      </div>
      <div class="flex flex-col items-center gap-2 px-4 py-10 text-center">
        <span class="font-['Georgia',serif] text-5xl text-primaria-escura md:text-6xl">8</span>
        <span class="text-xs uppercase tracking-[0.2em] text-texto-suave">hóspedes no máximo</span>
      </div>
    </div>
    </section>

    <!-- Escolha o seu espaço -->
    <section class="mx-auto max-w-screen-2xl px-6 py-12 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">ESCOLHA O SEU ESPAÇO</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Do quarto à casa de família.</h2>
      <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
        <a href="alojamentos.php?tipo=Quarto" class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <div class="overflow-hidden">
            <img src="imagens/alojamentos/quartos/quarto_vermelho/1.jpg" alt="Quarto Vermelho" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="flex grow flex-col px-6 pb-7 pt-6">
            <h3 class="font-['Georgia',serif] text-2xl text-primaria-escura">Quartos</h3>
            <p class="mb-5 mt-1 text-sm text-texto-suave">2 a 4 hóspedes</p>
            <span class="mt-auto w-fit border-b border-primaria pb-1 text-xs tracking-[0.2em] text-primaria transition-colors group-hover:border-acento group-hover:text-acento">VER ALOJAMENTOS</span>
          </div>
        </a>
        <a href="alojamentos.php?tipo=T1" class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <div class="overflow-hidden">
            <img src="imagens/alojamentos/t1/t1_azul/1.jpg" alt="T1 Azul" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="flex grow flex-col px-6 pb-7 pt-6">
            <h3 class="font-['Georgia',serif] text-2xl text-primaria-escura">T1</h3>
            <p class="mb-5 mt-1 text-sm text-texto-suave">2 a 4 hóspedes</p>
            <span class="mt-auto w-fit border-b border-primaria pb-1 text-xs tracking-[0.2em] text-primaria transition-colors group-hover:border-acento group-hover:text-acento">VER ALOJAMENTOS</span>
          </div>
        </a>
        <a href="alojamentos.php?tipo=T2" class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <div class="overflow-hidden">
            <img src="imagens/alojamentos/t2/t2_2andar_frente_mar/1.jpg" alt="T2 frente mar" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="flex grow flex-col px-6 pb-7 pt-6">
            <h3 class="font-['Georgia',serif] text-2xl text-primaria-escura">T2 e T3</h3>
            <p class="mb-5 mt-1 text-sm text-texto-suave">4 a 8 hóspedes</p>
            <span class="mt-auto w-fit border-b border-primaria pb-1 text-xs tracking-[0.2em] text-primaria transition-colors group-hover:border-acento group-hover:text-acento">VER ALOJAMENTOS</span>
          </div>
        </a>
        <a href="alojamentos.php?tipo=T4" class="group flex flex-col overflow-hidden rounded-3xl border border-borda bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <div class="overflow-hidden">
            <img src="imagens/alojamentos/t4_casa_mae/10.jpg" alt="Piscina do T4" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
          <div class="flex grow flex-col px-6 pb-7 pt-6">
            <h3 class="font-['Georgia',serif] text-2xl text-primaria-escura">T4</h3>
            <p class="mb-5 mt-1 text-sm text-texto-suave">até 8 hóspedes, com piscina</p>
            <span class="mt-auto w-fit border-b border-primaria pb-1 text-xs tracking-[0.2em] text-primaria transition-colors group-hover:border-acento group-hover:text-acento">VER ALOJAMENTOS</span>
          </div>
        </a>
      </div>
    </section>

    <!-- O que encontra -->
    <section class="mx-auto max-w-screen-2xl px-6 pb-12 md:pb-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">O QUE ENCONTRA</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Tudo para uma estadia tranquila.</h2>
      <ul class="grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
        <li class="flex items-start gap-4">
          <span class="icone icone-wifi size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Wi-Fi</p>
            <p class="text-sm text-texto-suave">Em todos os alojamentos</p>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <span class="icone icone-roupa size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Roupa de cama e toalhas</p>
            <p class="text-sm text-texto-suave">Incluídas na estadia</p>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <span class="icone icone-cozinha size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Cozinha ou kitchenette</p>
            <p class="text-sm text-texto-suave">Na maioria dos apartamentos</p>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <span class="icone icone-varanda size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Varanda ou terraço</p>
            <p class="text-sm text-texto-suave">Muitos com vista de mar</p>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <span class="icone icone-tv size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Televisão</p>
            <p class="text-sm text-texto-suave">Na maioria dos alojamentos</p>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <span class="icone icone-ar size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Ar condicionado</p>
            <p class="text-sm text-texto-suave">Em alguns alojamentos</p>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <span class="icone icone-animais size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Animais</p>
            <p class="text-sm text-texto-suave">São bem-vindos, basta avisar</p>
          </div>
        </li>
        <li class="flex items-start gap-4">
          <span class="icone icone-piscina size-7 shrink-0 text-primaria"></span>
          <div>
            <p class="font-semibold text-primaria-escura">Piscina</p>
            <p class="text-sm text-texto-suave">Na Casa Mãe (T4)</p>
          </div>
        </li>
      </ul>
    </section>

    <!-- Perto de tudo -->
    <section class="grid md:grid-cols-2">
      <img src="imagens/geral/imagem_3.jpg" alt="Barco tradicional na praia da Nazaré ao pôr do sol" width="1200" height="800" loading="lazy" class="order-last aspect-[4/3] w-full object-cover md:order-first md:h-full">
      <div class="flex flex-col justify-center px-6 py-16 md:px-10 lg:px-12 xl:px-16 2xl:px-20">
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria" data-idiomas="exp.s2_pequeno">PERTO DE TUDO</p>
        <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura whitespace-pre-line lg:text-6xl lg:leading-none" data-idiomas="exp.s2_titulo">A vila, o mar<br>e as tradições.</h2>
        <p class="mb-6 text-lg leading-loose text-texto-suave" data-idiomas="exp.s2_p1">Da praia aos miradouros, dos restaurantes às ruas tradicionais, os 7 Saias são o ponto de partida ideal para explorar a Nazaré.</p>
        <p class="mb-6 text-lg leading-loose text-texto-suave" data-idiomas="exp.s2_p2">Passeie à beira-mar, visite o Sítio, prove o peixe fresco e deixe-se surpreender pelas ondas gigantes no inverno.</p>
        <a href="nazare.php" class="mt-5 inline-flex w-fit items-center gap-2 border-b border-primaria pb-2.5 text-xs tracking-[0.2em] text-primaria transition-colors hover:border-acento hover:text-acento">CONHECER A NAZARÉ<span class="icone icone-seta size-4"></span></a>
      </div>
    </section>

    <!-- Informações úteis -->
    <section class="mx-auto max-w-screen-2xl border-t border-borda px-6 py-12 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">ANTES DE FAZER AS MALAS</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Informações úteis.</h2>
      <div class="mb-14 grid gap-6 md:grid-cols-3">
        <div class="rounded-3xl border border-borda bg-white p-8 text-center">
          <p class="mb-3 text-xs tracking-[0.25em] text-acento">CHECK-IN</p>
          <p class="font-['Georgia',serif] text-2xl leading-snug text-primaria-escura">a partir das 14h00</p>
        </div>
        <div class="rounded-3xl border border-borda bg-white p-8 text-center">
          <p class="mb-3 text-xs tracking-[0.25em] text-acento">CHECK-OUT</p>
          <p class="font-['Georgia',serif] text-2xl leading-snug text-primaria-escura">até às 11h00</p>
        </div>
        <div class="rounded-3xl border border-borda bg-white p-8 text-center">
          <p class="mb-3 text-xs tracking-[0.25em] text-acento">RECEÇÃO</p>
          <p class="font-['Georgia',serif] text-2xl leading-snug text-primaria-escura">10h–20h na época alta<br>10h–19h na época baixa</p>
        </div>
      </div>
      <ul class="grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Pagamento</h3>
          <p class="leading-relaxed text-texto-suave">O pagamento é feito na totalidade no check-in, em Multibanco ou dinheiro.</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Cancelamento</h3>
          <p class="leading-relaxed text-texto-suave">Pode cancelar sem custos até 7 dias antes da chegada. Basta contactar-nos.</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Documentos</h3>
          <p class="leading-relaxed text-texto-suave">Todos os hóspedes têm de apresentar um documento de identificação válido.</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Animais</h3>
          <p class="leading-relaxed text-texto-suave">São bem-vindos. Avise-nos ao reservar; nos terraços comuns devem andar com trela.</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Fumar</h3>
          <p class="leading-relaxed text-texto-suave">Não é permitido fumar no interior, apenas nas varandas indicadas.</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Estacionamento</h3>
          <p class="leading-relaxed text-texto-suave">Não temos estacionamento privado, mas há parques públicos perto. Podemos recomendar um.</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Toalhas</h3>
          <p class="leading-relaxed text-texto-suave">Troca a cada dois dias na receção, entregando as usadas (exceto alojamentos com máquina de lavar).</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Ocupação</h3>
          <p class="leading-relaxed text-texto-suave">O número de hóspedes tem de ser o da reserva. Pessoas extra precisam de autorização.</p>
        </li>
        <li class="border-t border-borda pt-5">
          <h3 class="mb-2 font-semibold text-primaria-escura">Taxa turística</h3>
          <p class="leading-relaxed text-texto-suave">Desde 1 de setembro de 2026: 1 € por pessoa e por noite, até 5 noites, dos 13 aos 64 anos.</p>
        </li>
      </ul>
      <p class="mt-12 text-texto-suave">Chegada tardia ou dúvidas? <a href="contactos.php" class="text-primaria underline underline-offset-4 transition-colors hover:text-acento">Fale connosco</a> antes da viagem.</p>
    </section>

    <!-- Como reservar -->
    <section class="mx-auto max-w-screen-2xl border-t border-borda px-6 py-12 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">COMO RESERVAR</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Em três passos, sem intermediários.</h2>
      <ol class="grid gap-10 md:grid-cols-3">
        <li class="border-t border-borda pt-6">
          <span class="font-['Georgia',serif] text-4xl text-acento">01</span>
          <h3 class="mb-2 mt-3 text-lg font-semibold text-primaria-escura">Escolha as datas</h3>
          <p class="leading-relaxed text-texto-suave">Indique a entrada, a saída e quantas pessoas vão ficar.</p>
        </li>
        <li class="border-t border-borda pt-6">
          <span class="font-['Georgia',serif] text-4xl text-acento">02</span>
          <h3 class="mb-2 mt-3 text-lg font-semibold text-primaria-escura">Escolha o alojamento</h3>
          <p class="leading-relaxed text-texto-suave">Veja os alojamentos livres nessas datas e o preço total da estadia.</p>
        </li>
        <li class="border-t border-borda pt-6">
          <span class="font-['Georgia',serif] text-4xl text-acento">03</span>
          <h3 class="mb-2 mt-3 text-lg font-semibold text-primaria-escura">Receba a confirmação</h3>
          <p class="leading-relaxed text-texto-suave">Preencha os seus dados e recebe a confirmação por e-mail.</p>
        </li>
      </ol>
    </section>

    <!-- Reservar -->
    <section class="flex flex-col items-center bg-primaria px-6 py-12 text-center text-white md:py-16">
      <p class="mb-6 text-xs tracking-[0.25em]">APARTAMENTOS 7 SAIAS</p>
      <h2 class="mb-8 max-w-3xl font-['Georgia',serif] text-4xl leading-snug lg:text-6xl lg:leading-tight" data-idiomas="exp.cta_titulo">Pronto para viver a Nazaré?</h2>
      <a href="reservar.php" class="border border-white px-9 py-4 text-xs tracking-[0.2em] transition-colors hover:border-acento-claro hover:text-acento-claro">RESERVAR AGORA</a>
    </section>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
