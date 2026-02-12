<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\Aula;
use Livewire\Attributes\Computed;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;

new class extends Component {
    public ?Aula $aula = null;

    public bool $verForm = false;

    public bool $esCrear = true;

    #[Validate('required|max:255')]
    public string $nombre = '';

    #[Validate('required')]
    public int $capacidad = 0;

    #[Validate('required')]
    public string $fecha_inicio = '';

    #[Validate('required')]
    public string $fecha_fin = '';

    #[Computed()]
    public function aulas()
    {
        return Aula::all();
    }

    public function resetForm()
    {
        $this->aula = null;
        $this->verForm = false;
        $this->esCrear = true;
        $this->nombre = '';
        $this->capacidad = 0;
        $this->fecha_inicio = '';
        $this->fecha_fin = '';
    }

    public function borrar($id)
    {
        $aula = Aula::findOrFail($id);
        $aula->delete();
    }

    public function editar($id)
    {
        Gate::authorize('admin');
        $this->verForm = true;
        $this->esCrear = false;
        $aula = Aula::findOrFail($id);
        $this->aula = $aula;
        $this->nombre = $aula->nombre;
        $this->capacidad = $aula->capacidad;
        $this->fecha_inicio = $aula->fecha_inicio->format('Y-m-d');
        $this->fecha_fin = $aula->fecha_fin->format('Y-m-d');
    }

    public function crear()
    {
        Gate::authorize('admin');
        $this->resetForm();
        $this->verForm = true;
    }

    public function createUpdate()
    {
        Gate::authorize('admin');
        $this->validate();
        if ($this->aula == null) {
            Aula::create([
                'nombre' => $this->nombre,
                'capacidad' => $this->capacidad,
                'fecha_inicio' => Carbon::parse($this->fecha_inicio),
                'fecha_fin' => Carbon::parse($this->fecha_fin)
            ]);
        } else {
            $this->aula->nombre = $this->nombre;
            $this->aula->capacidad = $this->capacidad;
            $this->aula->fecha_inicio = Carbon::parse($this->fecha_inicio);
            $this->aula->fecha_fin = Carbon::parse($this->fecha_fin);
            $this->aula->save();
        }
        $this->resetForm();
    }

};
?>

<div>
    <table class="table">
        <thead>
            <td>Nombre</td>
            <td>Capacidad</td>
            <td>Fecha de inicio</td>
            <td>Fecha de fin</td>
        </thead>
        <tbody>
            @foreach ($this->aulas as $aula)
                <tr>
                    <td>{{ $aula->nombre }}</td>
                    <td>{{ $aula->capacidad }}</td>
                    <td>{{ fecha_larga($aula->fecha_inicio) }}</td>
                    <td>{{ fecha_larga($aula->fecha_fin) }}</td>
                    <td>
                        @can('admin')
                                <button wire:click="borrar({{ $aula->id }})" class="btn btn-error">Eliminar</button>
                            </td>
                            <td>
                                <button wire:click="editar({{ $aula->id }})" class="btn btn-primary">Editar</button>
                            </td>
                        @endcan
                </tr>
            @endforeach
        </tbody>
    </table>
    @can('admin')
    <button class="btn btn-primary m-3" wire:click="crear">{{$esCrear ? 'Crear ' : 'Editar '}} aula</button>
    @endcan
    <div class="{{ $verForm ? '' : 'invisible' }}">
        <h3>{{ $esCrear ? 'Crear' : 'Editar' }} aula</h3>
        <form class="form" wire:submit.prevent="createUpdate">
            <label for="nombre">
                <span>Nombre: </span>
                <input type="text" class="input" wire:model="nombre">
            </label><br>
            <label for="capacidad">
                <span>Capacidad: </span>
                <input type="text" class="input" wire:model="capacidad">
            </label><br>
            <label for="fecha_inicio">
                <span>Fecha inicio: </span>
                <input type="date" class="input" wire:model="fecha_inicio">
            </label><br>
            <label for="fecha_fin">
                <span>Fecha fin: </span>
                <input type="date" class="input" wire:model="fecha_fin">
            </label><br>
            <button class="btn btn-primary">{{$esCrear ? 'Crear' : 'Editar'}} aula</button>
            <button class="btn btn-error" wire:click="resetForm">Cancelar</button>
        </form>
    </div>
</div>