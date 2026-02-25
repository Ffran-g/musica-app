@extends('layouts.app')

@section('title', 'Buscar álbumes')
@section('content')

<div class="container py-4">
    <form action="{{ route('albums.search') }}" method="GET" class="mb-4">
        <div class="input-group">
            <label for="query" class="input-group-text">Buscar Titulo</label>
            <input type="text" name="title" class="form-control" placeholder="Buscar por título..." value="{{ request('title') }}">
            <br><br>
            <label for="query" class="input-group-text">Buscar Artista</label>
            <input type="text" name="artist" class="form-control" placeholder="Buscar por artista..." value="{{ request('artist') }}">
            <br><br>
            <label for="query" class="input-group-text">Buscar Género</label>
            <select name="genre" class="form-select">
                <option value="">Todos los géneros</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                        {{ $genre }}
                    </option>
                @endforeach
            </select>
            <br><br>
            <!-- Lo dejo como 'busqueda por año', ya que no se como hacer una busqueda entre 2 franjas de años -->
            <label for="query" class="input-group-text">Buscar Año</label>
            <input type="number" name="release_year" class="form-control" placeholder="Buscar por año..." value="{{ request('release_year') }}">
            <br><br>
            <button class="btn btn-primary" type="submit">Buscar</button>
        </div>
    </form>
</div>

<!-- Copia/Pega de index.blade.php -->
@if(request('query'))
<div class="container mb-4">
    <h5>Resultados para: "{{ request('query') }}"</h5>
</div>
<div class="row row-cols-1 row-cols-md-3 g-4">
    @forelse($albums as $album)
        <div class="col">
            <div class="card h-100">
                @if($album->cover)
                    <img src="{{ Storage::url($album->cover) }}"
                         class="card-img-top"
                         style="height:200px;object-fit:cover"
                         alt="{{ $album->title }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $album->title }}</h5>
                    <p class="card-text text-muted">{{ $album->artist }} · {{ $album->release_year }}</p>
                    <span class="badge bg-secondary">{{ $album->genre }}</span>
                </div>
                <div class="card-footer">
                    <a href="{{ route('albums.show', $album) }}" class="btn btn-sm btn-outline-primary">
                        Ver detalle
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="container">
            <p class="text-muted">No se encontraron álbumes que coincidan con tu búsqueda.</p>
        </div>
    @endforelse
</div>



@endsection

