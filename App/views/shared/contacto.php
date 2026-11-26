<?php
$pageTitle = $copy["title"];
$pageDescription = $copy["description"];
$canonical = $copy["path"];
$shareImage = "assets/img/views/film-matrix.webp";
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
                <main id="contenido" class="contacto" tabindex="-1">
                    <header class="header02">
                        <img src="<?= asset($shareImage) ?>" width="960" height="540" alt="" fetchpriority="high" decoding="async" />
                        <?php require app_path("includes/moduloLluvia01.php"); ?>
                        <div>
                            <p><?= e($copy["kicker"]) ?></p>
                            <h1><?= e($copy["heading"]) ?></h1>
                            <p><?= e($copy["intro"]) ?></p>
                            <div>
                                <a class="boton" href="#consulta"><?= e($copy["jump"]) ?> <span aria-hidden="true">↓</span></a>
                            </div>
                        </div>
                    </header>

                    <section aria-labelledby="consulta">
                        <div>
                            <h2 id="consulta"><?= e($copy["form_heading"]) ?></h2>
                            <p><?= e($copy["form_intro"]) ?></p>
                            <p><?= e($copy["required"]) ?></p>
                        </div>
                        <article class="artForm02" aria-labelledby="formulario">
                            <h3 id="formulario"><?= e($copy["form_title"]) ?></h3>
                            <div>
                                <div class="contenedor-form">
                                    <div id="modal_envio" aria-live="polite" hidden>
                                        <h4 id="h3_modal_envio"></h4>
                                        <p id="p_modal_envio"></p>
                                        <button class="boton" id="boton_modal_envio" type="button"><?= e($copy["new_message"]) ?></button>
                                    </div>

                                    <form id="idForAjax" action="<?= e(app_url("/app/artForm02")) ?>" method="post" aria-labelledby="formulario">
                                        <p class="error" id="errorForm02" role="alert"></p>

                                        <label for="nombreAjax"><?= e($copy["name"]) ?> *</label>
                                        <input id="nombreAjax" name="nombre" type="text" minlength="3" maxlength="40" autocomplete="name" required />

                                        <label for="emailAjax"><?= e($copy["email"]) ?> *</label>
                                        <input id="emailAjax" name="email" type="email" autocomplete="email" required />

                                        <label for="telefonoAjax"><?= e($copy["phone"]) ?></label>
                                        <input id="telefonoAjax" name="telefono" type="tel" autocomplete="tel" />

                                        <label for="mensajeAjax"><?= e($copy["message"]) ?> *</label>
                                        <textarea id="mensajeAjax" name="mensaje" minlength="4" maxlength="200" aria-describedby="limite" required></textarea>
                                        <small id="limite"><?= e($copy["limit"]) ?></small>

                                        <div class="horizontal">
                                            <input type="checkbox" name="terminos" id="terminosAjax" required />
                                            <label for="terminosAjax"><?= e($copy["consent"]) ?> *</label>
                                        </div>

                                        <label for="respuestaajax"><?= e($copy["captcha"]) ?> *</label>
                                        <div class="horizontal">
                                            <span id="operacionAjax"><span id="num1ajax"></span> <span id="operadorajax"></span> <span id="num2ajax"></span> =</span>
                                            <input type="number" inputmode="numeric" id="respuestaajax" name="respUser" aria-describedby="operacionAjax" required />
                                            <input type="hidden" name="respSystem" id="respSystemajax" />
                                        </div>

                                        <input type="hidden" name="url" value="<?= e($canonical) ?>" />
                                        <input type="hidden" name="lang" value="<?= e($lang) ?>" />
                                        <button class="boton" id="botonEnviarAjax" type="submit"><?= e($copy["submit"]) ?> <span aria-hidden="true">↗</span></button>
                                    </form>

                                    <div class="moduloLoader01" id="moduloLoader01" role="status" aria-label="<?= e($copy["sending"]) ?>" hidden>
                                        <svg viewBox="0 0 50 50" aria-hidden="true">
                                            <path d="M25 5a20 20 0 1 1-20 20h5a15 15 0 1 0 15-15z">
                                                <animateTransform attributeName="transform" type="rotate" from="0 25 25" to="360 25 25" dur="1s" repeatCount="indefinite" />
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </section>
                </main>
                <?php require app_path("includes/" . $lang . "/footer.php"); ?>
            </div>
        </div>
    </body>
</html>
