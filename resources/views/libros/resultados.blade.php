@extends('layouts.app')

@section('content')
<h1>Resultados para "{{ $busqueda }}"</h1>

<a href="{{ route('libros.index') }}" class="btn btn-secondary mb-3">📋 Ver lista de libros</a>

@if(count($resultados))
  <div class="row">
    @foreach($resultados as $item)
      @php 
        $info = $item['volumeInfo'];
        $buyLink = $item['saleInfo']['buyLink'] ?? null;
        $webReaderLink = $item['accessInfo']['webReaderLink'] ?? null;
        $viewability = $item['accessInfo']['viewability'] ?? '';
        $pdfAvailable = $item['accessInfo']['pdf']['isAvailable'] ?? false;
        $epubAvailable = $item['accessInfo']['epub']['isAvailable'] ?? false;
        $es_leible = in_array($viewability, ['FULL_PUBLIC_DOMAIN','FULL_VIEW']);
        $es_descargable = $pdfAvailable || $epubAvailable;
      @endphp
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          @if(isset($info['imageLinks']['thumbnail']))
            <img src="{{ $info['imageLinks']['thumbnail'] }}" class="card-img-top" alt="Portada">
          @endif
          <div class="card-body">
            <h5 class="card-title">{{ $info['title'] }}</h5>
            <p><strong>Autor:</strong> {{ $info['authors'][0] ?? 'Desconocido' }}</p>
            <form action="{{ route('libros.registrarSeleccion') }}" method="POST">
              @csrf
              <input type="hidden" name="info" value="{{ json_encode($item) }}">
              <button class="btn btn-primary btn-sm">Registrar</button>
            </form>
            <div class="mt-2">
              @if($es_leible && $webReaderLink)
                <a href="{{ $webReaderLink }}" target="_blank" class="btn btn-success btn-sm">Leer</a>
              @endif
              @if($es_descargable && $webReaderLink)
                <a href="{{ $webReaderLink }}" target="_blank" class="btn btn-info btn-sm">Leer</a>
              @endif
              @if($buyLink)
                <a href="{{ $buyLink }}" target="_blank" class="btn btn-warning btn-sm">Comprar</a>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@else
<p>No se encontraron libros.</p>
@endif
@endsection
