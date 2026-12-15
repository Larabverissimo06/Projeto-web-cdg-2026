// Ícones
window.icone = function (nome, classe) {
    return '<span class="icone icone-' + nome + ' ' + classe + '" aria-hidden="true"></span>';
};

// Favoritos
window.favoritos = {
    lista: function () {
        try {
            return JSON.parse(localStorage.getItem("favoritos")) || [];
        } catch (erro) {
            return [];
        }
    },

    tem: function (id) {
        return this.lista().includes(Number(id));
    },

    alternar: function (id) {
        id = Number(id);
        let lista = this.lista();

        if (lista.includes(id)) {
            lista = lista.filter((item) => item !== id);
        } else {
            lista.push(id);
        }

        try {
            localStorage.setItem("favoritos", JSON.stringify(lista));
        } catch (erro) {}

        document.dispatchEvent(new Event("favoritos-mudaram"));
    }
};

// Botão de favorito (coração) de um alojamento
window.botaoFavorito = function (id) {
    const coracao = document.createElement("button");
    coracao.type = "button";
    coracao.className = "group/fav absolute right-4 top-4 flex size-11 items-center justify-center rounded-full bg-white/90 text-primaria-escura shadow-md transition hover:scale-110 aria-pressed:text-erro";
    coracao.innerHTML = window.icone("coracao", "size-6");

    function atualizarCoracao() {
        const guardado = window.favoritos.tem(id);
        coracao.setAttribute("aria-pressed", guardado);
        coracao.setAttribute("aria-label", guardado ? "Remover dos favoritos" : "Guardar nos favoritos");
    }

    coracao.addEventListener("click", function () {
        window.favoritos.alternar(id);
        atualizarCoracao();
    });

    atualizarCoracao();
    return coracao;
};

document.addEventListener("DOMContentLoaded", function () {

    // Abrir e fechar o menu de idiomas
    const botaoIdioma = document.getElementById("botao-idioma");
    const opcoesIdioma = document.getElementById("opcoes-idioma");

    if (botaoIdioma && opcoesIdioma) {

        botaoIdioma.addEventListener("click", function (evento) {
            evento.stopPropagation();

            const aberto = opcoesIdioma.classList.toggle("aberto");

            botaoIdioma.setAttribute("aria-expanded", aberto);
        });


        // Fechar o menu ao clicar fora dele
        document.addEventListener("click", function (evento) {

            if (!evento.target.closest(".seletor-idioma")) {
                opcoesIdioma.classList.remove("aberto");

                botaoIdioma.setAttribute("aria-expanded", "false");
            }
        });


        // Alterar o idioma selecionado
        opcoesIdioma.querySelectorAll("[data-idioma]").forEach(function (botao) {

            botao.addEventListener("click", function () {
                const idioma = botao.dataset.idioma;

                opcoesIdioma.classList.remove("aberto");

                botaoIdioma.setAttribute("aria-expanded", "false");

                if (
                    window.idiomas &&
                    typeof window.idiomas.mudar === "function"
                ) {
                    window.idiomas.mudar(idioma);
                } else {
                    console.warn("Não foi possível alterar o idioma.");
                }
            });
        });
    }
});