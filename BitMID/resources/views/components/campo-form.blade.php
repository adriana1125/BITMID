<div 
@props([
    'label',
    'type' => 'text',
    'name' => '',
    'placeholder' => ''
])

<div class="campo">
    <label>{{ $label }}</label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        required>
</div>
