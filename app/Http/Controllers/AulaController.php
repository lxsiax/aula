<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use App\Http\Requests\StoreAulaRequest;
use App\Http\Requests\UpdateAulaRequest;
use Gate;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class AulaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('aulas.index', [
            'aulas' => Aula::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('aulas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAulaRequest $request)
    {
        Gate::authorize('admin');
        $datos = $request->validated();
        $aula = Aula::create($datos);
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $imagen_jpg = Image::read($file)->scale(null, 400)->toJpeg(80);
            $nombre = $aula->id . '.jpg';
            Storage::disk('public')->put(imagen_path_relativa($nombre), $imagen_jpg);
            $aula->imagen = $nombre;
            $aula->save();
        }


        return redirect()->route('aulas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Aula $aula)
    {
        Gate::authorize('admin');
        return view('aulas.show', [
            'aula' => $aula
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aula $aula)
    {
        return view('aulas.edit', [
            'aula' => $aula
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAulaRequest $request, Aula $aula)
    {

        $datos = $request->validated();
        $aula->update($datos);
        return redirect()->route('aulas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aula $aula)
    {
        $aula->delete();
        return redirect()->route('aulas.index');
    }
}
