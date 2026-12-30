<?php
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/auth.php';

$lang   = fbedu_lang();
$site   = fbedu_config('site_name', 'FacebookEDU');
$title  = isset($pageTitle) ? "$pageTitle — $site" : $site;
$desc   = $pageDesc ?? fbedu_config('tagline_bn');
$active = $activePage ?? 'home';
$user   = auth_user();
$portalHref  = $user ? ($user['role'] === 'admin' ? 'admin.php' : 'portal.php') : 'login.php';
$portalLabel = $user ? ($user['role'] === 'admin' ? 'Admin' : 'ক্লাসরুম') : 'পোর্টাল';
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($desc) ?>">
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="lang-<?= e($lang) ?>">
    <header class="topbar">
        <div class="wrap topbar-in">
            <a href="index.php" class="brand">
                <svg viewBox="0 0 32 32" width="30" height="30" fill="none" aria-hidden="true">
                    <rect width="32" height="32" rx="9" fill="#0f766e"/>
                    <path d="M9 22.5L11.8 13.5L20.8 8.5L23.5 11.2L18.5 20.2L9 22.5Z" stroke="#fff" stroke-width="1.9" stroke-linejoin="round"/>
                </svg>
                <span><?= e($site) ?></span>
            </a>

            <nav class="nav-links" aria-label="Primary">
                <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>" data-i18n="nav_home"><?= e(t('nav_home')) ?></a>
                <a href="courses.php" class="<?= $active === 'courses' ? 'active' : '' ?>" data-i18n="nav_courses"><?= e(t('nav_courses')) ?></a>
                <a href="abacus.php" class="<?= $active === 'abacus' ? 'active' : '' ?>" data-i18n="nav_abacus"><?= e(t('nav_abacus')) ?></a>
                <a href="about.php" class="<?= $active === 'about' ? 'active' : '' ?>" data-i18n="nav_about"><?= e(t('nav_about')) ?></a>
            </nav>

            <div class="topbar-right">
                <button type="button" class="lang-btn" id="langToggle" data-lang="<?= e($lang) ?>" data-i18n="lang_btn"><?= e(t('lang_btn')) ?></button>
                <a href="<?= e($portalHref) ?>" class="btn btn-dark btn-sm" id="headerPortalBtn"><?= e($portalLabel) ?></a>
            </div>
        </div>
    </header>
    <main>
