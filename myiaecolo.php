<?php
declare(strict_types=1);
// Page produit MyIAEcolo : /fr|en|es/myiaecolo/ (lien « Voir les formules » de l'extension), tarifs dans la même page (#tarifs).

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
    header('Location: ' . $B . '/' . $best . '/myiaecolo/' . (($_GET['view'] ?? '') === 'pricing' ? '#tarifs' : ''), true, 302);
    exit;
}

$T = (require APP_DIR . '/i18n/iaecolo.php')[$lang];
$DEMO = 'https://demo-wp.mam-com.com/';
$IMG = $A . '/img/myiaecolo/';
$base = v2_url();
$canonical = $base . '/' . $lang . '/myiaecolo/';
$home = $B . '/' . $lang . '/';
$e = fn(?string $s): string => h($s);
$v = fn(string $file): int => (int)@filemtime(__DIR__ . $file);
// Dimensions réelles des captures (attributs width/height : pas de décalage au chargement)
$dim = function (string $name): array {
    $s = @getimagesize(__DIR__ . '/assets/img/myiaecolo/' . $name . '.webp');
    return $s ? [$s[0], $s[1]] : [1505, 646];
};
$img = fn(string $name): string => $IMG . $name . '.webp?v=' . (int)@filemtime(__DIR__ . '/assets/img/myiaecolo/' . $name . '.webp');
$langNames = ['fr' => 'Français', 'en' => 'English', 'es' => 'Español'];
$num = fn(string $p): string => preg_replace('/[^0-9]/', '', $p);

