<?php

namespace App\Http\Controllers;

use App\Models\Telefono;
use App\Models\Cliente;
use Illuminate\Http\Request;

class TelefonoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $id)
    {
        $telefonos = Telefono::all();
        return view('telefono.index') ->with('telefonos', $telefonos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('telefono.create');
    }

    public function crear(string $id)
    {
        $cliente = Cliente::find($id);
        return view('telefono.create')->with('codigocliente', $id);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $telefono = new Telefono();
        $telefono->codigocliente = $request->get('codigocliente');
        $telefono->numero = $request->get('numero');
        $telefono->save();
        return redirect('/cliente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cliente = Cliente::find($id);
        $telefonos = Telefono::all();
        return view('telefono.index')->with('telefonos', $telefonos) ->with('infoCliente', $cliente);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $telefono = Telefono::find($id);
        return view('telefono.edit')->with('telefono', $telefono);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $telefono = Telefono::find($id);
        $telefono->numero = $request->get('numero');
        $telefono->save();
        return redirect('/telefono');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $eliminado = Telefono::find($id);
        $eliminado->delete();
        return redirect('/telefono');
    }
}