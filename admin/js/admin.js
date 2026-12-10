// JavaScript do admin. Cada parte só corre se a página tiver os elementos dela.


// Confirmação antes de apagar (formulários com data-apagar)
const caixa = document.querySelector('#confirmar-apagar');

if (caixa) {
  let formularioAEspera = null;

  document.querySelectorAll('form[data-apagar]').forEach(function (formulario) {
    formulario.addEventListener('submit', function (evento) {
      evento.preventDefault();
      formularioAEspera = formulario;
      caixa.querySelector('[data-nome]').textContent = formulario.dataset.apagar;
      caixa.showModal();
    });
  });

  caixa.querySelector('[data-confirmar]').addEventListener('click', function () {
    caixa.close();
    formularioAEspera.submit(); // submit() não volta a disparar o evento
  });

  caixa.querySelector('[data-cancelar]').addEventListener('click', function () {
    caixa.close();
  });
}


// Pré-visualização das fotografias escolhidas (nada é enviado)
document.querySelectorAll('[data-pre-visualizacao]').forEach(function (caixaPre) {
  const campo = document.getElementById(caixaPre.dataset.preVisualizacao);

  campo.addEventListener('change', function () {
    caixaPre.innerHTML = '';
    Array.from(campo.files).forEach(function (ficheiro) {
      const imagem = document.createElement('img');
      imagem.src = URL.createObjectURL(ficheiro);
      imagem.alt = ficheiro.name;
      imagem.className = 'h-20 w-28 border border-borda object-cover';
      caixaPre.append(imagem);
    });
  });
});


// Filtros das reservas: mudam ao escolher uma opção
document.querySelectorAll('form[data-filtros] select').forEach(function (lista) {
  lista.addEventListener('change', function () {
    lista.form.submit();
  });
});
