<?php
$navLinks = [
    ["/es", "Inicio", "Ir al inicio de Archivo Matrix"],
    ["/es/peliculas", "Películas", "Explorar las películas de Matrix"],
    ["/es/contacto", "Contacto", "Contactar con Archivo Matrix"],
];
$currentNavPath = $url ?? "";
?>
<ul class="enlaces01">
    <?php foreach ($navLinks as [$navPath, $navLabel, $navTitle]): ?>
        <?php
        $navCurrent = null;
        if ($currentNavPath === $navPath) {
            $navCurrent = "page";
        } elseif ($navPath === "/es/peliculas" && str_starts_with($currentNavPath, $navPath . "/")) {
            $navCurrent = "location";
        }
        ?>
        <li>
            <a href="<?= url($navPath) ?>" title="<?= e($navTitle) ?>"<?= $navCurrent !== null ? " aria-current=\"" . e($navCurrent) . "\"" : "" ?>>
                <?= e($navLabel) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
