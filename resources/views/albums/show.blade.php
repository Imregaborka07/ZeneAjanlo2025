@extends('layout')

@section('content')
    <div class="container">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $previousId) }}">Előző</a></li>
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $nextId) }}">Következő</a></li>
            </ul>
        </nav>

        <h1>Album adatai</h1>
        <p>Cím: {{ $album['title'] }}</p>
        <p>Év: {{ $album['year'] }}</p>
        <p>Előadó: {{ $album['artist'] }}</p>
        <p>Műfaj: <span class="badge text-bg-warning">{{ $album['genre'] }}</span></p>
        <p>Hosszabb leírás: {{ $album['description'] }}</p>

        <div class="text-center">
            <img src="{{ $album['image'] }}" class="rounded" alt="{{ $album['title'] }}">
        </div>
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $previousId) }}">Előző</a></li>
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $nextId) }}">Következő</a></li>
            </ul>
        </nav>
        <h2>Hasonló műfajú albumok</h2>
        <ul>
            @foreach ($samegenreAlbums as $id => $album)
                <li><a href="{{ route('albums.show', $id) }}">{{ $album['title'] }} ({{ $album['year'] }})</a></li>
            @endforeach
        </ul>


    </div>
@endsection
