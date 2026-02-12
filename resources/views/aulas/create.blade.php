<x-app-layout>
    <form method="POST" action="{{ route('aulas.store') }}" class="form" enctype="multipart/form-data">
        @csrf
        <label for="imagen">
            <span>Imagen: </span>
            <input type="file" class="input" name="imagen" id="imagen">
        </label><br>
        <label for="nombre">
            <span>Nombre: </span>
            <input type="text" class="input" name="nombre" id="nombre">
        </label><br>
        <label for="capacidad">
            <span>Capacidad: </span>
            <input type="text" class="input" name="capacidad" id="capacidad">
        </label><br>
        <label for="fecha_inicio">
            <span>Fecha inicio: </span>
            <input type="date" class="input" name="fecha_inicio" id="fecha_inicio">
        </label><br>
        <label for="fecha_fin">
            <span>Fecha fin: </span>
            <input type="date" class="input" name="fecha_fin" id="fecha_fin">
        </label><br>
        <button type="submit" class="btn btn-primary">Añadir aula</button>
    </form>
</x-app-layout>