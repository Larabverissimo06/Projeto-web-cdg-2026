<?php
// Login, passo 1: email + palavra-passe. Se estiverem certos, gera o código e passa para verificar.php.

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

// Já tem sessão: não volta a pedir o login.
if (!empty($_SESSION['admin'])) {
    header('Location: ' . ADMIN_URL . 'reservas.php');
    exit;
}

$email = '';
$erro  = '';

// Aviso deixado por outra página (ex.: código expirado), mostrado uma só vez.
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
if (isset($_GET['saiu'])) {
    $aviso = 'Sessão terminada.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? ''; // a palavra-passe não leva trim

    if ($email === '' || $passe === '') {
        $erro = 'Preencha o email e a palavra-passe.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Indique um email válido.';
    } elseif (strtolower($email) !== ADMIN_EMAIL || !password_verify($passe, ADMIN_PASSE)) {
        // Mensagem igual para os dois casos: não revela se o email existe.
        $erro = 'Email ou palavra-passe incorretos.';
    } else {
        $_SESSION['pendente'] = [
            'codigo'     => (string) random_int(100000, 999999),
            'expira'     => time() + CODIGO_VALIDADE,
            'tentativas' => CODIGO_TENTATIVAS,
        ];
        header('Location: verificar.php');
        exit;
    }
} else {
    // Abrir a página recomeça o login: anula um código pendente.
    unset($_SESSION['pendente']);
}

$titulo = 'Entrar';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<?php require __DIR__ . '/inc/cabeca.php'; ?>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">

  <?php require __DIR__ . '/inc/topo.php'; ?>

  <main id="conteudo" class="mx-auto max-w-[1200px] px-4 pb-20 pt-8 md:px-6">
    <div class="mx-auto my-12 flex max-w-[420px] flex-col gap-4">

      <?php if ($aviso !== ''): ?>
        <p class="border border-azul-medio bg-azul-claro px-3 py-2.5 text-primaria-escura" role="status">
          <?= htmlspecialchars($aviso) ?>
        </p>
      <?php endif; ?>

      <section class="border border-borda bg-white p-8">
        <h1 class="mb-5 text-2xl font-bold text-primaria-escura">Entrar</h1>

        <form action="entrar.php" method="post" class="flex flex-col gap-4">
          <div class="grid gap-1.5">
            <label for="email" class="text-sm font-bold text-texto-suave">Email</label>
            <input type="email" id="email" name="email" required autocomplete="username"
                   value="<?= htmlspecialchars($email) ?>"
                   class="w-full border border-borda p-3 focus:outline focus:outline-2 focus:outline-offset-1 focus:outline-primaria">
          </div>

          <div class="grid gap-1.5">
            <label for="palavra_passe" class="text-sm font-bold text-texto-suave">Palavra-passe de administração</label>
            <input type="password" id="palavra_passe" name="palavra_passe" required autocomplete="current-password"
                   class="w-full border border-borda p-3 focus:outline focus:outline-2 focus:outline-offset-1 focus:outline-primaria">
          </div>

          <?php if ($erro !== ''): ?>
            <p class="border border-erro bg-erro-fundo px-3 py-2.5 text-erro-escuro" role="alert">
              <?= htmlspecialchars($erro) ?>
            </p>
          <?php endif; ?>

          <button type="submit" class="w-fit border border-primaria bg-primaria px-6 py-3 text-xs tracking-[0.2em] text-white hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">ENTRAR</button>
        </form>
      </section>

    </div>
  </main>

</body>
</html>
