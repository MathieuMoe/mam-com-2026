<?php
declare(strict_types=1);
// Page produit MyIASocial : /fr|en|es/myiasocial/ (page d'accueil déclarée chez Google et Meta pour l'application OAuth « MyIASocial »).

require __DIR__ . '/app/bootstrap.php';

$B = v2_base();
$A = $B . '/assets';
$lang = $_GET['lang'] ?? '';
if (!in_array($lang, LANGS, true)) {
    $best = 'en';
    foreach (preg_split('/,\s*/', strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')) ?: [] as $part) {
        if (in_array(substr($part, 0, 2), LANGS, true)) {
            $best = substr($part, 0, 2);
            break;
        }
    }
    header('Location: ' . $B . '/' . $best . '/myiasocial/', true, 302);
    exit;
}

$PRIVACY = 'https://licences.mam-com.com/social/privacy.html';
$TERMS   = 'https://licences.mam-com.com/social/terms.html';

$I18N = [
    'fr' => [
        'title' => 'MyIASocial — réseaux sociaux et IA pour WordPress',
        'desc'  => 'MyIASocial est une extension WordPress qui crée, programme et publie vos contenus sur Facebook, Instagram, Threads, YouTube, TikTok, LinkedIn, Pinterest et X avec l’aide de l’IA, et mesure ce qu’ils rapportent.',
        'back'  => 'Accueil',
        'kicker'=> 'Extension WordPress',
        'h1'    => 'Vos réseaux sociaux, <em>pilotés par l’IA</em>, depuis votre site.',
        'lead'  => 'MyIASocial transforme vos articles et produits en publications adaptées à chaque réseau, les programme au meilleur moment, répond aux commentaires et vous montre ce qui amène vraiment des visiteurs et des ventes.',
        'f_title' => 'Ce que fait MyIASocial',
        'features' => [
            ['✍️', 'Studio IA', 'Une publication par réseau à partir d’un article, d’un produit ou d’une idée, dans le ton de votre marque.'],
            ['📅', 'Calendrier et publication', 'Programmation et publication directe sur Facebook, Instagram, Threads, YouTube, TikTok, LinkedIn, Pinterest, X, Bluesky et Mastodon.'],
            ['💬', 'Messages et commentaires', 'Une boîte unique pour répondre, avec des réponses proposées par l’IA et des messages privés déclenchés par un mot-clé.'],
            ['📈', 'Résultats', 'Audience, clics, ventes WooCommerce, Google Analytics et Search Console réunis, et un conseiller IA qui propose les prochaines actions.'],
            ['🔎', 'SEO social et visibilité IA', 'Mots-clés de recherche, et suivi de votre présence dans les réponses des assistants IA.'],
            ['🛡️', 'Garde-fou et transparence', 'Contrôles avant envoi et mention des contenus créés avec l’IA (règlement européen sur l’IA).'],
        ],
        'd_title' => 'Vos comptes et vos données',
        'data' => [
            'Vous connectez vous-même vos comptes (Meta, Google, TikTok, LinkedIn, X, Pinterest) depuis l’administration de votre site WordPress. MyIASocial n’accède qu’à ce que vous autorisez.',
            'Les jetons d’accès sont chiffrés et conservés sur votre propre site. Le service de connexion de mam-com.com ne fait que les transmettre et ne les garde pas.',
            'Google : YouTube sert à publier vos vidéos et lire leurs statistiques ; Google Analytics et Search Console sont lus en lecture seule pour afficher vos résultats ; la fiche d’établissement Google sert à publier vos actualités.',
            'Vous pouvez déconnecter un compte à tout moment depuis MyIASocial ou depuis les réglages de sécurité de votre compte Google ou Facebook.',
        ],
        'privacy' => 'Politique de confidentialité', 'terms' => 'Conditions d’utilisation', 'contact' => 'Contact',
    ],
    'en' => [
        'title' => 'MyIASocial — social media and AI for WordPress',
        'desc'  => 'MyIASocial is a WordPress plugin that creates, schedules and publishes your content to Facebook, Instagram, Threads, YouTube, TikTok, LinkedIn, Pinterest and X with the help of AI, and measures what it brings in.',
        'back'  => 'Home',
        'kicker'=> 'WordPress plugin',
        'h1'    => 'Your social media, <em>run by AI</em>, from your own site.',
        'lead'  => 'MyIASocial turns your posts and products into content tailored to each network, schedules it at the best time, answers comments and shows you what really brings visitors and sales.',
        'f_title' => 'What MyIASocial does',
        'features' => [
            ['✍️', 'AI Studio', 'One post per network from an article, a product or an idea, in your brand’s voice.'],
            ['📅', 'Calendar and publishing', 'Scheduling and direct publishing to Facebook, Instagram, Threads, YouTube, TikTok, LinkedIn, Pinterest, X, Bluesky and Mastodon.'],
            ['💬', 'Messages and comments', 'One inbox to reply, with AI-suggested answers and private messages triggered by a keyword.'],
            ['📈', 'Results', 'Reach, clicks, WooCommerce sales, Google Analytics and Search Console in one place, and an AI advisor that suggests next steps.'],
            ['🔎', 'Social SEO and AI visibility', 'Search keywords, and tracking of your presence in AI assistants’ answers.'],
            ['🛡️', 'Safeguards and transparency', 'Checks before sending and labelling of AI-generated content (EU AI Act).'],
        ],
        'd_title' => 'Your accounts and your data',
        'data' => [
            'You connect your own accounts (Meta, Google, TikTok, LinkedIn, X, Pinterest) from your WordPress admin. MyIASocial only accesses what you authorise.',
            'Access tokens are encrypted and stored on your own site. The mam-com.com connection service only passes them on and does not keep them.',
            'Google: YouTube is used to publish your videos and read their statistics; Google Analytics and Search Console are read-only, to show your results; your Google Business Profile is used to publish updates.',
            'You can disconnect an account at any time from MyIASocial or from your Google or Facebook account security settings.',
        ],
        'privacy' => 'Privacy policy', 'terms' => 'Terms of service', 'contact' => 'Contact',
    ],
    'es' => [
        'title' => 'MyIASocial — redes sociales e IA para WordPress',
        'desc'  => 'MyIASocial es un plugin de WordPress que crea, programa y publica tus contenidos en Facebook, Instagram, Threads, YouTube, TikTok, LinkedIn, Pinterest y X con ayuda de la IA, y mide lo que aportan.',
        'back'  => 'Inicio',
        'kicker'=> 'Plugin de WordPress',
        'h1'    => 'Tus redes sociales, <em>guiadas por la IA</em>, desde tu web.',
        'lead'  => 'MyIASocial convierte tus artículos y productos en publicaciones adaptadas a cada red, las programa en el mejor momento, responde a los comentarios y te muestra lo que de verdad trae visitas y ventas.',
        'f_title' => 'Qué hace MyIASocial',
        'features' => [
            ['✍️', 'Estudio IA', 'Una publicación por red a partir de un artículo, un producto o una idea, con el tono de tu marca.'],
            ['📅', 'Calendario y publicación', 'Programación y publicación directa en Facebook, Instagram, Threads, YouTube, TikTok, LinkedIn, Pinterest, X, Bluesky y Mastodon.'],
            ['💬', 'Mensajes y comentarios', 'Una bandeja única para responder, con respuestas propuestas por la IA y mensajes privados activados por una palabra clave.'],
            ['📈', 'Resultados', 'Alcance, clics, ventas WooCommerce, Google Analytics y Search Console juntos, y un asesor IA que propone los próximos pasos.'],
            ['🔎', 'SEO social y visibilidad en IA', 'Palabras clave de búsqueda y seguimiento de tu presencia en las respuestas de los asistentes IA.'],
            ['🛡️', 'Control y transparencia', 'Comprobaciones antes del envío y mención de los contenidos creados con IA (Reglamento europeo de IA).'],
        ],
        'd_title' => 'Tus cuentas y tus datos',
        'data' => [
            'Conectas tú mismo tus cuentas (Meta, Google, TikTok, LinkedIn, X, Pinterest) desde la administración de tu WordPress. MyIASocial solo accede a lo que autorizas.',
            'Los tokens de acceso se cifran y se guardan en tu propia web. El servicio de conexión de mam-com.com solo los transmite y no los conserva.',
            'Google: YouTube se usa para publicar tus vídeos y leer sus estadísticas; Google Analytics y Search Console se leen en modo solo lectura para mostrar tus resultados; tu Perfil de Empresa de Google se usa para publicar novedades.',
            'Puedes desconectar una cuenta en cualquier momento desde MyIASocial o desde la configuración de seguridad de tu cuenta de Google o Facebook.',
        ],
        'privacy' => 'Política de privacidad', 'terms' => 'Condiciones de uso', 'contact' => 'Contacto',
    ],
];
$T = $I18N[$lang] ?? $I18N['en'];
$base = v2_url();
$canonical = $base . '/' . $lang . '/myiasocial/';
$home = $B . '/' . $lang . '/';
$e = fn(?string $s): string => h($s);
$v = fn(string $file): int => (int)@filemtime(__DIR__ . $file);
$langNames = ['fr' => 'Français', 'en' => 'English', 'es' => 'Español'];

if (!is_bot()) {
    log_event('myiasocial_page', $lang, null, null, $lang);
}

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
$nonce = base64_encode(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; script-src 'nonce-{$nonce}' 'strict-dynamic' 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'self'");
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($T['title']) ?></title>
<meta name="description" content="<?= $e($T['desc']) ?>">
<meta name="author" content="Mathieu Moreau">
<meta name="theme-color" content="#08080C">
<meta name="application-name" content="MyIASocial">
<link rel="canonical" href="<?= $e($canonical) ?>">
<?php foreach (LANGS as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= $e($base . '/' . $l . '/myiasocial/') ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= $e($base . '/myiasocial/') ?>">
<meta property="og:type" content="product">
<meta property="og:title" content="<?= $e($T['title']) ?>">
<meta property="og:description" content="<?= $e($T['desc']) ?>">
<meta property="og:url" content="<?= $e($canonical) ?>">
<meta property="og:site_name" content="MyIASocial">
<link rel="apple-touch-icon" href="<?= $A ?>/img/apple-touch-icon.png">
<link rel="icon" href="<?= $A ?>/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= $A ?>/css/main.css?v=<?= $v('/assets/css/main.css') ?>">
<link rel="stylesheet" href="<?= $A ?>/css/iassistant.css?v=<?= $v('/assets/css/iassistant.css') ?>">
<script nonce="<?= $nonce ?>">try{var t=localStorage.getItem('v2theme');if(t)document.documentElement.dataset.theme=t;}catch(e){}</script>
<script type="application/ld+json" nonce="<?= $nonce ?>"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => 'MyIASocial',
    'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'WordPress', 'url' => $canonical,
    'description' => $T['desc'], 'author' => ['@type' => 'Person', 'name' => 'Mathieu Moreau', 'url' => $base . '/'],
    'offers' => [['@type' => 'Offer', 'name' => 'MyIASocial', 'price' => '0', 'priceCurrency' => 'EUR']],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="iaxp" data-lang="<?= $lang ?>">
<a class="skip" href="#main">Skip to content</a>

<header class="iaxp-nav">
    <a href="<?= $e($home) ?>" class="iaxp-logo" aria-label="MyIASocial — <?= $e($T['back']) ?>">
        <svg viewBox="0 0 48 48" aria-hidden="true"><defs><linearGradient id="lgS" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#FF3D6E"/><stop offset=".38" stop-color="#FFD21F"/><stop offset=".55" stop-color="#34E089"/><stop offset=".72" stop-color="#1EC8FF"/><stop offset="1" stop-color="#B65CFF"/></linearGradient></defs><rect x="2" y="2" width="44" height="44" rx="14" fill="none" stroke="url(#lgS)" stroke-width="2.5"/><path d="M13 34 V15 L24 27 L35 15 V34" fill="none" stroke="url(#lgS)" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><b>MyIASocial</b><small>← <?= $e($T['back']) ?> · mam-com.com</small></span>
    </a>
    <nav class="iaxp-langs" aria-label="Language">
        <?php foreach (['fr', 'en', 'es'] as $l): ?>
        <a href="<?= $B ?>/<?= $l ?>/myiasocial/" hreflang="<?= $l ?>" lang="<?= $l ?>" title="<?= $langNames[$l] ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
        <?php endforeach; ?>
        <button type="button" class="iaxp-theme" data-theme-toggle aria-label="Theme"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="5"/><path d="M12 1v3M12 20v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M1 12h3M20 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></svg></button>
    </nav>
</header>

<main id="main">
    <section class="iaxp-hero">
        <div class="iaxp-glow" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="wrap">
            <p class="eyebrow"><span>WP</span> <?= $e($T['kicker']) ?></p>
            <h1 class="title">MyIASocial<br><?= strip_tags($T['h1'], '<em>') ?></h1>
            <p class="iaxp-lead"><?= $e($T['lead']) ?></p>
        </div>
    </section>

    <section class="section" aria-labelledby="f-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="f-title"><?= $e($T['f_title']) ?></h2>
            <div class="iaxp-features">
                <?php foreach ($T['features'] as $i => [$ico, $hh, $d]): ?>
                <article class="iaxp-card" style="--c:var(--s<?= ($i % 7) + 1 ?>)"><span class="iaxp-ico" aria-hidden="true"><?= $ico ?></span><h3><?= $e($hh) ?></h3><p><?= $e($d) ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="d-title">
        <div class="wrap iaxp-faq">
            <h2 class="iaxp-h2" id="d-title"><?= $e($T['d_title']) ?></h2>
            <ul class="iaxp-checks"><?php foreach ($T['data'] as $i => $d): ?><li style="--c:var(--s<?= ($i % 7) + 1 ?>)"><?= $e($d) ?></li><?php endforeach; ?></ul>
            <p><a href="<?= $e($PRIVACY) ?>"><?= $e($T['privacy']) ?></a> · <a href="<?= $e($TERMS) ?>"><?= $e($T['terms']) ?></a></p>
        </div>
    </section>
</main>

<footer class="iaxp-foot">
    <a href="<?= $e($home) ?>">© <?= date('Y') ?> MyIASocial · MAM-COM · mam-com.com</a>
    <a href="<?= $e($PRIVACY) ?>"><?= $e($T['privacy']) ?></a>
    <a href="<?= $e($TERMS) ?>"><?= $e($T['terms']) ?></a>
    <a href="<?= $e($home) ?>#contact"><?= $e($T['contact']) ?></a>
</footer>
<script nonce="<?= $nonce ?>">
document.querySelector('[data-theme-toggle]').addEventListener('click', function () {
    var r = document.documentElement, t = r.dataset.theme === 'light' ? 'dark' : 'light';
    r.dataset.theme = t; try { localStorage.setItem('v2theme', t); } catch (e) {}
});
</script>
</body>
</html>
