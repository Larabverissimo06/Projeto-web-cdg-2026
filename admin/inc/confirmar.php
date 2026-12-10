<?php
// Caixa de confirmação para apagar. Os formulários de apagar levam data-apagar="o que se apaga".
?>
<dialog id="confirmar-apagar" aria-labelledby="confirmar-titulo"
        class="w-full max-w-md p-0 text-texto shadow-xl backdrop:bg-primaria-escura/60">
  <div class="p-6">
    <h2 id="confirmar-titulo" class="font-['Georgia',serif] text-2xl text-primaria-escura">Confirmar</h2>
    <p class="mt-3 text-texto-suave">
      Vai apagar <strong data-nome class="font-semibold text-texto"></strong>.
      Esta ação não pode ser desfeita.
    </p>
  </div>
  <div class="flex justify-end gap-3 border-t border-borda bg-fundo-alt px-6 py-4">
    <button type="button" data-cancelar autofocus
            class="border border-primaria bg-white px-4 py-2 text-xs tracking-widest text-primaria hover:bg-fundo focus:outline-none focus-visible:ring-2 focus-visible:ring-foco">
      CANCELAR
    </button>
    <button type="button" data-confirmar
            class="border border-erro-escuro bg-erro-escuro px-4 py-2 text-xs tracking-widest text-white hover:bg-erro focus:outline-none focus-visible:ring-2 focus-visible:ring-foco">
      APAGAR
    </button>
  </div>
</dialog>

