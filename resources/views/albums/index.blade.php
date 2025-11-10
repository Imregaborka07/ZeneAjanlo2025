@extends('layout')

@section('content')

<h1>Üdvözöllek, ez egy zenei albumajánló laravel oldal</h1>


<h2>Zenei műfajok</h2>
@foreach ($categories as $category)
    <a href="{{ route('albums.genre', $category) }}">{{ $category }}</a>
@endforeach

<h2>Véletlenszerű album</h2>


<ul class="list-group">

    @for ($x = 1; $x <= 1; $x++)
        <li class="list-group-item"><a class="list-group-item" href="{{ route('albums.show',$RandomNum) }}">({{ $randomAlbum["title"] }})</a></li>
    @endfor


</ul>



@endsection
