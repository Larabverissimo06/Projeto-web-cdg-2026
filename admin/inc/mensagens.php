<?php
// Mensagens de sucesso e de erro da página.

$flash     = $flash ?? '';
$flashErro = $flashErro ?? '';
$erroBd    = $erroBd ?? '';
?>
<?php if ($flash !== ''): ?>
  <p class="mt-6 border border-sucesso bg-sucesso-fundo px-4 py-3 text-sm text-sucesso-escuro" role="status">
    <?= htmlspecialchars($flash) ?>
  </p>
<?php endif; ?>
<?php if ($flashErro !== ''): ?>
  <p class="mt-6 border border-erro bg-erro-fundo px-4 py-3 text-sm text-erro-escuro" role="alert">
    <?= htmlspecialchars($flashErro) ?>
  </p>
<?php endif; ?>
<?php if ($erroBd !== ''): ?>
  <p class="mt-6 border border-erro bg-erro-fundo px-4 py-3 text-sm text-erro-escuro" role="alert">
    <?= htmlspecialchars($erroBd) ?>
  </p>
<?php endif; ?>
