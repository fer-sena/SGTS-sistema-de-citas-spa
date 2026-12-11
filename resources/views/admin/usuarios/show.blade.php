@extends('admin.layouts.panel')

@section('title', 'Ver usuario')

@section('content')

  <a href="{{ route('admin.usuarios.index') }}" class="back-link">
    <i class="fas fa-arrow-left mr-2"></i> Volver a usuarios
  </a>
  <div class="mb-3">
    <h1 class="page-title">Datos del usuario</h1>
    <p class="page-subtitle">Información de la cuenta y su actividad</p>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <div class="row align-items-center">
        <div class="col-md-auto text-center mb-3 mb-md-0">
          <span class="avatar avatar-lg">{{ strtoupper(mb_substr($usuario->name, 0, 1)) }}</span>
        </div>
        <div class="col-md">
          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex">
              <span class="data-label">Nombre</span>
              <strong>
                {{ $usuario->name }}
                @if ($usuario->id === Auth::id())
                  <small class="text-primary">(tú)</small>
                @endif
              </strong>
            </li>
            <li class="list-group-item d-flex">
              <span class="data-label">Correo</span>
              <strong>{{ $usuario->email }}</strong>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header"><h3 class="card-title mb-0">Historial de citas</h3></div>
    <div class="card-body d-flex flex-column align-items-center justify-content-center text-center text-muted py-5">
      <i class="far fa-calendar-alt fa-3x mb-3"></i>
      <p class="mb-0">Próximamente</p>
    </div>
  </div>
@endsection
