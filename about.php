<?php
$activePage = 'about';
$pageTitle  = 'পরিচিতি';
require __DIR__ . '/includes/header.php';

$photo = trim((string) fbedu_config('teacher_photo_url', '')) ?: 'assets/images/teacher-desk.svg';
?>

<section class="sec">
    <div class="wrap grid-2">
        <div>
            <h1><span data-i18n="about_t1"><?= e(t('about_t1')) ?></span> <span class="tone-muted" data-i18n="about_t2"><?= e(t('about_t2')) ?></span></h1>
            <p style="margin-top:0.85rem;" data-i18n="about_p"><?= e(t('about_p')) ?></p>
            <div class="actions">
                <a href="courses.php" class="btn btn-dark" data-i18n="hero_b1"><?= e(t('hero_b1')) ?></a>
                <a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa" data-i18n="cta_wa"><?= e(t('cta_wa')) ?></a>
            </div>
        </div>
        <div class="card" style="padding:0.75rem;">
            <img src="<?= e($photo) ?>" alt="Teaching studio" style="border-radius:10px;width:100%;">
        </div>
    </div>
</section>

<section class="sec sec-soft">
    <div class="wrap">
        <div class="sec-head">
            <h2 data-i18n="faq_t"><?= e(t('faq_t')) ?></h2>
        </div>
        <div class="faq-list">
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="faq-item">
                    <button type="button" class="faq-btn" aria-expanded="<?= $i === 1 ? 'true' : 'false' ?>" aria-controls="faq<?= $i ?>" id="faqBtn<?= $i ?>">
                        <span data-i18n="f<?= $i ?>_q"><?= e(t("f{$i}_q")) ?></span>
                        <span>+</span>
                    </button>
                    <div class="faq-body" id="faq<?= $i ?>" <?= $i === 1 ? '' : 'hidden' ?> data-i18n="f<?= $i ?>_a"><?= e(t("f{$i}_a")) ?></div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
