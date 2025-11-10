<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    // modellezzük a filmeket egy tömbbel
    public static function getAlbums() {
        return [
            1 => [
                'title' => 'The Who',
                'artist' => ' Pete Townshend',
                'genre' => 'Rock',
                'year' => 1971,
                'description' => 'A dal 1971-ben debütált, a szövegét pedig a banda gitárosa, a többszörös díjnyertes Pete Townshend írta.',
                'image' => 'https://imgs.search.brave.com/iZdheiJTA4C63KmoklxBNLbaUnxQpKc_vtrm9vXpSoI/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/dGhld2hvLmNvbS93/cC1jb250ZW50L3Vw/bG9hZHMvMjAyNS8w/OS9TdGF0aWNfU29j/aWFsLUluc3RhZ3Jh/bV80MDB4NDAwX1Ro/ZVdob18yMDI1X1Jl/Z2lvbmFsX0Fjcmlz/dXJlQXJlbmFfMTAw/MS0xLmpwZw'
            ],
            2 => [
                'title' => 'Houdini',
                'artist' => 'Dua Lipa',
                'genre'=> 'Pop',
                'year' => 2023,
                'description'=> 'Táncolható, diszkós popdal önbizalomról és szabadságról.',
                'image'=> 'https://imgs.search.brave.com/7hGx82goEA8HxSuDTzZ_9J98QO6WuUt62roOET7W9RQ/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly91cGxv/YWQud2lraW1lZGlh/Lm9yZy93aWtpcGVk/aWEvZW4vdGh1bWIv/YS9hMC9EdWFfTGlw/YV8tX0hvdWRpbmku/cG5nLzI1MHB4LUR1/YV9MaXBhXy1fSG91/ZGluaS5wbmc'
            ],
            3 => [
                'title' => 'So What',
                'artist' => 'Miles Davis',
                'genre'=> 'Jazz',
                'year' => 1959,
                'description'=> 'Laza, improvizatív jazzklasszikus hűvös, elegáns hangulattal.',
                'image'=> 'https://imgs.search.brave.com/MkN32eBRR326_EyYF1vaQbI2SjwabDoc36oCEc3yHD8/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tLm1l/ZGlhLWFtYXpvbi5j/b20vaW1hZ2VzL0kv/MzFaUzRNRU5HQ0wu/anBn'
            ],
            4 => [
                'title' => 'Ki raj',
                'artist' => 'Nagy Péter',
                'genre'=> 'Jazz',
                'year' => 1969,
                'description'=> 'Nagyon jó',
                'image'=> 'https://imgs.search.brave.com/xsSkVosYc5hv4bRnrE_Rfqrwg6amnOj24JHeYJLFys8/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pLmV0/c3lzdGF0aWMuY29t/LzM1NDAxODQ0L3Iv/aWwvNzE4NDRmLzY4/MTcxOTkxMDUvaWxf/MzAweDMwMC42ODE3/MTk5MTA1X2RsMzIu/anBn'
            ],
            5 => [
                'title' => 'Rajosan',
                'artist' => 'Mario',
                'genre'=> 'Pop',
                'year' => 2025,
                'description'=> 'Mulatós cigány zene',
                'image'=> 'https://imgs.search.brave.com/2LlgaJ64Rt8qo3k6-F3goUVuYn1WvB9DgM71Vd3NFkE/rs:fit:0:180:1:0/g:ce/aHR0cHM6Ly9wb3Bu/YWJsZS5jb20vaW1h/Z2VzL3NvbmdzL2xh/cmdlL2h1bmdhcnlf/cmFqb3Nhbl8zX2Vz/c2VtbV9tYXJpb18x/NzQ0OTY4NTE5Lmpw/Zw'
            ],
            6 => [
                'title' => 'Led Zeppelin',
                'artist' => 'Willie Dixon',
                'genre' => 'Rock',
                'year' => 2001,
                'description' => 'Nagyon jó rock zene',
                'image' => 'https://imgs.search.brave.com/TIZCy3ZfJkF8rqZtsLYQi1F0QE7QPnbZgA6-YsU9sjk/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9jZG4u/YnJpdGFubmljYS5j/b20vNDYvMjMwNDYt/MDA0LTI4MTQyMDQ5/L0xlZC1aZXBwZWxp/bi5qcGc'
            ],
        ];
    }
}
