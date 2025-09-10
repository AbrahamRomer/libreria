@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card mb-4">
        <div class="row g-0">
            <div class="col-md-4">
                @if($libro->portada_url)
                    <img src="{{ $libro->portada_url }}" class="img-fluid rounded-start" alt="Portada de {{ $libro->titulo }}">
                @else
                    <img src="https://via.placeholder.com/300x450?text=Sin+Portada" class="img-fluid rounded-start" alt="Sin portada">
                @endif
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title">{{ $libro->titulo }}</h3>
                    <p><strong>Autor:</strong> {{ $libro->autor ?? 'Desconocido' }}</p>
                    <p><strong>Editorial:</strong> {{ $libro->editorial ?? 'N/A' }}</p>
                    <p><strong>Fecha Publicación:</strong> {{ $libro->fecha_publicacion ?? 'N/A' }}</p>
                    <p><strong>ISBN:</strong> {{ $libro->isbn ?? 'N/A' }}</p>
                    <p><strong>Descripción:</strong> {{ $libro->descripcion ?? 'Sin descripción disponible' }}</p>

                    <div class="mt-3">
                        @if($libro->es_gratuito && $libro->link_descarga)
                            <a href="{{ $libro->link_descarga }}" target="_blank" class="btn btn-success">📥 Leerr</a>
                        @endif
                        @if($libro->link_compra)
                            <a href="{{ $libro->link_compra }}" target="_blank" class="btn btn-warning">💳 Comprar</a>
                        @endif
                        @if(!$libro->es_gratuito && !$libro->link_compra)
                            <p class="text-muted">Este libro no está disponible para lectura o compra.</p>
                        @endif
                    </div>

                    <a href="{{ route('libros.index') }}" class="btn btn-secondary mt-3">⬅ Volver a la lista</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
