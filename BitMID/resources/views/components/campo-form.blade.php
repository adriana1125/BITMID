@props([
    'label',
    'type' => 'text',
    'name' => '',
    'id' => null,
    'placeholder' => null,
    'required' => true,
    'value' => null,
    'claseCampo' => 'campo',
    'idCampo' => null,
    'estiloCampo' => null,
    'marcaRequerido' => false,
])

<div class="{{ $claseCampo }}" @if($idCampo) id="{{ $idCampo }}" @endif @if($estiloCampo) style="{{ $estiloCampo }}" @endif>
    <label @if($id) for="{{ $id }}" @endif>
        {{ $label }}@if($marcaRequerido) <span class="required-mark">*</span>@endif
    </label>

    @if($type === 'select')
        <select name="{{ $name }}" @if($id) id="{{ $id }}" @endif @required($required) {{ $attributes }}>
            {{ $slot }}
        </select>
    @elseif($type === 'textarea')
        <textarea name="{{ $name }}" @if($id) id="{{ $id }}" @endif @if($placeholder !== null) placeholder="{{ $placeholder }}" @endif @required($required) {{ $attributes }}>{{ $value ?? $slot }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" @if($id) id="{{ $id }}" @endif @if($placeholder !== null) placeholder="{{ $placeholder }}" @endif @if($value !== null) value="{{ $value }}" @endif @required($required) {{ $attributes }}>
    @endif
</div>
