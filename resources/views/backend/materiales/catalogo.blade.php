@extends('backend.layouts.main')
@section('title', 'Materiales')
@section('content')

<div class="container mt-3">

    @if (isset($materialesExtranjeros))
    <h1>Materiales Extranjeros</h1>
        @foreach ($materialesExtranjeros as $materialExtranjero)
            @if ($loop->iteration % 2 != 0)
                <div class="row">
            @endif
                <div class="col-md-6">
                    <div class="card border border-3 border-secondary ">
                        <div class="row">
                            <div class="col-md-4">
                                @if (gettype ($materialExtranjero->imagen) == "string")
                                    <img src="{{asset($materialExtranjero->imagen)}}" height="200px" width="200px">
                                @else
                                    <img src="{{asset("img/sinImagen.png")}}" height="200px" width="200px" alt="Sin Imagen">
                                @endif
                            </div>
                            <div class="col-md-8">
                                <h5><strong>Material: {{$materialExtranjero->nombre}}</strong></h5>
                                <p>Dolares: US$ {{ number_format($materialExtranjero->precio,2,',','.') }}</p>
                                <p>Pesos: $ {{ number_format($materialExtranjero->precio * $dolar[0]->precio,2,',','.') }}</p>
                            </div>
                        </div>
                    </div>  
                </div>
            @if ($loop->last)
                </div><hr>
            @else
                @if($loop->iteration % 2 == 0)
                    </div><hr>
                @endif
            @endif
        @endforeach
        @if (isset($materialesNacionales))
        {!! $materialesExtranjeros->appends(['materialesNacionales' => $materialesNacionales->currentPage()])->links() !!}
        @else
        {!! $materialesExtranjeros->links() !!}
        @endif
    @endif
    

    @if (isset($materialesNacionales))
    <h1>Materiales Nacionales</h1>
        @foreach ($materialesNacionales as $materialNacional)
            @if ($loop->iteration % 2 != 0)
                <div class="row">
            @endif
                <div class="col-md-6">
                    <div class="card border border-3 border-secondary ">
                        <div class="row">
                            <div class="col-md-4">
                                @if (gettype ($materialNacional->imagen) == "string")
                                    <img src="{{asset($materialNacional->imagen)}}" height="200px" width="200px">
                                @else
                                    <img src="{{asset("img/sinImagen.png")}}" height="200px" width="200px" alt="Sin Imagen">
                                @endif
                            </div>
                            <div class="col-md-8">
                                <h5><strong>Material: {{$materialNacional->nombre}}</strong></h5>
                                <p>Pesos: $ {{ number_format($materialNacional->precio,2,',','.') }}</p>
                            </div>
                        </div>
                    </div>  
                </div>
            @if ($loop->last)
                </div><hr>
            @else
                @if($loop->iteration % 2 == 0)
                    </div><hr>
                @endif
            @endif
        @endforeach
        @if (isset($materialesExtranjeros))
        {!! $materialesNacionales->appends(['materialesExtranjeros' => $materialesExtranjeros->currentPage()])->links() !!}
        @else
        {!! $materialesNacionales->links() !!}
        @endif
    @endif 

</div>
@endsection