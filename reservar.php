<?php
// Reservar: pesquisa, resultados, dados do cliente e confirmação.
require __DIR__ . '/bd/ligacao.php';
require __DIR__ . '/inc/funcoes.php';
require __DIR__ . '/email/email.php';

// Passos: 1. pesquisa  2. resultados  3. dados do cliente  4. confirmação

// Pesquisa (GET)
$entrada  = $_GET['check_in'] ?? '';
$saida    = $_GET['check_out'] ?? '';
$adultos  = min(max((int) ($_GET['adultos'] ?? 2), 1), 8);
$criancas = min(max((int) ($_GET['criancas'] ?? 0), 0), 8);
$quartos  = min(max((int) ($_GET['quartos'] ?? 1), 1), 4);
$tipo     = $_GET['tipo'] ?? '';
$idEscolhido = filter_var($_GET['alojamento'] ?? '', FILTER_VALIDATE_INT) ?: null;

$erroPesquisa = '';
$erroReserva  = '';
$resultados   = [];
$escolhido    = null;
$confirmacao  = null;
$dados = ['nome' => '', 'email' => '', 'indicativo' => '+351', 'telefone' => '', 'notas' => '', 'codigo' => ''];

// Formulário dos dados do cliente enviado (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($dados as $campo => $valor) {
        $dados[$campo] = trim($_POST[$campo] ?? $valor);
    }
    $entrada     = $_POST['check_in'] ?? '';
    $saida       = $_POST['check_out'] ?? '';
    $adultos     = min(max((int) ($_POST['adultos'] ?? 1), 1), 8);
    $criancas    = min(max((int) ($_POST['criancas'] ?? 0), 0), 8);
    $quartos     = min(max((int) ($_POST['quartos'] ?? 1), 1), 4);
    $idEscolhido = filter_var($_POST['alojamento'] ?? '', FILTER_VALIDATE_INT) ?: null;
}

$hospedes = $adultos + $criancas;

// Datas e alojamento escolhido
if ($entrada !== '' || $saida !== '') {
    $erroPesquisa = validarDatas($entrada, $saida);
}

