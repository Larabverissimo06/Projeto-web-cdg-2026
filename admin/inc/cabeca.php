<?php
// <head> das páginas do admin. Antes do require, a página define $titulo.

$titulo = $titulo ?? 'Administração';
?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Área de administração dos Apartamentos 7 Saias: <?= htmlspecialchars(mb_strtolower($titulo)) ?>.">
  <meta name="robots" content="noindex, nofollow">
  <title><?= htmlspecialchars($titulo) ?> · Administração 7 Saias</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="<?= RAIZ_URL ?>js/tailwind.config.js"></script>
  <link rel="stylesheet" href="<?= RAIZ_URL ?>css/tema.css">
  <link rel="icon" href="<?= RAIZ_URL ?>imagens/geral/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="<?= RAIZ_URL ?>css/icones.css">
  <script src="<?= ADMIN_URL ?>js/admin.js" defer></script>
</head>
