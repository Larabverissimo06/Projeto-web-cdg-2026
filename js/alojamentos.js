// Alojamentos: filtros por tipo e favoritos (os cartões já vêm do PHP).
const cartoes = document.querySelectorAll('#alojamentos-grid article[data-id]');
const cartaoEspacos = document.querySelector('#cartao-espacos-comuns');
const botoesFiltro = document.querySelectorAll('#filtros button');
const mensagem = document.querySelector('#mensagem-lista');

// Filtro vindo do endereço (ex.: alojamentos.php?tipo=Quarto)
let filtro = new URLSearchParams(location.search).get('tipo') || 'todos';

// Coração dos favoritos em cada cartão
cartoes.forEach((cartao) => {
  cartao.firstElementChild.appendChild(botaoFavorito(cartao.dataset.id));
});

function filtrar() {
  let visiveis = 0;

  botoesFiltro.forEach((botao) => {
    botao.setAttribute('aria-pressed', botao.dataset.filtro === filtro);
  });

  cartoes.forEach((cartao) => {
    let mostrar;
    if (filtro === 'favoritos') {
      mostrar = eFavorito(cartao.dataset.id);
    } else {
      mostrar = filtro === 'todos' || cartao.dataset.tipologia === filtro;
    }

    cartao.classList.toggle('hidden', !mostrar);
    if (mostrar) visiveis++;
  });

  // O cartão dos espaços comuns só aparece nos quartos
  cartaoEspacos.classList.toggle('hidden', filtro !== 'Quarto');
  cartaoEspacos.classList.toggle('flex', filtro === 'Quarto');

  if (filtro === 'favoritos') {
    mensagem.textContent = traduzir('Ainda não tem favoritos. Toque no coração de um alojamento para o guardar.');
  } else {
    mensagem.textContent = traduzir('Não há alojamentos deste tipo.');
  }
  mensagem.hidden = visiveis > 0;
}

botoesFiltro.forEach((botao) => {
  botao.addEventListener('click', () => {
    filtro = botao.dataset.filtro;
    filtrar();
  });
});

// Ao tirar um favorito com o filtro "Favoritos" ligado, o cartão desaparece
document.addEventListener('favoritos-mudaram', () => {
  if (filtro === 'favoritos') filtrar();
});

filtrar();
