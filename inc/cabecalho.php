<?php
// <head> e menu de todas as páginas. A página define $titulo, $descricao e $paginaAtual.

$scripts = $scripts ?? [];
$cabecalhoSobreFoto = $cabecalhoSobreFoto ?? true;

// Menu branco por cima da foto; azul nas páginas sem foto
$claro       = !$cabecalhoSobreFoto;
$corBorda    = $claro ? 'border-primaria-escura' : 'border-white';
$corDestaque = $claro ? 'border-acento text-acento' : 'border-acento-claro text-acento-claro';
$corPassagem = $claro ? 'hover:border-acento hover:text-acento' : 'hover:border-acento-claro hover:text-acento-claro';

$menu = [
    'inicio'      => ['index.php',       'Início',        'menu.inicio'],
    'alojamentos' => ['alojamentos.php', 'Alojamentos',   'menu.alojamentos'],
    'experiencia' => ['experiencia.php', 'A Experiência', 'menu.experiencia'],
    'nazare'      => ['nazare.php',      'Nazaré',        'menu.nazare'],
    'avaliacoes'  => ['avaliacoes.php',  'Avaliações',    'menu.avaliacoes'],
    'contactos'   => ['contactos.php',   'Contactos',     'menu.contactos'],
];
?>
<!DOCTYPE html>
<html lang="pt-PT" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= h($descricao) ?>">
  <title><?= h($titulo) ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/tailwind.config.js"></script>
  <link rel="stylesheet" href="css/tema.css">
  <link rel="icon" href="imagens/geral/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/icones.css">
  <?php foreach ($estilos ?? [] as $estilo): ?>
    <link rel="stylesheet" href="<?= h($estilo) ?>">
  <?php endforeach; ?>
  <script src="js/idiomas.js" defer></script>
  <script src="js/comum.js" defer></script>
  <?php foreach ($scripts as $script): ?>
    <script src="<?= h($script) ?>" defer></script>
  <?php endforeach; ?>
  <script src="js/menu.js" defer></script>
</head>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">
  <a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-primaria focus:px-4 focus:py-2 focus:text-white">Saltar para o conteúdo</a>

  <header class="<?= $claro ? 'relative text-primaria-escura' : 'absolute inset-x-0 top-0 text-white' ?> z-40">
    <nav aria-label="Principal" class="mx-auto flex max-w-screen-2xl flex-wrap items-center justify-between gap-x-6 gap-y-4 px-6 py-6 lg:px-8 lg:py-8 xl:px-12">
      <a href="index.php" class="logo">
        <?php if ($claro): ?>
          <img src="imagens/geral/logo_azul.svg" alt="Apartamentos 7 Saias" width="255" height="212" class="w-20 lg:w-28">
        <?php else: ?>
          <img src="imagens/geral/logo.svg" alt="Apartamentos 7 Saias" width="1443" height="1090" class="w-20 lg:w-28">
        <?php endif; ?>
      </a>

      <div class="flex items-center gap-3 lg:order-last lg:gap-4 xl:gap-6">
        <?php if ($paginaAtual === 'reservar'): ?>
          <a href="reservar.php" aria-current="page" class="border <?= $corDestaque ?> px-4 py-2.5 text-xs uppercase tracking-widest lg:px-6 lg:py-3" data-idiomas="menu.reservar">Reservar</a>
        <?php else: ?>
          <a href="reservar.php" class="border <?= $corBorda ?> px-4 py-2.5 text-xs uppercase tracking-widest transition-colors <?= $corPassagem ?> lg:px-6 lg:py-3" data-idiomas="menu.reservar">Reservar</a>
        <?php endif; ?>

        <div class="seletor-idioma relative">
          <button type="button" id="botao-idioma" aria-label="Escolher idioma" aria-expanded="false" class="flex size-9 items-center justify-center rounded-full border <?= $corBorda ?> transition-colors hover:bg-white/15"><span class="icone icone-globo"></span></button>
          <div id="opcoes-idioma" class="absolute right-0 top-full z-20 mt-2 hidden min-w-40 bg-white p-1.5 text-sm text-primaria-escura shadow-lg [&.aberto]:block">
            <button type="button" data-idioma="pt" class="w-full px-3 py-2.5 text-left hover:bg-fundo">🇵🇹 Português</button>
            <button type="button" data-idioma="en" class="w-full px-3 py-2.5 text-left hover:bg-fundo">🇬🇧 English</button>
          </div>
        </div>

        <button type="button" id="menu-botao" aria-expanded="false" aria-controls="menu-principal" aria-label="Menu" class="flex size-9 items-center justify-center text-xl lg:hidden">
          <span id="menu-icone" aria-hidden="true" class="icone icone-menu size-6"></span>
        </button>
      </div>

      <ul id="menu-principal" class="hidden fixed inset-0 -z-10 flex-col justify-center gap-2 <?= $claro ? 'bg-fundo' : 'bg-primaria-escura' ?> px-8 text-lg uppercase tracking-widest lg:static lg:z-auto lg:flex lg:w-auto lg:flex-row lg:gap-5 min-[1100px]:gap-8 xl:gap-12 lg:bg-transparent lg:p-0 lg:text-sm">
        <?php foreach ($menu as $chave => [$endereco, $nome, $traducao]): ?>
          <li>
            <?php if ($chave === $paginaAtual): ?>
              <a href="<?= $endereco ?>" aria-current="page" class="border-b-2 <?= $corDestaque ?> py-2 lg:py-1" data-idiomas="<?= $traducao ?>"><?= $nome ?></a>
            <?php else: ?>
              <a href="<?= $endereco ?>" class="border-b-2 border-transparent py-2 transition-colors <?= $claro ? 'hover:text-acento' : 'hover:text-acento-claro' ?> lg:py-1" data-idiomas="<?= $traducao ?>"><?= $nome ?></a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>