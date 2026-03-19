<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $clientes = Cliente::all();
        return view('cliente.index')->with('clientes', $clientes);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cliente.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $cliente = new Cliente();
        $cliente->codigoCliente = $request->get('codigoCliente');
        $cliente->nombreCliente = $request->get('nombreCliente');
        $cliente->apellidoCliente = $request->get('apellidoCliente');
        $cliente->ciudadCliente = $request->get('ciudadCliente');
        $cliente->save();

        return redirect('/cliente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        //
        $cliente = Cliente::find($id);
        return view('cliente.delete')->with('cliente', $cliente);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cliente = Cliente::find($id);
        return view('cliente.edit')->with('cliente', $cliente);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cliente = Cliente::find($id);
        $cliente->codigoCliente = $request->get('codigoCliente');
        $cliente->nombreCliente = $request->get('nombreCliente');
        $cliente->apellidoCliente = $request->get('apellidoCliente');
        $cliente->ciudadCliente = $request->get('ciudadCliente');
        $cliente->save();
        return redirect('/cliente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cliente = Cliente::find($id);
        $cliente->delete();
        return redirect('/cliente');
    }
}