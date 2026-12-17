// Visualizador das fotografias da galeria (setas, teclado e Esc).
const fotografias = document.querySelectorAll('#galeria-fotografias button');
const visualizador = document.querySelector('#visualizador');
const imagemGrande = document.querySelector('#visualizador-imagem');
const legenda = document.querySelector('#visualizador-legenda');
let atual = 0;

function mostrarFotografia() {
  const fotografia = fotografias[atual];
  const texto = traduzir(fotografia.dataset.legenda);

  imagemGrande.src = fotografia.dataset.src;
  imagemGrande.alt = texto;
  legenda.textContent = texto + ' - ' + (atual + 1) + ' / ' + fotografias.length;
}

function abrir(indice) {
  atual = indice;
  mostrarFotografia();
  visualizador.hidden = false;
  document.body.classList.add('overflow-hidden');
}

function fechar() {
  visualizador.hidden = true;
  document.body.classList.remove('overflow-hidden');
}

// Anterior ou seguinte (depois da última volta à primeira)
function andar(passo) {
  atual = (atual + passo + fotografias.length) % fotografias.length;
  mostrarFotografia();
}

fotografias.forEach((fotografia, indice) => {
  fotografia.addEventListener('click', () => abrir(indice));
});

document.querySelector('#visualizador-fechar').addEventListener('click', fechar);
document.querySelector('#visualizador-anterior').addEventListener('click', () => andar(-1));
document.querySelector('#visualizador-seguinte').addEventListener('click', () => andar(1));

// Clicar fora da fotografia fecha
visualizador.addEventListener('click', (evento) => {
  if (evento.target === visualizador) fechar();
});

document.addEventListener('keydown', (evento) => {
  if (visualizador.hidden) return;
  if (evento.key === 'Escape') fechar();
  if (evento.key === 'ArrowLeft') andar(-1);
  if (evento.key === 'ArrowRight') andar(1);
});
