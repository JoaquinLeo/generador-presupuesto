@extends('backend.layouts.main')
@section('title', 'Materiales')
@section('content')

    <div class="container w-50 p-3" >
        {{ Form::open(['route' => 'materiales.store','class' => 'p-3 border border-dark rounded', 'enctype' => 'multipart/form-data']) }}
        @csrf
        <div class="form-group">
            {{ Form::label('nombre', 'Nombre', ['class' => 'control-label']) }}
            {{Form::text("nombre", old("nombre"), ["class" => "form-control",  "placeholder" => "Ingrese el nombre" ])}}     
            @error('nombre')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group mt-3">
            {{ Form::label('precio', 'Precio', ['class' => 'control-label']) }}
            {{Form::number('precio', '', [  "min" => "0" ,"step"=>"any", "class" => "form-control", "placeholder" => "Ingrese el precio"])}}
            @error('precio')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
    
        <div class="form-group mt-3">
            <span class="">Tipo de Moneda</span> <br>
            {{ Form::radio('tipo_moneda', 'PESO', true, ['class'=>'with-gap' , 'id' => 'peso']) }}
            {{ Form::label('peso', 'PESO', ['class' => 'form-check-label ']) }}
            {{ Form::radio('tipo_moneda', 'DOLAR', '', ['class'=>'with-gap' , 'id' => 'dolar']) }}
            {{ Form::label('dolar', 'DOLAR', ['class' => 'form-check-label']) }}

            @error('tipo_moneda')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            {{ Form::label('imagen', 'Imagen', ['class' => 'control-label mt-3']) }}
            {{Form::file('imagen', [   "class" => "form-control ", "accept" =>"image/*"])}}
            @error('imagen')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>


        <div class="col text-center mt-3">
            {!! Form::submit("Guardar", ['class' => 'btn btn-primary', 'style' => 'width: 100%']) !!}
        </div>
    {!! Form::close() !!} 
    </div>
 @endsection