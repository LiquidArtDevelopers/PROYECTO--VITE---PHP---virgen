<?php
$navLinks = [
    ["/eu", "Hasiera", "Joan Matrix Artxiboaren hasierara"],
    ["/eu/filmak", "Filmak", "Ezagutu Matrix sagako filmak"],
    ["/eu/kontaktua", "Kontaktua", "Jarri harremanetan Matrix Artxiboarekin"],
];
$currentNavPath = $url ?? "";
?>
<ul class="enlaces01">
    <?php foreach ($navLinks as [$navPath, $navLabel, $navTitle]): ?>
        <?php
        $navCurrent = null;
        if ($currentNavPath === $navPath) {
            $navCurrent = "page";
        } elseif ($navPath === "/eu/filmak" && str_starts_with($currentNavPath, $navPath . "/")) {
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
