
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
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-12">
                <div class="card mx-auto">
                <div class="card-header text-center">
                    Vista del material: {{ $material->nombre }}
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title"><b>Nombre: {{ $material->nombre }}</b></h5>
                    <h5 class="card-title"><b>Precio: ${{ $material->precio}}</b></h5>
                    <h5 class="card-title"><b>Tipo de moneda: {{ $material->tipo_moneda }}</b></h5>
                    <a class="btn btn-success" href="{{ route('materiales.index') }}">Volver</a>
                </div>
                </div>   
            </div>
        </div>
    </div>
</body> 