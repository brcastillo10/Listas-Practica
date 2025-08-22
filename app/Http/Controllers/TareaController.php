<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tareas=Tarea::all();
        return view('tareas.index', compact('tareas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Tarea $tarea)
    {
        $data = $request->validate([
           'titulo' => 'required|max:255',
           'descripcion'=>'nullable|string' 
        ]);

        Tarea::create($data);

        session()->flash('swal',[
            'title' => 'Exito Al Crear',
            'icon' => 'success',
            'draggable' => 'true'
        ]);

        return redirect()->route('tareas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarea $tarea)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tarea $tarea)
    {
        return view('tareas.edit', compact('tarea'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarea $tarea)
    {
        $data = $request->validate([
           'titulo' => 'required|max:255',
           'descripcion'=>'nullable|string' 
        ]);

        $tarea->update($data);
        session()->flash('swal',[
            'title' => 'Exito Actualizar',
            'icon' => 'success',
            'draggable' => 'true'
        ]);
        return redirect()->route('tareas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarea $tarea)
    {
        $tarea->delete();
        session()->flash('swal',[
            'title' => 'Exito Al Eliminar',
            'icon' => 'success',
            'draggable' => 'true'
        ]);
        return redirect()->route('tareas.index');
    }

    public function completar(Tarea $tarea){
        $tarea->completada = !$tarea->completada;
        $tarea->save();

        return redirect()->route('tareas.index');
    }
}
