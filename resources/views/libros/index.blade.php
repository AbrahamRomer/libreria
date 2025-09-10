@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lista de Libros</h1>
        <a href="{{ route('libros.create') }}" class="btn btn-success">Buscar y Registrar Libro</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($libros->count())
        <div class="row">
            @foreach($libros as $libro)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        @if($libro->portada_url)
                            <img src="{{ $libro->portada_url }}" class="card-img-top" alt="Portada de {{ $libro->titulo }}">
                        @else
                            <img src="https://via.placeholder.com/150x220?text=Sin+Portada" class="card-img-top" alt="Sin portada">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $libro->titulo }}</h5>
                            <p class="card-text">
                                <strong>Autor:</strong> {{ $libro->autor ?? 'Desconocido' }} <br>
                                <strong>Editorial:</strong> {{ $libro->editorial ?? 'N/A' }}
                            </p>

                            @if($libro->link_descarga)
                                <a href="{{ $libro->link_descarga }}" target="_blank" class="btn btn-success btn-sm mb-1 w-100">📖 Leer / Descargar</a>
                            @endif

                            @if($libro->link_compra)
                                <a href="{{ $libro->link_compra }}" target="_blank" class="btn btn-warning btn-sm w-100 mb-1">💳 Comprar</a>
                            @endif

                            <a href="{{ route('libros.show', $libro->id) }}" class="btn btn-primary btn-sm w-100">Ver Detalles</a>

                            <form action="{{ route('libros.destroy', $libro->id) }}" method="POST" class="mt-1" onsubmit="return confirm('¿Seguro que deseas eliminar este libro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $libros->links() }}
        </div>
    @else
        <p>No hay libros disponibles.</p>
    @endif
</div>
@endsection