if (!is_bot()) {
    log_event('myiaecolo_page', $lang, null, null, $lang);
}

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
$nonce = base64_encode(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; script-src 'nonce-{$nonce}' 'strict-dynamic' 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'self'");

$offers = [['@type' => 'Offer', 'name' => 'MyIAEcolo', 'price' => '0', 'priceCurrency' => 'EUR']];
foreach ($T['plans'] as [$name, $sites, $year]) {
    $offers[] = ['@type' => 'Offer', 'name' => 'MyIAEcolo ' . $name . ' (' . $sites . ')', 'price' => $num($year), 'priceCurrency' => 'EUR'];
}
[$hw, $hh] = $dim('dashboard');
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
<meta name="application-name" content="MyIAEcolo">
<link rel="canonical" href="<?= $e($canonical) ?>">
<?php foreach (LANGS as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= $e($base . '/' . $l . '/myiaecolo/') ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= $e($base . '/myiaecolo/') ?>">
<meta property="og:type" content="product">
<meta property="og:title" content="<?= $e($T['title']) ?>">
<meta property="og:description" content="<?= $e($T['desc']) ?>">
<meta property="og:url" content="<?= $e($canonical) ?>">
<meta property="og:site_name" content="MyIAEcolo">
<meta property="og:image" content="<?= $e($base . '/assets/img/myiaecolo/dashboard.webp') ?>">
<link rel="apple-touch-icon" href="<?= $A ?>/img/apple-touch-icon.png">
<link rel="icon" href="<?= $A ?>/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= $A ?>/css/main.css?v=<?= $v('/assets/css/main.css') ?>">
<link rel="stylesheet" href="<?= $A ?>/css/iassistant.css?v=<?= $v('/assets/css/iassistant.css') ?>">
<link rel="stylesheet" href="<?= $A ?>/css/myiasocial.css?v=<?= $v('/assets/css/myiasocial.css') ?>">
<link rel="stylesheet" href="<?= $A ?>/css/myiaecolo.css?v=<?= $v('/assets/css/myiaecolo.css') ?>">
<script nonce="<?= $nonce ?>">try{var t=localStorage.getItem('v2theme');if(t)document.documentElement.dataset.theme=t;}catch(e){}</script>
<script type="application/ld+json" nonce="<?= $nonce ?>"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => 'MyIAEcolo',
    'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'WordPress', 'url' => $canonical,
    'description' => $T['desc'], 'screenshot' => $base . '/assets/img/myiaecolo/dashboard.webp',
    'author' => ['@type' => 'Person', 'name' => 'Mathieu Moreau', 'url' => $base . '/'],
    'offers' => $offers,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json" nonce="<?= $nonce ?>"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $T['faq']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="iaxp mys mye" data-lang="<?= $lang ?>">
<a class="skip" href="#main">Skip to content</a>

<header class="iaxp-nav">
    <a href="<?= $e($home) ?>" class="iaxp-logo" aria-label="MyIAEcolo — <?= $e($T['back']) ?>">
        <svg viewBox="0 0 48 48" aria-hidden="true"><defs><linearGradient id="lgE" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#34E089"/><stop offset=".55" stop-color="#1EC8FF"/><stop offset="1" stop-color="#B65CFF"/></linearGradient></defs><rect x="2" y="2" width="44" height="44" rx="14" fill="none" stroke="url(#lgE)" stroke-width="2.5"/><path d="M13 34 V15 L24 27 L35 15 V34" fill="none" stroke="url(#lgE)" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><b>MyIAEcolo</b><small>← <?= $e($T['back']) ?> · mam-com.com</small></span>
    </a>
    <nav class="iaxp-links" aria-label="MyIAEcolo"><a href="#features"><?= $e($T['nav_features']) ?></a><a href="#tarifs"><?= $e($T['nav_pricing']) ?></a></nav>
    <nav class="iaxp-langs" aria-label="Language">
        <?php foreach (['fr', 'en', 'es'] as $l): ?>
        <a href="<?= $B ?>/<?= $l ?>/myiaecolo/" hreflang="<?= $l ?>" lang="<?= $l ?>" title="<?= $langNames[$l] ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
        <?php endforeach; ?>
        <button type="button" class="iaxp-theme" data-theme-toggle aria-label="Theme"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="5"/><path d="M12 1v3M12 20v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M1 12h3M20 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></svg></button>
    </nav>
</header>

<main id="main">
    <section class="iaxp-hero mys-hero mye-hero">
        <div class="iaxp-glow" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="wrap">
            <p class="eyebrow"><span>WP</span> <?= $e($T['kicker']) ?></p>
            <h1 class="title">MyIAEcolo<br><?= strip_tags($T['h1'], '<em>') ?></h1>
            <p class="iaxp-lead"><?= $e($T['lead']) ?></p>
            <div class="mys-ctas">
                <a href="#tarifs" class="btn btn-rainbow" data-track="myiaecolo_pricing"><span class="btn-txt" data-text="<?= $e($T['cta_price']) ?>"><?= $e($T['cta_price']) ?></span><span class="btn-ico" aria-hidden="true">↓</span></a>
                <a href="<?= $e($DEMO) ?>" class="btn btn-ghost" data-track="myiaecolo_demo"><span class="btn-txt" data-text="<?= $e($T['cta_demo']) ?>"><?= $e($T['cta_demo']) ?></span><span class="btn-ico" aria-hidden="true">↗</span></a>
            </div>
            <p class="iaxp-soon"><b><?= $e($T['cta_free']) ?></b> · <?= $e($T['cta_free_d']) ?></p>
            <figure class="mys-hero-shot">
                <div class="mys-frame"><div class="mys-bar" aria-hidden="true"><i></i><i></i><i></i><span>votre-site.fr/wp-admin · MyIAEcolo</span></div>
                    <button type="button" class="mys-zoom" data-zoom="<?= $e($img('dashboard')) ?>" data-alt="<?= $e($T['shot_hero']) ?>" aria-label="<?= $e($T['zoom']) ?>"><img src="<?= $e($img('dashboard')) ?>" width="<?= $hw ?>" height="<?= $hh ?>" alt="<?= $e($T['shot_hero']) ?>" fetchpriority="high"></button>
                </div>
            </figure>
            <ul class="mys-stats">
                <?php foreach ($T['stats'] as $i => [$n, $l]): ?><li style="--c:var(--s<?= [4, 5, 6, 7][$i] ?? 4 ?>)"><b><?= $e($n) ?></b><span><?= $e($l) ?></span></li><?php endforeach; ?>
            </ul>
        </div>
    </section>

    <section class="section" aria-labelledby="w-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="w-title"><?= $e($T['why_t']) ?></h2>
            <div class="mye-why">
                <?php foreach ($T['why'] as $i => [$ico, $hd, $d]): ?>
                <article style="--c:var(--s<?= [1, 5, 4][$i] ?>)"><span aria-hidden="true"><?= $ico ?></span><h3><?= $e($hd) ?></h3><p><?= $e($d) ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="s-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="s-title"><?= $e($T['steps_t']) ?></h2>
            <ol class="mys-steps">
                <?php foreach ($T['steps'] as $i => [$hd, $d]): ?><li style="--c:var(--s<?= [4, 5, 7][$i] ?>)"><span><?= sprintf('%02d', $i + 1) ?></span><h3><?= $e($hd) ?></h3><p><?= $e($d) ?></p></li><?php endforeach; ?>
            </ol>
        </div>
    </section>

    <section class="section" id="features" aria-labelledby="sh-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="sh-title"><?= $e($T['show_t']) ?></h2>
            <p class="mys-sub"><?= $e($T['show_lead']) ?></p>
            <?php foreach ($T['show'] as $i => [$name, $tag, $hd, $pts, $pro]): [$w, $hgt] = $dim($name); ?>
            <article class="mys-row<?= $i % 2 ? ' is-rev' : '' ?><?= $w < 1100 ? ' is-doc' : '' ?>" style="--c:var(--s<?= [4, 1, 5, 6, 7, 3][$i] ?? 4 ?>)">
                <div class="mys-copy">
                    <p class="mys-tag"><?= $e($tag) ?><?= $pro !== '' ? ' <b>' . $e($pro) . '</b>' : '' ?></p>
                    <h3><?= $e($hd) ?></h3>
                    <ul><?php foreach ($pts as $pt): ?><li><?= $e($pt) ?></li><?php endforeach; ?></ul>
                </div>
                <div class="mys-frame"><div class="mys-bar" aria-hidden="true"><i></i><i></i><i></i><span>MyIAEcolo · <?= $e($tag) ?></span></div>
                    <button type="button" class="mys-zoom" data-zoom="<?= $e($img($name)) ?>" data-alt="<?= $e($tag . ' — ' . $hd) ?>" aria-label="<?= $e($T['zoom'] . ' : ' . $tag) ?>"><img src="<?= $e($img($name)) ?>" width="<?= $w ?>" height="<?= $hgt ?>" alt="<?= $e($tag . ' — ' . $hd) ?>" loading="lazy" decoding="async"></button>
                </div>
            </article>
            <?php endforeach; ?>
            <div class="mys-gal mye-gal">
                <?php foreach ($T['gal'] as [$name, $cap]): [$w, $hgt] = $dim($name); ?>
                <figure class="mys-frame"><button type="button" class="mys-zoom" data-zoom="<?= $e($img($name)) ?>" data-alt="<?= $e($cap) ?>" aria-label="<?= $e($T['zoom']) ?>"><img src="<?= $e($img($name)) ?>" width="<?= $w ?>" height="<?= $hgt ?>" alt="<?= $e($cap) ?>" loading="lazy" decoding="async"></button><figcaption><?= $e($cap) ?></figcaption></figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="f-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="f-title"><?= $e($T['f_title']) ?></h2>
            <div class="iaxp-features">
                <?php foreach ($T['features'] as $i => [$ico, $hd, $d]): ?>
                <article class="iaxp-card" style="--c:var(--s<?= (($i + 3) % 7) + 1 ?>)"><span class="iaxp-ico" aria-hidden="true"><?= $ico ?></span><h3><?= $e($hd) ?></h3><p><?= $e($d) ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="tarifs" aria-labelledby="p-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="p-title"><?= $e($T['plans_t']) ?></h2>
            <p class="mys-sub"><?= $e($T['plans_lead']) ?></p>
            <div class="mye-bill" role="group" aria-label="<?= $e($T['plans_t']) ?>" hidden>
                <button type="button" data-bill="year" aria-pressed="true"><?= $e($T['bill_year']) ?></button>
                <button type="button" data-bill="life" aria-pressed="false"><?= $e($T['bill_life']) ?></button>
            </div>
            <div class="mye-plans" data-bill-mode="year">
                <?php [$fn, $fsub, $fprice, $ffeats] = $T['free']; ?>
                <article class="mye-plan">
                    <h3><?= $e($fn) ?></h3>
                    <p class="iaxp-sites"><?= $e($fsub) ?></p>
                    <p class="iaxp-price"><b><?= $e($fprice) ?></b></p>
                    <ul class="iaxp-plan-feats"><?php foreach ($ffeats as $pf): ?><li><?= $e($pf) ?></li><?php endforeach; ?></ul>
                    <a class="btn btn-ghost btn-full" href="<?= $e($DEMO) ?>"><span class="btn-txt" data-text="<?= $e($T['start_free']) ?>"><?= $e($T['start_free']) ?></span></a>
                </article>
                <?php foreach ($T['plans'] as $i => [$name, $sites, $year, $life]): ?>
                <article class="mye-plan<?= $i === 0 ? ' is-main' : '' ?>">
                    <?php if ($i === 0): ?><p class="mye-pop"><?= $e($T['popular']) ?></p><?php endif; ?>
                    <h3><?= $e($name) ?></h3>
                    <p class="iaxp-sites"><?= $e($sites) ?></p>
                    <p class="iaxp-price mye-y"><b><?= $e($year) ?></b> <span><?= $e($T['per_year']) ?></span></p>
                    <p class="iaxp-price mye-l"><b><?= $e($life) ?></b> <span><?= $e($T['once']) ?></span></p>
                    <p class="mye-alt mye-y"><?= $e($T['bill_life']) ?> : <?= $e($life) ?></p>
                    <p class="mye-alt mye-l"><?= $e($T['save']) ?></p>
                    <ul class="iaxp-plan-feats"><?php foreach ($T['plan_feats'][$i] ?? [] as $pf): ?><li><?= $e($pf) ?></li><?php endforeach; ?></ul>
                    <a class="btn <?= $i === 0 ? 'btn-rainbow' : 'btn-ghost' ?> btn-full" href="<?= $e($home) ?>?plan=<?= rawurlencode('myiaecolo-' . strtolower($name)) ?>#contact" data-track="myiaecolo_buy"><span class="btn-txt" data-text="<?= $e($T['buy']) ?>"><?= $e($T['buy']) ?></span></a>
                </article>
                <?php endforeach; ?>
            </div>
            <p class="hint center"><?= $e($T['pr_note']) ?></p>

            <h3 class="mye-h3" id="c-title"><?= $e($T['c_title']) ?></h3>
            <div class="iaxp-table-wrap">
                <table class="iaxp-table">
                    <thead><tr><th scope="col"><span class="sr"><?= $e($T['c_title']) ?></span></th><?php foreach ($T['c_cols'] as $i => $c): ?><th scope="col"<?= $i ? ' class="is-pro"' : '' ?>><?= $e($c) ?></th><?php endforeach; ?></tr></thead>
                    <tbody>
                    <?php foreach ($T['c_rows'] as $r): ?>
                    <tr><th scope="row"><?= $e($r[0]) ?></th><?php for ($i = 1; $i <= 2; $i++): $c = $r[$i]; ?><td<?= $i > 1 ? ' class="is-pro"' : '' ?>><?= $c === 1 ? '<span class="yes" aria-label="✓">✓</span>' : ($c === 0 ? '<span class="no" aria-label="—">—</span>' : '<span class="txt">' . $e((string)$c) . '</span>') ?></td><?php endfor; ?></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="iaxp-setup">
                <div><h3><?= $e($T['setup']) ?></h3><p><?= $e($T['setup_d']) ?></p></div>
                <p class="iaxp-price"><b><?= $e($T['setup_p']) ?></b></p>
                <a class="btn btn-ghost" href="<?= $e($home) ?>?plan=myiaecolo-audit#contact"><span class="btn-txt" data-text="<?= $e($T['contact']) ?>"><?= $e($T['contact']) ?></span><span class="btn-ico" aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="r-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="r-title"><?= $e($T['road_t']) ?></h2>
            <p class="mys-sub"><?= $e($T['road_lead']) ?></p>
            <div class="mye-road">
                <?php foreach ($T['road'] as $i => [$ico, $hd, $d]): ?>
                <article style="--c:var(--s<?= ($i % 7) + 1 ?>)"><p class="mye-soon"><?= $e($T['road_tag']) ?></p><span aria-hidden="true"><?= $ico ?></span><h3><?= $e($hd) ?></h3><p><?= $e($d) ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="q-title">
        <div class="wrap iaxp-faq">
            <h2 class="iaxp-h2" id="q-title"><?= $e($T['faq_t']) ?></h2>
            <?php foreach ($T['faq'] as [$q, $a]): ?>
            <details><summary><?= $e($q) ?></summary><p><?= $e($a) ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section mys-final">
        <div class="wrap">
            <h2 class="iaxp-h2"><?= $e($T['final_t']) ?></h2>
            <p><?= $e($T['final_d']) ?></p>
            <div class="mys-ctas">
                <a href="<?= $e($DEMO) ?>" class="btn btn-rainbow"><span class="btn-txt" data-text="<?= $e($T['cta_demo']) ?>"><?= $e($T['cta_demo']) ?></span><span class="btn-ico" aria-hidden="true">↗</span></a>
                <a href="<?= $e($home) ?>?plan=myiaecolo-audit#contact" class="btn btn-ghost"><span class="btn-txt" data-text="<?= $e($T['contact']) ?>"><?= $e($T['contact']) ?></span><span class="btn-ico" aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>
</main>

<dialog class="mys-lb" id="mys-lb" aria-label="<?= $e($T['zoom']) ?>"><form method="dialog"><button class="mys-lb-x" aria-label="<?= $e($T['close']) ?>">×</button></form><img alt=""></dialog>

<footer class="iaxp-foot">
    <a href="<?= $e($home) ?>">© <?= date('Y') ?> MyIAEcolo · MAM-COM · mam-com.com</a>
    <a href="<?= $e($home) ?>#contact"><?= $e($T['contact']) ?></a>
</footer>
<script nonce="<?= $nonce ?>">
document.querySelector('[data-theme-toggle]').addEventListener('click', function () {
    var r = document.documentElement, t = r.dataset.theme === 'light' ? 'dark' : 'light';
    r.dataset.theme = t; try { localStorage.setItem('v2theme', t); } catch (e) {}
});
(function () {
    // Annuel / à vie : sans JavaScript, les deux prix restent affichés (« 69 € / an », « ou 179 € à vie »).
    var bill = document.querySelector('.mye-bill'), plans = document.querySelector('.mye-plans');
    if (bill && plans) {
        bill.hidden = false;
        bill.querySelectorAll('button').forEach(function (b) {
            b.addEventListener('click', function () {
                plans.dataset.billMode = b.dataset.bill;
                bill.querySelectorAll('button').forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
            });
        });
        plans.classList.add('has-js');
    }
    var lb = document.getElementById('mys-lb'), img = lb.querySelector('img');
    document.querySelectorAll('[data-zoom]').forEach(function (b) {
        b.addEventListener('click', function () { img.src = b.dataset.zoom; img.alt = b.dataset.alt || ''; if (lb.showModal) { lb.showModal(); } });
    });
    lb.addEventListener('click', function (e) { if (e.target === lb || e.target === img) { lb.close(); } });
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var els = document.querySelectorAll('.mys-row, .mys-steps li, .mye-plan, .mye-why article, .mye-road article');
        var io = new IntersectionObserver(function (es) { es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } }); }, { threshold: 0, rootMargin: '0px 0px -8% 0px' });
        els.forEach(function (el) { if (el.getBoundingClientRect().top > window.innerHeight) { el.classList.add('mys-anim'); io.observe(el); } });
        window.addEventListener('beforeprint', function () { els.forEach(function (el) { el.classList.add('is-in'); }); });
        setTimeout(function () { els.forEach(function (el) { el.classList.add('is-in'); }); }, 6000);
    }
})();
</script>
</body>
</html>
