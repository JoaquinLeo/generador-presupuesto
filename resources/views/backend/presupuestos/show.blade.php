
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Presupuesto PDF</title>
    <style>
        table{
            width: 100%;
            border-collapse: collapse;
        }
        .cabecera {
            background-color: black;
            padding: 10px;
            color: white;
            font-size: 20px;
            font-weight: bold;
            font-family: "Gill Sans Extrabold", Helvetica, sans-serif
        }
        .ancho{
            width: 100px;
        }
        .separacion{
            background-color: red;
            height: 5px;
        }
        td{
            padding-left: 5px;
        }
        td.centro{
            text-align: center;
            padding: 0;
        }
        td.fuerte {
            font-weight: bolder;
        }
    </style>
</head>
<body>
    
    <table class="table" border="1">
        <thead class="thead-dark">
            <tr>
                <td class="cabecera" colspan="1"><img src="{{ asset('img/logo.png') }}" width="100" height="40" alt="Ezmac Marmoles" title="Ezmac Marmoles"></td>
                <th class="cabecera" colspan="3">PRESUPUESTO</th>
            </tr>
            <tr>
                <th class="ancho">Fecha</th>
                <td class="" colspan="3">{{$presupuesto->updated_at}}</td>

            </tr>
            <tr>
                <th class="ancho">Cliente</th>
                <td class="" colspan="3">{{$presupuesto->cliente}}</td>
            </tr>
            <tr>
                <th class="ancho">Teléfono</th>
                <td class="" colspan="3">{{$presupuesto->telefono}}</td>
            </tr>
            <tr>
                <th class="ancho">Domicilio</th>
                <td class="" colspan="3">{{$presupuesto->domicilio}}</td>
            </tr>
            <tr>
                <th class="separacion" colspan="4"></th>
            </tr>
        </thead>
        <tbody>
            @if (count($mesadas) != 0 || count($zocalos) != 0 || count($frentes) != 0)
                <tr>
                    <th >Material</th>
                    @if ($presupuesto->material_id == null)
                        <td class="" colspan="3"></td>
                    @else
                        <td class="" colspan="3">{{ $presupuesto->materialPresupuesto->nombre }}</td>
                    @endif
                </tr>
                <tr>
                    <th class="ancho">Cantidad</th>
                    <th colspan="2">Detalle</th>
                    <th>Precio</th>
                </tr>
                @foreach ($mesadas as $mesada)
                    <tr>
                        <td class="centro ancho">{{ $mesada->cantidad }}</td>
                        <td class="" colspan="2">Mesada de {{ $mesada->largo }} m * {{ $mesada->ancho }} m</td>
                        <td>$ {{  number_format($presupuesto->precio_momento * $mesada->mc ,2,',','.') }}</td>
                        
                    </tr>
                @endforeach
                @foreach ($zocalos as $zocalo)
                    <tr>
                        <td class="centro ancho">{{ $zocalo->cantidad }}</td>
                        <td class="" colspan="2">Zocalo de {{ $zocalo->largo }} m</td>
                        <td>$ {{  number_format($presupuesto->precio_momento * $zocalo->largo *0.1 ,2,',','.') }}</td>
                        
                    </tr>
                @endforeach 
                @foreach ($frentes as $frente)
                    <tr>
                        <td class="centro ancho">{{ $frente->cantidad }}</td>
                        <td class="" colspan="2">Frente de {{ $frente->largo }} m</td>
                        @if ($presupuesto->material_id != null)
                            <td>$ {{  number_format($presupuesto->precio_momento * $frente->largo * 0.1 + $frente->largo * $frente->metro_lineal,2,',','.') }}</td>
                        @else
                            <td>$ {{  number_format(0,2,',','.') }}</td>
                        @endif
                        
                    </tr>
                @endforeach 
            @endif
            

            @php
                $primero = true;
            @endphp

            @if ($presupuesto->cantidad_extras !=0)
            <tr>
                <th class="centro ancho" rowspan="{{$presupuesto->cantidad_extras}}">Extras</th>
                @if ($presupuesto->bacha != null && $primero == true)
                        @php
                            $primero = false;
                        @endphp
                        <td colspan="2">Bacha</td>
                        <td>$ {{number_format($presupuesto->bacha,2,',','.')}}</td>
                    </tr>
                @elseif ($presupuesto->bacha != null)
                    <tr>
                        <td colspan="2">Bacha</td>
                        <td>$ {{number_format($presupuesto->bacha,2,',','.')}}</td>
                    </tr>
                @endif
                @if ($presupuesto->per_y_peg != null && $primero == true)
                        @php
                            $primero = false;
                        @endphp
                        <td colspan="2">Perforado y Pegado</td>
                        <td>$ {{number_format($presupuesto->per_y_peg,2,',','.')}}</td>
                    </tr>
                @elseif ($presupuesto->per_y_peg != null)
                    <tr>
                        <td colspan="2">Perforado y Pegado</td>
                        <td>$ {{number_format($presupuesto->per_y_peg,2,',','.')}}</td>
                    </tr>
                @endif
                @if ($presupuesto->anafe != null && $primero == true)
                        @php
                            $primero = false;
                        @endphp
                        <td colspan="2">Anafe</td>
                        <td>$ {{number_format($presupuesto->anafe,2,',','.')}}</td>
                    </tr>
                @elseif ($presupuesto->anafe != null) 
                    <tr>
                        <td colspan="2">Anafe</td>
                        <td>$ {{number_format($presupuesto->anafe,2,',','.')}}</td>
                    </tr>
                @endif
            
            @endif
        </tbody>  
        <tfoot>
            <tr>
                <th >Total</th>
                <th colspan="2"></th>
                <td class="fuerte">$ {{number_format($presupuesto->precio_total_pesos,2,',','.')}}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>