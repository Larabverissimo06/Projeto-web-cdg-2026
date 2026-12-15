// Avaliações: filtrar por estrelas ao clicar numa barra.
(function () {
  const botoes = document.querySelectorAll("#barras-avaliacoes button");
  const avaliacoes = document.querySelectorAll("#lista-avaliacoes li");
  let filtro = 0; // 0 = todas

  function mostrar(estrelas) {
    filtro = estrelas;

    avaliacoes.forEach((avaliacao) => {
      const mostrar = filtro === 0 || Number(avaliacao.dataset.estrelas) === filtro;
      avaliacao.classList.toggle("hidden", !mostrar);
    });

    botoes.forEach((botao) => {
      botao.setAttribute("aria-pressed", Number(botao.dataset.estrelas) === filtro);
    });
  }

  botoes.forEach((botao) => {
    botao.addEventListener("click", () => {
      const estrelas = Number(botao.dataset.estrelas);
      // Clicar outra vez na mesma barra volta a mostrar todas
      mostrar(filtro === estrelas ? 0 : estrelas);
    });
  });
})();