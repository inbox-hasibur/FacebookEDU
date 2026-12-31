<?php
$activePage   = 'home';
$pageTitle    = 'হাতের লেখা সুন্দর করার কোর্স, ড্রয়িং ও 3D অ্যাবাকাস একাডেমি';
$pageDesc     = 'বাংলা, English ও আরবি হাতের লেখা সুন্দর করার ২৫ দিনের অনলাইন কোর্স (hater likha sundor practice), Kids Drawing, Class 3–8 English-Math এবং ফ্রি 3D Soroban ও Hand-Abacus ল্যাব।';
$pageKeywords = 'হাতের লেখা সুন্দর করার কোর্স, হাতের লেখা সুন্দর করার উপায়, হাতের লেখা প্র্যাকটিস, hater likha sundor practice, improve handwriting online bangladesh, bangla english arabic handwriting course, kids drawing course, soroban abacus online bangladesh';
$pageSchema   = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'EducationalOrganization',
            'name' => 'FacebookEDU Online Academy',
            'url' => 'https://facebookedu.page.gd/',
            'logo' => 'https://facebookedu.page.gd/assets/images/logo.png',
            'description' => $pageDesc,
            'areaServed' => 'BD',
            'availableLanguage' => ['bn', 'en'],
        ],
        [
            '@type' => 'WebSite',
            'name' => 'FacebookEDU',
            'url' => 'https://facebookedu.page.gd/',
            'inLanguage' => ['bn', 'en'],
        ],
    ],
];
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';

$courses = db_courses();
$latestPosts = db_posts(null, 3);
$before  = trim((string) fbedu_config('before_photo_url', '')) ?: 'assets/images/handwriting-before.png';
$after   = trim((string) fbedu_config('after_photo_url', ''))  ?: 'assets/images/handwriting-after.png';
$wa      = wa_url();
?>

<section class="hero">
    <div class="wrap">
        <div class="hero-center">
            <span class="hero-badge"><?= fbedu_lang() === 'bn' ? 'লাইভ অনলাইন একাডেমি · Class 1–8' : 'Live Online Academy · Class 1–8' ?></span>
            <h1>
                <span data-i18n="hero_t1"><?= e(t('hero_t1')) ?></span>
                <span class="tone-muted" data-i18n="hero_t2"><?= e(t('hero_t2')) ?></span>
            </h1>
            <p data-i18n="hero_sub"><?= e(t('hero_sub')) ?></p>

            <div class="actions center">
                <a href="courses.php" class="btn btn-brand" data-i18n="hero_b1"><?= e(t('hero_b1')) ?></a>
                <a href="#practice-pad" class="btn btn-dark"><?= fbedu_lang() === 'bn' ? 'খাতা প্র্যাকটিস' : 'Practice Pad' ?></a>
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
                <a href="course.php?slug=<?= e($c['slug']) ?>" class="card course-card">
                    <div class="course-thumb">
                        <img src="<?= e(course_image($c['category'])) ?>" alt="<?= e(field_loc($c, 'title')) ?>" loading="lazy">
                        <span class="thumb-pill"><?= e(field_loc($c, 'duration')) ?></span>
                    </div>
                    <div class="course-body">
                        <span class="meta-tag"><?= e(field_loc($c, 'tag')) ?></span>
                        <h3><?= e(field_loc($c, 'title')) ?></h3>
                        <p><?= e(field_loc($c, 'summary')) ?></p>
                        <div class="card-foot">
                            <span class="fee-val"><?= e(fmt_fee((int) $c['fee_bdt'], $c['billing_cycle'])) ?></span>
                            <span class="card-cta" data-i18n="btn_details"><?= e(t('btn_details')) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="sec" id="abacus-lab">
    <div class="wrap grid-2">
        <div>
            <span class="eyebrow-pill"><?= fbedu_lang() === 'bn' ? 'অ্যানিমেটেড স্টেপ-বাই-স্টেপ ডেমো' : 'Animated Step-by-Step Demos' ?></span>
            <h2><span data-i18n="ab_sec_t1"><?= e(t('ab_sec_t1')) ?></span> <span class="tone-muted" data-i18n="ab_sec_t2"><?= e(t('ab_sec_t2')) ?></span></h2>
            <p style="margin-top:0.75rem;" data-i18n="ab_sec_p"><?= e(t('ab_sec_p')) ?></p>

            <div class="demo-panel-label"><?= fbedu_lang() === 'bn' ? 'প্লে করে শিখুন কীভাবে সংখ্যা বানাতে হয়:' : 'Play an animated guide:' ?></div>
            <div class="chips" role="group" aria-label="Animated Soroban demos">
                <button type="button" class="chip chip-play" data-soro-demo="add45">▶ ৯ (৪ + ৫)</button>
                <button type="button" class="chip chip-play" data-soro-demo="make27">▶ ২৭ বানাও</button>
                <button type="button" class="chip chip-play" data-soro-demo="make158">▶ ১৫৮ বানাও</button>
                <button type="button" class="chip chip-play" data-soro-demo="add2455">▶ ২৪ + ৫৫ = ৭৯</button>
                <button type="button" class="chip" data-abacus-target="random">🎲 নিজে চেষ্টা</button>
            </div>

            <div class="actions">
                <a href="abacus.php" class="btn btn-dark" data-i18n="ab_cta"><?= e(t('ab_cta')) ?></a>
            </div>
        </div>

        <?php require __DIR__ . '/includes/soroban.php'; ?>
    </div>
