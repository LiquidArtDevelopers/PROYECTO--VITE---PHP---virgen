<?php
$matrixContent = require app_path("content/matrix.php");
$home = $matrixContent[$lang]["home"];
$movies = $matrixContent[$lang]["movies"];
$pageTitle = $home["title"];
$pageDescription = $home["description"];
$canonical = "/" . $lang;
$shareImage = "assets/img/views/matrix-hero.webp";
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
                <main id="contenido" class="inicio" tabindex="-1">
                    <header class="header01">
                        <img
                            src="<?= asset($shareImage) ?>"
                            srcset="<?= asset("assets/img/views/matrix-hero-small.webp") ?> 980w, <?= asset($shareImage) ?> 1760w"
                            sizes="100vw"
                            width="1760"
                            height="605"
                            alt=""
                            fetchpriority="high"
                            decoding="async"
                        />
                        <?php require app_path("includes/moduloLluvia01.php"); ?>
                        <div>
                            <p><?= e($copy["hero_kicker"]) ?></p>
                            <h1>Matrix</h1>
                            <p><?= e($home["intro"]) ?></p>
                            <div>
                                <a class="boton" href="<?= url($filmBase) ?>">
                                    <?= e($copy["explore"]) ?> <span aria-hidden="true">↗</span>
                                </a>
                                <a href="<?= url($filmBase . "/matrix") ?>">
                                    <?= e($copy["first_film"]) ?> <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </div>
                    </header>

                    <section aria-labelledby="saga">
                        <div>
                            <h2 id="saga"><?= e($home["selection_heading"]) ?></h2>
                            <p><?= e($home["selection_intro"]) ?></p>
                        </div>
                        <div>
                            <?php foreach (array_slice($movies, 0, 4, true) as $filmId => $card): ?>
                                <?php require app_path("views/shared/_film-card.php"); ?>
                            <?php endforeach; ?>
                        </div>
                        <p>
                            <a href="<?= url($filmBase . "/animatrix") ?>">
                                <?= e($copy["animation"]) ?> <span aria-hidden="true">↗</span>
                            </a>
                        </p>
                    </section>

                    <section id="universo" aria-labelledby="universo-titulo">
                        <div>
                            <h2 id="universo-titulo"><?= e($home["world_heading"]) ?></h2>
                            <p><?= e($home["world_intro"]) ?></p>
                        </div>
                        <img
                            src="<?= asset("assets/img/views/matrix-1.webp") ?>"
                            width="480"
                            height="207"
                            alt="<?= e($copy["world_alt"]) ?>"
                            title="<?= e($copy["world_alt"]) ?>"
                            loading="lazy"
                            decoding="async"
                        />
                        <div>
                            <?php foreach ($home["topics"] as $topic): ?>
                                <article>
                                    <h3><?= e($topic["heading"]) ?></h3>
                                    <p><?= e($topic["text"]) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </main>
                <?php require app_path("includes/" . $lang . "/footer.php"); ?>
            </div>
        </div>
    </body>
</html>
