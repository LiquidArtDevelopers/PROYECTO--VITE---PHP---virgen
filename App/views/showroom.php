<?php
$frames = [
    1 => "La mujer de rojo destaca entre los transeúntes durante la simulación de entrenamiento",
    2 => "Neo adopta una postura de combate frente a los paneles blancos del dojo",
    3 => "Neo cruza un vestíbulo de mármol verde con su abrigo negro",
    4 => "Neo salta con un brazo extendido contra un cielo gris verdoso",
    5 => "Un helicóptero visto desde el suelo, entre dos edificios de oficinas",
    6 => "Un patio interior visto desde arriba, entre muros cubiertos de verdín",
];
$framePath = "assets/img/views/matrix-";
$filmPath = "/es/peliculas";
$films = [
    ["matrix", "Matrix", "1999", "El despertar de Neo y el descubrimiento de la simulación."],
    ["matrix-reloaded", "Matrix Reloaded", "2003", "Zion corre peligro y Neo busca el origen del sistema."],
    ["matrix-revolutions", "Matrix Revolutions", "2003", "El destino de Zion se decide mientras Smith amenaza a ambos mundos."],
];
$people = [
    ["Neo", "Un programador que empieza a desconfiar del mundo que percibe.", 3],
    ["Morpheus", "El capitán del Nabucodonosor confía en que Neo puede cambiar el rumbo de la guerra.", 2],
    ["Trinity", "Una experta en infiltrarse en Matrix que acompaña a Neo al comienzo del viaje.", 5],
    ["Agente Smith", "Un programa diseñado para controlar a quienes ponen en peligro la simulación.", 1],
];
$places = [
    ["Zion", "La ciudad humana que resiste fuera de la simulación.", "home-solid.svg"],
    ["Nabucodonosor", "La nave desde la que la tripulación se conecta a Matrix.", "truck.svg"],
    ["El dojo", "Un programa de entrenamiento donde Neo pone a prueba lo que sabe.", "spark.svg"],
    ["La sala de carga", "Un espacio virtual donde se preparan las misiones.", "grid.svg"],
    ["El Oráculo", "Una guía que plantea a Neo preguntas sobre sus decisiones.", "star-outline.svg"],
    ["El Arquitecto", "El programa que explica a Neo cómo se organiza Matrix.", "tools.svg"],
];
$questions = [
    ["¿Qué representa la elección de la píldora roja?", "Neo acepta abandonar la seguridad de lo conocido y averiguar de dónde viene su sospecha."],
    ["¿En qué se distingue Zion de Matrix?", "Zion es una ciudad física. Matrix es un entorno simulado al que se puede acceder desde el exterior."],
    ["¿Cuándo tiene sentido ver Animatrix?", "Después de Matrix puedes ver los cortos para conocer otros puntos de vista sobre la simulación."],
];
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>">
        <link rel="canonical" href="<?= url("/showroom") ?>">
        <title>Catálogo de recursos | Archivo Matrix</title>
        <meta name="description" content="Catálogo de cabeceras, artículos, galerías y controles del Archivo Matrix.">
        <meta name="robots" content="noindex, nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?= vite_tags($route["resources"] ?? null) ?>
        <?php require app_path("includes/cookielad.php"); ?>
    </head>
    <body>
        <?php require app_path("includes/es/nav.php"); ?>
        <div id="smooth-wrapper">
            <div id="smooth-content">
                <header class="header01">
                    <img src="<?= asset($framePath . "3.webp") ?>" alt="" width="480" height="207" fetchpriority="high" decoding="async">
                    <canvas class="moduloLluvia01" aria-hidden="true"></canvas>
                    <button type="button" data-lluvia-pausa aria-label="Pausar la lluvia de símbolos" aria-pressed="false" hidden></button>
                    <div>
                        <p>Archivo Matrix</p>
                        <h1>Catálogo de recursos</h1>
                        <p>Cabeceras, artículos y controles del sitio, con ejemplos del universo de Matrix.</p>
                        <a class="boton" href="#showroom-recursos" title="Explorar el catálogo de recursos">Explorar recursos</a>
                    </div>
                </header>

                <main id="contenido" tabindex="-1">
                    <section id="showroom-recursos" aria-labelledby="showroom-index">
                        <h2 id="showroom-index" class="moduloNikoH2">Índice de recursos</h2>
                        <ul>
                            <li><a href="#cabeceras" title="Ver ejemplo de cabecera interior">Cabeceras</a></li>
                            <li><a href="#secciones" title="Ver ejemplos de secciones y botones">Secciones</a></li>
                            <li><a href="#articulos" title="Ver ejemplos de artículos editoriales">Artículos</a></li>
                            <li><a href="#galerias" title="Ver ejemplos de cuadrícula y carrusel">Galerías</a></li>
                            <li><a href="#controles" title="Ver ejemplos de formulario y acordeón">Controles</a></li>
                        </ul>
                    </section>

                    <section id="cabeceras" aria-labelledby="cabeceras-titulo">
                        <h2 id="cabeceras-titulo">Cabeceras</h2>
                        <article class="header02">
                            <img src="<?= asset($framePath . "4.webp") ?>" alt="" width="480" height="207" loading="lazy" decoding="async">
                            <canvas class="moduloLluvia01" aria-hidden="true"></canvas>
                            <button type="button" data-lluvia-pausa aria-label="Pausar la lluvia de símbolos" aria-pressed="false" hidden></button>
                            <div>
                                <p>header02 · moduloLluvia01</p>
                                <h3>Contradecir la gravedad</h3>
                                <p>El programa de salto convierte una azotea en una prueba de los límites que Neo da por hechos.</p>
                                <a class="boton" href="<?= url($filmPath . "/matrix") ?>" title="Leer la ficha de Matrix">Leer la ficha de Matrix</a>
                            </div>
                        </article>
                    </section>

                    <section id="secciones" class="sect01" aria-labelledby="sect01-titulo">
                        <h2 id="sect01-titulo">El entrenamiento · sect01</h2>
                        <article>
                            <div>
                                <h3>Aprender las reglas para romperlas</h3>
                                <p>Morpheus somete a Neo a situaciones que parecen físicas mientras su cuerpo permanece conectado a bordo de la nave.</p>
                                <div class="cards">
                                    <div>
                                        <h4>El dojo</h4>
                                        <p>Un combate hace visible la diferencia entre conocer una técnica y poner en duda las reglas del entorno.</p>
                                        <a class="moduloBoton01" href="#art03" title="Leer el artículo sobre el dojo">
                                            <span>Leer sobre el dojo</span>
                                            <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" width="20" height="20">
                                        </a>
                                    </div>
                                    <div>
                                        <h4>El salto</h4>
                                        <p>El vacío entre dos edificios enfrenta lo que Neo cree posible con lo que permite el programa.</p>
                                        <a class="moduloBoton01" href="#cabeceras" title="Ver el ejemplo sobre el salto">
                                            <span>Ver el salto</span>
                                            <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" width="20" height="20">
                                        </a>
                                    </div>
                                </div>
                                <a class="moduloBoton02" href="<?= url($filmPath) ?>" title="Consultar el catálogo de películas">
                                    <span>Consultar las películas</span>
                                    <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" width="24" height="24">
                                </a>
                            </div>
                            <div>
                                <img src="<?= asset($framePath . "2.webp") ?>" alt="<?= e($frames[2]) ?>" title="<?= e($frames[2]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            </div>
                        </article>
                    </section>

                    <section class="sect02" aria-labelledby="sect02-titulo">
                        <h2 id="sect02-titulo">Rutas del archivo · sect02</h2>
                        <div class="sect02-content">
                            <ul>
                                <li><a href="<?= url("/es") ?>" title="Ir al inicio del Archivo Matrix">Inicio del archivo</a></li>
                                <li><a href="<?= url($filmPath) ?>" title="Consultar todas las películas de Matrix">Películas de Matrix</a></li>
                                <li><a href="<?= url("/es/contacto") ?>" title="Ir al formulario de contacto del archivo">Contacto del archivo</a></li>
                            </ul>
                            <figure>
                                <img src="<?= asset($framePath . "5.webp") ?>" alt="<?= e($frames[5]) ?>" title="<?= e($frames[5]) ?>" width="480" height="207" loading="lazy" decoding="async">
                                <figcaption>La perspectiva vuelve irreconocible una calle de la ciudad simulada.</figcaption>
                            </figure>
                        </div>
                    </section>

                    <section id="articulos" aria-labelledby="articulos-titulo">
                        <h2 id="articulos-titulo">Artículos editoriales</h2>
                        <article class="art01">
                            <img src="<?= asset($framePath . "3.webp") ?>" alt="<?= e($frames[3]) ?>" title="<?= e($frames[3]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            <div>
                                <h3>El vestíbulo · art01</h3>
                                <p>El mármol verde, la simetría del pasillo y el abrigo de Neo convierten una entrada de oficinas en uno de los espacios reconocibles de la película.</p>
                                <a class="moduloBoton02" href="<?= url($filmPath . "/matrix") ?>" title="Leer la ficha de Matrix">
                                    <span>Leer la ficha de Matrix</span>
                                    <img src="<?= asset("assets/img/icons/arrow-forward-outline.svg") ?>" alt="" width="24" height="24">
                                </a>
                            </div>
                        </article>

                        <article class="art02">
                            <div class="textos">
                                <h3>Una ciudad imposible · art02</h3>
                                <p>Matrix altera lugares cotidianos con encuadres que cambian la relación entre el personaje, el suelo y la ciudad.</p>
                            </div>
                            <div class="imagenes">
                                <?php foreach ([4, 5, 6] as $frame): ?>
                                    <img src="<?= asset($framePath . $frame . ".webp") ?>" alt="<?= e($frames[$frame]) ?>" title="<?= e($frames[$frame]) ?>" width="480" height="207" loading="lazy" decoding="async">
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="art02-bis">
                            <div class="textos">
                                <h3>Recorrer la trilogía · art02-bis</h3>
                                <p>Empieza con el descubrimiento de Neo y sigue el conflicto entre Zion, los programas y las máquinas.</p>
                            </div>
                            <div class="imagenes">
                                <?php foreach ($films as [$slug, $title]): ?>
                                    <a href="<?= url($filmPath . "/" . $slug) ?>" title="<?= e("Leer la ficha de " . $title) ?>">
                                        <img src="<?= asset("assets/img/views/film-" . $slug . ".webp") ?>" alt="" width="960" height="540" loading="lazy" decoding="async">
                                        <h4><?= e($title) ?></h4>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="art03" id="art03">
                            <h3>El duelo en el dojo · art03</h3>
                            <p>El dojo reduce el mundo a dos personas y una pregunta. Si todo lo que Neo ve existe dentro de un programa, ¿por qué debería moverse como fuera de él?</p>
                            <img src="<?= asset($framePath . "2.webp") ?>" alt="<?= e($frames[2]) ?>" title="<?= e($frames[2]) ?>" width="480" height="207" loading="lazy" decoding="async">
                        </article>

                        <article class="art04">
                            <h3>Figuras de la primera película · art04</h3>
                            <div class="contenedor-fichas">
                                <?php foreach ($people as [$name, $description, $frame]): ?>
                                    <div class="ficha">
                                        <img src="<?= asset($framePath . $frame . ".webp") ?>" alt="" width="480" height="207" loading="lazy" decoding="async">
                                        <h4><?= e($name) ?></h4>
                                        <p><?= e($description) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="art05">
                            <h3>El poder de elegir · art05</h3>
                            <p>La conversación de Neo y Morpheus antes de la píldora roja resume el conflicto de la película. Neo tiene que decidir cuánto quiere saber sobre su realidad.</p>
                            <a class="boton" href="<?= url($filmPath . "/matrix") ?>" title="Consultar el análisis de Matrix">Consultar el análisis de Matrix</a>
                        </article>

                        <article class="art06">
                            <div>
                                <h3>Las reglas del sistema · art06</h3>
                                <p>Los agentes son parte de la simulación. Smith persigue a los humanos conectados y toma el control de quienes siguen dentro sin saberlo.</p>
                                <a class="boton" href="<?= url($filmPath . "/matrix-revolutions") ?>" title="Leer la ficha de Matrix Revolutions">Leer sobre Matrix Revolutions</a>
                            </div>
                        </article>

                        <article class="art07">
                            <h3>El color como pista · art07</h3>
                            <img src="<?= asset($framePath . "1.webp") ?>" alt="<?= e($frames[1]) ?>" title="<?= e($frames[1]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            <p>En el ejercicio que diseña Morpheus, un vestido rojo atrae la mirada de Neo. La escena usa esa distracción para mostrar cómo la simulación dirige la atención.</p>
                        </article>

                        <article class="art08">
                            <h3>Escalas de la ciudad · art08</h3>
                            <img src="<?= asset($framePath . "5.webp") ?>" alt="<?= e($frames[5]) ?>" title="<?= e($frames[5]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            <p>Desde el suelo, el helicóptero parece pequeño entre los edificios. El encuadre mide la distancia y hace visible el peligro de la altura.</p>
                            <a class="boton" href="#galerias" title="Ver la galería de fotogramas">Ver la galería de fotogramas</a>
                        </article>

                        <article class="art09">
                            <h3>Dos formas de leer la saga · art09</h3>
                            <div class="art09-content">
                                <div class="contenedor-lista">
                                    <h4>La historia</h4>
                                    <ul>
                                        <li>El descubrimiento de la simulación.</li>
                                        <li>La supervivencia de Zion.</li>
                                        <li>La relación entre Neo y Trinity.</li>
                                    </ul>
                                </div>
                                <div class="contenedor-lista">
                                    <h4>El lenguaje visual</h4>
                                    <ul>
                                        <li>Las dominantes de color como pistas.</li>
                                        <li>La cámara lenta en las escenas de acción.</li>
                                        <li>Los reflejos y superficies como puntos de tránsito.</li>
                                    </ul>
                                </div>
                            </div>
                        </article>

                        <article class="art10">
                            <h3>Lugares y figuras del sistema · art10</h3>
                            <div class="matrix-items">
                                <?php foreach ($places as [$name, $description, $icon]): ?>
                                    <div class="ficha">
                                        <img src="<?= asset("assets/img/icons/" . $icon) ?>" alt="" width="30" height="30">
                                        <h4><?= e($name) ?></h4>
                                        <p><?= e($description) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="art11">
                            <h3>El espacio en Matrix · art11</h3>
                            <?php foreach ([3, 5, 4, 2, 6, 1] as $frame): ?>
                                <div>
                                    <img src="<?= asset($framePath . $frame . ".webp") ?>" alt="<?= e($frames[$frame]) ?>" title="<?= e($frames[$frame]) ?>" width="480" height="207" loading="lazy" decoding="async">
                                </div>
                            <?php endforeach; ?>
                        </article>

                        <article class="art12">
                            <h3>La tripulación y sus adversarios · art12</h3>
                            <div>
                                <?php foreach ($people as [$name, $description, $frame]): ?>
                                    <div class="ficha">
                                        <img src="<?= asset($framePath . $frame . ".webp") ?>" alt="" width="480" height="207" loading="lazy" decoding="async">
                                        <div>
                                            <h4><?= e($name) ?></h4>
                                            <p><?= e($description) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="art13">
                            <img src="<?= asset($framePath . "1.webp") ?>" alt="<?= e($frames[1]) ?>" title="<?= e($frames[1]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            <div>
                                <p>art13</p>
                                <h3>Una ciudad de apariencia normal</h3>
                                <p>La primera Matrix hace que el engaño resulte familiar. Oficinas, calles y estaciones primero parecen cotidianas y después ofrecen salidas inesperadas.</p>
                            </div>
                        </article>

                        <article class="art13 upsidedown">
                            <img src="<?= asset($framePath . "5.webp") ?>" alt="<?= e($frames[5]) ?>" title="<?= e($frames[5]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            <div>
                                <p>art13 · variante invertida</p>
                                <h3>Mirar hacia arriba</h3>
                                <p>Las torres de la ciudad forman el marco de la acción y sitúan al espectador a ras de suelo.</p>
                            </div>
                        </article>

                        <article class="art14">
                            <div class="content">
                                <h3>Mandos y conexiones · art14</h3>
                                <p>Dentro del Nabucodonosor, los operadores siguen lo que ocurre a través del código. Para la tripulación conectada, lo que los operadores ven en los monitores toma la forma de calles y edificios.</p>
                            </div>
                        </article>

                        <article class="art15">
                            <div>
                                <h3>La trilogía original · art15</h3>
                                <p>Tres fichas para recorrer la historia principal de Zion y Matrix.</p>
                            </div>
                            <div>
                                <?php foreach ($films as [$slug, $title, $year, $description]): ?>
                                    <a class="item" href="<?= url($filmPath . "/" . $slug) ?>" title="<?= e("Leer la ficha de " . $title) ?>">
                                        <h4><?= e($title) ?></h4>
                                        <img src="<?= asset("assets/img/views/film-" . $slug . ".webp") ?>" alt="" width="960" height="540" loading="lazy" decoding="async">
                                        <p><?= e($description) ?></p>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </article>

                        <article class="art16">
                            <div>
                                <p>art16</p>
                                <h3>El cuerpo en la simulación</h3>
                                <p>Las escenas de entrenamiento convierten la destreza física en una prueba de confianza. Neo aprende a cuestionar incluso sus reacciones automáticas.</p>
                            </div>
                            <div>
                                <img src="<?= asset($framePath . "4.webp") ?>" alt="<?= e($frames[4]) ?>" title="<?= e($frames[4]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            </div>
                        </article>

                        <article class="art16 invert">
                            <div>
                                <p>art16 · variante invertida</p>
                                <h3>Salidas de emergencia</h3>
                                <p>Los teléfonos fijos funcionan como puntos de regreso al mundo exterior. Alcanzarlos convierte un objeto de uso diario en parte de la huida.</p>
                            </div>
                            <div>
                                <img src="<?= asset($framePath . "6.webp") ?>" alt="<?= e($frames[6]) ?>" title="<?= e($frames[6]) ?>" width="480" height="207" loading="lazy" decoding="async">
                            </div>
                        </article>
                    </section>

                    <section aria-labelledby="showroom-art17">
                        <h2 id="showroom-art17">Tarjeta de película · art17</h2>
                        <div class="showroom-tarjetas">
                            <?php foreach (array_slice($films, 0, 2) as [$slug, $title, $year, $description]): ?>
                                <article class="art17">
                                    <a href="<?= url($filmPath . "/" . $slug) ?>" title="<?= e("Leer la ficha de " . $title) ?>">
                                        <figure>
                                            <img src="<?= asset("assets/img/views/film-" . $slug . ".webp") ?>" alt="" width="960" height="540" loading="lazy" decoding="async">
                                            <figcaption><?= e($year) ?></figcaption>
                                        </figure>
                                        <div>
                                            <h3><?= e($title) ?></h3>
                                            <p><?= e($description) ?></p>
                                            <span aria-hidden="true">↗</span>
                                        </div>
                                    </a>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section id="galerias" aria-labelledby="galerias-titulo">
                        <h2 id="galerias-titulo">Galerías y grupos de imágenes</h2>
                        <article class="artGrid">
                            <h3>Fotogramas de Matrix · artGrid</h3>
                            <?php foreach ([3, 1, 2, 4, 6, 5] as $frame): ?>
                                <figure>
                                    <img src="<?= asset($framePath . $frame . ".webp") ?>" alt="<?= e($frames[$frame]) ?>" title="<?= e($frames[$frame]) ?>" width="480" height="207" loading="lazy" decoding="async">
                                </figure>
                            <?php endforeach; ?>
                        </article>
                        <?php foreach ([
                            ["carrusel-ciudad", "Alturas de la ciudad · artSlider01", [5 => "La vista desde la calle", 4 => "Por encima de las azoteas", 6 => "El patio desde arriba"]],
                            ["carrusel-neo", "El entrenamiento de Neo · artSlider01", [2 => "La práctica en el dojo", 1 => "El ejercicio de la mujer de rojo"]],
                        ] as [$carouselId, $carouselTitle, $slides]): ?>
                            <article class="artSlider01" aria-labelledby="<?= e($carouselId) ?>">
                                <h3 id="<?= e($carouselId) ?>"><?= e($carouselTitle) ?></h3>
                                <div data-slider-viewport>
                                    <div data-slider-track>
                                        <?php foreach ($slides as $frame => $caption): ?>
                                            <figure>
                                                <img src="<?= asset($framePath . $frame . ".webp") ?>" alt="<?= e($frames[$frame]) ?>" title="<?= e($frames[$frame]) ?>" width="480" height="207" loading="lazy" decoding="async">
                                                <figcaption><?= e($caption) ?></figcaption>
                                            </figure>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <button type="button" data-slider-prev aria-label="Fotograma anterior">‹</button>
                                <div>
                                    <?php foreach ($slides as $caption): ?>
                                        <button type="button" data-slider-dot aria-label="<?= e("Mostrar " . mb_strtolower($caption)) ?>"></button>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" data-slider-next aria-label="Fotograma siguiente">›</button>
                                <output data-slider-status></output>
                            </article>
                        <?php endforeach; ?>
                        <ul class="modulePersonal01" aria-label="Temas del archivo">
                            <?php foreach ([["Simulación", "grid.svg"], ["Tripulación", "persons.svg"], ["Zion", "home-solid.svg"]] as [$label, $icon]): ?>
                                <li>
                                    <img src="<?= asset("assets/img/icons/" . $icon) ?>" alt="" width="32" height="32">
                                    <span><?= e($label) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>

                    <section id="controles" aria-labelledby="controles-titulo">
                        <h2 id="controles-titulo">Controles y formulario</h2>
                        <article class="artAcordeon01">
                            <h3>Preguntas sobre la saga · artAcordeon01</h3>
                            <?php foreach ($questions as [$question, $answer]): ?>
                                <details>
                                    <summary><?= e($question) ?></summary>
                                    <p><?= e($answer) ?></p>
                                </details>
                            <?php endforeach; ?>
                        </article>

                        <article class="artForm02">
                            <h3>Formulario de consulta · artForm02</h3>
                            <div>
                                <div class="contenedor-form">
                                    <div id="modal_envio" hidden>
                                        <p id="h3_modal_envio"></p>
                                        <p id="p_modal_envio"></p>
                                        <button class="boton" id="boton_modal_envio" type="button">Probar de nuevo</button>
                                    </div>
                                    <form id="idForAjax" method="post" data-demo>
                                        <p class="error" id="errorForm02" aria-live="polite"></p>
                                        <label for="nombreAjax">Nombre</label>
                                        <input type="text" id="nombreAjax" name="nombre" autocomplete="off" required>
                                        <label for="mensajeAjax">¿Qué quieres preguntar sobre Matrix?</label>
                                        <textarea name="mensaje" id="mensajeAjax" required></textarea>
                                        <label for="respuestaajax">Resultado de la operación</label>
                                        <div class="horizontal">
                                            <span id="num1ajax"></span>
                                            <span id="operadorajax"></span>
                                            <span id="num2ajax"></span>
                                            <input type="text" id="respuestaajax" name="respUser" inputmode="numeric" autocomplete="off" required>
                                            <input type="hidden" name="respSystem" id="respSystemajax">
                                        </div>
                                        <input type="hidden" name="lang" value="es">
                                        <button class="boton" id="botonEnviarAjax" type="submit">Probar formulario</button>
                                    </form>
                                    <div class="moduloLoader01" id="moduloLoader01" hidden aria-hidden="true"></div>
                                </div>
                                <div class="contenedor-info">
                                    <p>Prueba con un nombre ficticio y una pregunta sobre la saga. El catálogo muestra la confirmación en la propia página.</p>
                                    <a href="<?= url("/es/contacto") ?>" title="Abrir el formulario de contacto del Archivo Matrix">Abrir la página de contacto</a>
                                </div>
                            </div>
                        </article>
                    </section>
                </main>

                <?php require app_path("includes/es/footer.php"); ?>
            </div>
        </div>
    </body>
</html>
