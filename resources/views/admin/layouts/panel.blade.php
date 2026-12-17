<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Panel') | Aura Zen</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="{{url('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- Iconos de bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="{{url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="{{url('dist/css/adminlte.min.css')}}">
  <link rel="stylesheet" href="{{ url('css/panel.css') }}?v={{ filemtime(public_path('css/panel.css')) }}">
  <!-- alertas weet alert 2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  {{-- Barra superior --}}
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
          <span class="avatar mr-2" style="width:30px;height:30px;font-size:.75rem">
            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
          </span>
          <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
          <a href="{{ route('logout') }}" class="dropdown-item"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt mr-2 text-primary"></i> Cerrar sesión
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
      </li>
    </ul>
  </nav>

  {{-- Menú lateral --}}
  <aside class="main-sidebar elevation-0">
    <a href="{{ route('admin.index') }}" class="brand-link">
      <span class="brand-logo"><i class="fas fa-spa"></i></span>
      <span class="brand-text">Aura Zen</span>
    </a>

    <div class="sidebar">
      {{--
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <span class="avatar ml-2">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
          <small>Administrador</small>
        </div>
      </div>
      --}}

      <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
          <li class="nav-item">
            <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i><p>Panel principal</p>
            </a>
          </li>
          <li class="nav-header">EQUIPO</li>
          <li class="nav-item">
            <a href="{{ route('admin.usuarios.index') }}" class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-shield"></i><p>Usuarios y permisos</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

 
  <div class="content-wrapper">
    <div class="container-fluid pt-3">
      @yield('content')
    </div>
  </div>

  <footer class="main-footer">
    &copy; {{ date('Y') }} <strong class="text-primary">Aura Zen</strong> · Centro de Bienestar &amp; Spa
  </footer>
</div>

<script src="{{url('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{url('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<!-- DataTables -->
<script src="{{url('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/jszip/jszip.min.js')}}"></script>
<script src="{{url('plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{url('plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
<script>
  // Textos de DataTables 
  $.extend(true, $.fn.dataTable.defaults, {
    language: {
      lengthMenu: 'Mostrar _MENU_ registros',
      zeroRecords: 'No se encontraron resultados',
      emptyTable: 'No hay datos en la tabla',
      info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
      infoEmpty: 'Mostrando 0 a 0 de 0 registros',
      infoFiltered: '(filtrado de _MAX_ registros en total)',
      search: 'Buscar:',
      loadingRecords: 'Cargando...',
      processing: 'Procesando...',
      paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' },
      buttons: { copy: 'Copiar', print: 'Imprimir', colvis: 'Columnas',
                 copyTitle: 'Copiado', copySuccess: { _: '%d filas copiadas', 1: '1 fila copiada' } }
    }
  });
</script>

<script src="{{url('dist/js/adminlte.min.js')}}"></script>
@stack('scripts')
</body>
</html>
