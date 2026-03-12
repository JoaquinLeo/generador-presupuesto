@extends('backend.layouts.main')
@section('title', 'Materiales')
@section('content')

<div class="container mt-3">

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="row justify-content-center align-middle ">
        <div class="col-md-3 ">
            <div class="card mx-auto border border-2 border-dark">
                <div class="card-header text-center fw-bold">
                    Precio actual del dolar: US$ {{ $dolar->precio}}
                </div>
                
                <div class="card-body">
                <div> 
                    {{ Form::model($dolar, ['method' => 'put', 'route' => ['dolar.update', $dolar->id]]) }}
                    @csrf
                    <div class="form-group text-center">
                        {{ Form::label('precio', 'Nuevo Precio', ['class' => 'control-label']) }}
                        {{Form::number('precio', old('value'), [  "min" => "0" ,"step"=>"any", "class" => "form-control", "placeholder" => "Ingrese el nuevo precio"])}}
                        @error('precio')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            
                    <div class="col text-center mt-3">
                        {!! Form::submit("Guardar", ['class' => 'btn btn-primary ']) !!}
                    </div>
                {!! Form::close() !!} 
                </div>
            </div> 
            <div class="col text-center mt-3">
                <a class="btn btn-success center col-sm-4" href="{{ route('materiales.index') }}">Volver</a>  
            </div>
        </div>
    </div>
</div>
@endsection
