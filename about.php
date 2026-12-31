<?php
$activePage   = 'about';
$pageTitle    = 'আমাদের পরিচিতি ও হাতের লেখা সুন্দর করার প্রশ্নোত্তর (FAQ)';
$pageDesc     = 'FacebookEDU অনলাইন একাডেমি সম্পর্কে জানুন — বাচ্চার হাতের লেখা সুন্দর করার উপায়, ক্লাস টাইম, Zoom রেকর্ডিং ও WhatsApp খাতা মূল্যায়ন পদ্ধতি।';
$pageKeywords = 'হাতের লেখা সুন্দর করার উপায়, বাচ্চার হাতের লেখা সুন্দর করার কৌশল, how to improve kids handwriting, online handwriting academy bangladesh';
require_once __DIR__ . '/includes/i18n.php';
$pageSchema   = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => t('f1_q'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => t('f1_a')],
        ],
        [
            '@type' => 'Question',
            'name' => t('f2_q'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => t('f2_a')],
        ],
        [
            '@type' => 'Question',
            'name' => t('f3_q'),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => t('f3_a')],
        ],
    ],
];
require __DIR__ . '/includes/header.php';

$photo = trim((string) fbedu_config('teacher_photo_url', '')) ?: 'assets/images/academy-educator.jpg';
?>

<section class="sec">
    <div class="wrap grid-2">
        <div>
            <span class="eyebrow-pill"><?= e(fbedu_lang() === 'bn' ? fbedu_config('teacher_name_bn') : fbedu_config('teacher_name_en')) ?></span>
            <h1><span data-i18n="about_t1"><?= e(t('about_t1')) ?></span> <span class="tone-muted" data-i18n="about_t2"><?= e(t('about_t2')) ?></span></h1>
            <p style="margin-top:0.85rem;" data-i18n="about_p"><?= e(t('about_p')) ?></p>

            <div class="about-points">
                <div>
                    <strong><?= fbedu_lang() === 'bn' ? 'প্রতিদিনের খাতা মূল্যায়ন' : 'Daily Khata Feedback' ?></strong>
                    <span><?= fbedu_lang() === 'bn' ? 'WhatsApp গ্রুপে প্রতি শিক্ষার্থীর লেখায় ব্যক্তিগত মন্তব্য।' : 'Personal teacher review on every child’s notebook.' ?></span>
                </div>
                <div>
                    <strong><?= fbedu_lang() === 'bn' ? 'লাইভ + সাজানো রেকর্ডিং' : 'Live + Recorded Modules' ?></strong>
                    <span><?= fbedu_lang() === 'bn' ? 'ক্লাস মিস হলেও মডিউল থেকে যেকোনো সময় রিভিশন।' : 'Structured replays saved inside the student portal.' ?></span>
                </div>
            </div>

            <div class="actions">
                <a href="courses.php" class="btn btn-dark" data-i18n="hero_b1"><?= e(t('hero_b1')) ?></a>
                <a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa" data-i18n="cta_wa"><?= e(t('cta_wa')) ?></a>
            </div>
        </div>
        <div class="about-photo-card">
            <img src="<?= e($photo) ?>" alt="Lead Educator online teaching studio">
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
