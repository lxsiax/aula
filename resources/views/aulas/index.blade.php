<x-app-layout>
    <table class="table">
        <thead>
            <td>Nombre</td>
            <td>Capacidad</td>
            <td>Fecha de inicio</td>
            <td>Fecha de fin</td>
        </thead>
        <tbody>
            @foreach ($aulas as $aula)
                <tr>
                    <td><a href="{{ route('aulas.show', $aula) }}">{{ $aula->nombre }}</a></td>
                    <td>{{ $aula->capacidad }}</td>
                    <td>{{ fecha_larga($aula->fecha_inicio) }}</td>
                    <td>{{ fecha_larga($aula->fecha_fin) }}</td>
                    <td>
                        <form method="POST" action="{{ route('aulas.destroy', $aula) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-error">Eliminar</button>
                        </form>
                    </td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('aulas.edit', $aula) }}">
                            Editar
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a class="btn btn-primary m-3" href="{{ route('aulas.create') }}">Añadir nueva alta</a>
</x-app-layout>