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
</style>
<div class="container-fluid col-11 mt-3">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
        @endif
        @if (session('deleted'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('deleted') }}
        </div>
    @endif

    <div class="row justify-content-evenly align-middle">
        <div>
            <table id="tablaPresupuetos" class="table table-bordered border border-2 border-dark">
                <thead class="thead-dark">
                    <tr>
                        <td colspan="8" class="justify-content-center text-center align-middle fs-5 table-dark">Presupuestos</td>
                    </tr>
                    <tr>
                        <th class="align-middle">Cliente</th>
                        <th class="align-middle">Telefono</th>
                        <th class="align-middle">Nombre Material</th>
                        <th class="align-middle">Precio Momento</th>
                        <th class="align-middle">Total Pesos</th>
                        <th class="align-middle">Fecha</th>
                        <th class="align-middle">Estado</th>
                        <th class="d-flex justify-content-center align-middle">Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($presupuestos as $presupuesto)
                    <tr>
                        <td>{{ $presupuesto->cliente }}</td>
                        <td>{{ $presupuesto->telefono }}</td>
                        @if ($presupuesto->material_id == null)
                            <td></td>
                        @else
                            <td>{{ $presupuesto->materialPresupuesto->nombre }}</td>
                        @endif
                        
                        <td>$ {{  number_format($presupuesto->precio_momento,2,',','.') }}</td>
                        <td>$ {{ number_format($presupuesto->precio_total_pesos,2,',','.') }}</td>
                        <td>{{ $presupuesto->updated_at }}</td>
                        @if ($presupuesto->material_id == null)
                            <td class="text-center"><img src="{{ asset('svg/black.svg') }}" width="20" height="20" alt="Eliminado" title="Eliminado"></td>
                            @php
                                $presupuesto->estado = "SinMaterial";
                            @endphp
                        @else
                            @if ($presupuesto->materialPresupuesto->deleted == true)
                                <td class="text-center"><img src="{{ asset('svg/red.svg') }}" width="20" height="20" alt="Eliminado" title="Eliminado"></td>
                                @php
                                    $presupuesto->estado = "Eliminado";
                                @endphp
                            @else
                                @if ($presupuesto->materialPresupuesto->tipo_moneda == "PESO")
                                    @if ($presupuesto->materialPresupuesto->precio == $presupuesto->precio_momento)
                                        <td class="text-center"><img src="{{ asset('svg/green.svg') }}" width="20" height="20" alt="Actualizado" title="Actualizado"></td>
                                        @php
                                            $presupuesto->estado = "Actualizado";
                                        @endphp
                                    @else
                                        <td class="text-center"><img src="{{ asset('svg/yellow.svg') }}" width="20" height="20" alt="Desactualizado" title="Desactualizado"></td>
                                        @php
                                            $presupuesto->estado = "Desactualizado";
                                        @endphp
                                    @endif
                                @else
                                    @if ($presupuesto->materialPresupuesto->precio * $dolar[0]->precio == $presupuesto->precio_momento)
                                        <td class="text-center"><img src="{{ asset('svg/green.svg') }}" width="20" height="20" alt="Actualizado" title="Actualizado"></td>
                                        @php
                                            $presupuesto->estado = "Actualizado";
                                        @endphp
                                    @else
                                        <td class="text-center"><img src="{{ asset('svg/yellow.svg') }}" width="20" height="20" alt="Desactualizado" title="Desactualizado"></td>
                                        @php
                                            $presupuesto->estado = "Desactualizado";
                                        @endphp
                                    @endif
                                @endif 
                            @endif
                        @endif
                        
                        <td class="d-flex justify-content-center align-middle">
                        {{ Form::model($presupuestos, [ 'method' => 'delete' , 'route' => ['presupuestos.destroy', $presupuesto->id] ]) }}
                        @csrf
                        <a href="{{ route('presupuestos.show', ['presupuesto' => $presupuesto->id ]) }}" class="btn btn-info"  target="_blank"><img src="{{ asset('svg/show.svg') }}" width="20" height="20" alt="Mostrar" title="Mostrar"></a>
                        <a href="{{ route('presupuestos.edit', ['presupuesto' => $presupuesto->id ]) }}" class="btn btn-primary"><img src="{{ asset('svg/edit.svg') }}" width="20" height="20" alt="Editar" title="Editar"></a>
                        <button type="submit" name="borrar{{ $presupuesto->id }}" class="btn btn-danger" onclick="if (!confirm('Está seguro de borrar el presupuesto?')) return false;"><img src="{{ asset('svg/delete.svg') }}" width="20" height="20" alt="Borrar" title="Borrar"></button>
                        @if ($presupuesto->estado == "Desactualizado")
                            <a href="{{ route('presupuesto.actualizar', ['id' => $presupuesto->id ]) }}" class="btn btn-success"><img src="{{ asset('svg/actualizar.png') }}" width="20" height="20" alt="Actualizar" title="Actualizar"></a>
                        @else
                            <a  class="btn btn-secondary"><img src="{{ asset('svg/actualizar.png') }}" width="20" height="20" alt="Actualizar" title="Actualizar"></a>
                        @endif
                        
                        {!!Form::close()!!}
                        </td>
                    </tr>
                    @empty
        
                    @endforelse
                </tbody>  
            </table>
        </div>
    </div>
</div>
    <script src="https://code.jquery.com/jquery-3.7.0.js" crossorigin="anonymous"></script> 
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
  
    <script src="{{ asset('js/initDataTable.js') }}" type="module"></script>
        

@endsection