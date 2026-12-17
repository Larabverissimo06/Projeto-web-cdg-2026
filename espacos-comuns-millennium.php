<?php
// Espaços comuns do Millennium.
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';

// Alojamentos com acesso a estes espaços
$alojamentos = $bd->query('SELECT id, nome FROM alojamentos
    WHERE id IN (40, 37, 36, 38, 60, 64) AND arquivado_em IS NULL
    ORDER BY nome')->fetchAll();

$fotografias = [
    ['1.jpeg', 'Cozinha'],
    ['2.jpeg', 'Cozinha'],
    ['3.jpeg', 'Terraço'],
    ['4.jpeg', 'Terraço'],
    ['5.jpeg', 'Vista para o mar'],
    ['6.jpeg', 'Vista para o mar'],
];
?>
<!DOCTYPE html>
<html lang="<?= ($_COOKIE['idioma'] ?? 'pt') === 'en' ? 'en' : 'pt-PT' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Fotografias dos espaços comuns do edifício Millennium.">
  <title>Espaços Comuns do Millennium | Apartamentos 7 Saias</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/tailwind.config.js"></script>
  <link rel="stylesheet" href="css/tema.css">
  <link rel="icon" href="imagens/geral/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/icones.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css">
  <script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js" defer></script>
  <script src="js/idiomas.js" defer></script>
  <script src="js/espacos-comuns.js" defer></script>
</head>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">
  <a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-primaria focus:px-4 focus:py-2 focus:text-white">Saltar para o conteúdo</a>

  <main id="conteudo" class="mx-auto max-w-screen-2xl px-6 py-12 md:px-16 lg:px-20 xl:px-28">
    <div class="mx-auto mb-14 max-w-3xl text-center">
      <p class="text-xs tracking-[0.25em] text-primaria-escura">APARTAMENTOS 7 SAIAS</p>
      <h1 class="my-6 font-['Georgia',serif] text-4xl text-primaria-escura md:text-5xl lg:text-6xl">Espaços Comuns do Millennium</h1>
      <p class="leading-relaxed text-texto-suave">
        Estes espaços partilhados estão disponíveis para os hóspedes dos seguintes alojamentos:
      </p>

      <!-- Links para os alojamentos -->
      <div class="mt-6 flex flex-wrap justify-center gap-3">
        <?php foreach ($alojamentos as $alojamento): ?>
          <a href="alojamento.php?id=<?= $alojamento['id'] ?>" class="rounded-full border border-borda px-5 py-3 font-['Georgia',serif] text-sm text-primaria-escura transition-colors hover:border-acento hover:text-acento"><?= h($alojamento['nome']) ?></a>
        <?php endforeach; ?>
      </div>

      <a href="alojamentos.php?tipo=Quarto" class="mt-6 inline-flex items-center gap-2 border-b border-primaria-escura pb-2 text-primaria-escura transition-colors hover:border-acento hover:text-acento"><span class="icone icone-voltar size-4" aria-hidden="true"></span> Voltar aos Quartos</a>
    </div>

    <!-- Galeria -->
    <h2 class="sr-only">Fotografias dos espaços comuns</h2>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach ($fotografias as [$ficheiro, $descricao]): ?>
        <a href="imagens/alojamentos/espacos_comuns_millennium/<?= $ficheiro ?>" class="glightbox">
          <img src="imagens/alojamentos/espacos_comuns_millennium/<?= $ficheiro ?>" alt="<?= $descricao ?>" width="1200" height="794" loading="lazy" class="aspect-[3/2] w-full rounded-2xl object-cover">
        </a>
      <?php endforeach; ?>
    </div>
  </main>

</body>
</html>