<x-app-layout>
    <figure class="p-4">
        <img width="320" height="200" src="{{ $aula->imagen_url }}" />
    </figure>
    <!-- php artisan storage:link -->
    <!-- storage/app/public -->
    <p>Nombre: {{ $aula->nombre }} </p>
    <p>Capacidad: {{ $aula->capacidad }}</p>
    <p>Fecha de inicio: {{ fecha_larga($aula->fecha_inicio) }}</p>
    <p>Fecha de fin: {{ fecha_larga($aula->fecha_fin) }} </p>
</x-app-layout>