<?php

namespace App\Http\Controllers;

use App\Models\Empleado;

use Illuminate\Http\Request;

class EmpleadosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleado::all();
        return view('empleados.index')->with('empleados', $empleados);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('empleados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
    $empleados = new Empleado();
    $empleados->codigo_empleado = $request->get('codigo_empleado');
    $empleados->nombre = $request->get('nombre');
    $empleados->apellido = $request->get('apellido');
    $empleados->telefono = $request->get('telefono');
    $empleados->direccion = $request->get('direccion');
    $empleados->cargo = $request->get('cargo');

    $empleados->save();

    return redirect('/empleado');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $empleado = Empleado::find($id);
        return view('empleados.delete')->with('empleado', $empleado);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $empleado = Empleado::find($id);
        return view('empleados.edit')->with('empleado', $empleado);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $empleados = Empleado::find($id);
        $empleados->codigo_empleado = $request->get('codigo_empleado');
        $empleados->nombre = $request->get('nombre');
        $empleados->apellido = $request->get('apellido');
        $empleados->telefono = $request->get('telefono');
        $empleados->direccion = $request->get('direccion');
    $empleados->cargo = $request->get('cargo');
        $empleados->save();
        return redirect('/empleado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $empleado = Empleado::find($id);
        $empleado->delete();
        return redirect('/empleado');
    }
}
