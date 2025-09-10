@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Bienvenido, Administrador</h2>
    <p>Desde aquí puedes gestionar los libros.</p>
    <a href="{{ route('logout') }}" class="btn btn-danger">Cerrar sesión</a>
</div>
@endsection
