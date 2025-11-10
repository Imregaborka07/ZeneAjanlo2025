<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Album;

class AlbumController extends Controller
{
    public function index() {
        $albums = Album::getAlbums();

        // return view('albums.index',
        // [
        //     'albums' => $albums
        // ]);
        $RandomNum = rand(1,6);
        $randomAlbum = $albums[$RandomNum];

        $categories = collect($albums)->pluck('genre')->unique()->values();
        return view('albums.index', compact('albums', 'categories','randomAlbum', 'RandomNum'));
    }

    public function genre(string $slug) {
        $albums = Album::getAlbums();

        // $filteredAlbums = collect($albums)->filter(function ($album) use ($slug) {
        //     return $album['genre'] === $slug;
        // });

        // vagy rövidebben:
        $filteredAlbums = collect($albums)->filter(fn($album) => $album['genre'] === $slug);

        // ellenőrzés:
        if ($filteredAlbums->isEmpty()) {
            abort(404, "Invalid genre: $slug");
        }

        return view("albums.genre", compact('filteredAlbums', 'slug'));
    }

    public function show(int $id) {
        $albums = Album::getAlbums();

        if (!array_key_exists($id, $albums)) {
            abort(404, "Album not found with ID: $id");
        }

        $album = $albums[$id];

        $previousId = ($id > 1) ? $id - 1 : count($albums);

        $nextId = ($id < count($albums) - 1) ? $id + 1 : 1;

        // filmajánló: azonos kategóriájú filmek közül maximum 3 ajánlás
        $samegenreAlbums = collect($albums)
            ->filter(fn($m, $key) => $m['genre'] === $album['genre'] && $key !== $id)
            ->take(3);

        return view("albums.show", compact('album', 'id', 'previousId', 'nextId', 'samegenreAlbums'));
    }

    public function RandomNum()
    {

        return rand(1,6);

    }
}
