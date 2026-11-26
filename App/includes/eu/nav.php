<?php $navRoute = ($url ?? null) === "/showroom" ? null : ($url ?? null); ?>
<nav class="nav01" aria-label="Nabigazio nagusia" data-nav01>
    <a href="#contenido">Joan edukira</a>
    <div>
        <a href="<?= url("/eu") ?>" title="Joan Matrix Artxiboaren hasierara">
            <img src="<?= asset("favicon.svg") ?>" width="36" height="36" alt="" />
            <strong>Matrix Artxiboa</strong>
        </a>
        <button
            type="button"
            aria-controls="nav01-menu-eu"
            aria-expanded="false"
            aria-label="Ireki menua"
            data-nav01-toggle
            data-nav01-label-open="Ireki menua"
            data-nav01-label-close="Itxi menua"
            hidden
        >
            <span aria-hidden="true"></span>
        </button>
        <div id="nav01-menu-eu" data-nav01-menu>
            <?php require app_path("includes/eu/enlaces.php"); ?>
        </div>
        <ul aria-label="Hizkuntzak">
            <li>
                <a href="<?= url(ruta_homologa($navRoute, "es")) ?>" lang="es" hreflang="es" aria-label="ES · Castellano" title="Explorar Archivo Matrix en castellano">ES</a>
            </li>
            <li>
                <span lang="eu" aria-current="true" title="Euskara">EU</span>
            </li>
        </ul>
    </div>
</nav>
