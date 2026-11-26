<?php
$matrixContent = require app_path("content/matrix.php");
$movies = $matrixContent[$lang]["movies"];
$labels = $matrixContent[$lang]["labels"];
$filmId = $route["film"];
$film = $movies[$filmId];
$filmIds = array_keys($movies);
$filmPosition = array_search($filmId, $filmIds, true);
$previousId = $filmIds[$filmPosition - 1] ?? null;
$nextId = $filmIds[$filmPosition + 1] ?? null;
$pageTitle = $film["meta_title"];
$pageDescription = $film["description"];
$canonical = $filmBase . "/" . $filmId;
$shareImage = "assets/img/views/film-" . $filmId . ".webp";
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
                <main id="contenido" class="pelicula" tabindex="-1">
                    <header class="header02">
                        <img src="<?= asset($shareImage) ?>" width="960" height="540" alt="" fetchpriority="high" decoding="async" />
                        <?php require app_path("includes/moduloLluvia01.php"); ?>
                        <div>
                            <p><?= e($film["kind"]) ?> · <?= e($film["year"]) ?></p>
                            <h1><?= e($film["title"]) ?><?= $filmId === "matrix" ? " (" . e($film["year"]) . ")" : "" ?></h1>
                            <p><?= e($film["intro"]) ?></p>
                            <div>
                                <a href="<?= url($filmBase) ?>"><span aria-hidden="true">←</span> <?= e($labels["back"]) ?></a>
                            </div>
                        </div>
                    </header>

                    <section aria-labelledby="sinopsis">
                        <div>
                            <h2 id="sinopsis"><?= e($labels["synopsis"]) ?></h2>
                            <?php foreach ($film["synopsis"] as $paragraph): ?>
                                <p><?= e($paragraph) ?></p>
                            <?php endforeach; ?>
                        </div>
                        <div>
                            <h3><?= e($copy["credits"]) ?></h3>
                            <dl>
                                <div>
                                    <dt><?= e($labels["direction"]) ?></dt>
                                    <dd><?= e($film["director"]) ?></dd>
                                </div>
                                <div>
                                    <dt><?= e($labels["year"]) ?></dt>
                                    <dd><time datetime="<?= e($film["year"]) ?>"><?= e($film["year"]) ?></time></dd>
                                </div>
                                <div>
                                    <dt><?= e($labels["duration"]) ?></dt>
                                    <dd><?= e($film["duration"]) ?> <?= e($labels["minutes"]) ?></dd>
                                </div>
                            </dl>
                            <a href="<?= e($film["source_url"]) ?>">
                                <?= e($film["source_label"]) ?> <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </section>

                    <section aria-labelledby="temas">
                        <h2 id="temas"><?= e($labels["themes"]) ?></h2>
                        <div>
                            <?php foreach ($film["themes"] as $theme): ?>
                                <article>
                                    <h3><?= e($theme["heading"]) ?></h3>
                                    <p><?= e($theme["text"]) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <nav aria-label="<?= e($copy["film_navigation"]) ?>">
                        <?php if ($previousId !== null): ?>
                            <a rel="prev" href="<?= url($filmBase . "/" . $previousId) ?>">
                                <span><?= e($labels["previous"]) ?></span>
                                <strong><span aria-hidden="true">←</span> <?= e($movies[$previousId]["title"]) ?></strong>
                            </a>
                        <?php endif; ?>
                        <?php if ($nextId !== null): ?>
                            <a rel="next" href="<?= url($filmBase . "/" . $nextId) ?>">
                                <span><?= e($labels["next"]) ?></span>
                                <strong><?= e($movies[$nextId]["title"]) ?> <span aria-hidden="true">→</span></strong>
                            </a>
                        <?php endif; ?>
                    </nav>
                </main>
                <?php require app_path("includes/" . $lang . "/footer.php"); ?>
            </div>
        </div>
    </body>
</html>