if ($idEscolhido && $erroPesquisa === '' && $entrada !== '') {
    $consulta = $bd->prepare('SELECT * FROM alojamentos WHERE id = :id AND arquivado_em IS NULL');
    $consulta->execute(['id' => $idEscolhido]);
    $escolhido = $consulta->fetch() ?: null;

    // Confirmar que cabe e que está livre
    if ($escolhido !== null) {
        $consulta = $bd->prepare("SELECT 1 FROM reservas
            WHERE alojamento_id = :id AND estado = 'confirmada' AND check_in < :saida AND check_out > :entrada");
        $consulta->execute(['id' => $escolhido['id'], 'saida' => $saida, 'entrada' => $entrada]);

        if ($consulta->fetch() || $hospedes > $escolhido['capacidade']) {
            $erroPesquisa = $escolhido['nome'] . ' não está disponível para estas datas ou para tantos hóspedes. Veja outras opções:';
            $escolhido = null;
        }
    }
}

// Validar os dados e gravar a reserva
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefone     = $dados['telefone'] !== '' ? $dados['indicativo'] . ' ' . $dados['telefone'] : '';
    $erroTelefone = validarTelefone($dados['indicativo'], $dados['telefone']);

    if ($escolhido === null || $erroPesquisa !== '') {
        $erroReserva = $erroPesquisa ?: 'O alojamento escolhido não existe.';
    } elseif (!preg_match("/^\p{L}+([ '-]\p{L}+)+$/u", $dados['nome']) || mb_strlen($dados['nome']) > 120) {
        $erroReserva = 'Escreva o nome e o apelido, só com letras.';
    } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($dados['email']) > 160) {
        $erroReserva = 'O e-mail indicado não é válido.';
    } elseif ($erroTelefone !== '') {
        $erroReserva = $erroTelefone;
    } else {
        $precoTotal  = calcularTotalPorEpoca($escolhido, $entrada, $saida);
        $codigoUsado = null;
        $percentagem = 0;

        // Código promocional (opcional)
        if ($dados['codigo'] !== '') {
            $codigo = procurarCodigo($bd, $dados['codigo']);
            if (!$codigo) {
                $erroReserva = 'Este código não é válido ou já expirou.';
            } else {
                $codigoUsado = $codigo['codigo'];
                $percentagem = (int) $codigo['percentagem'];
            }
        }

        // Cliente habitual: fica o maior desconto
        $consulta = $bd->prepare("SELECT COUNT(*) FROM reservas WHERE LOWER(email) = LOWER(:email) AND estado = 'confirmada'");
        $consulta->execute(['email' => $dados['email']]);
        if ($consulta->fetchColumn() > 0 && DESCONTO_HABITUAL > $percentagem) {
            $codigoUsado = 'CLIENTE HABITUAL';
            $percentagem = DESCONTO_HABITUAL;
        }

        if ($erroReserva === '') {
            $idioma     = ($_COOKIE['idioma'] ?? 'pt') === 'en' ? 'en' : 'pt'; // para o e-mail
            $desconto   = round($precoTotal * $percentagem / 100, 2);
            $precoTotal = round($precoTotal - $desconto, 2);
            $referencia = gerarReferencia($bd);

            $consulta = $bd->prepare("INSERT INTO reservas
                (referencia, alojamento_id, nome, email, telefone, check_in, check_out, hospedes, preco_total, codigo, desconto, estado, notas, idioma, criado_em)
                VALUES (:referencia, :alojamento, :nome, :email, :telefone, :entrada, :saida, :hospedes, :preco_total, :codigo, :desconto, 'confirmada', :notas, :idioma, :criado_em)");
            $consulta->execute([
                'referencia'  => $referencia,
                'alojamento'  => $escolhido['id'],
                'nome'        => $dados['nome'],
                'email'       => $dados['email'],
                'telefone'    => $telefone,
                'entrada'     => $entrada,
                'saida'       => $saida,
                'hospedes'    => $hospedes,
                'preco_total' => $precoTotal,
                'codigo'      => $codigoUsado,
                'desconto'    => $desconto,
                'notas'       => mb_substr($dados['notas'], 0, 500),
                'idioma'      => $idioma,
                'criado_em'   => date('c'),
            ]);

            enviarEmailReserva([
                'referencia'  => $referencia,
                'nome'        => $dados['nome'],
                'email'       => $dados['email'],
                'idioma'      => $idioma,
                'alojamento'  => $escolhido['nome'],
                'check_in'    => $entrada,
                'check_out'   => $saida,
                'noites'      => calcularNoites($entrada, $saida),
                'hospedes'    => $hospedes,
                'desconto'    => $desconto,
                'preco_total' => $precoTotal,
            ]);

            // PRG
            header('Location: reservar.php?confirmada=' . urlencode($referencia));
            exit;
        }
    }
}

// 4. Confirmação (depois de gravar, a página abre com ?confirmada=referência)
if (isset($_GET['confirmada'])) {
    $consulta = $bd->prepare('SELECT r.*, a.nome AS alojamento_nome FROM reservas r JOIN alojamentos a ON a.id = r.alojamento_id WHERE r.referencia = :referencia');
    $consulta->execute(['referencia' => $_GET['confirmada']]);
    $confirmacao = $consulta->fetch() ?: null;
}

