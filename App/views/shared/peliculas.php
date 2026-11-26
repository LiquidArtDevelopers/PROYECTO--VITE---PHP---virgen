<?php
$matrixContent = require app_path("content/matrix.php");
$films = $matrixContent[$lang]["films"];
$movies = $matrixContent[$lang]["movies"];
$mainMovies = array_slice($movies, 0, 4, true);
$pageTitle = $films["title"];
$pageDescription = $films["description"];
$canonical = $filmBase;
$shareImage = "assets/img/views/film-matrix-reloaded.webp";
?>
<!doctype html>
<html lang="<?= e($lang) ?>">
    <head>
        <?php require app_path("includes/matrix-head.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/" . $lang . "/nav.php"); ?>
        <div id="smooth-wrapper">
            <div id="smooth-content">
                <main id="contenido" class="peliculas" tabindex="-1">
                    <header class="header02">
                        <img src="<?= asset($shareImage) ?>" width="960" height="540" alt="" fetchpriority="high" decoding="async" />
                        <?php require app_path("includes/moduloLluvia01.php"); ?>
                        <div>
                            <p><?= e($copy["kicker"]) ?></p>
                            <h1><?= e($films["heading"]) ?></h1>
                            <p><?= e($films["intro"]) ?></p>
                            <div>
                                <a class="boton" href="#largometrajes"><?= e($copy["explore"]) ?> <span aria-hidden="true">↓</span></a>
                                <a href="#orden"><?= e($copy["order"]) ?> <span aria-hidden="true">↓</span></a>
                            </div>
                        </div>
                    </header>

                    <section id="largometrajes" aria-labelledby="largometrajes-titulo">
                        <div>
                            <h2 id="largometrajes-titulo"><?= e($films["collection_heading"]) ?></h2>
                            <p><?= e($films["collection_intro"]) ?></p>
                        </div>
                        <div>
                            <?php foreach ($mainMovies as $filmId => $card): ?>
                                <?php require app_path("views/shared/_film-card.php"); ?>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section id="orden" aria-labelledby="orden-titulo">
                        <div>
                            <h2 id="orden-titulo"><?= e($copy["order"]) ?></h2>
                        </div>
                        <ol>
                            <?php foreach ($mainMovies as $filmId => $card): ?>
                                <li>
                                    <a href="<?= url($filmBase . "/" . $filmId) ?>">
                                        <span><?= e($card["title"]) ?></span>
                                        <time datetime="<?= e($card["year"]) ?>"><?= e($card["year"]) ?></time>
                                        <span aria-hidden="true">↗</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                        <article>
                            <h3><?= e($films["order_heading"]) ?></h3>
                            <p><?= e($films["order_intro"]) ?></p>
                        </article>
                    </section>

                    <section aria-labelledby="animacion">
                        <div>
                            <h2 id="animacion"><?= e($films["extra_heading"]) ?></h2>
                            <p><?= e($films["extra_intro"]) ?></p>
                        </div>
                        <?php
                        $filmId = "animatrix";
                        $card = $movies[$filmId];
                        require app_path("views/shared/_film-card.php");
                        ?>
                    </section>
                </main>
                <?php require app_path("includes/" . $lang . "/footer.php"); ?>
            </div>
        </div>
    </body>
</html>
