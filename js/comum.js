// Favoritos (guardados no localStorage) e menu de idiomas.

const favoritos = {
  lista() {
    return JSON.parse(localStorage.getItem('favoritos')) || [];
  },

  tem(id) {
    return this.lista().includes(Number(id));
  },

  alternar(id) {
    id = Number(id);
    let lista = this.lista();

    if (lista.includes(id)) {
      lista = lista.filter((item) => item !== id);
    } else {
      lista.push(id);
    }

    localStorage.setItem('favoritos', JSON.stringify(lista));
    document.dispatchEvent(new Event('favoritos-mudaram'));
  },
};

// Botão do coração de um alojamento
function botaoFavorito(id) {
  const coracao = document.createElement('button');
  coracao.type = 'button';
  coracao.className = 'absolute right-4 top-4 flex size-11 items-center justify-center rounded-full bg-white/90 text-primaria-escura shadow-md transition hover:scale-110 aria-pressed:text-erro';
  coracao.innerHTML = '<span class="icone icone-coracao size-6" aria-hidden="true"></span>';

  function atualizar() {
    const guardado = favoritos.tem(id);
    coracao.setAttribute('aria-pressed', guardado);
    coracao.setAttribute('aria-label', traduzir(guardado ? 'Remover dos favoritos' : 'Guardar nos favoritos'));
  }

  coracao.addEventListener('click', () => {
    favoritos.alternar(id);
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
