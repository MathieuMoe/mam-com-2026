<?php
declare(strict_types=1);
// /sitemap.xml (rewrite in .htaccess): every public page in FR/EN/ES, with its language versions.
require __DIR__ . '/app/bootstrap.php';

$base = v2_url();
$pages = [
    ''                      => __DIR__ . '/index.php',
    'my-iassistant/'        => __DIR__ . '/my-iassistant.php',
    'my-iassistant/pricing/'=> __DIR__ . '/my-iassistant.php',
    'my-ia-doctor/'         => __DIR__ . '/my-ia-doctor.php',
    'myiasocial/'           => __DIR__ . '/my-ia-social.php',
    'myiaecolo/'            => __DIR__ . '/myiaecolo.php',
    'my-ia-doctor/pricing/' => __DIR__ . '/my-ia-doctor.php',
];
$x = fn(string $s): string => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">', "\n";
foreach ($pages as $path => $file) {
    $mod = max((int)@filemtime($file), ...array_map(fn($l) => (int)@filemtime(APP_DIR . '/content/' . $l . '.php'), LANGS));
    foreach (LANGS as $lang) {
        echo "  <url>\n    <loc>", $x("$base/$lang/$path"), "</loc>\n    <lastmod>", gmdate('Y-m-d', $mod), "</lastmod>\n";
        foreach (LANGS as $alt) {
            echo '    <xhtml:link rel="alternate" hreflang="', $alt, '" href="', $x("$base/$alt/$path"), '"/>', "\n";
        }
        echo '    <xhtml:link rel="alternate" hreflang="x-default" href="', $x("$base/$path"), '"/>', "\n  </url>\n";
    }
}
echo "</urlset>\n";
