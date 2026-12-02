@props(['titulo', 'periodo'])

<div class="topbar">

    <div>
        <h1>{{ $titulo }}</h1>
        <span>{{ $periodo }}</span>
    </div>

    <input
        type="text"
        placeholder="Buscar...">

</div>
