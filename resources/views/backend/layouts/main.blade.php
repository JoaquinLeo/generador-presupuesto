<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.css" />
    <title>@yield('title')</title>
</head>


<body>

  <nav class="nav navbar navbar navbar-expand-lg bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" ><img src="{{ asset('img/logo.png') }}" width="100" height="40" alt="Ezmac Marmoles" title="Ezmac Marmoles"></a>
      <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
        <ul class="navbar-nav mr-auto fs-5 gap-2">
          <li class="nav-item">
            <a class="nav-link text-white  border border-2 border-success rounded" href="{{ route('presupuestos.create') }}">Generar Presupuesto</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white  border border-2 border-success rounded" href="{{ route('presupuestos.index') }}">Historial de Presupuestos</a>
          </li>

          <li class="nav-item dropdown  border border-2 border-success rounded">
            <a id="navbarDropdown" class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
              Materiales
            </a>
            <ul class="dropdown-menu dropdown-menu-end bg-dark text-center" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item text-white bg-dark" href="{{ route('materiales.index') }}">Visualizar</a></li>
              <li><a class="dropdown-item text-white bg-dark" href="{{ route('materiales.create') }}">Agregar</a></li>
              <li><a class="dropdown-item text-white bg-dark" href="{{ route('dolar.edit',1) }}">Editar dolar</a></li>
            </ul>
          </li>

          <li class="nav-item dropdown  border border-2 border-success rounded">
            <a id="navbarDropdown" class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
              Catalogo
            </a>
            <ul class="dropdown-menu dropdown-menu-end bg-dark text-center" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item text-white bg-dark" href="{{ route('catalogo','Nacionales') }}">Nacionales</a></li>
              <li><a class="dropdown-item text-white bg-dark" href="{{ route('catalogo','Extranjeros') }}">Extranjeros</a></li>
              <li><a class="dropdown-item text-white bg-dark" href="{{ route('catalogo','Ambos') }}">Ambos</a></li>
            </ul>
          </li>

        </ul>
      </div>
  </nav>
  @yield('content')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  


</body>

</html>