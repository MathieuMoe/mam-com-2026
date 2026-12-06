<?php
declare(strict_types=1);
// Page produit My IAssistant : /fr|en|es/my-iassistant/ (et /my-iassistant-pro, lien de l'extension gratuite).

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
    header('Location: ' . $B . '/' . $best . '/my-iassistant/' . (($_GET['view'] ?? '') === 'pricing' ? 'pricing/' : ''), true, 302);
    exit;
}

$T = (require APP_DIR . '/i18n/iassistant.php')[$lang];
$pricing = ($_GET['view'] ?? '') === 'pricing';
$X = (require APP_DIR . '/i18n/extra.php')[$lang];
$p = require APP_DIR . '/profile.php';
$base = v2_url();
$sub = $pricing ? 'my-iassistant/pricing/' : 'my-iassistant/';
$canonical = $base . '/' . $lang . '/' . $sub;
$prodUrl = $B . '/' . $lang . '/my-iassistant/';
$priceUrl = $B . '/' . $lang . '/my-iassistant/pricing/';
$pTitle = $pricing ? $T['pr_page_title'] : $T['p_title'];
$pDesc = $pricing ? $T['pr_page_desc'] : $T['p_desc'];
$e = fn(?string $s): string => h($s);
$em = fn(string $html): string => strip_tags($html, '<em>');
$v = fn(string $file): int => (int)@filemtime(__DIR__ . $file);
$home = $B . '/' . $lang . '/';
$langNames = ['fr' => 'Français', 'en' => 'English', 'es' => 'Español'];

