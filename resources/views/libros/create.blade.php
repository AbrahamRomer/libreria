@extends('layouts.app')

@section('content')
<h1>Registrar libro</h1>

<form action="{{ route('libros.store') }}" method="POST" class="mt-3">
  @csrf
  <div class="mb-3">
    <label for="busqueda" class="form-label">ISBN o Título</label>
    <input type="text" class="form-control" name="busqueda" id="busqueda" placeholder="Ej: 9780140328721 o Harry Potter" required>
  </div>
  <button class="btn btn-success">Buscar y Registrar</button>
</form>
@endsection
