<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $movies = [
        [
            'id' => 1,
            'title' => 'Праздники',
            'poster' => '/images/movies/card_1.svg',
            'age' => '12+',
            'genres' => ['комедия'],
            'premiere' => false,
            'showtimes' => [
                ['time' => '15:35', 'format' => '2D', 'price' => 1233, 'hall' => 'Зал 3'],
                ['time' => '17:40', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 6 VIP'],
                ['time' => '19:15', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 4'],
                ['time' => '21:05', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 3'],
                ['time' => '21:40', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 6 VIP'],
                ['time' => '22:45', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 3'],
            ],
        ],
    
        [
            'id' => 2,
            'title' => 'Мег 2: Бездна',
            'poster' => '/images/movies/card_2.svg',
            'age' => '16+',
            'genres' => ['экшен', 'триллер'],
            'showtimes' => [
                ['time' => '15:35', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 6 VIP'],
                ['time' => '17:40', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 2 Auro'],
                ['time' => '19:15', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 4'],
            ],
        ],
    
        [
            'id' => 3,
            'title' => 'Заложники',
            'poster' => '/images/movies/card_3.svg',
            'age' => '16+',
            'genres' => ['экшен', 'триллер'],
            'showtimes' => [
                ['time' => '16:10', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 1'],
                ['time' => '21:30', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 1'],
            ],
        ],
    
        [
            'id' => 4,
            'title' => 'Леди Баг и Супер-Кот: Пробуждение силы',
            'poster' => '/images/movies/card_4.svg',
            'age' => '6+',
            'genres' => ['фэнтези', 'боевик', 'мелодрама', 'мультфильм', 'комедия'],
            'showtimes' => [
                ['time' => '16:10', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 1'],
                ['time' => '21:30', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 1'],
            ],
        ],
    
        [
            'id' => 5,
            'title' => 'Когда не загрузилась афиша',
            'poster' => null,
            'age' => '6+',
            'premiere' => true,
            'genres' => ['комедия'],
            'tomorrow' => false,
            'showtimes' => [
                ['time' => '15:35', 'format' => '2D', 'price' => 1233, 'hall' => 'Зал 3'],
                ['time' => '17:40', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 6 VIP'],
            ],
        ],
    
        [
            'id' => 6,
            'title' => 'Руслан и Людмила. Больше, чем сказка',
            'poster' => '/images/movies/card_6.svg',
            'age' => '12+',
            'premiere' => true,
            'genres' => ['анимационое приключение'],
            'tomorrow' => true,
        ],
    ];


    return view('pages.home', compact('movies'));

});
