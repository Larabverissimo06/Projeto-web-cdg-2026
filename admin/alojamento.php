<?php
// Criar (alojamento.php) ou editar (alojamento.php?id=3) um alojamento.

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'alojamentos';

$campos = ['nome', 'tipologia', 'capacidade', 'quartos', 'preco_baixa', 'preco_media', 'preco_alta',
           'comodidades', 'descricao', 'descricao_en', 'detalhes', 'localizacao', 'link_mapa'];
$tipologias = ['Quarto', 'T1', 'T2', 'T3', 'T4'];

$dados      = array_fill_keys($campos, '');
$erros      = [];
$erroBd     = '';
$alojamento = null;

// Comodidades e características: uma por linha no formulário, lista JSON na base.
function linhasParaLista(string $texto): array
{
    $lista = [];
    foreach (explode("\n", $texto) as $linha) {
        if (trim($linha) !== '') {
            $lista[] = trim($linha);
        }
    }
    return $lista;
}
function jsonParaLinhas(string $json): string
{
    $lista = json_decode($json, true);
    return is_array($lista) ? implode("\n", $lista) : '';
}

function classesCampo(bool $temErro): string
{
    $base = 'w-full border p-2.5 text-texto focus:border-primaria focus:outline-none focus-visible:ring-2 focus-visible:ring-foco';
    return $base . ($temErro ? ' border-erro bg-erro-fundo' : ' border-borda bg-white');
}

function erroCampo(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return '';
    }
    return '<p id="erro-' . $campo . '" class="mt-1 text-sm text-erro-escuro">' . htmlspecialchars($erros[$campo]) . '</p>';
}

// Erro junto do campo (também para leitores de ecrã).
function ariaErro(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? 'aria-invalid="true" aria-describedby="erro-' . $campo . '"' : '';
}

$aEditar = isset($_GET['id']);
$id = $aEditar ? filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;

