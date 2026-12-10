<?php
// Separadores do admin. Antes do require, a página define $paginaAtual.

$paginaAtual = $paginaAtual ?? '';

$opcoes = [
    'reservas'     => ['Reservas',     'reservas.php'],
    'canceladas'   => ['Canceladas',   'reservas.php?estado=cancelada'],
    'alojamentos'  => ['Alojamentos',  'alojamentos.php'],
    'avaliacoes'   => ['Avaliações',   'avaliacoes.php'],
    'estatisticas' => ['Estatísticas', ''],
    'codigos'      => ['Códigos',      'codigos.php'],
];
?>
<nav aria-label="Administração" class="mb-5">
  <ul class="flex flex-wrap gap-2">
    <?php foreach ($opcoes as $chave => [$nome, $endereco]): ?>
      <li>
        <a href="<?= ADMIN_URL . $endereco ?>"
           class="block border border-primaria px-5 py-2.5 <?= $paginaAtual === $chave ? 'bg-primaria text-white' : 'bg-white text-primaria hover:bg-fundo-alt' ?>"
           <?= $paginaAtual === $chave ? 'aria-current="page"' : '' ?>><?= $nome ?></a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
