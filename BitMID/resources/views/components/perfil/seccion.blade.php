@props(['titulo', 'formId', 'accion', 'validarCancelar' => false])

<div class="section-header">
    <h2 class="section-title">{{ $titulo }}</h2>
    <button type="button" class="btn-section-edit" onclick="mostrarFormulario('{{ $formId }}')">✎ Editar</button>
</div>

<form id="{{ $formId }}" class="edit-form" action="{{ $accion }}" method="POST" style="display: none;">
    @csrf
    <div class="edit-grid">
        {{ $slot }}
    </div>

    <div class="edit-actions">
        <button type="button" class="btn-cancel" onclick="{{ $validarCancelar ? 'validarCancelarFormulario' : 'ocultarFormulario' }}('{{ $formId }}')">Cancelar</button>
        <button type="submit" class="btn-save">Guardar cambios</button>
    </div>
</form>

<div class="profile-grid">
    {{ $tarjetas }}
</div>
