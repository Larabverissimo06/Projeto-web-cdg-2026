// Favoritos (guardados no localStorage) e menu de idiomas.

function lerFavoritos() {
  return JSON.parse(localStorage.getItem('favoritos')) || [];
}

function eFavorito(id) {
  return lerFavoritos().includes(Number(id));
}

// Junta o alojamento aos favoritos ou tira-o, se já lá estiver
function alternarFavorito(id) {
  const lista = lerFavoritos();
  const posicao = lista.indexOf(Number(id));

  if (posicao === -1) {
    lista.push(Number(id));
  } else {
    lista.splice(posicao, 1);
  }

  localStorage.setItem('favoritos', JSON.stringify(lista));
  document.dispatchEvent(new Event('favoritos-mudaram'));
}

// Botão do coração de um alojamento
function botaoFavorito(id) {
  const coracao = document.createElement('button');
  coracao.type = 'button';
  coracao.className = 'absolute right-4 top-4 flex size-11 items-center justify-center rounded-full bg-white/90 text-primaria-escura shadow-md transition hover:scale-110 aria-pressed:text-erro';
  coracao.innerHTML = '<span class="icone icone-coracao size-6" aria-hidden="true"></span>';

  function atualizar() {
    const guardado = eFavorito(id);
    coracao.setAttribute('aria-pressed', guardado);
    coracao.setAttribute('aria-label', traduzir(guardado ? 'Remover dos favoritos' : 'Guardar nos favoritos'));
  }

  coracao.addEventListener('click', () => {
    alternarFavorito(id);
    atualizar();
  });

  atualizar();
  return coracao;
}

// Abrir e fechar o menu de idiomas
const botaoIdioma = document.querySelector('#botao-idioma');
const opcoesIdioma = document.querySelector('#opcoes-idioma');

botaoIdioma.addEventListener('click', (evento) => {
  evento.stopPropagation();
  const aberto = opcoesIdioma.classList.toggle('aberto');
  botaoIdioma.setAttribute('aria-expanded', aberto);
});

// Clicar fora fecha-o
document.addEventListener('click', () => {
  opcoesIdioma.classList.remove('aberto');
  botaoIdioma.setAttribute('aria-expanded', 'false');
});
