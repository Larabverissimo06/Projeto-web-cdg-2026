<?php
// Cabeçalho do admin.
?>
<a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:bg-primaria focus:px-4 focus:py-2 focus:text-white">Saltar para o conteúdo</a>

<header class="flex items-center gap-3 border-b border-borda bg-white px-4 py-3 md:gap-5 md:px-8">
  <a href="<?= RAIZ_URL ?>index.html" class="shrink-0" aria-label="Ir para a página principal">
    <img src="<?= RAIZ_URL ?>imagens/geral/logo_azul.svg" alt="Apartamentos 7 Saias" width="255" height="212" class="h-10 w-auto md:h-12">
  </a>
  <p class="min-w-0 flex-1 truncate text-lg font-bold text-primaria-escura md:text-xl">Administração</p>
  <a href="<?= RAIZ_URL ?>index.html" class="inline-flex items-center gap-2 whitespace-nowrap px-2 py-2 text-sm text-primaria transition-colors hover:text-acento" aria-label="Voltar ao site">
    <span class="icone icone-voltar size-4"></span>
    <span class="hidden sm:inline">Voltar ao site</span>
  </a>

  <?php if (!empty($_SESSION['admin'])): ?>
    <!-- POST e não link: terminar sessão é uma alteração -->
    <form action="<?= ADMIN_URL ?>sair.php" method="post">
      <button type="submit" class="whitespace-nowrap border border-primaria px-3 py-2 text-sm text-primaria hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura md:px-4">Terminar sessão</button>
    </form>
  <?php endif; ?>
</header>
