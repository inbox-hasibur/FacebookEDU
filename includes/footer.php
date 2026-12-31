    </main>
    <?php
    $site = fbedu_config('site_name', 'FacebookEDU');
    $wa = wa_url();
    $active = $activePage ?? 'home';
    $dictJson = json_encode(fbedu_dict(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    ?>
    <footer class="footer">
        <div class="wrap">
            <div class="footer-grid">
                <div>
                    <a href="index.php" class="brand">
                        <?= brand_logo_svg(30) ?>
                        <span class="brand-text">
                            <strong><?= e($site) ?></strong>
                            <small>Online Academy</small>
                        </span>
                    </a>
                    <p style="margin-top:0.6rem;max-width:34ch;" data-i18n="ft_about"><?= e(t('ft_about')) ?></p>
                </div>
                <div>
                    <h3 data-i18n="ft_nav"><?= e(t('ft_nav')) ?></h3>
                    <ul>
                        <li><a href="index.php" data-i18n="nav_home"><?= e(t('nav_home')) ?></a></li>
                        <li><a href="courses.php" data-i18n="nav_courses"><?= e(t('nav_courses')) ?></a></li>
                        <li><a href="abacus.php" data-i18n="nav_abacus"><?= e(t('nav_abacus')) ?></a></li>
                        <li><a href="about.php" data-i18n="nav_about"><?= e(t('nav_about')) ?></a></li>
                    </ul>
                </div>
                <div>
                    <h3 data-i18n="ft_contact"><?= e(t('ft_contact')) ?></h3>
                    <ul>
                        <li><a href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?= e(fbedu_config('display_phone')) ?></a></li>
                        <li><a href="mailto:<?= e(fbedu_config('contact_email')) ?>"><?= e(fbedu_config('contact_email')) ?></a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-copy">
                <span>&copy; <?= date('Y') ?> <?= e($site) ?>. <span data-i18n="ft_rights"><?= e(t('ft_rights')) ?></span></span>
            </div>
        </div>
    </footer>

    <!-- 1-Tap Sticky Mobile Bottom Icon Bar -->
    <nav class="bnav" id="mobileBottomNav" aria-label="Mobile Navigation">
        <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>" id="bnavHome">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10L12 3l9 7v10a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1z"/></svg>
            <span data-i18n="nav_home"><?= e(t('nav_home')) ?></span>
        </a>
        <a href="courses.php" class="<?= $active === 'courses' ? 'active' : '' ?>" id="bnavCourses">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            <span data-i18n="nav_courses"><?= e(t('nav_courses')) ?></span>
        </a>
        <a href="abacus.php" class="<?= $active === 'abacus' ? 'active' : '' ?>" id="bnavAbacus">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="9" y1="4" x2="9" y2="20"/><line x1="15" y1="4" x2="15" y2="20"/></svg>
            <span data-i18n="nav_abacus"><?= e(t('nav_abacus')) ?></span>
        </a>
        <a href="about.php" class="<?= $active === 'about' ? 'active' : '' ?>" id="bnavAbout">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6"/></svg>
            <span data-i18n="nav_about"><?= e(t('nav_about')) ?></span>
        </a>
        <a href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer" class="bnav-wa" id="bnavWhatsapp">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8z"/></svg>
            <span data-i18n="nav_wa"><?= e(t('nav_wa')) ?></span>
        </a>
    </nav>

    <script>window.FBEDU_I18N = <?= $dictJson ?>;</script>
    <script src="assets/js/app.js?v=4" defer></script>
</body>
</html>
