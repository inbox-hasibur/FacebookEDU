<?php
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/auth.php';

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

$lang    = fbedu_lang();
$site    = fbedu_config('site_name', 'FacebookEDU');
$title   = isset($pageTitle) ? "$pageTitle — $site" : "$site — হাতের লেখা সুন্দর করার কোর্স, ড্রয়িং ও অ্যাবাকাস একাডেমি";
$desc    = $pageDesc ?? 'বাংলা, English ও আরবি হাতের লেখা সুন্দর করার ২৫ দিনের অনলাইন কোর্স, Kids Drawing, Class 3–8 English-Math এবং ফ্রি 3D Soroban ও Hand-Abacus প্র্যাকটিস ল্যাব।';
$kw      = $pageKeywords ?? 'হাতের লেখা সুন্দর করার কোর্স, হাতের লেখা সুন্দর করার উপায়, hater likha sundor practice, improve handwriting online bangladesh, bangla handwriting course, kids drawing course online, abacus course bangladesh, soroban hand abacus, class 3 to 8 math english batch';
$robots  = $pageRobots ?? 'index, follow';
$active  = $activePage ?? 'home';
$user    = auth_user();
$portalHref  = $user ? ($user['role'] === 'admin' ? 'admin.php' : 'portal.php') : 'login.php';
$portalLabel = $user ? ($user['role'] === 'admin' ? 'Admin' : 'Portal') : 'Login';

$scheme    = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')) ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'] ?? 'facebookedu.page.gd';
$baseUrl   = $scheme . '://' . $host;
$reqUri    = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$canonical = $pageCanonical ?? ($baseUrl . ($reqUri === '/index.php' ? '/' : $reqUri));
$ogImage   = $pageOgImage ?? ($baseUrl . '/assets/images/academy-educator.jpg');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($desc) ?>">
    <meta name="keywords" content="<?= e($kw) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <meta name="author" content="<?= e($site) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">

    <!-- Open Graph & Social Sharing -->
    <meta property="og:type" content="<?= e($pageOgType ?? 'website') ?>">
    <meta property="og:site_name" content="<?= e($site) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($desc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:locale" content="<?= $lang === 'bn' ? 'bn_BD' : 'en_US' ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($desc) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <link rel="icon" type="image/png" href="assets/images/favicon.png?v=7">
    <link rel="apple-touch-icon" href="assets/images/logo.png?v=7">
    <meta name="theme-color" content="#1877F2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=7">

    <?php if (!empty($pageSchema)): ?>
        <script type="application/ld+json"><?= json_encode($pageSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>
</head>
<body class="lang-<?= e($lang) ?>">
    <header class="topbar">
        <div class="wrap topbar-in">
            <a href="index.php" class="brand" aria-label="<?= e($site) ?> Home">
                <?= brand_logo_svg(34) ?>
                <span class="brand-text">
                    <strong><?= e($site) ?></strong>
                    <small>Online Academy</small>
                </span>
            </a>

            <nav class="nav-links" aria-label="Primary">
                <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>" data-i18n="nav_home"><?= e(t('nav_home')) ?></a>
                <a href="courses.php" class="<?= $active === 'courses' ? 'active' : '' ?>" data-i18n="nav_courses"><?= e(t('nav_courses')) ?></a>
                <a href="abacus.php" class="<?= $active === 'abacus' ? 'active' : '' ?>" data-i18n="nav_abacus"><?= e(t('nav_abacus')) ?></a>
                <a href="blog.php" class="<?= $active === 'blog' ? 'active' : '' ?>" data-i18n="nav_blog"><?= e(t('nav_blog')) ?></a>
                <a href="about.php" class="<?= $active === 'about' ? 'active' : '' ?>" data-i18n="nav_about"><?= e(t('nav_about')) ?></a>
            </nav>

            <div class="topbar-right">
                <button type="button" class="lang-btn" id="langToggle" data-lang="<?= e($lang) ?>" data-i18n="lang_btn"><?= e(t('lang_btn')) ?></button>
                <a href="<?= e($portalHref) ?>" class="btn btn-dark btn-sm" id="headerPortalBtn"><?= e($portalLabel) ?></a>
            </div>
        </div>
    </header>
    <main>
