@extends('layout')

@section('content')

<h1>Szűrt zenelista (Kategória: {{ $slug }})</h1>

Szűrt zenék:
<ul class="list-group">

    @foreach ($filteredAlbums as $id => $album)
    <li class="list-group-item"><a class="list-group-item" href="{{ route('albums.show', $id) }}">{{ $album["title"] }} ({{ $album["year"] }})</a></li>

    @endforeach
</ul>
@endsection
