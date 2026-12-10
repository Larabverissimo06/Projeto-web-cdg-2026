<?php
// Login, passo 2: código de 6 algarismos (o SMS é simulado nesta página).

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

if (!empty($_SESSION['admin'])) {
    header('Location: ' . ADMIN_URL . 'reservas.php');
    exit;
}

if (empty($_SESSION['pendente'])) {
    header('Location: entrar.php');
    exit;
}

$pendente = $_SESSION['pendente'];

if (time() > $pendente['expira']) {
    unset($_SESSION['pendente']);
    $_SESSION['aviso'] = 'O código expirou. Volte a entrar.';
    header('Location: entrar.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['codigo'] ?? '');

    if (strlen($codigo) !== 6 || !ctype_digit($codigo)) {
        // Formato errado não gasta tentativas.
        $erro = 'O código tem 6 algarismos.';
    } elseif (!hash_equals($pendente['codigo'], $codigo)) {
        $_SESSION['pendente']['tentativas']--;

        if ($_SESSION['pendente']['tentativas'] <= 0) {
            unset($_SESSION['pendente']);
            $_SESSION['aviso'] = 'Esgotou as tentativas. Volte a entrar.';
            header('Location: entrar.php');
            exit;
        }
        $erro = 'Código incorreto.';
    } else {
        unset($_SESSION['pendente']);
        session_regenerate_id(true); // novo id de sessão ao mudar de privilégio
        $_SESSION['admin'] = true;
        header('Location: ' . ADMIN_URL . 'reservas.php');
        exit;
    }
}

$tentativas = $_SESSION['pendente']['tentativas'];
$telefone   = '••• ••• ' . substr(ADMIN_TELEFONE, -3);
$minutos    = intdiv(CODIGO_VALIDADE, 60);

$titulo = 'Código de acesso';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<?php require __DIR__ . '/inc/cabeca.php'; ?>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">

  <?php require __DIR__ . '/inc/topo.php'; ?>

  <main id="conteudo" class="mx-auto max-w-[1200px] px-4 pb-20 pt-8 md:px-6">
    <div class="mx-auto my-12 flex max-w-[420px] flex-col gap-4">

      <!-- SMS simulado -->
      <div>
        <div class="flex items-start gap-3 rounded-2xl border border-borda bg-white px-3 py-2.5" role="status">
          <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-sucesso-fundo text-sucesso" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-5"><path d="M4 5h16v11H8l-4 4z" stroke-linejoin="round"/></svg>
          </div>
          <div class="min-w-0 flex-1">
            <p class="flex justify-between text-xs text-texto-suave"><span>Mensagens · 7 Saias</span><span>agora</span></p>
            <p class="mt-0.5 text-sm">
              O seu código de acesso é
              <span class="font-mono font-semibold"><?= htmlspecialchars($pendente['codigo']) ?></span>.
              Válido <?= $minutos ?> min.
            </p>
          </div>
        </div>
        <p class="mt-1.5 text-center text-xs text-texto-suave">Notificação simulada · só existe nesta página</p>
      </div>

      <section class="border border-borda bg-white p-8">
        <h1 class="mb-2 text-2xl font-bold text-primaria-escura">Código de acesso</h1>
        <p class="mb-5 text-sm text-texto-suave">
          Enviámos um código para
          <span class="font-mono"><?= htmlspecialchars($telefone) ?></span>
        </p>

        <form action="verificar.php" method="post" class="flex flex-col gap-4">
          <div class="grid gap-1.5">
            <label for="codigo" class="text-sm font-bold text-texto-suave">Código de 6 dígitos</label>
            <input type="text" id="codigo" name="codigo" required
                   inputmode="numeric" pattern="\d{6}" maxlength="6"
                   autocomplete="one-time-code" placeholder="000000" autofocus
                   class="w-full border border-borda p-3 text-center font-mono text-lg tracking-[0.5em] focus:outline focus:outline-2 focus:outline-offset-1 focus:outline-primaria">
          </div>

          <?php if ($erro !== ''): ?>
            <p class="border border-erro bg-erro-fundo px-3 py-2.5 text-erro-escuro" role="alert">
              <?= htmlspecialchars($erro) ?>
            </p>
          <?php endif; ?>

          <p class="text-xs text-texto-suave">Tentativas restantes: <?= $tentativas ?></p>

          <div class="flex flex-wrap items-center gap-5">
            <button type="submit" class="w-fit border border-primaria bg-primaria px-6 py-3 text-xs tracking-[0.2em] text-white hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">ENTRAR</button>
            <a href="entrar.php" class="text-sm text-primaria hover:underline">Voltar ao início</a>
          </div>
        </form>
      </section>

    </div>
  </main>

</body>
</html>
