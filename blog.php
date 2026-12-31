<?php
require __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/i18n.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$type = $_GET['type'] ?? '';
if (!in_array($type, ['', 'article', 'video'], true)) $type = '';

$single = $slug !== '' ? db_post_by_slug($slug) : null;
$posts  = $single ? db_posts(null, 4) : db_posts($type ?: null, 30);

$activePage = 'blog';
if ($single) {
    $pageTitle     = field_loc($single, 'title');
    $pageDesc      = field_loc($single, 'excerpt');
    $pageCanonical = 'https://facebookedu.page.gd/blog.php?slug=' . rawurlencode($single['slug']);
    $pageOgType    = 'article';
    if (!empty($single['cover_image'])) {
        $pageOgImage = str_starts_with($single['cover_image'], 'http')
            ? $single['cover_image']
            : 'https://facebookedu.page.gd/' . ltrim($single['cover_image'], '/');
    }
    $pageSchema = [
        '@context' => 'https://schema.org',
        '@type' => $single['post_type'] === 'video' ? 'VideoObject' : 'Article',
        'headline' => $single['title_en'],
        'name' => $single['title_bn'],
        'description' => $single['excerpt_en'],
        'inLanguage' => ['bn', 'en'],
        'publisher' => ['@type' => 'EducationalOrganization', 'name' => 'FacebookEDU Online Academy'],
    ];
} else {
    $pageTitle    = 'ব্লগ ও ফ্রি ভিডিও ক্লাস — হাতের লেখা ও অ্যাবাকাস গাইড';
    $pageDesc     = 'হাতের লেখা সুন্দর করার টিপস, ফ্রি ভিডিও ডেমো ক্লাস, Kids Drawing ও Soroban Abacus শেখার কার্যকর গাইড পড়ুন এবং দেখুন।';
    $pageKeywords = 'হাতের লেখা সুন্দর করার টিপস, hater likha sundor blog, free handwriting video class, abacus tutorial bangla, kids learning blog bangladesh';
}
require __DIR__ . '/includes/header.php';
?>

