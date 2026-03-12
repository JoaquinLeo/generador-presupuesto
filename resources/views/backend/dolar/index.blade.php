<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Dolar</title>
</head>
<body> 
    @if(sizeof($dolar) == 0)
        <div class="container w-50 p-3" >

            <p class="text-center">Aun no se ha colocado un precio al Dolar</p>

            <div class="d-flex justify-content-center align-middle">
                <div>
                    <a class="btn btn-success m-1" href="{{ route('dolar.create') }}">Cargar precio</a>
                </div>
            </div>
        @else
            @forelse($dolar as $d)    
            <table class="table container table-bordered border border-2 border-dark">
                <thead>
                    <tr>
                        <td class="justify-content-center align-middle fs-5 table-dark">
                        Precio del Dolar 
                        </td>
                        <td  class="justify-content-center align-middle table-dark">
                            <a href="{{ route('dolar.edit', 1) }}" class="btn btn-success"><img src="{{ asset('svg/show.svg') }}" width="20" height="20" alt="Mostrar" title="Mostrar"></a>
                        </td>
                    </tr>
                    <tr>
                        <th class="align-middle">#</th>
                        <th class="align-middle">Precio</th>
                        
                    </tr>
                </thead>
        
                <tbody>   
                    <tr>      
                        <td>{{$d->id}}</td>
                        <td>{{$d->precio}}</td>
                    </tr>
                    
                </tbody>
                @empty
            </table>
            @endforelse
        </div>
    @endif
</body> 
</html>