<?php
// Página de um alojamento (alojamento.php?id=3).
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$consulta = $bd->prepare('SELECT * FROM alojamentos WHERE id = :id AND arquivado_em IS NULL');
$consulta->execute(['id' => $id ?: 0]);
$alojamento = $consulta->fetch();

// Não existe (ou está arquivado): página de "não encontrado"
if (!$alojamento) {
    http_response_code(404);
    $titulo      = 'Alojamento não encontrado | Apartamentos 7 Saias';
    $descricao   = 'Este alojamento não existe ou já não está disponível.';
    $paginaAtual = 'alojamentos';
    $cabecalhoSobreFoto = false;
    require __DIR__ . '/inc/cabecalho.php';
    ?>
    <main id="conteudo" class="mx-auto max-w-3xl px-6 py-24 text-center">
      <h1 class="mb-5 font-['Georgia',serif] text-4xl text-primaria-escura">Alojamento não encontrado</h1>
      <p class="mb-8 text-texto-suave">Este alojamento não existe ou já não está disponível.</p>
      <a href="alojamentos.php" class="border-b border-primaria-escura pb-1 text-primaria-escura hover:text-acento">Ver todos os alojamentos</a>
    </main>
    <?php
    require __DIR__ . '/inc/rodape.php';
    exit;
}

