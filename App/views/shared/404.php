<!doctype html>
<html lang="<?= e($lang) ?>">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="robots" content="noindex" />
        <title><?= e($copy["title"]) ?></title>
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
        <?= vite_tags($route["resources"] ?? null) ?>
    </head>
    <body>
        <?php require app_path("includes/" . $lang . "/nav.php"); ?>
        <div id="smooth-wrapper">
            <div id="smooth-content">
                <main id="contenido" tabindex="-1">
                    <header class="header02">
                        <img src="<?= asset("assets/img/views/matrix-6.webp") ?>" alt="" width="480" height="207" />
                        <?php require app_path("includes/moduloLluvia01.php"); ?>
                        <div>
                            <p><?= e($copy["status"]) ?></p>
                            <h1><?= e($copy["heading"]) ?></h1>
                            <p><?= e($copy["intro"]) ?></p>
                            <div>
                                <a class="boton" href="<?= url("/") ?>"><?= e($copy["home"]) ?> <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </header>
                </main>
                <?php require app_path("includes/" . $lang . "/footer.php"); ?>
            </div>
        </div>
    </body>
</html>