if (!is_bot()) {
    log_event('iassistant_page', $lang, null, null, $lang);
}

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($pTitle) ?></title>
<meta name="description" content="<?= $e($pDesc) ?>">
<meta name="author" content="Mathieu Moreau">
<meta name="theme-color" content="#08080C">
<link rel="canonical" href="<?= $e($canonical) ?>">
<?php foreach (LANGS as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= $e($base . '/' . $l . '/' . $sub) ?>">
<?php endforeach; ?>
<meta property="og:type" content="product">
<meta property="og:title" content="<?= $e($pTitle) ?>">
<meta property="og:description" content="<?= $e($pDesc) ?>">
<meta property="og:url" content="<?= $e($canonical) ?>">
<meta property="og:image" content="<?= $e($base) ?>/assets/img/og.png">
<?php if (empty(config()['v2']['index'])): ?><meta name="robots" content="noindex, follow"><?php endif; ?>
<link rel="icon" href="<?= $A ?>/img/favicon.svg" type="image/svg+xml">
<link rel="preload" href="<?= $A ?>/fonts/bricolage-grotesque-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= $A ?>/css/main.css?v=<?= $v('/assets/css/main.css') ?>">
<link rel="stylesheet" href="<?= $A ?>/css/iassistant.css?v=<?= $v('/assets/css/iassistant.css') ?>">
<script>try{var t=localStorage.getItem('v2theme');if(t)document.documentElement.dataset.theme=t;}catch(e){}</script>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => 'My IAssistant',
    'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'WordPress', 'url' => $canonical,
    'description' => $T['p_desc'], 'author' => ['@type' => 'Person', 'name' => 'Mathieu Moreau', 'url' => $base . '/'],
    'offers' => [
        ['@type' => 'Offer', 'name' => 'My IAssistant', 'price' => '0', 'priceCurrency' => 'EUR'],
        ['@type' => 'Offer', 'name' => 'My IAssistant Pro', 'price' => '79', 'priceCurrency' => 'EUR'],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="iaxp" data-lang="<?= $lang ?>">
<a class="skip" href="#main">Skip to content</a>

<header class="iaxp-nav">
    <a href="<?= $e($home) ?>" class="iaxp-logo" aria-label="Mathieu Moreau — <?= $e($T['back']) ?>">
        <svg viewBox="0 0 48 48" aria-hidden="true"><defs><linearGradient id="lgS" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#FF3D6E"/><stop offset=".38" stop-color="#FFD21F"/><stop offset=".55" stop-color="#34E089"/><stop offset=".72" stop-color="#1EC8FF"/><stop offset="1" stop-color="#B65CFF"/></linearGradient></defs><rect x="2" y="2" width="44" height="44" rx="14" fill="none" stroke="url(#lgS)" stroke-width="2.5"/><path d="M13 34 V15 L24 27 L35 15 V34" fill="none" stroke="url(#lgS)" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span><b>Mathieu Moreau</b><small>← <?= $e($T['back']) ?></small></span>
    </a>
    <nav class="iaxp-links" aria-label="My IAssistant"><a href="<?= $e($prodUrl) ?>"<?= $pricing ? '' : ' aria-current="page"' ?>><?= $e($T['nav_features']) ?></a><a href="<?= $e($priceUrl) ?>"<?= $pricing ? ' aria-current="page"' : '' ?>><?= $e($T['nav_pricing']) ?></a></nav>
    <nav class="iaxp-langs" aria-label="Language">
        <?php foreach (['fr', 'en', 'es'] as $l): ?>
        <a href="<?= $B ?>/<?= $l ?>/<?= $sub ?>" hreflang="<?= $l ?>" lang="<?= $l ?>" title="<?= $langNames[$l] ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
        <?php endforeach; ?>
        <button type="button" class="iaxp-theme" data-theme-toggle aria-label="Theme"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="5"/><path d="M12 1v3M12 20v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M1 12h3M20 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></svg></button>
    </nav>
</header>

<?php
$cell = fn($v): string => $v === 1 ? '<span class="yes" aria-label="✓">✓</span>' : ($v === 0 ? '<span class="no" aria-label="—">—</span>' : '<span class="txt">' . h((string)$v) . '</span>');
$rows = array_merge(array_map(fn($r) => count($r) === 3 ? [$r[0], $r[1], $r[2], $r[2], $r[2]] : $r, $T['c_rows']), $T['c_tiers'] ?? []);
$cols = $T['c_cols'] ?? [$T['c_free'], $T['c_pro']];
$compareTable = function () use ($rows, $cols, $cell, $e, $T): void { ?>
            <div class="iaxp-table-wrap">
                <table class="iaxp-table iaxp-table-4">
                    <thead><tr><th scope="col"><span class="sr"><?= $e($T['f_title']) ?></span></th><?php foreach ($cols as $i => $c): ?><th scope="col"<?= $i ? ' class="is-pro"' : '' ?>><?= $e($c) ?></th><?php endforeach; ?></tr></thead>
                    <tbody>
                    <?php foreach ($rows as $r): ?>
                    <tr><th scope="row"><?= $e($r[0]) ?></th><?php for ($i = 1; $i <= count($cols); $i++): ?><td<?= $i > 1 ? ' class="is-pro"' : '' ?>><?= $cell($r[$i] ?? 0) ?></td><?php endfor; ?></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
<?php }; ?>
<main id="main">
<?php if ($pricing): ?>
    <section class="iaxp-hero iaxp-hero-sm">
        <div class="iaxp-glow" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="wrap">
            <p class="eyebrow"><span>PRO</span> My IAssistant</p>
            <h1 class="title"><?= $e($T['pr_title']) ?></h1>
            <p class="iaxp-lead"><?= $e($T['pr_lead']) ?> <a class="iaxp-inline" href="#c-title"><?= $e($T['c_see'] ?? $T['compare']) ?> →</a></p>
        </div>
    </section>
    <section class="section" id="pricing" aria-labelledby="p-title">
        <div class="wrap">
            <h2 class="sr" id="p-title"><?= $e($T['pr_title']) ?></h2>
            <div class="iaxp-plans">
                <?php foreach ($T['plans'] as $i => [$name, $sites, $year, $life]): ?>
                <article class="iaxp-plan<?= $i === 0 ? ' is-main' : '' ?>">
                    <h3><?= $e($name) ?></h3>
                    <p class="iaxp-sites"><?= $e($sites) ?></p>
                    <p class="iaxp-price"><b><?= $e($year) ?></b> <span><?= $e($T['per_year']) ?></span></p>
                    <p class="iaxp-life"><?= $e($T['or']) ?> <b><?= $e($life) ?></b> <?= $e($T['lifetime']) ?></p>
                    <?php if (!empty($T['plan_feats'][$i])): ?><ul class="iaxp-plan-feats"><?php foreach ($T['plan_feats'][$i] as $pf): ?><li><?= $e($pf) ?></li><?php endforeach; ?></ul><?php endif; ?>
                    <a class="btn <?= $i === 0 ? 'btn-rainbow' : 'btn-ghost' ?> btn-full" href="<?= $e($home) ?>?plan=<?= rawurlencode(strtolower($name)) ?>#contact"><span class="btn-txt" data-text="<?= $e($T['buy']) ?>"><?= $e($T['buy']) ?></span></a>
                </article>
                <?php endforeach; ?>
            </div>
            <p class="hint center"><?= $e($T['pr_note']) ?></p>
        </div>
    </section>
    <section class="section" aria-labelledby="c-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="c-title"><?= $e($T['c_title']) ?></h2>
            <?php $compareTable(); ?>
            <div class="iaxp-setup">
                <div><h3><?= $e($T['setup']) ?></h3><p><?= $e($T['setup_d']) ?></p></div>
                <p class="iaxp-price"><b><?= $e($T['setup_p']) ?></b></p>
                <a class="btn btn-ghost" href="<?= $e($home) ?>#contact"><span class="btn-txt" data-text="<?= $e($T['contact']) ?>"><?= $e($T['contact']) ?></span><span class="btn-ico" aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

<?php else: ?>
    <section class="iaxp-hero">
        <div class="iaxp-glow" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="wrap iaxp-hero-grid">
            <div>
                <p class="eyebrow"><span>WP</span> <?= $e($T['h_kicker']) ?></p>
                <h1 class="title">My IAssistant<br><?= $em($T['h_title']) ?></h1>
                <p class="iaxp-lead"><?= $e($T['h_lead']) ?></p>
                <div class="iax-cta">
                    <a href="<?= $e($priceUrl) ?>" class="btn btn-rainbow"><span class="btn-txt" data-text="<?= $e($T['see_pricing']) ?>"><?= $e($T['see_pricing']) ?></span><span class="btn-ico" aria-hidden="true">→</span></a>
                    <span class="iaxp-soon"><b><?= $e($T['h_free']) ?></b> · <?= $e($T['h_free_soon']) ?></span>
                </div>
            </div>
            <div class="iax-chat" aria-hidden="true">
                <div class="iax-head"><span class="iax-av">L</span><div><b><?= $e($T['chat']['name']) ?></b><small><i></i><?= $e($T['chat']['status']) ?></small></div><span class="iax-a11y" title="<?= $e($T['chat']['a11y']) ?>">♿</span></div>
                <div class="iax-body">
                    <p class="iax-msg iax-user"><?= $e($T['chat']['q']) ?></p>
                    <p class="iax-msg iax-bot"><?= preg_replace('/\*\*(.+?)\*\*/', '<b>$1</b>', $e($T['chat']['a'])) ?><span class="iax-btn"><?= $e($T['chat']['btn']) ?></span></p>
                </div>
                <div class="iax-input"><span><?= $e($T['chat']['ph']) ?></span><i>🎙</i><b>➤</b></div>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="f-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="f-title"><?= $e($T['f_title']) ?></h2>
            <div class="iaxp-features">
                <?php foreach ($T['features'] as $i => [$ico, $h, $d]): ?>
                <article class="iaxp-card" style="--c:var(--s<?= ($i % 7) + 1 ?>)"><span class="iaxp-ico" aria-hidden="true"><?= $ico ?></span><h3><?= $e($h) ?></h3><p><?= $e($d) ?></p></article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section iaxp-a11y" aria-labelledby="a-title">
        <div class="wrap iaxp-a11y-grid">
            <div>
                <h2 class="iaxp-h2" id="a-title">♿ <?= $e($T['a_title']) ?></h2>
                <p class="iaxp-lead"><?= $e($T['a_lead']) ?></p>
            </div>
            <ul class="iaxp-checks"><?php foreach ($T['a11y'] as $i => $a): ?><li style="--c:var(--s<?= ($i % 7) + 1 ?>)"><?= $e($a) ?></li><?php endforeach; ?></ul>
        </div>
    </section>

    <section class="section" aria-labelledby="c-title">
        <div class="wrap">
            <h2 class="iaxp-h2" id="c-title"><?= $e($T['c_title']) ?></h2>
            <?php $compareTable(); ?>
        </div>
    </section>

    <section class="section iaxp-cta-band"><div class="wrap"><a href="<?= $e($priceUrl) ?>" class="btn btn-rainbow"><span class="btn-txt" data-text="<?= $e($T['see_pricing']) ?>"><?= $e($T['see_pricing']) ?></span><span class="btn-ico" aria-hidden="true">→</span></a></div></section>
<?php endif; ?>
    <section class="section" aria-labelledby="q-title">
        <div class="wrap iaxp-faq">
            <h2 class="iaxp-h2" id="q-title"><?= $e($T['faq_title']) ?></h2>
            <?php foreach ($T['faq'] as [$q, $a]): ?>
            <details><summary><?= $e($q) ?></summary><p><?= $e($a) ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="iaxp-foot">
    <a href="<?= $e($home) ?>">© <?= date('Y') ?> Mathieu Moreau · mam-com.com</a>
    <a href="<?= $e($home) ?>#contact"><?= $e($T['contact']) ?></a>
    <a href="<?= $e($p['github']) ?>" target="_blank" rel="noopener">GitHub ↗</a>
</footer>
<script>
document.querySelector('[data-theme-toggle]').addEventListener('click', function () {
    var r = document.documentElement, t = r.dataset.theme === 'light' ? 'dark' : 'light';
    r.dataset.theme = t; try { localStorage.setItem('v2theme', t); } catch (e) {}
});
</script>
</body>
</html>