// Avaliação enviada (POST → PRG)
$erroAvaliacao = '';
$nome = '';
$comentario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $comentario    = trim($_POST['comentario'] ?? '');
    $classificacao = filter_var($_POST['classificacao'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);

    if ($classificacao === false) {
        $erroAvaliacao = 'Escolha de 1 a 5 estrelas.';
    } elseif (!preg_match("/^\p{L}+([ '-]\p{L}+)*$/u", $nome) || mb_strlen($nome) < 2 || mb_strlen($nome) > 60) {
        $erroAvaliacao = 'Escreva o seu nome, só com letras (2 a 60).';
    } elseif (mb_strlen($comentario) > 1000) {
        $erroAvaliacao = 'O comentário tem no máximo 1000 caracteres.';
    } else {
        $consulta = $bd->prepare('INSERT INTO avaliacoes (alojamento_id, nome, classificacao, comentario, criado_em)
                                 VALUES (:alojamento, :nome, :classificacao, :comentario, :criado_em)');
        $consulta->execute([
            'alojamento'    => $alojamento['id'],
            'nome'          => $nome,
            'classificacao' => $classificacao,
            'comentario'    => $comentario,
            'criado_em'     => date('c'),
        ]);

        header('Location: alojamento.php?id=' . $alojamento['id'] . '&avaliado=1#avaliar');
        exit;
    }
}

// Fotografias, datas já reservadas e avaliações deste alojamento
$consulta = $bd->prepare('SELECT caminho FROM fotografias_alojamento WHERE alojamento_id = :id ORDER BY ordem, id');
$consulta->execute(['id' => $alojamento['id']]);
$fotografias = $consulta->fetchAll();

$consulta = $bd->prepare("SELECT check_in, check_out FROM reservas
    WHERE alojamento_id = :id AND estado = 'confirmada' AND check_out > :hoje
    ORDER BY check_in");
$consulta->execute(['id' => $alojamento['id'], 'hoje' => date('Y-m-d')]);
$ocupacao = $consulta->fetchAll();

$consulta = $bd->prepare('SELECT nome, classificacao, comentario, criado_em FROM avaliacoes WHERE alojamento_id = :id ORDER BY id DESC');
$consulta->execute(['id' => $alojamento['id']]);
$avaliacoes = $consulta->fetchAll();

// Média das avaliações
$soma = 0;
foreach ($avaliacoes as $avaliacao) {
    $soma += $avaliacao['classificacao'];
}
$media = count($avaliacoes) > 0 ? round($soma / count($avaliacoes), 1) : 0;

// Preço mais baixo: o da época baixa
$precoDesde = $alojamento['preco_baixa'] ?? $alojamento['preco_noite'];

// Veio da pesquisa do Reservar: mantém as datas
$pesquisa = [];
foreach (['check_in', 'check_out', 'adultos', 'criancas', 'quartos'] as $campo) {
    if (isset($_GET[$campo])) {
        $pesquisa[$campo] = $_GET[$campo];
    }
}
$veioDaPesquisa = isset($pesquisa['check_in'], $pesquisa['check_out']);

// Capa: a imagem principal ou, se não houver, a primeira fotografia
$capa = ltrim($alojamento['imagem'] ?: ($fotografias[0]['caminho'] ?? ''), '/');

$titulo      = $alojamento['nome'] . ' | Apartamentos 7 Saias';
$descricao   = $alojamento['tipologia'] . ' na Nazaré para ' . $alojamento['capacidade'] . ' hóspedes: fotografias, comodidades, preços e disponibilidade.';
$paginaAtual = 'alojamentos';
$scripts     = ['js/alojamento.js'];
require __DIR__ . '/inc/cabecalho.php';
?>
  <main id="conteudo">

    <!-- Fotografia principal -->
    <section class="relative min-h-svh overflow-hidden text-white">
      <img src="<?= h($capa) ?>" alt="<?= h($alojamento['nome']) ?>" width="1920" height="1080" fetchpriority="high" class="absolute inset-0 size-full object-cover">
      <div class="absolute inset-0 bg-black/25"></div>

      <div class="mx-auto max-w-screen-2xl absolute inset-x-0 bottom-0 flex flex-col items-start gap-6 px-6 pb-8 md:flex-row md:items-end md:justify-between md:pb-16 md:px-9 lg:px-11 xl:px-14">
        <div>
          <?php if ($veioDaPesquisa): ?>
            <a href="reservar.php?<?= h(http_build_query($pesquisa)) ?>" class="mb-6 inline-flex w-fit items-center gap-2 border-b border-white pb-1 text-sm tracking-wide transition-colors hover:border-acento-claro hover:text-acento-claro"><span class="icone icone-voltar size-4" aria-hidden="true"></span> <span>Voltar aos resultados</span></a>
          <?php endif; ?>
          <p class="mb-3 text-sm tracking-[0.25em]">APARTAMENTOS 7 SAIAS - NAZARÉ</p>
          <h1 class="font-['Georgia',serif] text-4xl leading-tight md:text-5xl lg:text-6xl"><?= h($alojamento['nome']) ?></h1>
        </div>
        <a href="#galeria" class="shrink-0 border-b border-white pb-1.5 text-lg transition-colors hover:border-acento-claro hover:text-acento-claro">+ Ver galeria</a>
      </div>
    </section>

    <!-- Galeria -->
    <section id="galeria" class="mx-auto max-w-screen-2xl px-6 py-12 md:py-16 md:px-9 lg:px-11 xl:px-14">
      <div class="mb-7">
        <div class="mb-4 flex items-center gap-4 text-xs tracking-[0.15em] text-primaria-escura md:gap-6 md:text-sm md:tracking-[0.2em]">
          <span>DESCUBRA O ALOJAMENTO</span>
          <span class="h-px w-12 bg-azul-medio md:w-24"></span>
        </div>
        <h2 class="mb-3.5 font-['Georgia',serif] text-4xl leading-tight text-primaria-escura lg:text-6xl">Um espaço para descobrir.</h2>
        <p class="text-lg leading-relaxed text-texto-suave">Explore a galeria e conheça melhor este alojamento e todos os seus detalhes.</p>
      </div>

      <div id="galeria-fotografias" class="grid gap-2.5 sm:grid-cols-2 md:gap-4 lg:grid-cols-3 xl:grid-cols-4">
        <?php foreach ($fotografias as $n => $foto): ?>
          <button type="button" data-src="<?= h(ltrim($foto['caminho'], '/')) ?>" aria-label="Ampliar a fotografia <?= $n + 1 ?>" class="group relative cursor-zoom-in overflow-hidden rounded-md bg-borda">
            <img src="<?= h(ltrim($foto['caminho'], '/')) ?>" alt="<?= h($alojamento['nome']) ?> - fotografia <?= $n + 1 ?>" width="800" height="600" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-105">
          </button>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Informações do alojamento -->
    <section class="mx-auto max-w-screen-2xl px-6 pb-12 pt-5 text-primaria-escura md:pb-16 md:px-9 lg:px-11 xl:px-14">

      <!-- Características -->
      <h2 class="mb-5 font-['Georgia',serif] text-3xl leading-tight text-primaria-escura lg:text-4xl">Características</h2>
      <div class="grid gap-4 md:grid-cols-3">
        <?php foreach ([
            ['icone-hospedes', 'Capacidade', plural($alojamento['capacidade'], 'hóspede', 'hóspedes')],
            ['icone-quartos', 'Quartos', $alojamento['quartos']],
            ['icone-preco', 'Preço', 'Desde ' . euros($precoDesde) . ' / noite'],
        ] as [$icone, $rotulo, $valor]): ?>
          <div class="flex min-h-[85px] items-center gap-4 rounded-lg border border-borda bg-fundo-alt px-5 py-4">
            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-azul-claro"><span class="icone <?= $icone ?> size-6" aria-hidden="true"></span></span>
            <div>
              <span class="mb-0.5 block text-sm text-texto-suave"><?= $rotulo ?></span>
              <strong class="text-lg font-semibold"><?= h($valor) ?></strong>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Comodidades -->
      <h2 class="mt-9 mb-5 font-['Georgia',serif] text-3xl leading-tight text-primaria-escura lg:text-4xl">Comodidades</h2>
      <ul class="grid gap-x-6 gap-y-3 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach (lerLista($alojamento['comodidades']) as $comodidade): ?>
          <li class="flex items-center gap-3">
            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-azul-claro text-primaria-escura"><span class="icone icone-visto size-4" aria-hidden="true"></span></span>
            <?php if (str_starts_with(mb_strtolower($comodidade), 'espaços comuns')): ?>
              <a href="espacos-comuns-millennium.php" class="underline underline-offset-4 hover:text-acento"><?= h($comodidade) ?></a>
            <?php else: ?>
              <?= h($comodidade) ?>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>

      <!-- Características adicionais -->
      <?php $detalhes = lerLista($alojamento['detalhes']); ?>
      <?php if (count($detalhes) > 0): ?>
        <div class="mt-9">
          <h2 class="mb-5 font-['Georgia',serif] text-3xl leading-tight text-primaria-escura lg:text-4xl">Informações do alojamento</h2>
          <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($detalhes as $texto): ?>
              <li class="border-l-4 border-primaria bg-white px-4 py-3 font-medium text-primaria-escura"><?= h($texto) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- Descrição -->
      <div class="mt-10">
        <p class="mb-2.5 text-xs uppercase tracking-[0.16em] text-texto-suave"><?= h($alojamento['nome']) ?></p>
        <h2 class="mb-5 font-['Georgia',serif] text-3xl leading-tight text-primaria-escura lg:text-4xl">Conforto e tranquilidade na Nazaré.</h2>
        <p class="mb-2 max-w-4xl leading-relaxed text-texto-suave"><?= h($alojamento['descricao'] ?: 'Um alojamento confortável no centro da Nazaré, perto da praia, do comércio e dos restaurantes.') ?></p>
      </div>

      <!-- Localização -->
      <?php if ($alojamento['localizacao'] !== ''): ?>
        <div class="mt-9 border-t border-borda pt-7">
          <h2 class="mb-5 font-['Georgia',serif] text-3xl leading-tight text-primaria-escura lg:text-4xl">Localização</h2>
          <p class="mb-4 flex items-center gap-2 text-primaria-escura">
            <span class="icone icone-morada size-5 text-primaria" aria-hidden="true"></span>
            <?= h($alojamento['localizacao']) ?>
          </p>
          <?php if ($alojamento['link_mapa'] !== ''): ?>
            <a href="<?= h($alojamento['link_mapa']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex w-fit items-center gap-1.5 border-b border-primaria-escura pb-1 text-sm text-primaria-escura hover:border-acento hover:text-acento">Abrir no Google Maps <span class="icone icone-externo size-4" aria-hidden="true"></span><span class="sr-only"> (abre numa nova janela)</span></a>
          <?php endif; ?>
          <iframe src="https://www.google.com/maps?q=<?= urlencode($alojamento['localizacao']) ?>&amp;output=embed" title="Mapa: <?= h($alojamento['nome']) ?>" loading="lazy" class="mt-5 h-80 w-full rounded-lg border-0"></iframe>
        </div>
      <?php endif; ?>

      <!-- Avaliar a estadia -->
      <div id="avaliar" class="mt-9 border-t border-borda pt-7">
        <h2 class="mb-5 font-['Georgia',serif] text-3xl leading-tight text-primaria-escura lg:text-4xl">Avalie a sua estadia</h2>
        <p class="mb-3 leading-relaxed text-texto-suave">A sua opinião é importante para nós. Partilhe a sua experiência nos Apartamentos 7 Saias.</p>

        <?php if (isset($_GET['avaliado'])): ?>
          <p class="mb-4 border border-sucesso bg-sucesso-fundo px-4 py-3 text-sm text-sucesso-escuro" role="status">Obrigado pela sua avaliação!</p>
        <?php endif; ?>
        <?php if ($erroAvaliacao !== ''): ?>
          <p class="mb-4 border border-erro bg-erro-fundo px-4 py-3 text-sm text-erro-escuro" role="alert"><?= h($erroAvaliacao) ?></p>
        <?php endif; ?>

        <form action="alojamento.php?id=<?= $alojamento['id'] ?>#avaliar" method="post" class="max-w-2xl">
          <!-- Estrelas (radios por ordem inversa) -->
          <div class="my-4 flex flex-row-reverse justify-end gap-1" role="radiogroup" aria-label="Classificação da estadia">
            <?php for ($n = 5; $n >= 1; $n--): ?>
              <label class="peer cursor-pointer text-borda transition hover:scale-110 has-[:checked]:text-primaria-escura peer-has-[:checked]:text-primaria-escura">
                <input type="radio" name="classificacao" value="<?= $n ?>" <?= $n === 5 ? 'required' : '' ?> class="sr-only">
                <span class="icone icone-estrela-cheia size-8" aria-hidden="true"></span>
                <span class="sr-only"><?= plural($n, 'estrela', 'estrelas') ?></span>
              </label>
            <?php endfor; ?>
          </div>

          <label for="nome-avaliacao" class="mb-1.5 block text-sm text-texto-suave">Nome *</label>
          <input type="text" id="nome-avaliacao" name="nome" pattern="\p{L}+([ '\-]\p{L}+)*" minlength="2" maxlength="60" required value="<?= h($nome) ?>" class="mb-3 block w-full rounded-md border border-borda bg-fundo-alt px-3.5 py-3 text-base focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-primaria-escura">

          <label for="comentario-avaliacao" class="mb-1.5 block text-sm text-texto-suave">Comentário (opcional)</label>
          <textarea id="comentario-avaliacao" name="comentario" rows="4" maxlength="1000" class="block w-full resize-y rounded-md border border-borda bg-fundo-alt px-3.5 py-3 text-base focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-primaria-escura"><?= h($comentario) ?></textarea>

          <button type="submit" class="mt-3 rounded-md bg-primaria-escura px-5 py-3 text-sm text-white transition-colors hover:bg-acento-claro hover:text-primaria-escura">Enviar avaliação</button>
        </form>

        <!-- Avaliações deste alojamento -->
        <p class="mb-4 mt-10 font-semibold text-primaria-escura">
          <?php if (count($avaliacoes) > 0): ?>
            <?= number_format($media, 1, ',', '') ?> em 5 · <?= plural(count($avaliacoes), 'avaliação', 'avaliações') ?>
          <?php else: ?>
            Ainda não há avaliações. Seja o primeiro a avaliar!
          <?php endif; ?>
        </p>
        <ul class="grid gap-4 md:grid-cols-2">
          <?php foreach ($avaliacoes as $avaliacao): ?>
            <li class="flex flex-col gap-3 rounded-3xl border border-borda bg-white p-6">
              <div class="flex items-center justify-between gap-3">
                <strong class="text-primaria-escura"><?= h($avaliacao['nome']) ?></strong>
                <span class="flex shrink-0 gap-0.5 text-acento" aria-label="<?= $avaliacao['classificacao'] ?> em 5 estrelas">
                  <?php for ($n = 1; $n <= 5; $n++): ?>
                    <span class="icone <?= $n <= $avaliacao['classificacao'] ? 'icone-estrela-cheia' : 'icone-estrela' ?> size-5" aria-hidden="true"></span>
                  <?php endfor; ?>
                </span>
              </div>
              <?php if ($avaliacao['comentario'] !== ''): ?>
                <p class="leading-relaxed text-texto-suave"><?= h($avaliacao['comentario']) ?></p>
              <?php endif; ?>
              <span class="text-xs text-texto-suave"><?= dataCurta($avaliacao['criado_em']) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <a href="avaliacoes.php" class="mt-6 inline-flex items-center gap-2 border-b border-primaria-escura pb-1 text-sm tracking-wide text-primaria-escura transition-colors hover:border-acento hover:text-acento">Ver todas as avaliações</a>
      </div>

      <!-- Datas já reservadas -->
      <div class="mt-9 flex flex-col gap-6 border-t border-borda pt-7 md:flex-row md:items-center md:justify-between">
        <div>
          <h2 class="mb-5 font-['Georgia',serif] text-3xl leading-tight text-primaria-escura lg:text-4xl">Datas já reservadas</h2>
          <ul class="leading-relaxed text-texto-suave">
            <?php if (count($ocupacao) === 0): ?>
              <li>Não há datas reservadas.</li>
            <?php endif; ?>
            <?php foreach ($ocupacao as $periodo): ?>
              <li>De <?= dataCurta($periodo['check_in']) ?> a <?= dataCurta($periodo['check_out']) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <a href="reservar.php?<?= h(http_build_query(['alojamento' => $alojamento['id']] + $pesquisa)) ?>" class="shrink-0 rounded-md bg-primaria-escura px-6 py-4 text-center text-sm tracking-wide text-white transition-colors hover:bg-acento-claro hover:text-primaria-escura">CONSULTAR DISPONIBILIDADE</a>
      </div>

    </section>
  </main>

  <!-- Visualizador de fotografias -->
  <div id="visualizador" class="fixed inset-0 z-50 items-center justify-center bg-sobreposicao [&:not([hidden])]:flex" hidden>
    <button type="button" id="visualizador-fechar" class="absolute right-7 top-5 text-white" aria-label="Fechar"><span class="icone icone-fechar size-10" aria-hidden="true"></span></button>
    <button type="button" id="visualizador-anterior" class="absolute left-2 top-1/2 -translate-y-1/2 px-5 py-3 text-white" aria-label="Fotografia anterior"><span class="icone icone-anterior size-12" aria-hidden="true"></span></button>
    <figure class="max-w-[90vw] text-center text-white">
      <img id="visualizador-imagem" src="<?= h($capa) ?>" alt="<?= h($alojamento['nome']) ?>" class="mx-auto max-h-[82vh] max-w-full">
      <figcaption id="visualizador-legenda" class="mt-3.5 text-base tracking-wide"></figcaption>
    </figure>
    <button type="button" id="visualizador-seguinte" class="absolute right-2 top-1/2 -translate-y-1/2 px-5 py-3 text-white" aria-label="Fotografia seguinte"><span class="icone icone-seguinte size-12" aria-hidden="true"></span></button>
  </div>

<?php require __DIR__ . '/inc/rodape.php'; ?>