<section class="sec">
    <div class="wrap">
        <?php if ($single):
            $embed = $single['post_type'] === 'video' ? youtube_embed_url($single['video_url']) : null;
        ?>
            <a href="blog.php" class="back-link">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                <span><?= fbedu_lang() === 'bn' ? 'সব ব্লগ ও ভিডিওতে ফিরুন' : 'Back to Blog & Videos' ?></span>
            </a>

            <article class="post-article">
                <div class="detail-badges">
                    <span class="pill-tag fee"><?= $single['post_type'] === 'video' ? (fbedu_lang() === 'bn' ? 'ভিডিও ক্লাস' : 'Video Post') : (fbedu_lang() === 'bn' ? 'ব্লগ গাইড' : 'Blog Article') ?></span>
                    <span class="pill-tag muted"><?= e(ucfirst($single['category'])) ?></span>
                </div>
                <h1 class="detail-title"><?= e(field_loc($single, 'title')) ?></h1>
                <p class="detail-desc"><?= e(field_loc($single, 'excerpt')) ?></p>

                <?php if ($embed): ?>
                    <div class="video-player-card" style="margin-top:1.5rem;">
                        <div class="video-aspect">
                            <iframe src="<?= e($embed) ?>" title="<?= e(field_loc($single, 'title')) ?>" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </div>
                    </div>
                <?php elseif (!empty($single['cover_image'])): ?>
                    <div class="detail-cover" style="margin-top:1.5rem;">
                        <img src="<?= e($single['cover_image']) ?>" alt="<?= e(field_loc($single, 'title')) ?>">
                    </div>
                <?php endif; ?>

                <div class="post-body-copy">
                    <?php foreach (preg_split("/\r?\n\r?\n/", trim(field_loc($single, 'body'))) as $para): ?>
                        <p><?= nl2br(e($para)) ?></p>
                    <?php endforeach; ?>
                </div>

                <div class="post-cta-strip">
                    <div>
                        <strong><?= fbedu_lang() === 'bn' ? 'লাইভ ব্যাচে যুক্ত হয়ে নিয়মিত শিখতে চান?' : 'Want guided live practice in small batches?' ?></strong>
                        <p><?= fbedu_lang() === 'bn' ? 'আমাদের কোর্স সিলেবাস দেখুন অথবা WhatsApp-এ সরাসরি কথা বলুন।' : 'Explore our structured courses or message us on WhatsApp.' ?></p>
                    </div>
                    <div class="actions" style="margin-top:0;">
                        <a href="courses.php" class="btn btn-brand btn-sm"><?= e(t('hero_b1')) ?></a>
                        <a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm"><?= e(t('cta_wa')) ?></a>
                    </div>
                </div>
            </article>
        <?php else: ?>
            <div class="sec-head">
                <span class="eyebrow-pill"><?= fbedu_lang() === 'bn' ? 'রিসোর্স ও ফ্রি গাইড' : 'Resources & Free Guides' ?></span>
                <h1><?= fbedu_lang() === 'bn' ? 'ব্লগ ও' : 'Blog &' ?> <span class="tone-muted"><?= fbedu_lang() === 'bn' ? 'ফ্রি ভিডিও পোস্ট' : 'Video Posts' ?></span></h1>
                <p><?= fbedu_lang() === 'bn' ? 'হাতের লেখা সুন্দর করার টিপস, অ্যাবাকাস কৌশল এবং অভিভাবকদের জন্য সাজানো ফ্রি ভিডিও ক্লাস।' : 'Practical handwriting guides, Abacus techniques, and free introductory video classes for parents and students.' ?></p>
            </div>

            <div class="lab-tabs">
                <a href="blog.php" class="lab-tab<?= $type === '' ? ' active' : '' ?>"><?= fbedu_lang() === 'bn' ? 'সব পোস্ট' : 'All Posts' ?></a>
                <a href="blog.php?type=article" class="lab-tab<?= $type === 'article' ? ' active' : '' ?>"><?= fbedu_lang() === 'bn' ? 'ব্লগ গাইড' : 'Blog Articles' ?></a>
                <a href="blog.php?type=video" class="lab-tab<?= $type === 'video' ? ' active' : '' ?>"><?= fbedu_lang() === 'bn' ? 'ভিডিও পোস্ট' : 'Video Posts' ?></a>
            </div>

            <?php if (empty($posts)): ?>
                <div class="notice"><?= fbedu_lang() === 'bn' ? 'এখনো কোনো পোস্ট প্রকাশিত হয়নি।' : 'No posts published yet.' ?></div>
            <?php else: ?>
                <div class="grid-3">
                    <?php foreach ($posts as $p): ?>
                        <a href="blog.php?slug=<?= e($p['slug']) ?>" class="card course-card">
                            <div class="course-thumb">
                                <img src="<?= e($p['cover_image'] ?: course_image($p['category'])) ?>" alt="<?= e(field_loc($p, 'title')) ?>" loading="lazy">
                                <span class="thumb-pill"><?= $p['post_type'] === 'video' ? '▶ Video' : 'Article' ?></span>
                            </div>
                            <div class="course-body">
                                <span class="meta-tag"><?= e(ucfirst($p['category'])) ?></span>
                                <h3><?= e(field_loc($p, 'title')) ?></h3>
                                <p><?= e(field_loc($p, 'excerpt')) ?></p>
                                <div class="card-foot">
                                    <span style="color:var(--muted);font-weight:600;font-size:0.78rem;"><?= $p['post_type'] === 'video' ? (fbedu_lang() === 'bn' ? 'ভিডিও দেখুন' : 'Watch Video') : (fbedu_lang() === 'bn' ? 'বিস্তারিত পড়ুন' : 'Read Guide') ?></span>
                                    <span class="card-cta"><?= $p['post_type'] === 'video' ? '▶ Play' : (fbedu_lang() === 'bn' ? 'পড়ুন' : 'Read') ?></span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
