<?php

namespace App\Http\Controllers;

use App\Models\Afiliado;
use Illuminate\Http\Request;

class AfiliadosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $afiliados = Afiliado::all();
        return view('afiliado.index') ->with('afiliados', $afiliados);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('afiliado.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $afiliado = new Afiliado();
        $afiliado->nombre = $request->get('nombre');
        $afiliado->apellido = $request->get('apellido');
        $afiliado->direccion = $request->get('direccion');
        $afiliado->telefono = $request->get('telefono');
        $afiliado->saldo = $request->get('saldo');

        $afiliado->save();
        return redirect('/afiliado');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $afiliadoE = Afiliado::find($id);
        return view('afiliado.delete')->with('afiliadoE', $afiliadoE);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $afiliado = Afiliado::find($id);
        return view('afiliado.edit')->with('afiliadoE', $afiliado);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $afiliado = Afiliado::find($id);
        $afiliado->nombre = $request->get('nombre');
        $afiliado->apellido = $request->get('apellido');
        $afiliado->direccion = $request->get('direccion');
        $afiliado->telefono = $request->get('telefono');
        $afiliado->saldo = $request->get('saldo');
        $afiliado->save();
        return redirect('/afiliado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $eliminar = Afiliado::find($id);
        $eliminar->delete();
        return redirect('/afiliado');

    }
}