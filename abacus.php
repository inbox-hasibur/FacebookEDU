<?php
$activePage = 'abacus';
$pageTitle  = 'Abacus Lab';
require __DIR__ . '/includes/header.php';
?>

<section class="sec">
    <div class="wrap grid-2">
        <div>
            <h1><span data-i18n="ab_sec_t1"><?= e(t('ab_sec_t1')) ?></span> <span class="tone-muted" data-i18n="ab_sec_t2"><?= e(t('ab_sec_t2')) ?></span></h1>
            <p style="margin-top:0.85rem;" data-i18n="ab_sec_p"><?= e(t('ab_sec_p')) ?></p>

            <div class="chips" role="group" aria-label="Abacus challenges">
                <button type="button" class="chip" data-abacus-target="9">৯ (৪+৫)</button>
                <button type="button" class="chip" data-abacus-target="38">৩৮ বানাও</button>
                <button type="button" class="chip" data-abacus-target="275">২৭৫ বানাও</button>
                <button type="button" class="chip" data-abacus-target="random">🎲 র‍্যান্ডম</button>
            </div>

            <div class="notice">
                <strong>Sprint 3-এ আসছে:</strong> ০–৯৯ অ্যানিমেটেড <strong>Hand Abacus (আঙুলে গণনা)</strong> ভিজ্যুয়ালাইজার ও YouTube ভিডিও লেসন।
            </div>
        </div>

        <?php require __DIR__ . '/includes/soroban.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
