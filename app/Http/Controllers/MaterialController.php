<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Dolar;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materialesPesos = Material::orderBy('nombre','ASC')->where('tipo_moneda','=','PESO')->where('deleted','=','false')->paginate(8,['*'],'materialesPesos');
        
        $materialesDolar = Material::orderBy('nombre','ASC')->where('tipo_moneda','=','Dolar')->where('deleted','=','false')->paginate(8,['*'],'materialesDolar');
        $dolar = Dolar::get();
        return view('backend.materiales.index',compact('materialesPesos','materialesDolar','dolar'));     
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.materiales.create');     
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // public/imagenes/kcLoXxTPXOHOmUyBmPKylk1zCCvtS2VaYMK6tVzb.jpg
        // $request->file('imagen')->store('public/imagenes');

        $request->validate(
            [
                'nombre' => 'required',
                'precio' => 'required',
                'tipo_moneda' => 'required',
                'imagen' => 'image'
            ]
        );

        $material = new Material();
        if($request->hasFile('imagen')){
            $imagen = $request->file('imagen')->store('public/imagenes');
            // public/storage/imagenes/kcLoXxTPXOHOmUyBmPKylk1zCCvtS2VaYMK6tVzb.jpg     
            $imagen = Storage::url($imagen);
            $material->imagen = $imagen;
        }
        
        $material->nombre = $request->input('nombre');
        $material->precio = $request->input('precio');
        $material->tipo_moneda = $request->input('tipo_moneda');
        $material->deleted = false;
        $material->save();

        return redirect()->route('materiales.index')->with('success', 'Se guardó correctamente el material '. $material->nombre);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $material = Material::findOrFail($id);
        return view('backend.materiales.show', compact('material'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $material = Material::findOrFail($id);
        return view('backend.materiales.edit', compact('material'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'nombre' => 'required',
            'precio' => 'required',
            'tipo_moneda' => 'required'
        ];

        $messages = [
            'tipo_moneda' => 'el tipo de moneda es necesario',
        ];
        
        $this->validate($request, $rules, $messages);

        $material = Material::findOrFail($id);

        $material->fill($request->only([
            'nombre',
            'precio',
            'tipo_moneda',
            'imagen'
        ]));

        if($request->hasFile('imagen')){
            $url = str_replace('storage', 'public', $material->imagen);
            Storage::delete($url);

            $imagen = $request->file('imagen')->store('public/imagenes');
            $imagen = Storage::url($imagen);
            $material->imagen = $imagen;
        }
        else if($material->isClean()){
            return back()->with('warning','Debe realizar al menos un cambio para actualizar');
        } 

        $material->nombre = $request->input('nombre');
        $material->precio = $request->input('precio');
        $material->tipo_moneda = $request->input('tipo_moneda');
        $material->update();
        
        return redirect()->route('materiales.index')->with('success', 'Se actualizó correctamente ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $material = Material::findOrFail($id);

        //Destruir la imagen
        $url = str_replace('storage', 'public', $material->imagen);
        Storage::delete($url);

        $material -> imagen = null;
        $material -> deleted = true;
        $material -> save();

        return redirect()->route('materiales.index')->with('deleted','Se borró correctamente');
    }

    public function catalogo(string $tipo)
    {
        $dolar = Dolar::get();
        if ($tipo == 'Extranjeros') {
            $materialesExtranjeros = Material::where('tipo_moneda','=','DOLAR')->where('deleted','=','false')->paginate(4,['*'],'materialesExtranjeros');
            return view('backend.materiales.catalogo', compact('materialesExtranjeros','dolar'));
        }
        elseif($tipo == 'Nacionales'){
            $materialesNacionales = Material::where('tipo_moneda','=','PESO')->where('deleted','=','false')->paginate(4,['*'],'materialesNacionales');
            return view('backend.materiales.catalogo', compact('materialesNacionales','dolar'));
        }
        else{
            $materialesExtranjeros = Material::where('tipo_moneda','=','DOLAR')->where('deleted','=','false')->paginate(4,['*'],'materialesExtranjeros');
            $materialesNacionales = Material::where('tipo_moneda','=','PESO')->where('deleted','=','false')->paginate(4,['*'],'materialesNacionales');
            return view('backend.materiales.catalogo', compact('materialesExtranjeros','materialesNacionales','dolar'));
        }               
    }
}
