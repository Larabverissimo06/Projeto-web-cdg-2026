// Alojamentos: filtros por tipo e favoritos.
(function () {
  const { t, aoMudar } = window.idiomas;

  const cartoes = document.querySelectorAll("#alojamentos-grid article[data-id]");
  const cartaoEspacos = document.getElementById("cartao-espacos-comuns");
  const botoes = document.querySelectorAll("#filtros button");
  const mensagem = document.getElementById("mensagem-lista");

  // Filtro vindo do endereço (ex.: alojamentos.php?tipo=Quarto)
  let filtro = new URLSearchParams(location.search).get("tipo") || "todos";

  // Coração dos favoritos em cada cartão
  cartoes.forEach((cartao) => {
    cartao.firstElementChild.appendChild(window.botaoFavorito(Number(cartao.dataset.id)));
  });

  function filtrar() {
    let visiveis = 0;

    botoes.forEach((botao) => {
      botao.setAttribute("aria-pressed", botao.dataset.filtro === filtro);
    });

    cartoes.forEach((cartao) => {
      const mostrar = filtro === "favoritos"
        ? window.favoritos.tem(cartao.dataset.id)
        : filtro === "todos" || cartao.dataset.tipologia === filtro;

      cartao.classList.toggle("hidden", !mostrar);
      if (mostrar) visiveis++;
    });

    cartaoEspacos.classList.toggle("hidden", filtro !== "Quarto");
    cartaoEspacos.classList.toggle("flex", filtro === "Quarto");

    mensagem.textContent = filtro === "favoritos" ? t("aloj.sem_favoritos") : t("aloj.vazio");
    mensagem.hidden = visiveis > 0;
  }

  botoes.forEach((botao) => {
    botao.addEventListener("click", () => {
      filtro = botao.dataset.filtro;
      filtrar();
    });
  });

  // Ao tirar um favorito, a lista de favoritos atualiza-se
  document.addEventListener("favoritos-mudaram", () => {
    if (filtro === "favoritos") filtrar();
  });

  aoMudar(filtrar);
  filtrar();
})();