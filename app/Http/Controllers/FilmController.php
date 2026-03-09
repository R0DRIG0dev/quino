<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.films.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.films.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'name'=>'required|string|max:225|unique:films,name',
            // 'name'=>'required|string|max:225|unique:films,name', //validar que no haya dos films con el mismo nombre
            'duration'=>'integer|min:1',
            'capacity'=>'integer|min:1',
            'regular_price'=>'numeric|min:0',
            'is_free'=>'in:1,0',
        ]);
        // agregamos al usuario logeado como el creador del Film
        $datosValidados['audit'] = auth()->id();
        $film = Film::create($datosValidados);

        //
        session()->flash('swal',[
            'icon' => 'success',
            'title'=> '¡Bien hecho!',
            'text' => 'La película se ha creado correctamente'
        ]);

        return redirect()->route('admin.films.index', $film);
    }

    /**
     * Display the specified resource.
     */
    public function show(Film $film)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Film $film)
    {
        return view('admin.films.edit',compact('film'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Film $film)
    {
        $datosValidados = $request->validate([
            'name'=>'required|string|max:225',
            'duration'=>'integer|min:1',
            'capacity'=>'integer|min:1',
            'regular_price'=>'numeric|min:0',
            'is_free'=>'in:1,0',
        ]);
        // agregamos al usuario logeado como el editor del Film
        $datosValidados['audit'] = auth()->id();
        $film->update($datosValidados);
        // notificacion de exito
        session()->flash('swal',[
            'icon' => 'success',
            'title'=> '¡Bien hecho!',
            'text' => 'La película se ha actualizado correctamente'
        ]);
        return redirect()->route('admin.films.index', $film);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Film $film)
    {
        $film->delete();
        return redirect()->route('admin.films.index');
    }
}
