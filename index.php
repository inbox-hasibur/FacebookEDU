<?php
$activePage = 'home';
$pageTitle  = 'হাতের লেখা, ড্রয়িং, একাডেমিক ও অ্যাবাকাস একাডেমি';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';

$courses = db_courses();
$before  = trim((string) fbedu_config('before_photo_url', '')) ?: 'assets/images/handwriting-before.png';
$after   = trim((string) fbedu_config('after_photo_url', ''))  ?: 'assets/images/handwriting-after.png';
$wa      = wa_url();
?>

<section class="hero">
    <div class="wrap">
        <div class="hero-center">
            <h1>
                <span data-i18n="hero_t1"><?= e(t('hero_t1')) ?></span>
                <span class="tone-muted" data-i18n="hero_t2"><?= e(t('hero_t2')) ?></span>
            </h1>
            <p data-i18n="hero_sub"><?= e(t('hero_sub')) ?></p>

            <div class="actions center">
                <a href="courses.php" class="btn btn-dark" data-i18n="hero_b1"><?= e(t('hero_b1')) ?></a>
                <a href="#abacus-lab" class="btn btn-ghost" data-i18n="hero_b2"><?= e(t('hero_b2')) ?></a>
            </div>

            <div class="hero-stats">
                <div><strong data-i18n="st1_v"><?= e(t('st1_v')) ?></strong><span data-i18n="st1_l"><?= e(t('st1_l')) ?></span></div>
                <div><strong data-i18n="st2_v"><?= e(t('st2_v')) ?></strong><span data-i18n="st2_l"><?= e(t('st2_l')) ?></span></div>
                <div><strong data-i18n="st3_v"><?= e(t('st3_v')) ?></strong><span data-i18n="st3_l"><?= e(t('st3_l')) ?></span></div>
            </div>
        </div>

        <div class="compare-shell">
            <div class="ba-slider" id="handwritingCompare" style="--pos: 50%;">
                <div class="ba-layer">
                    <img src="<?= e($after) ?>" alt="Day 25 neat handwriting">
                    <span class="ba-tag right" data-i18n="ba_after"><?= e(t('ba_after')) ?></span>
                </div>
                <div class="ba-layer ba-before">
                    <img src="<?= e($before) ?>" alt="Day 1 messy handwriting">
                    <span class="ba-tag left" data-i18n="ba_before"><?= e(t('ba_before')) ?></span>
                </div>
                <div class="ba-line" aria-hidden="true">
                    <div class="ba-knob">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5"/></svg>
                    </div>
                </div>
                <input type="range" min="6" max="94" value="50" class="ba-range" id="baRangeInput" aria-label="Compare Day 1 and Day 25 handwriting">
            </div>
            <div class="ba-foot">
                <span data-i18n="ba_hint"><?= e(t('ba_hint')) ?></span>
                <span>Day 1 &harr; Day 25</span>
            </div>
        </div>
    </div>
</section>

<section class="sec sec-soft" id="programs">
    <div class="wrap">
        <div class="sec-head">
            <h2><span data-i18n="sec_courses_t1"><?= e(t('sec_courses_t1')) ?></span> <span class="tone-muted" data-i18n="sec_courses_t2"><?= e(t('sec_courses_t2')) ?></span></h2>
            <p data-i18n="sec_courses_p"><?= e(t('sec_courses_p')) ?></p>
        </div>

        <div class="grid-4">
            <?php foreach ($courses as $c): ?>
                <article class="card">
                    <div class="ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?= cat_icon($c['category']) ?></svg>
                    </div>
                    <span class="meta-tag"><?= e(field_loc($c, 'tag')) ?></span>
                    <h3><?= e(field_loc($c, 'title')) ?></h3>
                    <p><?= e(field_loc($c, 'summary')) ?></p>
                    <div class="card-foot">
                        <span><?= e(fmt_fee((int) $c['fee_bdt'], $c['billing_cycle'])) ?></span>
                        <a href="course.php?slug=<?= e($c['slug']) ?>"><span data-i18n="btn_details"><?= e(t('btn_details')) ?></span> &rarr;</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="sec" id="abacus-lab">
    <div class="wrap grid-2">
        <div>
            <h2><span data-i18n="ab_sec_t1"><?= e(t('ab_sec_t1')) ?></span> <span class="tone-muted" data-i18n="ab_sec_t2"><?= e(t('ab_sec_t2')) ?></span></h2>
            <p style="margin-top:0.75rem;" data-i18n="ab_sec_p"><?= e(t('ab_sec_p')) ?></p>

            <div class="chips" role="group" aria-label="Abacus challenges">
                <button type="button" class="chip" data-abacus-target="9">৯ (৪+৫)</button>
                <button type="button" class="chip" data-abacus-target="27">২৭ বানাও</button>
                <button type="button" class="chip" data-abacus-target="158">১৫৮ বানাও</button>
                <button type="button" class="chip" data-abacus-target="random">🎲 র‍্যান্ডম</button>
            </div>

            <div class="actions">
                <a href="abacus.php" class="btn btn-dark" data-i18n="ab_cta"><?= e(t('ab_cta')) ?></a>
            </div>
        </div>

        <?php require __DIR__ . '/includes/soroban.php'; ?>
    </div>
</section>

<section class="sec sec-soft">
    <div class="wrap">
        <div class="sec-head">
            <h2><span data-i18n="how_t1"><?= e(t('how_t1')) ?></span> <span class="tone-muted" data-i18n="how_t2"><?= e(t('how_t2')) ?></span></h2>
        </div>
        <div class="grid-3">
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="card">
                    <h3 data-i18n="h<?= $i ?>_t"><?= e(t("h{$i}_t")) ?></h3>
                    <p data-i18n="h<?= $i ?>_d"><?= e(t("h{$i}_d")) ?></p>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="sec">
    <div class="wrap">
        <div class="cta-box">
            <div>
                <h2 data-i18n="cta_t"><?= e(t('cta_t')) ?></h2>
                <p data-i18n="cta_p"><?= e(t('cta_p')) ?></p>
            </div>
            <div class="actions" style="margin-top:0;">
                <a href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8z"/></svg>
                    <span data-i18n="cta_wa"><?= e(t('cta_wa')) ?></span>
                </a>
                <a href="courses.php" class="btn btn-ghost" data-i18n="btn_all_courses"><?= e(t('btn_all_courses')) ?></a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
