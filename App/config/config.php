<?php

return [
    "langs" => ["es", "eu"],
    "lang_default" => env("LANG_DEFAULT", "es"),
    "global_routes" => [
        "/showroom" => ["view" => "showroom.php", "resources" => "src/assets/js/showroom.js"],
    ],
    "post_routes" => ["/app/artForm02" => "app/artForm02.php"],
    "redirect_routes" => [
        "/es/quienes-somos" => "/es#universo",
        "/es/quienessomos" => "/es#universo",
        "/eu/quienessomos" => "/eu#universo",
        "/eu/quienes-somos" => "/eu#universo",
        "/eu/contacto" => "/eu/kontaktua",
        "/es/servicios" => "/es/peliculas",
        "/eu/servicios" => "/eu/filmak",
        "/es/servicio1" => "/es/peliculas/matrix",
        "/es/servicios/servicio1" => "/es/peliculas/matrix",
        "/eu/servicio1" => "/eu/filmak/matrix",
        "/eu/servicios/servicio1" => "/eu/filmak/matrix",
        "/es/servicio2" => "/es/peliculas/matrix-reloaded",
        "/es/servicios/servicio2" => "/es/peliculas/matrix-reloaded",
        "/eu/servicio2" => "/eu/filmak/matrix-reloaded",
        "/eu/servicios/servicio2" => "/eu/filmak/matrix-reloaded",
        "/es/preguntas-frecuentes" => "/es/peliculas#orden",
        "/eu/preguntas-frecuentes" => "/eu/filmak#orden",
    ],
    "routes" => [
        "es" => [
            "/es" => ["view" => "inicio.php", "resources" => "src/assets/js/inicio.js"],
            "/es/peliculas" => ["view" => "peliculas.php", "resources" => "src/assets/js/peliculas.js"],
            "/es/contacto" => ["view" => "contacto.php", "resources" => "src/assets/js/contacto.js"],
            "/es/peliculas/matrix" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix",
            ],
            "/es/peliculas/matrix-reloaded" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix-reloaded",
            ],
            "/es/peliculas/matrix-revolutions" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix-revolutions",
            ],
            "/es/peliculas/matrix-resurrections" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix-resurrections",
            ],
            "/es/peliculas/animatrix" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "animatrix",
            ],
            "/es/404" => ["view" => "404.php", "resources" => "src/assets/js/404.js"],
        ],
        "eu" => [
            "/eu" => ["view" => "inicio.php", "resources" => "src/assets/js/inicio.js"],
            "/eu/filmak" => ["view" => "peliculas.php", "resources" => "src/assets/js/peliculas.js"],
            "/eu/kontaktua" => ["view" => "contacto.php", "resources" => "src/assets/js/contacto.js"],
            "/eu/filmak/matrix" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix",
            ],
            "/eu/filmak/matrix-reloaded" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix-reloaded",
            ],
            "/eu/filmak/matrix-revolutions" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix-revolutions",
            ],
            "/eu/filmak/matrix-resurrections" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "matrix-resurrections",
            ],
            "/eu/filmak/animatrix" => [
                "view" => "pelicula.php",
                "resources" => "src/assets/js/pelicula.js",
                "film" => "animatrix",
            ],
            "/eu/404" => ["view" => "404.php", "resources" => "src/assets/js/404.js"],
        ],
    ],
];
