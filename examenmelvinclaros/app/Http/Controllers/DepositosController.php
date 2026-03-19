<?php

namespace App\Http\Controllers;

use App\Models\Deposito;
use Illuminate\Http\Request;

class DepositoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $depositos = Deposito::all();
        return view('deposito.index') ->with('depositos', $depositos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('deposito.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $deposito = new Deposito();
        $deposito->nombre = $request->get('nombre');
        $deposito->apellido = $request->get('apellido');
        $deposito->direccion = $request->get('direccion');
        $deposito->save();
        return redirect('/deposito');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $deposito = Deposito::find($id);
        return view('deposito.delete')->with('deposito', $deposito);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $deposito = Deposito::find($id);
        return view('deposito.edit')->with('deposito', $deposito);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $deposito = Deposito ::find($id);
        $deposito->nombre = $request->get('nombre');
        $deposito->apellido = $request->get('apellido');
        $deposito->direccion = $request->get('direccion');
        $deposito->save();
        return redirect('/deposito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $eliminar = Deposito::find($id);
        $eliminar->delete();
        return redirect('/deposito');

    }
}