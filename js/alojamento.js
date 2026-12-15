// Visualizador das fotografias (setas, teclado e Esc).
(function () {
  const botoes = document.querySelectorAll("#galeria-fotografias button");
  const visualizador = document.getElementById("visualizador");
  const imagem = document.getElementById("visualizador-imagem");
  const legenda = document.getElementById("visualizador-legenda");
  let indiceAtual = 0;

  function mostrarFotografia() {
    const botao = botoes[indiceAtual];
    imagem.src = botao.dataset.src;
    imagem.alt = botao.dataset.legenda;
    legenda.textContent = botao.dataset.legenda + " - " + (indiceAtual + 1) + " / " + botoes.length;
  }

  function abrir(indice) {
    indiceAtual = indice;
    mostrarFotografia();
    visualizador.hidden = false;
    document.body.classList.add("overflow-hidden");
  }

  function fechar() {
    visualizador.hidden = true;
    document.body.classList.remove("overflow-hidden");
  }

  // Anterior / seguinte (volta ao início)
  function mudar(passo) {
    indiceAtual = (indiceAtual + passo + botoes.length) % botoes.length;
    mostrarFotografia();
  }

  botoes.forEach((botao, indice) => {
    botao.addEventListener("click", () => abrir(indice));
  });

  visualizador.querySelector(".visualizador-fechar").addEventListener("click", fechar);
  visualizador.querySelector(".anterior").addEventListener("click", () => mudar(-1));
  visualizador.querySelector(".seguinte").addEventListener("click", () => mudar(1));

  // Fechar ao clicar fora da fotografia
  visualizador.addEventListener("click", (evento) => {
    if (evento.target === visualizador) fechar();
  });

  document.addEventListener("keydown", (evento) => {
    if (visualizador.hidden) return;
    if (evento.key === "Escape") fechar();
    if (evento.key === "ArrowLeft") mudar(-1);
    if (evento.key === "ArrowRight") mudar(1);
  });
})();