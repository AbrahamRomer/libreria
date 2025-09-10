<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Librería</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="{{ route('libros.index') }}">📚 SearchBook</a>
    
    <div class="d-flex gap-2">
      <a class="btn btn-light" href="{{ route('libros.create') }}">+ Buscar Libro</a>
      <a class="btn btn-light" href="{{ route('libros.index') }}">📖 Ver Lista de Libros</a>
    </div>
  </div>
</nav>

<div class="container">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @yield('content')
</div>
</body>
</html>
