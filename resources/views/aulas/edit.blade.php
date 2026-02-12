<x-app-layout>
    <form method="POST" action="{{ route('aulas.update', $aula) }}" class="form">
        @csrf
        @method('PUT')
        <label for="nombre">
            <span>Nombre: </span>
            <input type="text" class="input" name="nombre" id="nombre" value="{{ $aula->nombre }}">
        </label><br>
        <label for="capacidad">
            <span>Capacidad: </span>
            <input type="text" class="input" name="capacidad" id="capacidad" value="{{ $aula->capacidad}}">
        </label><br>
        <label for="fecha_inicio">
            <span>Fecha inicio: </span>
            <input type="date" class="input" name="fecha_inicio" id="fecha_inicio" value="{{ $aula->fecha_inicio->format('Y-m-d')}}">
        </label><br>
        <label for="fecha_fin">
            <span>Fecha fin: </span>
            <input type="date" class="input" name="fecha_fin" id="fecha_fin" value="{{ $aula->fecha_fin->format('Y-m-d')}}">
        </label><br>
        <button type="submit" class="btn btn-primary">Editar aula</button>
    </form>
</x-app-layout>