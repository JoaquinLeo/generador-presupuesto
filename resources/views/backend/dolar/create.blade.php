<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Materiales</title>
</head>
<body>
    <div class="container w-50 p-3" >
        {{ Form::open(['route' => 'dolar.store','class' => 'p-3 border border-dark rounded']) }}
        @csrf
        <div class="form-group ">
            {{ Form::label('precio', 'Precio para el dolar', ['class' => 'control-label']) }}
            {{Form::number('precio', 'value', [  "min" => "0" ,"step"=>"any", "class" => "form-control", "placeholder" => "Ingrese el precio"])}}
            @error('precio')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="col text-center mt-3">
            {!! Form::submit("Guardar", ['class' => 'btn btn-primary', 'style' => 'width: 100%']) !!}
        </div>
    {!! Form::close() !!} 
    </div>
</body>
</html>