</section>

<!-- Gamified Interactive Online Ruled Khata Handwriting Practice Pad -->
<section class="sec sec-soft" id="practice-pad">
    <div class="wrap">
        <div class="lab-header-row" style="margin-bottom:1.5rem;">
            <div class="sec-head" style="margin-bottom:0;">
                <span class="eyebrow-pill"><?= fbedu_lang() === 'bn' ? 'ফ্রি স্মার্ট প্র্যাকটিস খাতা' : 'Free Smart Practice Notebook' ?></span>
                <h2><?= fbedu_lang() === 'bn' ? 'হাতের লেখা সুন্দর করার' : 'Smart Handwriting' ?> <span class="tone-muted"><?= fbedu_lang() === 'bn' ? 'লাইভ প্র্যাকটিস প্যাড' : 'Practice Pad' ?></span></h2>
                <p><?= fbedu_lang() === 'bn' ? 'বাংলা, English, আরবি বা গণিত বেছে নিন — সঠিকভাবে ট্রেস করলেই লেখা সবুজ হয়ে পয়েন্ট যোগ হবে, পাশে সেভ হবে এবং পরের বর্ণ চলে আসবে!' : 'Choose Bangla, English, Arabic, or Math — trace accurately to turn green, earn points, save to the side shelf, and unlock the next letter!' ?></p>
            </div>
            <div class="khata-scoreboard">
                <div class="k-stat"><span>⭐ <?= fbedu_lang() === 'bn' ? 'পয়েন্ট' : 'Points' ?></span><strong id="khataPoints">০</strong></div>
                <div class="k-stat"><span>✓ <?= fbedu_lang() === 'bn' ? 'সম্পন্ন' : 'Done' ?></span><strong id="khataDoneCount">০</strong></div>
                <div class="k-stat"><span>🔥 <?= fbedu_lang() === 'bn' ? 'স্ট্রিক' : 'Streak' ?></span><strong id="khataStreak">০</strong></div>
            </div>
        </div>

        <div class="khata-pad-card" id="khataPadCard">
            <!-- Organized Top Filter Bar (Language Dropdown + Progressive Level Dropdown) -->
            <div class="khata-toolbar">
                <div class="khata-selects">
                    <label class="khata-select-grp">
                        <span><?= fbedu_lang() === 'bn' ? 'বিষয়' : 'Subject' ?></span>
                        <select id="khataCatSelect" class="select-sm" aria-label="Practice language">
                            <option value="mix" selected><?= fbedu_lang() === 'bn' ? 'সব (Mix)' : 'All (Mix)' ?></option>
                            <option value="bn"><?= fbedu_lang() === 'bn' ? 'বাংলা (Bangla)' : 'Bangla' ?></option>
                            <option value="en">English</option>
                            <option value="ar"><?= fbedu_lang() === 'bn' ? 'আরবি (Arabic)' : 'Arabic' ?></option>
                            <option value="math"><?= fbedu_lang() === 'bn' ? 'সংখ্যা (Math)' : 'Numbers (Math)' ?></option>
                            <option value="free"><?= fbedu_lang() === 'bn' ? 'ফাঁকা খাতা (Free)' : 'Free Notebook' ?></option>
                        </select>
                    </label>

                    <label class="khata-select-grp" id="khataLevelWrap">
                        <span><?= fbedu_lang() === 'bn' ? 'লেভেল' : 'Level' ?></span>
                        <select id="khataLevelSelect" class="select-sm" aria-label="Practice difficulty level">
                            <option value="1" selected><?= fbedu_lang() === 'bn' ? 'Level 1 · একক বর্ণ' : 'Level 1 · 1 Letter' ?></option>
                            <option value="2"><?= fbedu_lang() === 'bn' ? 'Level 2 · ২ অক্ষর' : 'Level 2 · 2 Letters' ?></option>
                            <option value="3"><?= fbedu_lang() === 'bn' ? 'Level 3 · ছোট শব্দ' : 'Level 3 · Words' ?></option>
                            <option value="4"><?= fbedu_lang() === 'bn' ? 'Level 4 · ছোট বাক্য' : 'Level 4 · Sentences' ?></option>
                        </select>
                    </label>
                </div>

                <div class="khata-actions">
                    <button type="button" class="btn btn-ghost btn-sm" id="khataNextBtn"><?= fbedu_lang() === 'bn' ? 'পরেরটি' : 'Next' ?></button>
                    <button type="button" class="btn btn-dark btn-sm" id="khataSaveBtn"><?= fbedu_lang() === 'bn' ? 'PNG সেভ' : 'Save PNG' ?></button>
                </div>
            </div>

            <!-- Scrollable Horizontal Level + Letter Queue Bar with < > Controls -->
            <div class="khata-queue-shell" id="khataQueueWrap">
                <span class="khata-lvl-pill" id="khataLvlBadge">LVL 1</span>
                <button type="button" class="kq-nav-btn" id="khataScrollLeft" aria-label="Scroll left">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
                <div class="khata-queue" id="khataQueueBar" aria-label="Practice letter sequence"></div>
                <button type="button" class="kq-nav-btn" id="khataScrollRight" aria-label="Scroll right">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            </div>

            <!-- Main Workspace: Canvas + Bottom Pen/Eraser Dock + Completed Side Shelf -->
            <div class="khata-workspace">
                <div>
                    <div class="khata-match-row" id="khataMatchRow">
                        <span id="khataMatchStatus"><?= fbedu_lang() === 'bn' ? 'ধূসর বর্ণের ওপর সুন্দর করে ট্রেস করুন' : 'Trace neatly over the guide' ?></span>
                        <div class="khata-match-track"><div class="khata-match-fill" id="khataMatchFill"></div></div>
                    </div>
                    <div class="khata-canvas-wrap" id="khataCanvasWrap">
                        <canvas id="khataCanvas" class="khata-canvas" aria-label="Handwriting practice canvas"></canvas>
                        <div class="khata-toast" id="khataToast" hidden>✓ চমৎকার! +15 পয়েন্ট</div>
                    </div>

                    <!-- Clean Bottom Drawing Dock: Pen, Eraser, Radius Slider, Undo, Clear -->
                    <div class="khata-bottom-dock">
                        <div class="dock-tools">
                            <button type="button" class="dock-btn active" id="khataToolPen" title="Pen Tool" aria-pressed="true">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/></svg>
                                <span><?= fbedu_lang() === 'bn' ? 'কলম' : 'Pen' ?></span>
                            </button>
                            <button type="button" class="dock-btn" id="khataToolEraser" title="Eraser Tool" aria-pressed="false">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 20H7L3 16a2 2 0 0 1 0-2.83l9.9-9.9a2 2 0 0 1 2.83 0l5.44 5.44a2 2 0 0 1 0 2.83L13 20"/><path d="M6.5 13.5l5 5"/></svg>
                                <span><?= fbedu_lang() === 'bn' ? 'ইরেজার' : 'Eraser' ?></span>
                            </button>

                            <label class="dock-radius" title="Pen / Eraser Radius">
                                <span class="radius-preview-wrap"><i id="khataRadiusDot"></i></span>
                                <input type="range" id="khataRadiusSlider" min="3" max="20" value="8" aria-label="Stroke radius">
                                <small id="khataRadiusVal">8px</small>
                            </label>
                        </div>

                        <div class="dock-actions">
                            <button type="button" class="btn btn-ghost btn-xs" id="khataUndoBtn">Undo</button>
                            <button type="button" class="btn btn-ghost btn-xs" id="khataClearBtn"><?= fbedu_lang() === 'bn' ? 'মুছুন' : 'Clear' ?></button>
                        </div>
                    </div>
                </div>

                <aside class="khata-shelf" aria-label="Completed letters">
                    <div class="khata-shelf-head">
                        <strong><?= fbedu_lang() === 'bn' ? 'সম্পন্ন লেখা' : 'Completed' ?></strong>
                        <span id="khataShelfSub"><?= fbedu_lang() === 'bn' ? 'সবুজ হলে এখানে জমবে' : 'Saved here in green' ?></span>
                    </div>
                    <div class="khata-shelf-list" id="khataCompletedList">
                        <div class="khata-shelf-empty" id="khataShelfEmpty"><?= fbedu_lang() === 'bn' ? 'বর্ণের ওপর ট্রেস শুরু করুন — মিললেই সবুজ হয়ে এখানে চলে আসবে!' : 'Trace the guide — once matched, it turns green and lands here!' ?></div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2><span data-i18n="gal_t1"><?= e(t('gal_t1')) ?></span> <span class="tone-muted" data-i18n="gal_t2"><?= e(t('gal_t2')) ?></span></h2>
            <p data-i18n="gal_p"><?= e(t('gal_p')) ?></p>
        </div>

        <div class="showcase-grid">
            <div class="showcase-main">
                <img src="assets/images/academy-educator.jpg" alt="Live online class mentoring" loading="lazy">
                <div class="showcase-cap">
                    <strong><?= fbedu_lang() === 'bn' ? 'প্রতিটি ক্লাসে সরাসরি গাইডলাইন' : 'Personal live guidance in every session' ?></strong>
                    <span><?= fbedu_lang() === 'bn' ? 'Zoom লাইভ ক্লাস + প্রতিদিনের খাতা মূল্যায়ন' : 'Live Zoom classes + daily notebook review' ?></span>
                </div>
            </div>
            <div class="showcase-side">
                <div class="showcase-tile">
                    <img src="assets/images/course-academic.jpg" alt="Students learning together" loading="lazy">
                    <span><?= fbedu_lang() === 'bn' ? 'ছোট যত্নশীল ব্যাচ (১২–১৫ জন)' : 'Small focused batches (12–15 kids)' ?></span>
                </div>
                <div class="showcase-tile">
                    <img src="assets/images/course-abacus.jpg" alt="Kid practicing Soroban abacus" loading="lazy">
                    <span><?= fbedu_lang() === 'bn' ? 'খেলার ছলে দ্রুত মানসিক গণনা' : 'Joyful speed mental math practice' ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2><span data-i18n="how_t1"><?= e(t('how_t1')) ?></span> <span class="tone-muted" data-i18n="how_t2"><?= e(t('how_t2')) ?></span></h2>
        </div>
        <div class="grid-3">
            <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="card step-card">
                    <span class="step-num">0<?= $i ?></span>
                    <h3 data-i18n="h<?= $i ?>_t"><?= e(t("h{$i}_t")) ?></h3>
                    <p data-i18n="h<?= $i ?>_d"><?= e(t("h{$i}_d")) ?></p>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section class="sec sec-soft">
    <div class="wrap">
        <div class="lab-header-row" style="margin-bottom:1.75rem;">
            <div class="sec-head" style="margin-bottom:0;">
                <h2><?= fbedu_lang() === 'bn' ? 'সর্বশেষ ব্লগ ও' : 'Latest Blog &' ?> <span class="tone-muted"><?= fbedu_lang() === 'bn' ? 'ফ্রি ভিডিও' : 'Free Videos' ?></span></h2>
                <p><?= fbedu_lang() === 'bn' ? 'হাতের লেখা সুন্দর করার টিপস ও ফ্রি ডেমো ক্লাস দেখুন।' : 'Handwriting guides and free introductory video lessons.' ?></p>
            </div>
            <a href="blog.php" class="btn btn-ghost btn-sm"><?= fbedu_lang() === 'bn' ? 'সব ব্লগ ও ভিডিও' : 'All Blog & Videos' ?></a>
        </div>
        <div class="grid-3">
            <?php foreach ($latestPosts as $p): ?>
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
                            <span style="color:var(--muted);font-weight:600;font-size:0.78rem;"><?= $p['post_type'] === 'video' ? (fbedu_lang() === 'bn' ? 'ফ্রি ভিডিও' : 'Free Video') : (fbedu_lang() === 'bn' ? 'আর্টিকেল' : 'Guide') ?></span>
                            <span class="card-cta"><?= $p['post_type'] === 'video' ? '▶ Play' : (fbedu_lang() === 'bn' ? 'পড়ুন' : 'Read') ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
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
