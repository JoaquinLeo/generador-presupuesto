@extends('backend.layouts.main')
@section('title', 'Materiales')
@section('content')
    
<div class="container-fluid mt-3">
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
        <div class="col-5">
            @forelse($materialesPesos as $materialPeso)
            @if($loop->first)
                <table class="table table-bordered border border-2 border-dark">
                    <thead class="thead-dark">
                        <tr>
                            <td colspan="4" class="justify-content-center text-center align-middle fs-5 table-dark">Productos Nacionales</td>
                        </tr>
                        <tr>
                            <th class="align-middle">Nombre</th>
                            <th class="align-middle">Pesos</th>
                            <th class="align-middle">Imagen</th>
                            <th class="d-flex justify-content-center align-middle">Opciones</th>
                        </tr>
                    </thead>
            @endif
                <tbody>
                    <tr>
                        <td>{{ $materialPeso->nombre }}</td>
                        <td>{{ number_format($materialPeso->precio,2,',','.') }}</td>
                        @if ($materialPeso->imagen != null)
                            <td class="text-center"><img src="{{ asset('svg/check.png') }}" width="20" height="20" alt="Check" title="Check"></td> 
                        @else
                            <td class="text-center"><img src="{{ asset('svg/uncheck.png') }}" width="20" height="20" alt="Uncheck" title="Uncheck"></td>
                        @endif
                        <td class="d-flex justify-content-center align-middle">
                        {{ Form::model($materialesPesos, [ 'method' => 'delete' , 'route' => ['materiales.destroy', $materialPeso->id] ]) }}
                        @csrf
                        <a href="{{ route('materiales.show', ['materiale' => $materialPeso->id ]) }}" class="btn btn-info"><img src="{{ asset('svg/show.svg') }}" width="20" height="20" alt="Mostrar" title="Mostrar"></a>
                        <a href="{{ route('materiales.edit', ['materiale' => $materialPeso->id ]) }}" class="btn btn-primary"><img src="{{ asset('svg/edit.svg') }}" width="20" height="20" alt="Editar" title="Editar"></a>
                        <button type="submit" name="borrar{{ $materialPeso->id }}" class="btn btn-danger" onclick="if (!confirm('Está seguro de borrar el material?')) return false;"><img src="{{ asset('svg/delete.svg') }}" width="20" height="20" alt="Borrar" title="Borrar"></button>
                        {!!Form::close()!!}
                        </td>
                    </tr>
                </tbody>  
            @if($loop->last)
                </table>
                {!! $materialesPesos->appends(['materialesDolar' => $materialesDolar->currentPage()])->links() !!}
            @endif
            @empty
            <table class="table container">
                <tr>
                    <td class="text-center">No hay productos nacionales cargados</td>
                </tr>
            </table>
            @endforelse
        </div>
        <div class="col-6">
            @forelse($materialesDolar as $materialDolar)
            @if($loop->first)
                <table class="table table-bordered border border-2 border-dark">
                    <thead>
                        <tr>
                            <td colspan="4" class="justify-content-center text-center align-middle fs-5 table-dark">Productos Extranjeros</td>
                            <td class="justify-content-center text-center align-middle fs-5 table-dark">Dolar actual: {{number_format($dolar[0]->precio,2,',','.')}}</td>
                        </tr>

                        <tr>
                            <th class="align-middle">Nombre</th>
                            <th class="align-middle">Pesos</th>
                            <th class="align-middle">Dolar</th>
                            <th class="align-middle">Imangen</th>
                            <th class="d-flex justify-content-center align-middle">Opciones</th>
                        </tr>
                    </thead>
            @endif
                <tbody>
                    <tr>
                        <td>{{ $materialDolar->nombre }}</td>
                        <td>{{ number_format($materialDolar->precio * $dolar[0]->precio,2,',','.') }}</td>
                        <td>{{ number_format($materialDolar->precio,2,',','.') }}</td>
                        @if ($materialDolar->imagen != null)
                            <td class="text-center"><img src="{{ asset('svg/check.png') }}" width="20" height="20" alt="Mostrar" title="Mostrar"></td> 
                        @else
                            <td class="text-center"><img src="{{ asset('svg/uncheck.png') }}" width="20" height="20" alt="Mostrar" title="Mostrar"></td>
                        @endif
                        <td class="d-flex justify-content-center align-middle">
                        {{ Form::model($materialesDolar, [ 'method' => 'delete' , 'route' => ['materiales.destroy', $materialDolar->id] ]) }}
                        @csrf
                        <a href="{{ route('materiales.show', ['materiale' => $materialDolar->id ]) }}" class="btn btn-info"><img src="{{ asset('svg/show.svg') }}" width="20" height="20" alt="Mostrar" title="Mostrar"></a>
                        <a href="{{ route('materiales.edit', ['materiale' => $materialDolar->id ]) }}" class="btn btn-primary"><img src="{{ asset('svg/edit.svg') }}" width="20" height="20" alt="Editar" title="Editar"></a>
                        <button type="submit" name="borrar{{ $materialDolar->id }}" class="btn btn-danger" onclick="if (!confirm('Está seguro de borrar el material?')) return false;"><img src="{{ asset('svg/delete.svg') }}" width="20" height="20" alt="Borrar" title="Borrar"></button>
                        {!!Form::close()!!}
                        </td>
                    </tr>
                </tbody>  
            @if($loop->last)
                </table>
                {!! $materialesDolar->appends(['materialesPesos' => $materialesPesos->currentPage()])->links() !!}
            @endif
            @empty
            <table class="table">
                <tr>
                    <td class="text-center">No hay productos extrangeros cargados</td>
                </tr>
            </table>
            @endforelse
        </div>
    </div>

</div>

    
@endsection