@extends('admin.layouts.panel')


@section('title', 'Usuarios y permisos')

@section('content')
  {{-- Encabezado de la página --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:1rem">
    <div>
      <h1 class="page-title">Usuarios y permisos</h1>
      <p class="page-subtitle">Da acceso al panel a tu equipo: administradores, recepcionistas y esteticistas</p>
    </div>
    <button class="btn btn-primary" data-toggle="modal" data-target="#modal-usuario">
      <i class="fas fa-user-plus mr-1"></i> Agregar usuario
    </button>
  </div>



  {{-- Lista de usuarios --}}
  <div class="card mb-3">
    <!-- <div class="card-header"><h3 class="card-title mb-0">Equipo</h3></div> -->
    <div class="card-body">
      <table id="tabla-usuarios" class="table table-hover w-100">
        <thead>
          <tr>
            <th class="pl-4">Usuario</th>
            {{-- <th>Rol</th> --}}
            <th class="text-right pr-4">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($usuarios as $user)
            <tr>
              <td class="pl-4">
                <div class="d-flex align-items-center">
                  <span class="avatar mr-2">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                  <div>
                    <strong>{{ $user->name }}</strong>
                    @if ($user->id === Auth::id())
                      <small class="text-primary">(tú)</small>
                    @endif
                    <small class="d-block text-muted">{{ $user->email }}</small>
                  </div>
                </div>
              </td>
              {{-- <td><span class="role role-admin">Administrador</span></td> --}}
              <td class="text-right pr-4">
                <button type="button" class="btn btn-icon btn-icon-view" title="Ver"
                        data-toggle="modal" data-target="#modal-ver"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}"
                        data-initial="{{ strtoupper(mb_substr($user->name, 0, 1)) }}"
                        data-me="{{ $user->id === Auth::id() ? '1' : '0' }}"
                        data-url="{{ route('admin.usuarios.show', $user->id) }}">
                  <i class="fas fa-eye"></i>
                </button>
                <button type="button" class="btn btn-icon ml-1" title="Editar"
                        data-toggle="modal" data-target="#modal-editar"
                        data-id="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}"
                        data-me="{{ $user->id === Auth::id() ? '1' : '0' }}"
                        data-url="{{ route('admin.usuarios.update', $user->id) }}">
                  <i class="fas fa-pen"></i>
                </button>
                <button type="button" class="btn btn-icon btn-icon-danger ml-1 btn-eliminar" title="Borrar"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}"
                        data-me="{{ $user->id === Auth::id() ? '1' : '0' }}"
                        data-url="{{ route('admin.usuarios.destroy', $user->id) }}">
                  <i class="fas fa-trash"></i>
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  
  {{-- Modal: nuevo usuario --}}
  <div class="modal fade" id="modal-usuario" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content" method="POST" action="{{ route('admin.usuarios.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title font-weight-bold">Agregar usuario</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ $errors->editar->any() ? '' : old('name') }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label for="email">Correo</label>
            <input type="email" id="email" name="email" value="{{ $errors->editar->any() ? '' : old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          {{-- 
          <div class="form-group">
            <label for="rol">Rol</label>
            <select id="rol" name="rol" class="custom-select">
              @foreach ($roles as $clave => $nombre)
                <option value="{{ $clave }}">{{ $nombre }}</option>
              @endforeach
            </select>
          </div>
          --}}
          <div class="form-row">
            <div class="form-group col-sm-6 mb-0">
              <label for="password">Contraseña</label>
              <input type="password" id="password" name="password"
                     class="form-control @error('password') is-invalid @enderror" required minlength="8">
              @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group col-sm-6 mb-0">
              <label for="password_confirmation">Confirmar</label>
              <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Agregar</button>
        </div>
      </form>
    </div>
  </div>


  
  <form id="form-eliminar" method="POST" action="#" class="d-none">
    @csrf
    @method('DELETE')
  </form>

  {{-- Modal: editar usuario --}}
  @php
    $errEditar = $errors->editar;
    $idEditar  = old('usuario_id');
  @endphp
  <div class="modal fade" id="modal-editar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content" method="POST" id="form-editar"
            action="{{ $idEditar ? route('admin.usuarios.update', $idEditar) : '#' }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="usuario_id" id="editar-id" value="{{ $idEditar }}">

        <div class="modal-header">
          <h5 class="modal-title font-weight-bold">Editar usuario</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="editar-name">Nombre</label>
            <input type="text" id="editar-name" name="name" value="{{ $errEditar->any() ? old('name') : '' }}"
                   class="form-control {{ $errEditar->has('name') ? 'is-invalid' : '' }}" required>
            @error('name', 'editar') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label for="editar-email">Correo</label>
            <input type="email" id="editar-email" name="email" value="{{ $errEditar->any() ? old('email') : '' }}"
                   class="form-control {{ $errEditar->has('email') ? 'is-invalid' : '' }}" required>
            @error('email', 'editar') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>

          {{-- Contraseña--}}
          <div id="editar-clave-box">
            <button type="button" class="btn btn-light" data-toggle="collapse" data-target="#cambiar-clave">
              <i class="fas fa-key mr-1"></i> Cambiar contraseña
            </button>

            <div id="cambiar-clave" class="collapse {{ $errEditar->has('password') ? 'show' : '' }} mt-3">
              <div class="form-row">
                <div class="form-group col-sm-6 mb-0">
                  <label for="editar-password">Nueva contraseña</label>
                  <input type="password" id="editar-password" name="password" minlength="8"
                         class="form-control {{ $errEditar->has('password') ? 'is-invalid' : '' }}">
                  @error('password', 'editar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group col-sm-6 mb-0">
                  <label for="editar-password_confirmation">Confirmar nueva</label>
                  <input type="password" id="editar-password_confirmation" name="password_confirmation" class="form-control">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="modal-ver" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title font-weight-bold">Datos del usuario</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body text-center">
          <span class="avatar avatar-lg mb-3" id="ver-initial"></span>
          <ul class="list-group list-group-flush text-left">
            <li class="list-group-item d-flex">
              <span class="data-label">Nombre</span>
              <strong>
                <span id="ver-name"></span>
                <small class="text-primary d-none" id="ver-me">(tú)</small>
              </strong>
            </li>
            <li class="list-group-item d-flex">
              <span class="data-label">Correo</span>
              <strong id="ver-email"></strong>
            </li>
          </ul>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
          <a href="#" class="btn btn-primary" id="ver-url">
            Ver perfil completo <i class="fas fa-arrow-right ml-1"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection

{{-- DataTable de usuarios, script --}}
@push('scripts')
  <script>
    $(function () {
      $('#tabla-usuarios').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 7,
        lengthMenu: [7, 20, 50, 100],
        order: [[0, 'asc']],
        columnDefs: [
          { targets: -1, orderable: false, searchable: false } 
        ],
        dom: "<'row'<'col-md-6'B><'col-md-6'f>>" +
             "<'row'<'col-12'tr>>" +
             "<'row align-items-center'<'col-md-3'l><'col-md-4'i><'col-md-5'p>>",
        buttons: [
          {
            extend: 'collection',     
            text: 'Reportes',
            buttons: [
              { extend: 'copy',  exportOptions: { columns: ':not(:last-child)' } },
              { extend: 'pdf',   exportOptions: { columns: ':not(:last-child)' } },
              { extend: 'csv',   exportOptions: { columns: ':not(:last-child)' } },
              { extend: 'excel', exportOptions: { columns: ':not(:last-child)' } },
              { extend: 'print', exportOptions: { columns: ':not(:last-child)' } }
            ]
          },
          { extend: 'colvis', text: 'Columnas' }
        ]
      });
    });
  </script>
