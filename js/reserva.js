// Reservar: datas, ocupação e telefone.
(function () {

  // Datas: a saída tem de ser depois da entrada
  const checkIn = document.getElementById("check-in");
  const checkOut = document.getElementById("check-out");

  if (checkIn) {
    checkIn.addEventListener("change", function () {
      checkOut.min = checkIn.value;
      if (checkOut.value && checkOut.value <= checkIn.value) {
        checkOut.value = "";
      }
    });
  }

  // Ocupação: menu com − e +
  const botaoOcupacao = document.getElementById("botao-ocupacao");
  const menuOcupacao = document.getElementById("menu-ocupacao");
  const resumo = document.getElementById("resumo-ocupacao");

  if (botaoOcupacao) {
    function campo(nome) {
      return document.getElementById("campo-" + nome);
    }

    function escreverResumo() {
      resumo.textContent = campo("adultos").value + " adultos · " + campo("criancas").value + " crianças · " + campo("quartos").value + " quarto(s)";
    }

    // Máximo de pessoas por tipo (JSON vindo do PHP)
    const tipo = document.getElementById("tipo-alojamento");
    const maximos = JSON.parse(tipo.dataset.maximos);
    const avisoMaximo = document.getElementById("maximo-pessoas");

    function maximoPessoas() {
      return maximos[tipo.value] || 8;
    }

    function totalPessoas() {
      return Number(campo("adultos").value) + Number(campo("criancas").value);
    }

    // Acima do máximo tira crianças e depois adultos; desativa o "+"
    function aplicarMaximo() {
      while (totalPessoas() > maximoPessoas()) {
        const quem = Number(campo("criancas").value) > 0 ? "criancas" : "adultos";
        campo(quem).value = Number(campo(quem).value) - 1;
      }

      const cheio = totalPessoas() >= maximoPessoas();
      menuOcupacao.querySelectorAll('button[data-passo="1"]:not([data-campo="quartos"])').forEach(function (botao) {
        botao.disabled = cheio;
        botao.classList.toggle("opacity-40", cheio);
      });

      avisoMaximo.textContent = "Máximo de " + maximoPessoas() + " pessoas (adultos e crianças).";
      escreverResumo();
    }

    tipo.addEventListener("change", aplicarMaximo);

    function abrirOuFechar(abrir) {
      menuOcupacao.classList.toggle("aberto", abrir);
      botaoOcupacao.setAttribute("aria-expanded", abrir);
    }

    botaoOcupacao.addEventListener("click", function (evento) {
      evento.stopPropagation();
      abrirOuFechar(!menuOcupacao.classList.contains("aberto"));
    });

    menuOcupacao.querySelectorAll("button[data-campo]").forEach(function (botao) {
      botao.addEventListener("click", function () {
        const numero = campo(botao.dataset.campo);
        const novo = Number(numero.value) + Number(botao.dataset.passo);

        if (novo >= Number(numero.min) && novo <= Number(numero.max)) {
          numero.value = novo;
          aplicarMaximo();
        }
      });
    });

    menuOcupacao.addEventListener("input", aplicarMaximo);
    document.getElementById("confirmar-ocupacao").addEventListener("click", () => abrirOuFechar(false));

    // Fechar ao clicar fora do menu
    document.addEventListener("click", function (evento) {
      if (!menuOcupacao.contains(evento.target) && !botaoOcupacao.contains(evento.target)) {
        abrirOuFechar(false);
      }
    });

    aplicarMaximo();
  }

  // Telefone: a regra muda conforme o indicativo do país
  const indicativo = document.getElementById("cliente-indicativo");
  const telefone = document.getElementById("cliente-telefone");
  const ajudaTelefone = document.getElementById("ajuda-telefone");

  if (indicativo) {
    indicativo.addEventListener("change", function () {
      const portugal = indicativo.value === "+351";

      telefone.placeholder = portugal ? "912345678" : "";
      telefone.pattern = portugal ? "(9[1236][0-9]{7}|2[0-9]{8})" : "[0-9 ]{6,15}";
      ajudaTelefone.textContent = portugal
        ? "Só números, sem o indicativo (ex: 912345678)."
        : "Só números, entre 6 e 15 algarismos.";
    });
  }
})();