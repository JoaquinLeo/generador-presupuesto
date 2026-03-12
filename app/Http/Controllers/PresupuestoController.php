<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Dolar;
use App\Models\Presupuesto;
use App\Models\Mesada;
use App\Models\Zocalo;
use App\Models\Frente;
use Barryvdh\DomPDF\Facade\Pdf;


class PresupuestoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $presupuestos = Presupuesto::get();
        $dolar = Dolar::get();
        return view('backend.presupuestos.index',compact('presupuestos','dolar'));     
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $materialesNombre = Material::orderBy('nombre','ASC')->where('deleted','=','false')->get()->pluck('nombre', 'id');
        $materialesPrecio = Material::select('id','tipo_moneda','precio')->orderBy('nombre','ASC')->where('deleted','=','false')->get();
        $dolar = Dolar::get();
        return view('backend.presupuestos.create',compact('materialesNombre','materialesPrecio','dolar'));  
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $presupuesto = new Presupuesto();
        $presupuesto->material_id = $request->material_id;

        $presupuesto->precio_momento = $request->precioMaterialInput;

        //datos del cliente
        $presupuesto->cliente = $request->cliente;
        $presupuesto->telefono = $request->telefono;
        $presupuesto->domicilio = $request->domicilio;

        //datos de las tablas dinamicas
        $presupuesto->mesada = $request->totalPesosMesadaInput;
        $presupuesto->zocalo = $request->totalPesosZocaloInput;
        $presupuesto->frente = $request->totalPesosFrenteInput;

        //datos de los extras en la tabla de presupuesto
        $presupuesto->bacha = $request->bacha;
        $presupuesto->per_y_peg = $request->per_y_peg;
        $presupuesto->anafe = $request->anafe;

        $presupuesto->precio_total_pesos = $request->totalPesosPresupuestoInput;
        $presupuesto->precio_total_dolar = $request->totalDolarPresupuestoInput;


        $presupuesto->save();

        if ($request->exists('mesadas')) {

            foreach ($request->mesadas as $key => $value) {
           
                $mesada = new Mesada();
                $mesada->cantidad = $value["cantidad"];
                $mesada->largo =  $value["largo"];
                $mesada->ancho =  $value["ancho"];
                $mesada->mc =  $value["mc"];
                $mesada->material_id = $request->material_id;
                $mesada->presupuesto_id = $presupuesto->id;
                $mesada->save();
    
            }

        } 

        if ($request->exists('zocalos')) {

            foreach ($request->zocalos as $key => $value) {
           
                $zocalo = new Zocalo();
                $zocalo->cantidad = $value["cantidad"];
                $zocalo->largo =  $value["largo"];
                $zocalo->material_id = $request->material_id;
                $zocalo->presupuesto_id = $presupuesto->id;
                $zocalo->save();
    
            }

        } 

        if ($request->exists('frentes')) {

            foreach ($request->frentes as $key => $value) {
           
                $frente = new Frente();
                $frente->cantidad = $value["cantidad"];
                $frente->largo =  $value["largo"];
                $frente->metro_lineal =  $request->preciomlmanoobra;
                $frente->material_id = $request->material_id;
                $frente->presupuesto_id = $presupuesto->id;
                $frente->save();
    
            }

        } 

        return redirect()->route('presupuestos.index')->with('success', 'Se creó exitosamente el presupuesto');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mesadas = Mesada::where('presupuesto_id','=',$id)->get();
        $zocalos = Zocalo::where('presupuesto_id','=',$id)->get();
        $frentes = Frente::where('presupuesto_id','=',$id)->get();
        $presupuesto = Presupuesto::findOrFail($id);
        $presupuesto->cantidad_extras = 0;
 
        if ($presupuesto->bacha != null) {
            $presupuesto->cantidad_extras++;
        }
        if ($presupuesto->per_y_peg != null) {
            $presupuesto->cantidad_extras++;
        }
        if ($presupuesto->anafe != null) {
            $presupuesto->cantidad_extras++;
        }
        $dolar = Dolar::get();
        $pdf = PDF::loadView('backend.presupuestos.show',['mesadas'=>$mesadas,'zocalos'=>$zocalos,'frentes'=>$frentes,'presupuesto'=>$presupuesto,'dolar'=>$dolar]);
        return $pdf->stream('Presupuesto.pdf');
    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $mesadas = Mesada::where('presupuesto_id','=',$id)->get();
        $zocalos = Zocalo::where('presupuesto_id','=',$id)->get();
        $frentes = Frente::where('presupuesto_id','=',$id)->get();
        $materialesNombre = Material::orderBy('nombre','ASC')->where('deleted','=','false')->get()->pluck('nombre', 'id');
        $materialesPrecio = Material::select('id','tipo_moneda','precio')->orderBy('nombre','ASC')->where('deleted','=','false')->get();
        $dolar = Dolar::get();
        return view('backend.presupuestos.edit',compact('materialesNombre','materialesPrecio','dolar','presupuesto','mesadas','zocalos','frentes'));  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $presupuesto = new Presupuesto();
        $presupuesto->material_id = $request->material_id;

        $presupuesto->precio_momento = $request->precioMaterialInput;

        $presupuesto->cliente = $request->cliente;
        $presupuesto->telefono = $request->telefono;
        $presupuesto->domicilio = $request->domicilio;

        $presupuesto->mesada = $request->totalPesosMesadaInput;
        $presupuesto->zocalo = $request->totalPesosZocaloInput;
        $presupuesto->frente = $request->totalPesosFrenteInput;

        $presupuesto->bacha = $request->bacha;
        $presupuesto->per_y_peg = $request->per_y_peg;
        $presupuesto->anafe = $request->anafe;

        $presupuesto->precio_total_pesos = $request->totalPesosPresupuestoInput;
        $presupuesto->precio_total_dolar = $request->totalDolarPresupuestoInput;


        $presupuesto->save();

        if ($request->exists('mesadas')) {

            foreach ($request->mesadas as $key => $value) {
           
                $mesada = new Mesada();
                $mesada->cantidad = $value["cantidad"];
                $mesada->largo =  $value["largo"];
                $mesada->ancho =  $value["ancho"];
                $mesada->mc =  $value["mc"];
                $mesada->material_id = $request->material_id;
                $mesada->presupuesto_id = $presupuesto->id;
                $mesada->save();
    
            }

        } 

        if ($request->exists('zocalos')) {

            foreach ($request->zocalos as $key => $value) {
           
                $zocalo = new Zocalo();
                $zocalo->cantidad = $value["cantidad"];
                $zocalo->largo =  $value["largo"];
                $zocalo->material_id = $request->material_id;
                $zocalo->presupuesto_id = $presupuesto->id;
                $zocalo->save();
    
            }

        } 

        if ($request->exists('frentes')) {

            foreach ($request->frentes as $key => $value) {
           
                $frente = new Frente();
                $frente->cantidad = $value["cantidad"];
                $frente->largo =  $value["largo"];
                $frente->metro_lineal =  $request->preciomlmanoobra;
                $frente->material_id = $request->material_id;
                $frente->presupuesto_id = $presupuesto->id;
                $frente->save();
    
            }

        } 

        $presupuestoBorrar = Presupuesto::findOrFail($id);
        $presupuestoBorrar->delete();

        return redirect()->route('presupuestos.index')->with('success', 'Se actualizó exitosamente el presupuesto');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $presupuesto = Presupuesto::findOrFail($id);
        $presupuesto->delete();
    
        return redirect()->route('presupuestos.index')->with('deleted', 'Se borró exitosamente el presupuesto');
    }

    public function actualizar(string $id){

        $presupuesto = Presupuesto::findOrFail($id);
        $mesadas = Mesada::where('presupuesto_id','=',$id)->get();
        $zocalos = Zocalo::where('presupuesto_id','=',$id)->get();
        $frentes = Frente::where('presupuesto_id','=',$id)->get();
        
        $dolar = Dolar::get();

        $precio_pesos_mesada_actualizado = 0;
        $precio_pesos_zocalo_actualizado = 0;
        $precio_pesos_frente_actualizado = 0;
        $total_ml_frente = 0;

        foreach ($mesadas as $mesada) {
            if ($presupuesto->materialPresupuesto->tipo_moneda == "PESO") {
                $precio_pesos_mesada_actualizado += $mesada->mc * $presupuesto->materialPresupuesto->precio;
            }
            else {
                $precio_pesos_mesada_actualizado += $mesada->mc * $presupuesto->materialPresupuesto->precio * $dolar[0]->precio;
            }
        }

        foreach ($zocalos as $zocalo) {
            if ($presupuesto->materialPresupuesto->tipo_moneda == "PESO") {
                $precio_pesos_zocalo_actualizado += $zocalo->largo * $presupuesto->materialPresupuesto->precio * 0.1;
            }
            else {
                $precio_pesos_zocalo_actualizado += $zocalo->largo * $presupuesto->materialPresupuesto->precio * 0.1 * $dolar[0]->precio;
            }
        }

        foreach ($frentes as $frente) {
            if ($presupuesto->materialPresupuesto->tipo_moneda == "PESO") {
                $precio_pesos_frente_actualizado += $frente->largo * $presupuesto->materialPresupuesto->precio * 0.1;
                $total_ml_frente += $frente->largo;
            }
            else {
                $precio_pesos_frente_actualizado += $frente->largo * $presupuesto->materialPresupuesto->precio * 0.1 * $dolar[0]->precio;
                $total_ml_frente += $frente->largo;
            }
        }

        if ($presupuesto->materialPresupuesto->tipo_moneda == "PESO") {
            $presupuesto->precio_momento = $presupuesto->materialPresupuesto->precio;
        }
        else {
            $presupuesto->precio_momento = $presupuesto->materialPresupuesto->precio * $dolar[0]->precio;
        }

    
        $presupuesto->mesada = $precio_pesos_mesada_actualizado;
        $presupuesto->zocalo = $precio_pesos_zocalo_actualizado;

        if(!$frentes->isEmpty()){
            $presupuesto->frente = $precio_pesos_frente_actualizado + $total_ml_frente * $frentes[0]->metro_lineal;
            $presupuesto->precio_total_pesos = $precio_pesos_mesada_actualizado + $precio_pesos_zocalo_actualizado + $precio_pesos_frente_actualizado + $total_ml_frente * $frente->metro_lineal + $presupuesto->bacha + $presupuesto->pef_y_peg + $presupuesto->anafe;
            $presupuesto->precio_total_dolar = ($precio_pesos_mesada_actualizado + $precio_pesos_zocalo_actualizado + $precio_pesos_frente_actualizado + $total_ml_frente * $frente->metro_lineal + $presupuesto->bacha + $presupuesto->pef_y_peg + $presupuesto->anafe) / $dolar[0]->precio;
        }
        else{
            $presupuesto->frente = 0;
            $presupuesto->precio_total_pesos = $precio_pesos_mesada_actualizado + $precio_pesos_zocalo_actualizado + $precio_pesos_frente_actualizado + $presupuesto->bacha + $presupuesto->pef_y_peg + $presupuesto->anafe;
            $presupuesto->precio_total_dolar = ($precio_pesos_mesada_actualizado + $precio_pesos_zocalo_actualizado + $precio_pesos_frente_actualizado + $presupuesto->bacha + $presupuesto->pef_y_peg + $presupuesto->anafe) / $dolar[0]->precio;
        }
        
        $presupuesto->save();

        return redirect()->route('presupuestos.index')->with('success', 'Se actualizó exitosamente el presupuesto');

    }

}
