<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dolar;

class DolarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dolar = Dolar::findOrFail($id);

        return view('backend.dolar.edit',compact('dolar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'precio' => 'required',
        ]);

        if ($request->input('precio') < 0 ) {
            return back()->with('warning','El precio del dolar no puede ser menor a 0');
        }

        $dolar = Dolar::findOrFail($id);

        $dolar->fill($request->only([
            'precio'
        ]));

        if($dolar->isClean()){
            return back()->with('warning','Debe cambiar el precio para actualizar');
        } 

        $dolar->precio = $request->input('precio');
        $dolar->update();
          
        return redirect()->route('materiales.index')->with('success', 'Se actualizó correctamente el precio del dolar a '. $dolar->precio);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
