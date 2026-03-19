<?php

namespace App\Http\Controllers;

use App\Models\Retiro;
use Illuminate\Http\Request;

class RetirosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $retiros = Retiro::all();
        return view('retiro.index') ->with('retiros', $retiros);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('retiro.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $retiro = new Retiro();
        $retiro->nombre = $request->get('nombre');
        $retiro->apellido = $request->get('apellido');
        $retiro->direccion = $request->get('direccion');
        $retiro->save();
        return redirect('/retiro');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $retiro = Retiro::find($id);
        return view('retiro.delete')->with('retiro', $retiro);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $retiro = Retiro::find($id);
        return view('retiro.edit')->with('retiro', $retiro);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $retiro = Retiro ::find($id);
        $retiro->nombre = $request->get('nombre');
        $retiro->apellido = $request->get('apellido');
        $retiro->direccion = $request->get('direccion');
        $retiro->save();
        return redirect('/retiro');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $eliminar = Retiro::find($id);
        $eliminar->delete();
        return redirect('/retiro');

    }
}