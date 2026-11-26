<footer class="footer01">
    <div>
        <div>
            <a href="<?= url("/es") ?>" title="Ir al inicio de Archivo Matrix">
                <img src="<?= asset("favicon.svg") ?>" width="36" height="36" alt="" />
                <strong>Archivo Matrix</strong>
            </a>
            <p>Una guía para recorrer la saga, desde la primera elección de Neo hasta el regreso a la simulación.</p>
        </div>
        <nav aria-labelledby="footer01-nav-es">
            <h2 id="footer01-nav-es">Explorar</h2>
            <?php require app_path("includes/es/enlaces.php"); ?>
        </nav>
        <div>
            <h2>Participa</h2>
            <p>Comparte una pregunta, una lectura o una corrección sobre la saga.</p>
            <a href="<?= url("/es/contacto") ?>" title="Abrir el formulario de contacto">Escríbenos <span aria-hidden="true">↗</span></a>
        </div>
    </div>
    <div>
        <p>Archivo editorial independiente sobre la saga Matrix.</p>
        <a href="<?= url("/showroom") ?>" title="Ver el catálogo de recursos del proyecto">Catálogo de recursos <span aria-hidden="true">↗</span></a>
    </div>
</footer>
