@extends('backend.layouts.main')
@section('title', 'Presupuesto')
@section('content')
<style>
button {
    background: none;
    border: 0;
    color: inherit;
    /* cursor: default; */
    font: inherit;
    line-height: normal;
    overflow: visible;
    padding: 0;
    -webkit-user-select: none; /* for button */
     -webkit-appearance: button; /* for input */
       -moz-user-select: none;
        -ms-user-select: none;
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
    }
input[type=number] { -moz-appearance:textfield; }

</style>
<div class="container-fluid col-11 mt-3">
    
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('deleted'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('deleted') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif
 
    <div class="row align-middle">
        {{ Form::model($presupuesto,['method' => 'put', 'route' => ['presupuestos.update',$presupuesto->id],'class' => 'form-presupuesto p-3' ]) }}
            @csrf
            <div class="row">
                <div class="col-3" id="selectMateriales" data-precio=@json($materialesPrecio) data-dolar=@json($dolar)>
                    @if ($presupuesto->material_id == null)
                        {{ Form::label('material_id', 'Materiales (Presupuesto sin Material)', ['class' => 'col-form-label']) }}
                        <div>
                            {{ Form::select('material_id', $materialesNombre, old("material_id") , ['class' => 'form-control mb-3 border-2', 'placeholder' => 'Elija un material' , 'id' => 'material_id']) }}
                            @error('material_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3" id="precioMaterial">
                            <p>Precio: Debe elegir un material</p>
                        </div>
                        <input type="hidden" name="precioMaterialInput" id="precioMaterialInput" value="0" class="form-control" required readonly />
                    @elseif ($presupuesto->materialPresupuesto->deleted == true)
                        {{ Form::label('material_id', 'Materiales (Previo ya no existe)', ['class' => 'col-form-label']) }}
                        <div>
                            {{ Form::select('material_id', $materialesNombre, old("material_id") , ['class' => 'form-control mb-3 border-2', 'placeholder' => 'Elija un material' , 'id' => 'material_id']) }}
                            @error('material_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3" id="precioMaterial">
                            <p>Precio: Debe elegir un material</p>
                        </div>
                        <input type="hidden" name="precioMaterialInput" id="precioMaterialInput" value="0" class="form-control" required readonly />
                    @else
                        {{ Form::label('material_id', 'Materiales', ['class' => 'col-form-label']) }}
                        <div>
                            {{ Form::select('material_id', $materialesNombre, old("material_id") , ['class' => 'form-control mb-3 border-2', 'placeholder' => 'Elija un material' , 'id' => 'material_id']) }}
                            @error('material_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3" id="precioMaterial">
                            @if ($presupuesto->materialPresupuesto->tipo_moneda == "DOLAR")
                                <p>Precio: US$ {{number_format($presupuesto->materialPresupuesto->precio,2,',','.')}}</p>
                        </div>
                            <input type="hidden" name="precioMaterialInput" id="precioMaterialInput" value="{{$presupuesto->materialPresupuesto->precio * $dolar[0]->precio}}" class="form-control" required readonly />
                            @else
                                <p>Precio: $ {{number_format($presupuesto->materialPresupuesto->precio,2,',','.')}}</p>
                        </div>
                            <input type="hidden" name="precioMaterialInput" id="precioMaterialInput" value="{{$presupuesto->materialPresupuesto->precio}}" class="form-control" required readonly />
                            @endif
                    @endif
                           
                   
                    
                </div>
                  
                <div class="col-3">
                    {{ Form::label('cliente', 'Cliente', ['class' => 'col-form-label col-sm-4']) }}
                    <div>
                        {{ Form::text("cliente", old("cliente"), ["class" => "form-control",  "placeholder" => "Ingrese el cliente" ])}}     
                        @error('cliente')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-3">
                    {{ Form::label('telefono', 'Teléfono', ['class' => 'col-form-label col-sm-4']) }}
                    <div>
                        {{Form::number('telefono', old("telefono"), [  "step"=>"1", "class" => "form-control", "placeholder" => "Ingrese el teléfono"])}}
                        @error('telefono')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-3">
                    {{ Form::label('domicilio', 'Domicilio', ['class' => 'col-form-label col-sm-4']) }}
                    <div>
                        {{ Form::text("domicilio", old("domicilio"), ["class" => "form-control",  "placeholder" => "Ingrese el domicilio" ])}}     
                        @error('domicilio')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>
            
            <div class="row">

                <div class="col-4">
                    <table class="table  container table-bordered border border-2 border-dark tabla-mesada" id="tablaMesada">
                        <thead class="thead-dark">
                            <tr>
                                <td colspan="5" class="justify-content-center text-center align-middle fs-5 table-dark">Mesadas</td> 
                            </tr>
                            <tr>
                                <th>Cantidad</th>
                                <th>Largo</th>
                                <th>Ancho</th>
                                <th>metros²</th>
                                <th class="text-center">
                                    <button type="button" name="agregarMesada" id="agregarMesada" data-mesadas=@json($mesadas)>
                                        <img src="{{ asset('svg/agregar.svg') }}" width="20" height="20" alt="Agregar" title="Agregar">
                                    </button>
                                </th>
                            </tr>
                            
                        </thead>
                        <tbody id="filaMesada" >
                           
                        </tbody>  
                    </table>
                    <input type="hidden" name="totalDolarMesadaInput" id="totalDolarMesadaInput" class="form-control border-2" required readonly />
                    <input type="hidden" name="totalPesosMesadaInput" id="totalPesosMesadaInput" class="form-control border-2" required readonly />
                </div>
    
                

                <div class="col-3">
                    <table class="table container table-bordered border border-2 border-dark tabla-zocalo" id="tablaZocalo">
                        <thead class="thead-dark">
                            <tr>
                                <td colspan="3" class="justify-content-center text-center align-middle fs-5 table-dark">Zocalos</td> 
                            </tr>
                            <tr>
                                <th>Cantidad</th>
                                <th>Largo</th>
                                <th class="text-center">
                                    <button type="button" name="agregarZocalo" id="agregarZocalo" data-zocalos=@json($zocalos)>
                                        <img src="{{ asset('svg/agregar.svg') }}" width="20" height="20" alt="Agregar" title="Agregar">
                                    </button>
                                </th>
                            </tr>
                            
                        </thead>
                        <tbody id="filaZocalo">

                        </tbody> 
                    </table>
                    <input type="hidden" name="totalDolarZocaloInput" id="totalDolarZocaloInput" class="form-control" required readonly />
                    <input type="hidden" name="totalPesosZocaloInput" id="totalPesosZocaloInput" class="form-control" required readonly />
                </div>

                <div class="col-3">
                    <table class="table container table-bordered border border-2 border-dark tabla-frente" id="tablaFrente">
                        <thead class="thead-dark">
                            <tr>
                                <td colspan="3" class="justify-content-center text-center align-middle fs-5 table-dark">Frentes</td> 
                            </tr>
                            <tr>
                                <th>Cantidad</th>
                                <th>Largo</th>
                                <th class="text-center">
                                    <button type="button" name="agregarFrente" id="agregarFrente" data-frentes=@json($frentes)>
                                        <img src="{{ asset('svg/agregar.svg') }}" width="20" height="20" alt="Agregar" title="Agregar">
                                    </button>
                                </th>
                            </tr>
                            
                        </thead>
                        <tbody id="filaFrente">

                        </tbody> 
                    </table>
                    <input type="hidden" name="totalDolarFrenteInput" id="totalDolarFrenteInput" class="form-control" required readonly />
                    <input type="hidden" name="totalPesosFrenteInput" id="totalPesosFrenteInput" class="form-control" required readonly />
                </div>

                <div class="col-2">
                    <table class="table container table-bordered border border-2 border-dark tabla-presupuesto" id="tablaPresupuesto">
                        <thead class="thead-dark">
                            <tr>
                                <th colspan="2" class="justify-content-center text-center align-middle fs-5 table-dark">Presupuesto</th> 
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th class="align-middle">Mesada</th>
                                <td>
                                    <input type="text" name="totalPesosMesadaPresupuesto" id="totalPesosMesadaPresupuesto" class="formateado form-control" placeholder="precio mesada" readonly/>
                                </td>
                            </tr>
                            <tr>
                                <th class="align-middle">Zocalos</th>
                                <td>
                                    <input type="text" name="totalPesosZocaloPresupuesto" id="totalPesosZocaloPresupuesto" class="formateado form-control" placeholder="precio zocalo" readonly/>
                                </td>
                            </tr>
                            <tr>
                                <th class="align-middle">Frente a 45º</th>
                                <td>
                                    <input type="text" name="totalPesosFrentePresupuesto" id="totalPesosFrentePresupuesto" class="formateado form-control" placeholder="precio frente" readonly/>
                                </td>
                            </tr>
                            <tr>
                                <th class="align-middle">Bacha</th>
                                <td>
                                    <input type="number" min="0" step="any" name="bacha" id="bacha" class="form-control" placeholder="precio bacha" value="{{$presupuesto->bacha}}" />
                                </td>
                            </tr>
                            <tr>
                                <th class="align-middle">Perforo y Pegado</th>
                                <td>
                                    <input type="number" min="0" step="any" name="per_y_peg" id="per_y_peg" class="form-control" placeholder="precio per. y peg." value="{{$presupuesto->per_y_peg}}" />
                                </td>
                            </tr>
                            <tr>
                                <th class="align-middle">Anafe</th>
                                <td>
                                    <input type="number" min="0" step="any" name="anafe" id="anafe" class="form-control" placeholder="precio anafe" value="{{$presupuesto->anafe}}" />
                                </td>
                            </tr>
                        </tbody> 
                        <tfoot>
                            <tr>
                                <th>Total Pesos</th>
                                <th id="totalPesosPresupuesto"></th>
                            </tr>
                            <tr>
                                <th>Total Dolar</th>
                                <th id="totalDolarPresupuesto"></th>
                            </tr>
                        </tfoot> 
                    </table>
                    <input type="hidden" name="totalDolarPresupuestoInput" id="totalDolarPresupuestoInput" class="form-control" required readonly />
                    <input type="hidden" name="totalPesosPresupuestoInput" id="totalPesosPresupuestoInput" class="form-control" required readonly />
                </div>

            </div>
            

            <div class="col text-center mt-3">
                {!! Form::submit("Guardar", ['class' => 'btn btn-primary', 'style' => 'width: 20%']) !!}
            </div>

        {!! Form::close() !!} 

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<script src="{{ asset('js/index_dom.js') }}" type="module"></script>

@endsection