// 2. Resultados: alojamentos livres, do mais pequeno para o maior
if ($confirmacao === null && $escolhido === null && $entrada !== '' && validarDatas($entrada, $saida) === '') {
    $consulta = $bd->prepare("SELECT * FROM alojamentos
        WHERE capacidade >= :hospedes AND quartos >= :quartos AND arquivado_em IS NULL
        AND id NOT IN (
            SELECT alojamento_id FROM reservas
            WHERE estado = 'confirmada' AND check_in < :saida AND check_out > :entrada
        )
        ORDER BY capacidade, nome");
    $consulta->execute(['hospedes' => $hospedes, 'quartos' => $quartos, 'saida' => $saida, 'entrada' => $entrada]);

    // Filtro do tipo
    foreach ($consulta->fetchAll() as $alojamento) {
        if ($tipo === '' || $alojamento['tipologia'] === $tipo || ($tipo === 'apartamento' && $alojamento['tipologia'] !== 'Quarto')) {
            $resultados[] = $alojamento;
        }
    }
}

// Veio de "Consultar disponibilidade" de um alojamento: mostra qual é
$nomeConsultado = '';
if ($idEscolhido && $entrada === '') {
    $consulta = $bd->prepare('SELECT nome FROM alojamentos WHERE id = :id AND arquivado_em IS NULL');
    $consulta->execute(['id' => $idEscolhido]);
    $nomeConsultado = $consulta->fetchColumn() ?: '';
}

// Pesquisa atual, para os links
$pesquisa = ['check_in' => $entrada, 'check_out' => $saida, 'adultos' => $adultos, 'criancas' => $criancas, 'quartos' => $quartos];

$titulo      = 'Reservar | Apartamentos 7 Saias';
$descricao   = 'Pesquise a disponibilidade e reserve diretamente o seu alojamento na Nazaré.';
$paginaAtual = 'reservar';
$scripts     = ['js/reserva.js'];
require __DIR__ . '/inc/cabecalho.php';

$classeCampo = 'h-[58px] w-full border border-borda bg-white px-4 text-sm focus:border-primaria focus:outline-none';
$classeBotao = 'border border-primaria bg-primaria px-6 py-3 text-xs tracking-[0.2em] text-white transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura';
?>
  <main id="conteudo">

    <!-- Topo da página -->
    <section class="relative flex min-h-[60svh] items-end bg-[url('imagens/geral/foto_reservas.jpeg')] bg-cover bg-center px-6 pb-28 pt-40 md:px-20 lg:px-24 xl:px-32 2xl:px-40">
      <div class="absolute inset-0 bg-black/45"></div>
      <div class="relative text-white">
        <h1 class="mb-5 font-['Georgia',serif] text-4xl leading-none md:text-6xl">Encontre o seu<br>alojamento.</h1>
        <p class="max-w-xl text-base leading-relaxed md:text-lg">Selecione as datas da sua estadia e indique quem vai viajar.</p>
      </div>
    </section>

    <?php if ($confirmacao !== null): ?>

      <!-- Confirmação -->
      <section class="relative z-10 -mt-20 px-4 pb-20 md:px-6">
        <div class="mx-auto grid max-w-2xl gap-2.5 rounded-3xl border border-borda bg-white px-6 py-10 text-center shadow-sm md:px-10">
          <p class="mb-2 text-xs tracking-[0.25em] text-primaria">RESERVA CONFIRMADA</p>
          <h2 class="mb-3 font-['Georgia',serif] text-3xl text-primaria-escura">Obrigado, <?= h($confirmacao['nome']) ?>!</h2>
          <p class="text-xl font-bold text-primaria">Referência: <?= h($confirmacao['referencia']) ?></p>
          <p><?= h($confirmacao['alojamento_nome']) ?></p>
          <p>De <?= dataCurta($confirmacao['check_in']) ?> a <?= dataCurta($confirmacao['check_out']) ?> · <?= plural(calcularNoites($confirmacao['check_in'], $confirmacao['check_out']), 'noite', 'noites') ?></p>
          <?php if ($confirmacao['desconto'] > 0): ?>
            <p class="text-sucesso-escuro"><?= $confirmacao['codigo'] === 'CLIENTE HABITUAL' ? 'Desconto de cliente habitual' : 'Desconto ' . h($confirmacao['codigo']) ?>: −<?= euros($confirmacao['desconto']) ?></p>
          <?php endif; ?>
          <strong>Total: <?= euros($confirmacao['preco_total']) ?></strong>
          <p>Pagamento na totalidade no check-in, em Multibanco ou dinheiro.</p>
          <p class="text-sm text-texto-suave">Enviámos os dados da reserva para <?= h($confirmacao['email']) ?>.</p>
          <div class="mt-3 flex flex-wrap items-center justify-center gap-3">
            <a href="reservar.php" class="<?= $classeBotao ?>">NOVA RESERVA</a>
            <a href="index.php" class="border border-primaria px-6 py-3 text-xs tracking-[0.2em] text-primaria transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">VOLTAR AO INÍCIO</a>
          </div>
        </div>
      </section>

    <?php elseif ($escolhido !== null): ?>

      <!-- 3. Dados do cliente -->
      <section class="relative z-10 -mt-20 px-4 pb-20 md:px-6">
        <div class="mx-auto max-w-2xl rounded-3xl border border-borda bg-white px-5 py-8 shadow-sm md:px-10 md:py-10">
          <p class="mb-2 text-xs tracking-[0.25em] text-primaria">OS SEUS DADOS</p>
          <h2 class="mb-5 font-['Georgia',serif] text-3xl text-primaria-escura">Complete a sua reserva.</h2>

          <div class="mb-6 grid gap-1 bg-fundo px-5 py-4">
            <h3 class="font-['Georgia',serif] text-xl text-primaria-escura"><?= h($escolhido['nome']) ?></h3>
            <p>De <?= dataCurta($entrada) ?> a <?= dataCurta($saida) ?> · <?= plural(calcularNoites($entrada, $saida), 'noite', 'noites') ?> · <?= plural($hospedes, 'hóspede', 'hóspedes') ?></p>
            <strong>Total: <?= euros(calcularTotalPorEpoca($escolhido, $entrada, $saida)) ?></strong>
            <p class="text-sm text-texto-suave">Pagamento na totalidade no check-in, em Multibanco ou dinheiro.</p>
          </div>

          <form action="reservar.php" method="post" class="flex flex-col gap-4">
            <input type="hidden" name="alojamento" value="<?= $escolhido['id'] ?>">
            <input type="hidden" name="check_in" value="<?= h($entrada) ?>">
            <input type="hidden" name="check_out" value="<?= h($saida) ?>">
            <input type="hidden" name="adultos" value="<?= $adultos ?>">
            <input type="hidden" name="criancas" value="<?= $criancas ?>">
            <input type="hidden" name="quartos" value="<?= $quartos ?>">

            <p class="text-sm text-texto-suave">Os campos com <span class="text-erro" aria-hidden="true">*</span> são obrigatórios.</p>

            <div class="grid gap-1.5">
              <label for="cliente-nome" class="text-sm font-bold text-texto-suave">Nome completo <span class="text-erro" aria-hidden="true">*</span></label>
              <input type="text" id="cliente-nome" name="nome" value="<?= h($dados['nome']) ?>" placeholder="Ex: Maria Silva" pattern="\p{L}+([ '\-]\p{L}+)+" maxlength="120" autocomplete="name" required aria-describedby="ajuda-nome" class="peer w-full border border-borda p-3 transition placeholder:text-texto-suave focus:border-primaria focus:outline-none focus:ring-2 focus:ring-foco [&:user-valid]:border-sucesso [&:user-invalid]:border-erro">
              <small id="ajuda-nome" class="invisible text-sm text-erro opacity-0 transition-opacity peer-[:user-invalid]:visible peer-[:user-invalid]:opacity-100">Escreva o nome e o apelido, só com letras.</small>
            </div>

            <div class="grid gap-1.5">
              <label for="cliente-email" class="text-sm font-bold text-texto-suave">E-mail <span class="text-erro" aria-hidden="true">*</span></label>
              <input type="email" id="cliente-email" name="email" value="<?= h($dados['email']) ?>" placeholder="nome@exemplo.pt" maxlength="160" autocomplete="email" required aria-describedby="ajuda-email" class="peer w-full border border-borda p-3 transition placeholder:text-texto-suave focus:border-primaria focus:outline-none focus:ring-2 focus:ring-foco [&:user-valid]:border-sucesso [&:user-invalid]:border-erro">
              <small id="ajuda-email" class="invisible text-sm text-erro opacity-0 transition-opacity peer-[:user-invalid]:visible peer-[:user-invalid]:opacity-100">Formato esperado: nome@dominio.pt</small>
            </div>

            <!-- Telefone com indicativo do país -->
            <div class="group grid gap-1.5">
              <label for="cliente-telefone" class="text-sm font-bold text-texto-suave">Telefone</label>
              <div class="flex min-w-0 gap-2">
                <select id="cliente-indicativo" name="indicativo" aria-label="Indicativo do país" class="shrink-0 border border-borda bg-white p-3 transition focus:border-primaria focus:outline-none focus:ring-2 focus:ring-foco">
                  <?php foreach (INDICATIVOS as $pais => $indicativo): ?>
                    <option value="<?= $indicativo ?>" <?= $dados['indicativo'] === $indicativo ? 'selected' : '' ?>><?= $pais ?> <?= $indicativo ?></option>
                  <?php endforeach; ?>
                </select>
                <input type="tel" id="cliente-telefone" name="telefone" value="<?= h($dados['telefone']) ?>" placeholder="912345678" pattern="(9[1236][0-9]{7}|2[0-9]{8})" maxlength="15" inputmode="numeric" autocomplete="tel-national" aria-describedby="ajuda-telefone" class="w-full min-w-0 flex-1 border border-borda p-3 transition placeholder:text-texto-suave focus:border-primaria focus:outline-none focus:ring-2 focus:ring-foco [&:user-valid]:border-sucesso [&:user-invalid]:border-erro">
              </div>
              <small id="ajuda-telefone" class="invisible text-sm text-erro opacity-0 transition-opacity group-has-[:user-invalid]:visible group-has-[:user-invalid]:opacity-100">9 algarismos, a começar por 91, 92, 93, 96 ou 2 (ex: 912345678).</small>
            </div>

            <div class="grid gap-1.5">
              <label for="cliente-notas" class="text-sm font-bold text-texto-suave">Pedidos especiais (opcional)</label>
              <textarea id="cliente-notas" name="notas" rows="3" maxlength="500" placeholder="Ex: chegamos depois das 20h" class="w-full resize-y border border-borda p-3 transition placeholder:text-texto-suave focus:border-primaria focus:outline-none focus:ring-2 focus:ring-foco"><?= h($dados['notas']) ?></textarea>
            </div>

            <div class="grid gap-1.5">
              <label for="cliente-codigo" class="text-sm font-bold text-texto-suave">Código promocional (opcional)</label>
              <input type="text" id="cliente-codigo" name="codigo" value="<?= h($dados['codigo']) ?>" maxlength="20" autocomplete="off" class="w-full border border-borda p-3 uppercase focus:outline focus:outline-2 focus:outline-offset-1 focus:outline-primaria">
              <p class="text-xs leading-relaxed text-texto-suave">Já ficou connosco? Clientes habituais têm <?= DESCONTO_HABITUAL ?>% de desconto, aplicado automaticamente ao confirmar.</p>
            </div>

            <?php if ($erroReserva !== ''): ?>
              <p class="border border-erro bg-erro-fundo px-3 py-2.5 text-erro-escuro" role="alert"><?= h($erroReserva) ?></p>
            <?php endif; ?>

            <div class="flex flex-wrap items-center gap-3">
              <a href="reservar.php?<?= h(http_build_query($pesquisa)) ?>" class="border border-primaria px-5 py-3 text-sm tracking-wider text-primaria hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">VOLTAR AOS RESULTADOS</a>
              <button type="submit" class="border border-primaria bg-primaria px-5 py-3 text-sm tracking-wider text-white hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">CONFIRMAR RESERVA</button>
            </div>
          </form>
        </div>
      </section>

    <?php else: ?>

      <!-- 1. Pesquisa -->
      <section class="relative z-10 mx-auto -mt-20 max-w-screen-2xl px-4 pb-16 md:px-16 md:pb-24 lg:px-20 xl:px-28">
        <form action="reservar.php" method="get" class="grid gap-5 rounded-3xl border border-borda bg-white p-5 shadow-xl md:grid-cols-2 md:p-9 lg:grid-cols-[1fr_1fr_1fr_1.4fr]">
          <?php if ($idEscolhido && $entrada === ''): ?>
            <input type="hidden" name="alojamento" value="<?= $idEscolhido ?>">
            <?php if ($nomeConsultado !== ''): ?>
              <p class="text-sm text-texto-suave md:col-span-full">A consultar a disponibilidade de <strong class="text-primaria-escura"><?= h($nomeConsultado) ?></strong></p>
            <?php endif; ?>
          <?php endif; ?>

          <div class="flex flex-col gap-2.5">
            <label for="check-in" class="text-xs tracking-[0.3em] text-texto-suave">CHECK-IN</label>
            <input type="date" id="check-in" name="check_in" value="<?= h($entrada) ?>" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+1 year')) ?>" required class="<?= $classeCampo ?>">
          </div>

          <div class="flex flex-col gap-2.5">
            <label for="check-out" class="text-xs tracking-[0.3em] text-texto-suave">CHECK-OUT</label>
            <input type="date" id="check-out" name="check_out" value="<?= h($saida) ?>" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+1 year')) ?>" required class="<?= $classeCampo ?>">
          </div>

          <div class="flex flex-col gap-2.5">
            <label for="tipo-alojamento" class="text-xs tracking-[0.3em] text-texto-suave">TIPO</label>
            <select id="tipo-alojamento" name="tipo" data-maximos="<?= h(json_encode(MAXIMO_PESSOAS)) ?>" class="<?= $classeCampo ?>">
              <option value="">Todos</option>
              <option value="Quarto" <?= $tipo === 'Quarto' ? 'selected' : '' ?>>Quarto</option>
              <optgroup label="Apartamentos">
                <option value="apartamento" <?= $tipo === 'apartamento' ? 'selected' : '' ?>>Qualquer apartamento</option>
                <?php foreach (['T1', 'T2', 'T3', 'T4'] as $tipologia): ?>
                  <option value="<?= $tipologia ?>" <?= $tipo === $tipologia ? 'selected' : '' ?>><?= $tipologia ?></option>
                <?php endforeach; ?>
              </optgroup>
            </select>
          </div>

          <!-- Ocupação -->
          <div class="relative flex flex-col gap-2.5">
            <span class="text-xs tracking-[0.3em] text-texto-suave">OCUPAÇÃO</span>
            <button type="button" id="botao-ocupacao" aria-expanded="false" aria-controls="menu-ocupacao" class="relative min-h-[58px] w-full border border-borda bg-white py-2 pl-4 pr-11 text-left">
              <span class="mb-1 block text-xs text-texto-suave">Selecione a ocupação</span>
              <strong id="resumo-ocupacao" class="block text-sm font-normal"><?= $adultos ?> adultos · <?= $criancas ?> crianças · <?= $quartos ?> quarto(s)</strong>
              <span class="icone icone-abaixo absolute right-4 top-1/2 size-5 -translate-y-1/2 text-primaria" aria-hidden="true"></span>
            </button>

            <div id="menu-ocupacao" class="absolute right-0 top-full z-50 mt-2 hidden w-full border border-borda bg-white p-5 shadow-xl md:w-[430px] md:p-7 [&.aberto]:block">
              <?php foreach (['adultos' => ['Adultos', $adultos, 1, 8], 'criancas' => ['Crianças', $criancas, 0, 8], 'quartos' => ['Quartos', $quartos, 1, 4]] as $campo => [$rotulo, $valor, $minimo, $maximo]): ?>
                <div class="flex items-center justify-between py-3.5">
                  <label for="campo-<?= $campo ?>" class="text-lg"><?= $rotulo ?></label>
                  <div class="flex items-center gap-4">
                    <button type="button" data-campo="<?= $campo ?>" data-passo="-1" aria-label="Menos <?= mb_strtolower($rotulo) ?>" class="flex size-9 items-center justify-center border border-primaria bg-white text-primaria hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura"><span class="icone icone-menos" aria-hidden="true"></span></button>
                    <input type="number" id="campo-<?= $campo ?>" name="<?= $campo ?>" value="<?= $valor ?>" min="<?= $minimo ?>" max="<?= $maximo ?>" class="w-12 border-0 text-center text-lg">
                    <button type="button" data-campo="<?= $campo ?>" data-passo="1" aria-label="Mais <?= mb_strtolower($rotulo) ?>" class="flex size-9 items-center justify-center border border-primaria bg-white text-primaria hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura"><span class="icone icone-mais" aria-hidden="true"></span></button>
                  </div>
                </div>
                <?php if ($campo === 'criancas'): ?>
                  <p id="maximo-pessoas" class="text-xs text-texto-suave">Máximo de <?= MAXIMO_PESSOAS[$tipo] ?? 8 ?> pessoas (adultos e crianças).</p>
                <?php endif; ?>
              <?php endforeach; ?>
              <button type="button" id="confirmar-ocupacao" class="mt-4 w-full border border-primaria bg-primaria p-4 text-xs tracking-[0.3em] text-white hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura">OK</button>
            </div>
          </div>

          <button type="submit" class="mt-2.5 w-fit border border-primaria bg-primaria px-9 py-4 text-xs tracking-[0.3em] text-white transition hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura lg:col-span-full">PESQUISAR DISPONIBILIDADE</button>
        </form>
      </section>

      <!-- 2. Resultados -->
      <?php if ($erroPesquisa !== ''): ?>
        <p class="mx-auto mb-10 max-w-2xl border border-erro bg-erro-fundo px-4 py-3 text-center text-erro-escuro" role="alert"><?= h($erroPesquisa) ?></p>
      <?php endif; ?>
      <?php if ($entrada !== '' && validarDatas($entrada, $saida) === ''): ?>
        <section class="mx-auto max-w-screen-2xl px-4 pb-20 md:px-16 md:pb-16 lg:px-20 xl:px-28">
          <?php if (count($resultados) === 0): ?>
            <div class="rounded-3xl border border-borda bg-white p-8 text-center text-texto-suave">
              <h2 class="mb-3 font-['Georgia',serif] text-3xl text-primaria-escura">Não encontrámos alojamentos disponíveis.</h2>
              <p>Experimente outras datas ou altere o número de hóspedes.</p>
            </div>
          <?php else: ?>
            <p class="mb-3 text-xs tracking-[0.25em] text-primaria">ALOJAMENTOS DISPONÍVEIS</p>
            <h2 class="mb-8 font-['Georgia',serif] text-3xl text-primaria-escura md:text-4xl">Encontrámos estes alojamentos para si.</h2>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
              <?php foreach ($resultados as $alojamento): ?>
                <article class="flex flex-col overflow-hidden rounded-3xl border border-borda bg-white">
                  <img src="<?= h(ltrim($alojamento['imagem'], '/')) ?>" alt="<?= h($alojamento['nome']) ?>" width="800" height="600" loading="lazy" class="aspect-[16/10] w-full object-cover">
                  <div class="flex grow flex-col gap-1 px-6 pb-7 pt-6">
                    <p class="text-xs tracking-[0.2em] text-primaria"><?= h(mb_strtoupper($alojamento['tipologia'])) ?></p>
                    <h3 class="font-['Georgia',serif] text-2xl text-primaria-escura"><?= h($alojamento['nome']) ?></h3>
                    <span class="text-sm text-texto-suave">Até <?= plural($alojamento['capacidade'], 'hóspede', 'hóspedes') ?></span>
                    <p class="my-3 font-bold text-primaria-escura"><?= euros(calcularTotalPorEpoca($alojamento, $entrada, $saida)) ?> por <?= plural(calcularNoites($entrada, $saida), 'noite', 'noites') ?></p>
                    <a href="reservar.php?<?= h(http_build_query($pesquisa + ['alojamento' => $alojamento['id']])) ?>" class="mt-auto w-fit <?= $classeBotao ?>">RESERVAR</a>
                    <a href="alojamento.php?<?= h(http_build_query(['id' => $alojamento['id']] + $pesquisa)) ?>" class="mt-3 w-fit text-sm text-primaria underline transition-colors hover:text-acento">Ver detalhes</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>

    <?php endif; ?>

  </main>

<?php require __DIR__ . '/inc/rodape.php'; ?>