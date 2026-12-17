// Avaliações: clicar numa barra mostra só as avaliações com essas estrelas.
const barras = document.querySelectorAll('#barras-avaliacoes button');
const comentarios = document.querySelectorAll('#lista-avaliacoes li');
let estrelasEscolhidas = 0; // 0 = todas

function mostrarEstrelas(estrelas) {
  estrelasEscolhidas = estrelas;

  comentarios.forEach((comentario) => {
    const mostrar = estrelas === 0 || Number(comentario.dataset.estrelas) === estrelas;
    comentario.classList.toggle('hidden', !mostrar);
  });

  barras.forEach((barra) => {
    barra.setAttribute('aria-pressed', Number(barra.dataset.estrelas) === estrelas);
  });
}

barras.forEach((barra) => {
  barra.addEventListener('click', () => {
    const estrelas = Number(barra.dataset.estrelas);
    // Clicar outra vez na mesma barra volta a mostrar todas
    mostrarEstrelas(estrelasEscolhidas === estrelas ? 0 : estrelas);
  });
});
