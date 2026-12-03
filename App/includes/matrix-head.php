
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-P4TQBZFQ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>

<?php
$alternates = rutas_homologas($canonical);
$canonicalUrl = app_url($canonical);
$shareImageUrl = app_url($shareImage ?? "assets/img/views/matrix-3.webp");
?>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="theme-color" content="#0a100b" />
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>" />
<meta name="robots" content="index, follow" />
<link rel="icon" type="image/svg+xml" href="<?= asset("favicon.svg") ?>" />
<link rel="canonical" href="<?= e($canonicalUrl) ?>" />
<?php foreach ($alternates as $alternateLang => $alternate): ?>
    <link rel="alternate" hreflang="<?= e($alternateLang) ?>" href="<?= e(app_url($alternate)) ?>" />
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(app_url($alternates[$langDefault] ?? $alternates["es"])) ?>" />
<meta property="og:type" content="<?= isset($film) ? "video.movie" : "website" ?>" />
<meta property="og:site_name" content="<?= $lang === "eu" ? "Matrix Artxiboa" : "Archivo Matrix" ?>" />
<meta property="og:locale" content="<?= $lang === "eu" ? "eu_ES" : "es_ES" ?>" />
<meta property="og:locale:alternate" content="<?= $lang === "eu" ? "es_ES" : "eu_ES" ?>" />
<meta property="og:title" content="<?= e($pageTitle) ?>" />
<meta property="og:description" content="<?= e($pageDescription) ?>" />
<meta property="og:url" content="<?= e($canonicalUrl) ?>" />
<meta property="og:image" content="<?= e($shareImageUrl) ?>" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= e($pageTitle) ?>" />
<meta name="twitter:description" content="<?= e($pageDescription) ?>" />
<meta name="twitter:image" content="<?= e($shareImageUrl) ?>" />
<?= vite_tags($route["resources"] ?? null) ?>
<?php require app_path("includes/cookielad.php"); ?>