@endpush

@push('scripts')
  <script>
    $('#modal-ver').on('show.bs.modal', function (e) {
      const btn = $(e.relatedTarget);
      $('#ver-initial').text(btn.data('initial'));
      $('#ver-name').text(btn.data('name'));
      $('#ver-email').text(btn.data('email'));
      $('#ver-me').toggleClass('d-none', btn.data('me') != 1);
      $('#ver-url').attr('href', btn.data('url'));
    });

 
    $('#modal-editar').on('show.bs.modal', function (e) {
      if (!e.relatedTarget) return; 
      const btn  = $(e.relatedTarget);
      const form = $('#form-editar');

      form.attr('action', btn.data('url'));
      $('#editar-id').val(btn.data('id'));
      $('#editar-name').val(btn.data('name'));
      $('#editar-email').val(btn.data('email'));

  
      form.find('.is-invalid').removeClass('is-invalid');
      form.find('.invalid-feedback').remove();
      form.find('input[type=password]').val('');
      $('#cambiar-clave').collapse('hide');
    });

    
    $(document).on('click', '.btn-eliminar', function () {
      const btn = $(this);


      const nombre = $('<span>').text(btn.data('name')).html();
      const correo = $('<span>').text(btn.data('email')).html();
      const inicial = $('<span>').text(String(btn.data('name')).charAt(0).toUpperCase()).html();
      const esYo = btn.data('me') == 1;

      Swal.fire({
        customClass: { popup: 'swal-eliminar' },  
        icon: 'error',
        iconHtml: '<i class="fas fa-trash-alt"></i>',
        title: esYo
          ? '¿Seguro que quieres eliminar tu propia cuenta?'
          : '¿Seguro que quieres eliminar a ' + nombre + '?',
        html:
          '<div class="borrar-usuario">' +
            '<span class="avatar">' + inicial + '</span>' +
            '<div><strong>' + nombre + (esYo ? ' <small>(tú)</small>' : '') + '</strong>' +
            '<small class="d-block text-muted">' + correo + '</small></div>' +
          '</div>' +
          '<div class="borrar-aviso"><i class="fas fa-exclamation-triangle mr-1"></i>' +
            (esYo
              ? 'Se cerrará tu sesión y no podrás volver a entrar con esta cuenta. Esta acción no se puede deshacer.'
              : 'Se borrará su cuenta y no podrá volver a entrar. Esta acción no se puede deshacer.') +
          '</div>',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-trash-alt mr-1"></i> Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#8a8380',
        reverseButtons: true,
        focusCancel: true  
      }).then(function (result) {
        if (result.isConfirmed) {
          $('#form-eliminar').attr('action', btn.data('url')).submit();
        }
      });
    });
  </script>
@endpush

{{-- Mensaje de éxito después de guardar (SweetAlert2) --}}
@if (session('message'))
  @push('scripts')
    <script>
      Swal.fire({
        position: 'center',
        icon: @json(session('icon', 'success')),
        title: @json(session('message')),
        showConfirmButton: false,
        timer: 1500
      });
    </script>
  @endpush
@endif

@if ($errors->any())
  @push('scripts')
    <script>
      $(function () { $('#modal-usuario').modal('show'); });
    </script>
  @endpush
@endif

@if ($errors->editar->any())
  @push('scripts')
    <script>
      $(function () { $('#modal-editar').modal('show'); });
    </script>
  @endpush
@endif
