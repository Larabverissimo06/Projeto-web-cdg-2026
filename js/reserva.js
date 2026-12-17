// Reservar: datas, ocupação (− e +) e telefone. A pesquisa e a reserva são feitas pelo PHP.
const entrada = document.querySelector('#check-in');
const saida = document.querySelector('#check-out');
const botaoOcupacao = document.querySelector('#botao-ocupacao');
const menuOcupacao = document.querySelector('#menu-ocupacao');
const indicativo = document.querySelector('#cliente-indicativo');

// A saída tem de ser depois da entrada
if (entrada) {
  entrada.addEventListener('change', () => {
    saida.min = entrada.value;
    if (saida.value && saida.value <= entrada.value) {
      saida.value = '';
    }
  });
}

// Ocupação
if (botaoOcupacao) {
  const tipo = document.querySelector('#tipo-alojamento');
  const maximos = JSON.parse(tipo.dataset.maximos); // vem do PHP: {"Quarto":4,"T1":4,...}
  const resumo = document.querySelector('#resumo-ocupacao');
  const avisoMaximo = document.querySelector('#maximo-pessoas');
  const adultos = document.querySelector('#campo-adultos');
  const criancas = document.querySelector('#campo-criancas');
  const quartos = document.querySelector('#campo-quartos');

  function atualizarOcupacao() {
    const maximo = maximos[tipo.value] || 8;

    // Acima do máximo, tira primeiro crianças e depois adultos
    while (Number(adultos.value) + Number(criancas.value) > maximo) {
      if (Number(criancas.value) > 0) criancas.value--;
      else adultos.value--;
    }

    // Cheio: o "+" dos adultos e das crianças fica desligado
    const cheio = Number(adultos.value) + Number(criancas.value) >= maximo;
    menuOcupacao.querySelectorAll('[data-passo="1"]:not([data-campo="quartos"])').forEach((botao) => {
      botao.disabled = cheio;
      botao.classList.toggle('opacity-40', cheio);
    });

    avisoMaximo.textContent = traduzir('Máximo de ' + maximo + ' pessoas (adultos e crianças).');
    resumo.textContent = traduzir(adultos.value + ' adultos · ' + criancas.value + ' crianças · ' + quartos.value + ' quarto(s)');
  }

  function abrirOcupacao(abrir) {
    menuOcupacao.classList.toggle('aberto', abrir);
    botaoOcupacao.setAttribute('aria-expanded', abrir);
  }

  botaoOcupacao.addEventListener('click', (evento) => {
    evento.stopPropagation();
    abrirOcupacao(!menuOcupacao.classList.contains('aberto'));
  });

  menuOcupacao.querySelectorAll('[data-campo]').forEach((botao) => {
    botao.addEventListener('click', () => {
      const campo = document.querySelector('#campo-' + botao.dataset.campo);
      const novo = Number(campo.value) + Number(botao.dataset.passo);

      if (novo >= Number(campo.min) && novo <= Number(campo.max)) {
        campo.value = novo;
        atualizarOcupacao();
      }
    });
  });

  tipo.addEventListener('change', atualizarOcupacao);
  menuOcupacao.addEventListener('input', atualizarOcupacao);
  document.querySelector('#confirmar-ocupacao').addEventListener('click', () => abrirOcupacao(false));

  // Clicar fora do menu fecha-o
  document.addEventListener('click', (evento) => {
    if (!menuOcupacao.contains(evento.target)) abrirOcupacao(false);
  });

  atualizarOcupacao();
}

// Telefone: a regra muda conforme o indicativo do país
if (indicativo) {
  const telefone = document.querySelector('#cliente-telefone');
  const ajudaTelefone = document.querySelector('#ajuda-telefone');

  indicativo.addEventListener('change', () => {
    const portugal = indicativo.value === '+351';

    telefone.placeholder = portugal ? '912345678' : '';
    telefone.pattern = portugal ? '(9[1236][0-9]{7}|2[0-9]{8})' : '[0-9 ]{6,15}';
    ajudaTelefone.textContent = traduzir(portugal
      ? '9 algarismos, a começar por 91, 92, 93, 96 ou 2 (ex: 912345678).'
      : 'Só números, entre 6 e 15 algarismos.');
  });
}
