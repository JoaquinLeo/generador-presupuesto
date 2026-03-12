@extends('backend.layouts.main')
@section('title', 'Materiales')
@section('content')

    <div class="container mt-3">
        <div class="row">
            <div class="col-md-12">
                <div class="card mx-auto">
                    <div class="card-header text-center fs-3">
                        <strong>Material: {{ $material->nombre }}</strong> 
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title"><b>Precio: ${{ $material->precio}}</b></h5>
                        <h5 class="card-title"><b>Tipo de moneda: {{ $material->tipo_moneda }}</b></h5>
                        @if(!$material->imagen)
                            <h5 class="card-title"><b>No hay magen del material</b><br></h5>
                        @else
                            <h5 class="card-title"><b>Imagen del material</b><br> <img src="{{asset($material->imagen) }}"  height="500px" width="500px"></h5>
                            <a class="btn btn-success" href="{{ route('materiales.index') }}">Volver</a>
                        @endif
                    </div>
                </div>   
            </div>
        </div>
    </div>

@endsection