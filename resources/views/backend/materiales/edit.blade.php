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
        
        <div class="row justify-content-center ">
            <div class="col-md-6 ">
                <div class="card mx-auto">
                    <div class="card-header text-center">
                        Nombre del material: {{ $material->nombre}}
                    </div>
                    
                    <div class="card-body">
                    <div> 
                        {{ Form::model($material, ['method' => 'put', 'enctype' => 'multipart/form-data' , 'route' => ['materiales.update', $material->id]]) }}
                        @csrf
                        <div class="form-group ">
                            {{ Form::label('nombre', 'Nombre', ['class' => 'control-label']) }}
                            {{Form::text("nombre", old("nombre"), ["class" => "form-control",  "placeholder" => "Ingrese el  nuevo nombre" ])}}     
                            @error('nombre')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group ">
                            {{ Form::label('precio', 'Precio', ['class' => 'control-label']) }}
                            {{Form::number('precio', old('value'), [  "min" => "0" ,"step"=>"any", "class" => "form-control", "placeholder" => "Ingrese el nuevo precio"])}}
                            @error('precio')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            {{ Form::label('tipo_moneda' , 'Tipo de Moneda') }} <br>
                            <label>
                            {{ Form::radio('tipo_moneda', 'DOLAR', ['class'=>'with-gap']) }} <span>DOLAR</span>
                            </label>
                            <label>
                            {{ Form::radio('tipo_moneda', 'PESO', ['class'=>'with-gap']) }} <span>PESO</span>
                            </label>
                            @error('tipo_moneda')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                            @if(!$material->imagen)
                                <span>No hay imagen del material</span><br>
                            @else
                                <span>Imagen del material</span><br>
                                <img src="{{asset($material->imagen) }}"  height="200px" width="200px">
                            @endif
                            
                        <div class="form-group">
                            {{ Form::label('imagen', 'Cambiar Imagen', ['class' => 'control-label mt-3']) }}
                            {{Form::file('imagen', [   "class" => "form-control ", "accept" =>"image/*"])}}
                            @error('imagen')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    
                        <div class="col text-center mt-3">
                            {!! Form::submit("Guardar Cambios", ['class' => 'btn btn-primary col-sm-4']) !!}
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