try {
    require __DIR__ . '/inc/ligacao.php';

    if ($aEditar && $id !== false) {
        $consulta = $bd->prepare('SELECT a.*, (SELECT COUNT(*) FROM fotografias_alojamento f WHERE f.alojamento_id = a.id) AS total_fotos
                                  FROM alojamentos a WHERE a.id = :id');
        $consulta->execute(['id' => $id]);
        $alojamento = $consulta->fetch() ?: null;
    }
} catch (RuntimeException $e) {
    $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
}

$naoEncontrado = ($aEditar && $erroBd === '' && $alojamento === null);
if ($naoEncontrado) {
    http_response_code(404);
}

$mostrarFormulario = ($erroBd === '' && !$naoEncontrado);

if ($mostrarFormulario) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        if ($aEditar) {
            foreach ($campos as $campo) {
                $dados[$campo] = (string) ($alojamento[$campo] ?? '');
            }
            $dados['preco_baixa'] = (string) ($alojamento['preco_baixa'] ?? $alojamento['preco_noite']);
            $dados['preco_media'] = (string) ($alojamento['preco_media'] ?? $alojamento['preco_noite']);
            $dados['preco_alta']  = (string) ($alojamento['preco_alta'] ?? $alojamento['preco_noite']);
            $dados['comodidades'] = jsonParaLinhas($alojamento['comodidades']);
            $dados['detalhes']    = jsonParaLinhas($alojamento['detalhes']);
        } else {
            $dados['tipologia'] = 'T2';
        }
    } else {
        foreach ($campos as $campo) {
            $dados[$campo] = trim($_POST[$campo] ?? '');
        }

        if ($dados['nome'] === '') {
            $erros['nome'] = 'Indique o nome.';
        } elseif (mb_strlen($dados['nome']) > 120) {
            $erros['nome'] = 'O nome tem no máximo 120 caracteres.';
        }

        if (!in_array($dados['tipologia'], $tipologias, true)) {
            $erros['tipologia'] = 'Escolha a tipologia.';
        }

        $capacidade = filter_var($dados['capacidade'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 8]]);
        if ($capacidade === false) {
            $erros['capacidade'] = 'Indique um número de hóspedes entre 1 e 8.';
        }

        $quartos = filter_var($dados['quartos'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
        if ($quartos === false) {
            $erros['quartos'] = 'Indique um número de quartos entre 1 e 10.';
        }

        $precos = [];
        foreach (['preco_baixa', 'preco_media', 'preco_alta'] as $campo) {
            $precos[$campo] = filter_var(str_replace(',', '.', $dados[$campo]), FILTER_VALIDATE_FLOAT);
            if ($precos[$campo] === false || $precos[$campo] <= 0) {
                $erros[$campo] = 'Indique um preço maior do que 0 (ex.: 85 ou 85,50).';
            }
        }

        if ($dados['link_mapa'] !== '' && !filter_var($dados['link_mapa'], FILTER_VALIDATE_URL)) {
            $erros['link_mapa'] = 'Indique um endereço completo, a começar por https://';
        }

        if (count($erros) === 0) {
            $valores = [
                'nome'         => $dados['nome'],
                'tipologia'    => $dados['tipologia'],
                'tipo'         => $dados['tipologia'] === 'Quarto' ? 'quarto' : 'apartamento',
                'capacidade'   => $capacidade,
                'quartos'      => $quartos,
                'preco_noite'  => $precos['preco_baixa'],
                'preco_baixa'  => $precos['preco_baixa'],
                'preco_media'  => $precos['preco_media'],
                'preco_alta'   => $precos['preco_alta'],
                'comodidades'  => json_encode(linhasParaLista($dados['comodidades']), JSON_UNESCAPED_UNICODE),
                'descricao'    => $dados['descricao'],
                'descricao_en' => $dados['descricao_en'],
                'detalhes'     => json_encode(linhasParaLista($dados['detalhes']), JSON_UNESCAPED_UNICODE),
                'localizacao'  => $dados['localizacao'],
                'link_mapa'    => $dados['link_mapa'],
            ];

            try {
                if ($aEditar) {
                    $sql = 'UPDATE alojamentos
                            SET nome = :nome, tipologia = :tipologia, tipo = :tipo, capacidade = :capacidade, quartos = :quartos,
                                preco_noite = :preco_noite, preco_baixa = :preco_baixa, preco_media = :preco_media, preco_alta = :preco_alta,
                                comodidades = :comodidades, descricao = :descricao, descricao_en = :descricao_en,
                                detalhes = :detalhes, localizacao = :localizacao, link_mapa = :link_mapa
                            WHERE id = :id';
                    $valores['id'] = $id;
                    $mensagem = 'Alojamento "' . $dados['nome'] . '" atualizado.';
                } else {
                    // A capa será a primeira fotografia carregada.
                    $sql = "INSERT INTO alojamentos (nome, tipologia, tipo, capacidade, quartos, imagem,
                                                     preco_noite, preco_baixa, preco_media, preco_alta,
                                                     comodidades, descricao, descricao_en, detalhes, localizacao, link_mapa)
                            VALUES (:nome, :tipologia, :tipo, :capacidade, :quartos, '',
                                    :preco_noite, :preco_baixa, :preco_media, :preco_alta,
                                    :comodidades, :descricao, :descricao_en, :detalhes, :localizacao, :link_mapa)";
                    $mensagem = 'Alojamento "' . $dados['nome'] . '" criado. Pode agora carregar as fotografias.';
                }

                $consulta = $bd->prepare($sql);
                $consulta->execute($valores);

                $_SESSION['flash'] = $mensagem;
                header('Location: ' . ($aEditar ? 'alojamentos.php' : 'galeria.php?id=' . $bd->lastInsertId()));
                exit;
            } catch (PDOException $e) {
                // 23000: nome repetido (UNIQUE).
                if ($e->getCode() === '23000') {
                    $erros['nome'] = 'Já existe um alojamento com este nome.';
                } else {
                    $erroBd = 'Não foi possível gravar. ' . $e->getMessage();
                }
            }
        }
    }
}

