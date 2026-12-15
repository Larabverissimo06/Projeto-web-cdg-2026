<?php
// Contactos.
require __DIR__ . '/inc/funcoes.php';

$titulo      = 'Contactos | Apartamentos 7 Saias';
$descricao   = 'Telefone, e-mail e localização da receção dos Apartamentos 7 Saias, na Nazaré.';
$paginaAtual = 'contactos';
require __DIR__ . '/inc/cabecalho.php';
?>

  <main id="conteudo">
    <!-- Topo da página -->
    <section class="relative min-h-[75svh] bg-[url('imagens/alojamentos/espacos_comuns_millennium/4.jpeg')] bg-cover bg-center">
      <div class="absolute inset-0 bg-black/45"></div>
      <div class="absolute bottom-16 left-6 right-6 text-white md:left-20 lg:left-24 xl:left-32 2xl:left-40">
        <p class="mb-5 text-xs tracking-[0.3em]" data-idiomas="cont.kicker">APARTAMENTOS 7 SAIAS</p>
        <h1 class="mb-5 font-['Georgia',serif] text-5xl leading-none md:text-7xl" data-idiomas="cont.titulo">Contactos</h1>
        <p class="max-w-xl text-base leading-relaxed md:text-lg" data-idiomas="cont.sub">Estamos disponíveis para ajudar a planear a sua estadia.</p>
      </div>
    </section>

    <!-- Como falar connosco -->
    <section class="mx-auto max-w-screen-2xl px-6 py-12 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <p class="mb-6 text-xs tracking-[0.25em] text-primaria">FALE CONNOSCO</p>
      <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl" data-idiomas="cont.info_titulo">Como falar connosco</h2>
      <div class="grid gap-6 md:grid-cols-3">
        <a href="tel:+351965214539" class="group flex flex-col gap-4 rounded-3xl border border-borda bg-white p-8 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <span class="icone icone-telefone size-8 text-primaria"></span>
          <p class="text-xs uppercase tracking-[0.2em] text-texto-suave" data-idiomas="cont.telefone">Telefone</p>
          <p class="font-['Georgia',serif] text-xl leading-snug text-primaria-escura">+351 965 214 539</p>
          <span class="mt-auto w-fit border-b border-primaria pb-1 text-xs tracking-[0.2em] text-primaria transition-colors group-hover:border-acento group-hover:text-acento">LIGAR</span>
        </a>
        <a href="mailto:apartamentos7saias@gmail.com" class="group flex flex-col gap-4 rounded-3xl border border-borda bg-white p-8 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <span class="icone icone-email size-8 text-primaria"></span>
          <p class="text-xs uppercase tracking-[0.2em] text-texto-suave" data-idiomas="cont.email">E-mail</p>
          <p class="font-['Georgia',serif] text-xl leading-snug text-primaria-escura break-all">apartamentos7saias@gmail.com</p>
          <span class="mt-auto w-fit border-b border-primaria pb-1 text-xs tracking-[0.2em] text-primaria transition-colors group-hover:border-acento group-hover:text-acento">ENVIAR E-MAIL</span>
        </a>
        <a href="https://maps.app.goo.gl/cqWHq9idam2neeZF9" target="_blank" rel="noopener" class="group flex flex-col gap-4 rounded-3xl border border-borda bg-white p-8 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
          <span class="icone icone-morada size-8 text-primaria"></span>
          <p class="text-xs uppercase tracking-[0.2em] text-texto-suave">Receção</p>
          <p class="font-['Georgia',serif] text-xl leading-snug text-primaria-escura">Edifício Alimentícia<br>Av. do Município 4, 2450-108 Nazaré</p>
          <span class="mt-auto w-fit border-b border-primaria pb-1 text-xs tracking-[0.2em] text-primaria transition-colors group-hover:border-acento group-hover:text-acento">VER NO MAPA</span>
        <span class="sr-only"> (abre numa nova janela)</span></a>
      </div>
    </section>

    <!-- Receção -->
    <section class="mx-auto max-w-screen-2xl grid gap-10 border-t border-borda px-6 py-12 md:grid-cols-[1fr_1.4fr] md:gap-x-16 md:gap-y-8 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <div>
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria">ONDE NOS ENCONTRA</p>
        <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">A nossa receção.</h2>
        <p class="mb-4 text-lg leading-loose text-texto-suave">A nossa receção fica no <strong class="font-semibold text-primaria-escura">Edifício Alimentícia</strong>, por trás do Centro Cultural da Nazaré, na Avenida do Município. É aqui que faz o check-in e o check-out, os pagamentos e a troca de toalhas.</p>
        <p class="mb-8 text-lg leading-loose text-texto-suave">Se vier de autocarro, a rodoviária da Nazaré fica a menos de 5 minutos a pé, na mesma avenida.</p>
        <dl class="mb-8 grid grid-cols-2 gap-6 border-y border-borda py-6">
          <div>
            <dt class="mb-1 text-xs uppercase tracking-[0.2em] text-acento">Época alta</dt>
            <dd class="font-['Georgia',serif] text-2xl text-primaria-escura">10h – 20h</dd>
          </div>
          <div>
            <dt class="mb-1 text-xs uppercase tracking-[0.2em] text-acento">Época baixa</dt>
            <dd class="font-['Georgia',serif] text-2xl text-primaria-escura">10h – 19h</dd>
          </div>
        </dl>
        <p class="leading-relaxed text-texto-suave">Vai chegar depois do horário da receção? Avise-nos antes para combinarmos o check-in.</p>
      </div>
      <div class="flex flex-col">
        <iframe
          title="Mapa da receção dos Apartamentos 7 Saias"
          loading="lazy"
          src="https://www.google.com/maps?q=Apartamentos+7+Saias+Marginal,+Av.+do+Munic%C3%ADpio+4,+2450-108+Nazar%C3%A9&amp;z=17&amp;output=embed"
          class="h-80 w-full grow rounded-3xl border border-borda">
        </iframe>
      </div>
    </section>

    <!-- Perguntas frequentes -->
    <section class="mx-auto max-w-screen-2xl grid gap-10 border-t border-borda px-6 py-12 md:grid-cols-[1fr_1.4fr] md:gap-16 md:py-16 md:px-16 lg:px-20 xl:px-28">
      <div>
        <p class="mb-6 text-xs tracking-[0.25em] text-primaria">PERGUNTAS FREQUENTES</p>
        <h2 class="mb-8 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-5xl">Antes de reservar.</h2>
        <p class="text-lg leading-loose text-texto-suave">Não encontra a resposta? Ligue-nos ou envie um e-mail.</p>
      </div>
      <div class="border-t border-borda">
        <details class="group border-b border-borda py-6">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-['Georgia',serif] text-xl text-primaria-escura [&::-webkit-details-marker]:hidden">
            Como faço uma reserva?
            <span class="icone icone-mais size-6 text-acento transition-transform group-open:rotate-45"></span>
          </summary>
          <p class="mt-4 max-w-2xl leading-relaxed text-texto-suave">Escolha as datas e o número de pessoas na página Reservar. Aparecem os alojamentos livres e o preço total; depois é só preencher os seus dados.</p>
        </details>
        <details class="group border-b border-borda py-6">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-['Georgia',serif] text-xl text-primaria-escura [&::-webkit-details-marker]:hidden">
            Como sei que a reserva ficou confirmada?
            <span class="icone icone-mais size-6 text-acento transition-transform group-open:rotate-45"></span>
          </summary>
          <p class="mt-4 max-w-2xl leading-relaxed text-texto-suave">No fim da reserva aparece a confirmação no ecrã e recebe um e-mail com todos os dados da estadia. Guarde esse e-mail para qualquer contacto connosco.</p>
        </details>
        <details class="group border-b border-borda py-6">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-['Georgia',serif] text-xl text-primaria-escura [&::-webkit-details-marker]:hidden">
            Posso alterar ou cancelar a reserva?
            <span class="icone icone-mais size-6 text-acento transition-transform group-open:rotate-45"></span>
          </summary>
          <p class="mt-4 max-w-2xl leading-relaxed text-texto-suave">Contacte-nos por telefone ou e-mail com a referência da reserva. Pode cancelar sem custos até 7 dias antes da chegada.</p>
        </details>
        <details class="group border-b border-borda py-6">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-['Georgia',serif] text-xl text-primaria-escura [&::-webkit-details-marker]:hidden">
            Os preços são iguais todo o ano?
            <span class="icone icone-mais size-6 text-acento transition-transform group-open:rotate-45"></span>
          </summary>
          <p class="mt-4 max-w-2xl leading-relaxed text-texto-suave">Não. O preço por noite muda com a época: baixa, média e alta (verão). O total aparece sempre antes de confirmar.</p>
        </details>
        <details class="group border-b border-borda py-6">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-['Georgia',serif] text-xl text-primaria-escura [&::-webkit-details-marker]:hidden">
            Quantas pessoas podem ficar num alojamento?
            <span class="icone icone-mais size-6 text-acento transition-transform group-open:rotate-45"></span>
          </summary>
          <p class="mt-4 max-w-2xl leading-relaxed text-texto-suave">Depende do alojamento: dos quartos para 2 pessoas até ao T4, que recebe até 8 hóspedes. Pode filtrar pelo número de pessoas na pesquisa.</p>
        </details>
      </div>
    </section>

    <!-- Reservar -->
    <section class="flex flex-col items-center bg-primaria px-6 py-12 text-center text-white md:py-16">
      <p class="mb-6 text-xs tracking-[0.25em]">APARTAMENTOS 7 SAIAS</p>
      <h2 class="mb-8 max-w-3xl font-['Georgia',serif] text-4xl leading-snug lg:text-6xl lg:leading-tight">Pronto para reservar?</h2>
      <a href="reservar.php" class="border border-white px-9 py-4 text-xs tracking-[0.2em] transition-colors hover:border-acento-claro hover:text-acento-claro" data-idiomas="cont.cta">FAZER UMA RESERVA</a>
    </section>
  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>
