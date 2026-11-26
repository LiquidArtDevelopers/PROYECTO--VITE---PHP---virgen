<?php $navRoute = ($url ?? null) === "/showroom" ? null : ($url ?? null); ?>
<nav class="nav01" aria-label="Navegación principal" data-nav01>
    <a href="#contenido">Saltar al contenido</a>
    <div>
        <a href="<?= url("/es") ?>" title="Ir al inicio de Archivo Matrix">
            <img src="<?= asset("favicon.svg") ?>" width="36" height="36" alt="" />
            <strong>Archivo Matrix</strong>
        </a>
        <button
            type="button"
            aria-controls="nav01-menu-es"
            aria-expanded="false"
            aria-label="Abrir menú"
            data-nav01-toggle
            data-nav01-label-open="Abrir menú"
            data-nav01-label-close="Cerrar menú"
            hidden
        >
            <span aria-hidden="true"></span>
        </button>
        <div id="nav01-menu-es" data-nav01-menu>
            <?php require app_path("includes/es/enlaces.php"); ?>
        </div>
        <ul aria-label="Idiomas">
            <li>
                <span lang="es" aria-current="true" title="Castellano">ES</span>
            </li>
            <li>
                <a href="<?= url(ruta_homologa($navRoute, "eu")) ?>" lang="eu" hreflang="eu" aria-label="EU · Euskara" title="Arakatu Matrix Artxiboa euskaraz">EU</a>
            </li>
        </ul>
    </div>
</nav>