$titulo = $aEditar ? 'Editar alojamento' : 'Novo alojamento';
$classesRotulo = 'mb-1.5 block text-sm text-texto-suave';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<?php require __DIR__ . '/inc/cabeca.php'; ?>
<body class="bg-fundo font-['Arial',sans-serif] text-texto">

  <?php require __DIR__ . '/inc/topo.php'; ?>

  <main id="conteudo" class="mx-auto max-w-[1200px] px-4 pb-20 pt-8 md:px-6">
    <div>

      <?php require __DIR__ . '/inc/menu.php'; ?>

      <h1 class="text-2xl font-bold text-primaria-escura">
        <?= $aEditar && $alojamento ? htmlspecialchars($alojamento['nome']) : $titulo ?>
      </h1>
      <p class="mt-1 text-sm">
        <a href="alojamentos.php" class="text-primaria hover:underline">← Voltar aos alojamentos</a>
        <?php if ($aEditar && $alojamento): ?>
          <span class="text-texto-suave">·</span>
          <a href="galeria.php?id=<?= $alojamento['id'] ?>" class="text-primaria hover:underline">Fotografias (<?= $alojamento['total_fotos'] ?>)</a>
        <?php endif; ?>
      </p>

      <?php require __DIR__ . '/inc/mensagens.php'; ?>

      <?php if ($naoEncontrado): ?>
        <p class="mt-8 border border-borda bg-white px-4 py-3" role="alert">
          Alojamento não encontrado. Pode ter sido apagado, ou o endereço está incompleto.
        </p>

      <?php elseif ($mostrarFormulario): ?>
        <?php if (count($erros) > 0): ?>
          <p class="mt-6 border border-erro bg-erro-fundo px-4 py-3 text-sm text-erro-escuro" role="alert">
            Corrija os campos assinalados.
          </p>
        <?php endif; ?>

        <!-- novalidate: os erros vêm do PHP, junto de cada campo -->
        <form action="alojamento.php<?= $aEditar ? '?id=' . $id : '' ?>" method="post" novalidate
              class="mt-6 grid gap-5 border border-borda bg-white p-6 sm:grid-cols-2 lg:grid-cols-3">

          <div class="sm:col-span-2">
            <label for="nome" class="<?= $classesRotulo ?>">Nome</label>
            <input type="text" id="nome" name="nome" maxlength="120" value="<?= htmlspecialchars($dados['nome']) ?>"
                   class="<?= classesCampo(isset($erros['nome'])) ?>" <?= ariaErro($erros, 'nome') ?>>
            <?= erroCampo($erros, 'nome') ?>
          </div>

          <div>
            <label for="tipologia" class="<?= $classesRotulo ?>">Tipologia</label>
            <select id="tipologia" name="tipologia" class="<?= classesCampo(isset($erros['tipologia'])) ?>" <?= ariaErro($erros, 'tipologia') ?>>
              <?php foreach ($tipologias as $t): ?>
                <option value="<?= $t ?>" <?= $dados['tipologia'] === $t ? 'selected' : '' ?>><?= $t ?></option>
              <?php endforeach; ?>
            </select>
            <?= erroCampo($erros, 'tipologia') ?>
          </div>

          <div>
            <label for="capacidade" class="<?= $classesRotulo ?>">Capacidade (hóspedes)</label>
            <input type="number" id="capacidade" name="capacidade" min="1" max="8" value="<?= htmlspecialchars($dados['capacidade']) ?>"
                   class="<?= classesCampo(isset($erros['capacidade'])) ?>" <?= ariaErro($erros, 'capacidade') ?>>
            <?= erroCampo($erros, 'capacidade') ?>
          </div>

          <div>
            <label for="quartos" class="<?= $classesRotulo ?>">Quartos</label>
            <input type="number" id="quartos" name="quartos" min="1" max="10" value="<?= htmlspecialchars($dados['quartos']) ?>"
                   class="<?= classesCampo(isset($erros['quartos'])) ?>" <?= ariaErro($erros, 'quartos') ?>>
            <?= erroCampo($erros, 'quartos') ?>
          </div>

          <div class="hidden lg:block"></div>

          <?php foreach (['preco_baixa' => 'Época baixa', 'preco_media' => 'Época média', 'preco_alta' => 'Época alta'] as $campo => $rotulo): ?>
            <div>
              <label for="<?= $campo ?>" class="<?= $classesRotulo ?>"><?= $rotulo ?> (€ / noite)</label>
              <input type="text" id="<?= $campo ?>" name="<?= $campo ?>" inputmode="decimal" value="<?= htmlspecialchars($dados[$campo]) ?>"
                     class="<?= classesCampo(isset($erros[$campo])) ?>" <?= ariaErro($erros, $campo) ?>>
              <?= erroCampo($erros, $campo) ?>
            </div>
          <?php endforeach; ?>

          <div class="sm:col-span-2 lg:col-span-3">
            <label for="descricao" class="<?= $classesRotulo ?>">Descrição (português)</label>
            <textarea id="descricao" name="descricao" rows="4" class="<?= classesCampo(false) ?>"><?= htmlspecialchars($dados['descricao']) ?></textarea>
          </div>

          <div class="sm:col-span-2 lg:col-span-3">
            <label for="descricao_en" class="<?= $classesRotulo ?>">Descrição (inglês)</label>
            <textarea id="descricao_en" name="descricao_en" rows="4" class="<?= classesCampo(false) ?>"><?= htmlspecialchars($dados['descricao_en']) ?></textarea>
          </div>

          <div class="sm:col-span-1 lg:col-span-1">
            <label for="comodidades" class="<?= $classesRotulo ?>">Comodidades (uma por linha)</label>
            <textarea id="comodidades" name="comodidades" rows="6" class="<?= classesCampo(false) ?>"><?= htmlspecialchars($dados['comodidades']) ?></textarea>
          </div>

          <div class="sm:col-span-1 lg:col-span-2">
            <label for="detalhes" class="<?= $classesRotulo ?>">Características adicionais (uma por linha)</label>
            <textarea id="detalhes" name="detalhes" rows="6" placeholder="Ex.: 2 camas de casal&#10;2.º andar sem elevador&#10;Vista para o mar"
                      class="<?= classesCampo(false) ?>"><?= htmlspecialchars($dados['detalhes']) ?></textarea>
          </div>

          <div class="sm:col-span-2 lg:col-span-3">
            <label for="localizacao" class="<?= $classesRotulo ?>">Localização / morada</label>
            <input type="text" id="localizacao" name="localizacao" value="<?= htmlspecialchars($dados['localizacao']) ?>"
                   class="<?= classesCampo(false) ?>">
          </div>

          <div class="sm:col-span-2 lg:col-span-3">
            <label for="link_mapa" class="<?= $classesRotulo ?>">Ligação ao Google Maps</label>
            <input type="url" id="link_mapa" name="link_mapa" placeholder="https://www.google.com/maps/..." value="<?= htmlspecialchars($dados['link_mapa']) ?>"
                   class="<?= classesCampo(isset($erros['link_mapa'])) ?>" <?= ariaErro($erros, 'link_mapa') ?>>
            <?= erroCampo($erros, 'link_mapa') ?>
          </div>

          <div class="flex flex-wrap items-center gap-4 sm:col-span-2 lg:col-span-3">
            <button type="submit" class="border border-primaria bg-primaria px-6 py-3 text-xs tracking-[0.2em] text-white transition-colors hover:border-acento-claro hover:bg-acento-claro hover:text-primaria-escura focus:outline-none focus-visible:ring-2 focus-visible:ring-foco">
              <?= $aEditar ? 'GUARDAR ALTERAÇÕES' : 'CRIAR ALOJAMENTO' ?>
            </button>
            <a href="alojamentos.php" class="text-sm text-primaria hover:underline">Cancelar</a>
          </div>
        </form>
      <?php endif; ?>

    </div>
  </main>

</body>
</html>
