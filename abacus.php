<?php
$activePage = 'abacus';
$pageTitle  = '3D Soroban & Hand-Abacus Online Lab — বাংলা ও English প্র্যাকটিস';
$pageDesc   = 'ফ্রি ইন্টারেক্টিভ 3D Three.js Soroban অ্যাবাকাস ও ০–৯৯ Hand Abacus (আঙুলে গণনা) প্র্যাকটিস ল্যাব, অ্যানিমেটেড ডেমো ও বাচ্চাদের কুইজ।';
$pageKeywords = 'abacus online practice bangladesh, 3d soroban abacus, hand abacus finger math, অ্যাবাকাস শেখার উপায়, বাচ্চাদের গণিত প্র্যাকটিস, mental math kids bangladesh';
$enableSoroban3d = true;
$pageSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'FacebookEDU 3D Soroban & Hand-Abacus Lab',
    'applicationCategory' => 'EducationalApplication',
    'operatingSystem' => 'All',
    'inLanguage' => ['bn', 'en'],
    'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'BDT'],
    'description' => $pageDesc,
];
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';

$initLang = fbedu_lang();
$abCourse = db_course_by_slug('abacus-hand-math');
$abModules = $abCourse ? db_course_modules((int) $abCourse['id']) : [];
$videoLessons = [];
foreach ($abModules as $m) {
    foreach ($m['lessons'] as $l) {
        if (!empty($l['video_url'])) {
            $l['embed'] = youtube_embed_url($l['video_url']);
            $l['mod_title'] = field_loc($m, 'title');
            if ($l['embed']) $videoLessons[] = $l;
        }
    }
}
?>

<section class="sec">
    <div class="wrap">
        <div class="lab-header-row">
            <div class="sec-head" style="margin-bottom:0;">
                <span class="eyebrow-pill"><?= $initLang === 'bn' ? 'ইন্টারঅ্যাক্টিভ লার্নিং ল্যাব' : 'Interactive Learning Lab' ?></span>
                <h1><span data-i18n="ab_sec_t1"><?= e(t('ab_sec_t1')) ?></span> <span class="tone-muted">Soroban &amp; Hand-Abacus</span></h1>
                <p><?= $initLang === 'bn' ? 'মেশিন অ্যাবাকাস (Soroban) এবং হাতের আঙুলের হিসাব (Hand Abacus) দুটোই একসাথে প্র্যাকটিস করুন — বাংলা ও English ভয়েসসহ।' : 'Practice both the Soroban bead abacus and 0–99 Hand Abacus together with step-by-step animated guides in Bangla or English.' ?></p>
            </div>

            <div class="lab-lang-card">
                <span class="lab-lang-lbl"><?= $initLang === 'bn' ? 'অ্যাবাকাস ভাষা ও ভয়েস:' : 'Abacus Voice & Digits:' ?></span>
                <div class="ab-lang-pill light" role="group" aria-label="Abacus Lab Language">
                    <button type="button" class="ab-lang-opt<?= $initLang === 'bn' ? ' active' : '' ?>" data-ab-lang="bn">বাংলা</button>
                    <button type="button" class="ab-lang-opt<?= $initLang === 'en' ? ' active' : '' ?>" data-ab-lang="en">EN</button>
                </div>
            </div>
        </div>

        <!-- Clean 4-Mode View Switcher (Default: BOTH Soroban + Hand visible!) -->
        <div class="lab-tabs" role="tablist" aria-label="Abacus Lab modes">
            <button type="button" class="lab-tab active" role="tab" aria-selected="true" data-lab-view="both" id="tabBoth">একসাথে (Soroban + Hand)</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-lab-view="soroban" id="tabSoroban">Soroban ও কুইজ</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-lab-view="hand" id="tabHand">Hand Abacus (০–৯৯)</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-lab-view="video" id="tabVideo">ভিডিও লেসন</button>
        </div>

        <!-- ==================== SECTION 1: ROUNDED SOROBAN + ANIMATED DEMOS + QUIZ ==================== -->
        <div class="lab-section" id="sectionSoroban" data-lab-section="soroban">
            <div class="grid-2">
                <div>
                    <h2>Soroban <span class="tone-muted" data-ab-bn="বিডস অ্যাবাকাস ও কুইজ" data-ab-en="Bead Abacus &amp; Quiz"><?= $initLang === 'bn' ? 'বিডস অ্যাবাকাস ও কুইজ' : 'Bead Abacus & Quiz' ?></span></h2>
                    <p style="margin-top:0.55rem;" data-ab-bn="ডেমো প্লে করে ধাপে ধাপে বিডস সরানো শিখুন অথবা কুইজ মোডে নিজে মিলিয়ে স্কোর বাড়ান।" data-ab-en="Play any animated demo to watch beads move step-by-step, or challenge yourself in Quiz Mode."><?= $initLang === 'bn' ? 'ডেমো প্লে করে ধাপে ধাপে বিডস সরানো শিখুন অথবা কুইজ মোডে নিজে মিলিয়ে স্কোর বাড়ান।' : 'Play any animated demo to watch beads move step-by-step, or challenge yourself in Quiz Mode.' ?></p>

                    <div class="demo-panel-label" data-ab-bn="অ্যানিমেটেড ডেমো (ক্লিক করে দেখুন):" data-ab-en="Animated Step-by-Step Demos:"><?= $initLang === 'bn' ? 'অ্যানিমেটেড ডেমো (ক্লিক করে দেখুন):' : 'Animated Step-by-Step Demos:' ?></div>
                    <div class="chips" style="margin-top:0.45rem;">
                        <button type="button" class="chip chip-play" data-soro-demo="add45" data-ab-bn="▶ ৯ (৪ + ৫)" data-ab-en="▶ 9 (4 + 5)"><?= $initLang === 'bn' ? '▶ ৯ (৪ + ৫)' : '▶ 9 (4 + 5)' ?></button>
                        <button type="button" class="chip chip-play" data-soro-demo="make27" data-ab-bn="▶ ২৭ বানাও" data-ab-en="▶ Make 27"><?= $initLang === 'bn' ? '▶ ২৭ বানাও' : '▶ Make 27' ?></button>
                        <button type="button" class="chip chip-play" data-soro-demo="make158" data-ab-bn="▶ ১৫৮ বানাও" data-ab-en="▶ Make 158"><?= $initLang === 'bn' ? '▶ ১৫৮ বানাও' : '▶ Make 158' ?></button>
                        <button type="button" class="chip chip-play" data-soro-demo="add2455" data-ab-bn="▶ ২৪ + ৫৫ = ৭৯" data-ab-en="▶ 24 + 55 = 79"><?= $initLang === 'bn' ? '▶ ২৪ + ৫৫ = ৭৯' : '▶ 24 + 55 = 79' ?></button>
                    </div>

                    <div class="quiz-box" id="sorobanQuizBox">
                        <div class="quiz-stats">
                            <span>🔥 <span data-ab-bn="স্ট্রিক:" data-ab-en="Streak:"><?= $initLang === 'bn' ? 'স্ট্রিক:' : 'Streak:' ?></span> <strong id="quizStreak"><?= $initLang === 'bn' ? '০' : '0' ?></strong></span>
                            <span>⭐ <span data-ab-bn="স্কোর:" data-ab-en="Score:"><?= $initLang === 'bn' ? 'স্কোর:' : 'Score:' ?></span> <strong id="quizScore"><?= $initLang === 'bn' ? '০' : '0' ?></strong></span>
                        </div>
                        <div class="quiz-prompt" id="quizPrompt" data-ab-bn="লেভেল বেছে নিয়ে কুইজ শুরু করুন" data-ab-en="Pick a level to start the quiz"><?= $initLang === 'bn' ? 'লেভেল বেছে নিয়ে কুইজ শুরু করুন' : 'Pick a level to start the quiz' ?></div>
                        <div class="chips" style="margin-top:0.75rem;">
                            <button type="button" class="chip" data-quiz-level="easy" id="quizEasyBtn" data-ab-bn="সহজ (১–৯)" data-ab-en="Easy (1–9)"><?= $initLang === 'bn' ? 'সহজ (১–৯)' : 'Easy (1–9)' ?></button>
                            <button type="button" class="chip" data-quiz-level="medium" id="quizMedBtn" data-ab-bn="মাঝারি (১০–৯৯)" data-ab-en="Medium (10–99)"><?= $initLang === 'bn' ? 'মাঝারি (১০–৯৯)' : 'Medium (10–99)' ?></button>
                            <button type="button" class="chip" data-quiz-level="pro" id="quizProBtn" data-ab-bn="প্রো (১০০–৯৯৯)" data-ab-en="Pro (100–999)"><?= $initLang === 'bn' ? 'প্রো (১০০–৯৯৯)' : 'Pro (100–999)' ?></button>
                        </div>
                    </div>
                </div>

                <?php require __DIR__ . '/includes/soroban.php'; ?>
            </div>
        </div>

        <!-- ==================== SECTION 2: IMPROVED ANIMATED 0-99 HAND ABACUS ==================== -->
        <div class="lab-section" id="sectionHand" data-lab-section="hand">
            <div class="grid-2">
                <div>
                    <h2><span data-ab-bn="হাতে আঙুলে গণনা" data-ab-en="Hand Abacus"><?= $initLang === 'bn' ? 'হাতে আঙুলে গণনা' : 'Hand Abacus' ?></span> <span class="tone-muted" data-ab-bn="(০ থেকে ৯৯)" data-ab-en="(0 to 99)"><?= $initLang === 'bn' ? '(০ থেকে ৯৯)' : '(0 to 99)' ?></span></h2>
                    <p style="margin-top:0.55rem;" data-ab-bn="ডান হাতে ১–৯ (বুড়ো আঙুল = ৫, বাকি ৪টি = ১ করে) এবং বাম হাতে ১০–৯০ (বুড়ো আঙুল = ৫০, বাকি ৪টি = ১০ করে)। যেকোনো আঙুলে ট্যাপ করুন বা ডেমো প্লে করুন।" data-ab-en="Right hand shows 1–9 (Thumb = 5, fingers = 1 each) and Left hand shows 10–90 (Thumb = 50, fingers = 10 each). Tap any finger or play an animated guide."><?= $initLang === 'bn' ? 'ডান হাতে ১–৯ (বুড়ো আঙুল = ৫, বাকি ৪টি = ১ করে) এবং বাম হাতে ১০–৯০ (বুড়ো আঙুল = ৫০, বাকি ৪টি = ১০ করে)। যেকোনো আঙুলে ট্যাপ করুন বা ডেমো প্লে করুন।' : 'Right hand shows 1–9 (Thumb = 5, fingers = 1 each) and Left hand shows 10–90 (Thumb = 50, fingers = 10 each). Tap any finger or play an animated guide.' ?></p>

                    <div class="hand-ctrl-box">
                        <div class="hand-ctrl-row">
                            <button type="button" class="btn btn-ghost btn-sm" id="handMinusBtn">− 1</button>
                            <input type="range" min="0" max="99" value="27" id="handNumberSlider" class="hand-slider" aria-label="Select number 0 to 99">
                            <button type="button" class="btn btn-ghost btn-sm" id="handPlusBtn">+ 1</button>
                        </div>

                        <label class="sync-toggle">
                            <input type="checkbox" id="abacusSyncCheck" checked>
                            <span data-ab-bn="Soroban বিডসের সাথে একসাথে Sync রাখুন (০–৯৯)" data-ab-en="Live-sync with Soroban beads (0–99)"><?= $initLang === 'bn' ? 'Soroban বিডসের সাথে একসাথে Sync রাখুন (০–৯৯)' : 'Live-sync with Soroban beads (0–99)' ?></span>
                        </label>

                        <div class="chips" style="margin-top:0.75rem;">
                            <button type="button" class="chip chip-play" data-hand-demo="count9" data-ab-bn="▶ ১–৯ গণনা" data-ab-en="▶ Count 1–9"><?= $initLang === 'bn' ? '▶ ১–৯ গণনা' : '▶ Count 1–9' ?></button>
                            <button type="button" class="chip chip-play" data-hand-demo="add45" data-ab-bn="▶ ৪ + ৫ = ৯" data-ab-en="▶ 4 + 5 = 9"><?= $initLang === 'bn' ? '▶ ৪ + ৫ = ৯' : '▶ 4 + 5 = 9' ?></button>
                            <button type="button" class="chip chip-play" data-hand-demo="add2314" data-ab-bn="▶ ২৩ + ১৪ = ৩৭" data-ab-en="▶ 23 + 14 = 37"><?= $initLang === 'bn' ? '▶ ২৩ + ১৪ = ৩৭' : '▶ 23 + 14 = 37' ?></button>
                            <button type="button" class="chip chip-play" data-hand-demo="add4532" data-ab-bn="▶ ৪৫ + ৩২ = ৭৭" data-ab-en="▶ 45 + 32 = 77"><?= $initLang === 'bn' ? '▶ ৪৫ + ৩২ = ৭৭' : '▶ 45 + 32 = 77' ?></button>
                            <button type="button" class="chip" data-hand-val="0" data-ab-bn="↺ ০ রিসেট" data-ab-en="↺ Reset 0"><?= $initLang === 'bn' ? '↺ ০ রিসেট' : '↺ Reset 0' ?></button>
                        </div>
                    </div>

                    <div class="actions">
                        <a href="course.php?slug=abacus-hand-math" class="btn btn-dark" data-ab-bn="Abacus কোর্সে ভর্তি হোন" data-ab-en="Enroll in Abacus Course"><?= $initLang === 'bn' ? 'Abacus কোর্সে ভর্তি হোন' : 'Enroll in Abacus Course' ?></a>
                    </div>
                </div>

                <!-- Redesigned Interactive Two-Hand SVG Stage -->
                <div class="hand-stage" id="handAbacusStage">
                    <div class="hand-top-bar">
                        <div class="hand-top-nums">
                            <span class="hand-big-num" id="handTotalDisplay"><?= $initLang === 'bn' ? '২৭' : '27' ?></span>
                            <span class="hand-formula" id="handFormulaDisplay"><?= $initLang === 'bn' ? '২০ + ৭ = ২৭' : '20 + 7 = 27' ?></span>
                        </div>
                        <div class="hand-top-tools">
                            <div class="ab-lang-pill light" role="group" aria-label="Hand Abacus language">
                                <button type="button" class="ab-lang-opt<?= $initLang === 'bn' ? ' active' : '' ?>" data-ab-lang="bn">বাংলা</button>
                                <button type="button" class="ab-lang-opt<?= $initLang === 'en' ? ' active' : '' ?>" data-ab-lang="en">EN</button>
                            </div>
                            <button type="button" class="btn btn-ghost btn-xs" id="handSoundBtn" data-sound-btn>🔊 Voice</button>
                        </div>
                    </div>
                    <div class="hand-step-bar" id="handStepMsg" aria-live="polite" data-ab-bn="যেকোনো আঙুলে ট্যাপ করে বা ডেমো চালিয়ে শিখুন" data-ab-en="Tap any finger or play an animated guide"><?= $initLang === 'bn' ? 'যেকোনো আঙুলে ট্যাপ করে বা ডেমো চালিয়ে শিখুন' : 'Tap any finger or play an animated guide' ?></div>

                    <div class="hands-pair">
                        <!-- LEFT HAND (Tens: 10, 20, 30, 40, Thumb=50) -->
                        <div class="hand-box">
                            <svg viewBox="0 0 220 245" class="hand-svg" id="leftHandSvg" aria-label="Left hand representing tens 10 to 90">
                                <defs>
                                    <linearGradient id="palmGradL" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#f9dfc7"/>
                                        <stop offset="100%" stop-color="#ecc29f"/>
                                    </linearGradient>
                                </defs>
                                <!-- Wrist -->
                                <rect x="52" y="198" width="76" height="36" rx="16" class="hand-wrist"/>
                                <!-- 4 Tens Fingers -->
                                <g class="hf" data-side="L" data-val="40" data-kind="f" data-rank="4" role="button" tabindex="0" aria-label="Left pinky 10">
                                    <rect x="24" y="58" width="24" height="86" rx="12"/>
                                    <rect x="29" y="63" width="14" height="12" rx="6" class="hf-nail"/>
                                    <text x="36" y="95" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                </g>
                                <g class="hf" data-side="L" data-val="30" data-kind="f" data-rank="3" role="button" tabindex="0" aria-label="Left ring 10">
                                    <rect x="54" y="34" width="26" height="104" rx="13"/>
                                    <rect x="60" y="39" width="14" height="13" rx="6.5" class="hf-nail"/>
                                    <text x="67" y="75" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                </g>
                                <g class="hf" data-side="L" data-val="20" data-kind="f" data-rank="2" role="button" tabindex="0" aria-label="Left middle 10">
                                    <rect x="86" y="22" width="27" height="114" rx="13.5"/>
                                    <rect x="92.5" y="27" width="14" height="13" rx="6.5" class="hf-nail"/>
                                    <text x="99.5" y="66" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                </g>
                                <g class="hf" data-side="L" data-val="10" data-kind="f" data-rank="1" role="button" tabindex="0" aria-label="Left index 10">
                                    <rect x="119" y="34" width="26" height="104" rx="13"/>
                                    <rect x="125" y="39" width="14" height="13" rx="6.5" class="hf-nail"/>
                                    <text x="132" y="75" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                </g>
                                <!-- Left Thumb = 50 -->
                                <g class="hf hf-thumb" data-side="L" data-val="50" data-kind="t" role="button" tabindex="0" aria-label="Left thumb 50">
                                    <rect x="148" y="108" width="56" height="30" rx="15" transform="rotate(-22 148 123)"/>
                                    <text x="176" y="118" data-bn="৫০" data-en="50"><?= $initLang === 'bn' ? '৫০' : '50' ?></text>
                                </g>
                                <!-- Palm -->
                                <rect x="26" y="118" width="128" height="94" rx="38" fill="url(#palmGradL)" class="hand-palm"/>
                                <path d="M52 152 Q90 144 128 154" class="palm-crease"/>
                                <text x="90" y="178" class="palm-lbl" data-bn="দশক (১০–৯০)" data-en="Tens (10–90)"><?= $initLang === 'bn' ? 'দশক (১০–৯০)' : 'Tens (10–90)' ?></text>
                            </svg>
                            <div class="hand-foot"><span data-ab-bn="বাম হাত (দশক):" data-ab-en="Left Hand (Tens):"><?= $initLang === 'bn' ? 'বাম হাত (দশক):' : 'Left Hand (Tens):' ?></span> <strong id="leftHandVal"><?= $initLang === 'bn' ? '২০' : '20' ?></strong></div>
                        </div>

                        <!-- RIGHT HAND (Ones: Thumb=5, Index->Pinky=1,2,3,4) -->
                        <div class="hand-box">
                            <svg viewBox="0 0 220 245" class="hand-svg" id="rightHandSvg" aria-label="Right hand representing ones 1 to 9">
                                <defs>
                                    <linearGradient id="palmGradR" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#f9dfc7"/>
                                        <stop offset="100%" stop-color="#ecc29f"/>
                                    </linearGradient>
                                </defs>
                                <!-- Wrist -->
                                <rect x="92" y="198" width="76" height="36" rx="16" class="hand-wrist"/>
                                <!-- Right Thumb = 5 -->
                                <g class="hf hf-thumb" data-side="R" data-val="5" data-kind="t" role="button" tabindex="0" aria-label="Right thumb 5">
                                    <rect x="16" y="108" width="56" height="30" rx="15" transform="rotate(22 72 123)"/>
                                    <text x="44" y="118" data-bn="৫" data-en="5"><?= $initLang === 'bn' ? '৫' : '5' ?></text>
                                </g>
                                <!-- 4 Ones Fingers -->
                                <g class="hf" data-side="R" data-val="1" data-kind="f" data-rank="1" role="button" tabindex="0" aria-label="Right index 1">
                                    <rect x="75" y="34" width="26" height="104" rx="13"/>
                                    <rect x="81" y="39" width="14" height="13" rx="6.5" class="hf-nail"/>
                                    <text x="88" y="75" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                </g>
                                <g class="hf" data-side="R" data-val="2" data-kind="f" data-rank="2" role="button" tabindex="0" aria-label="Right middle 1">
                                    <rect x="107" y="22" width="27" height="114" rx="13.5"/>
                                    <rect x="113.5" y="27" width="14" height="13" rx="6.5" class="hf-nail"/>
                                    <text x="120.5" y="66" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                </g>
                                <g class="hf" data-side="R" data-val="3" data-kind="f" data-rank="3" role="button" tabindex="0" aria-label="Right ring 1">
                                    <rect x="140" y="34" width="26" height="104" rx="13"/>
                                    <rect x="146" y="39" width="14" height="13" rx="6.5" class="hf-nail"/>
                                    <text x="153" y="75" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                </g>
                                <g class="hf" data-side="R" data-val="4" data-kind="f" data-rank="4" role="button" tabindex="0" aria-label="Right pinky 1">
                                    <rect x="172" y="58" width="24" height="86" rx="12"/>
                                    <rect x="177" y="63" width="14" height="12" rx="6" class="hf-nail"/>
                                    <text x="184" y="95" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                </g>
                                <!-- Palm -->
                                <rect x="66" y="118" width="128" height="94" rx="38" fill="url(#palmGradR)" class="hand-palm"/>
                                <path d="M92 154 Q130 144 168 152" class="palm-crease"/>
                                <text x="130" y="178" class="palm-lbl" data-bn="একক (১–৯)" data-en="Ones (1–9)"><?= $initLang === 'bn' ? 'একক (১–৯)' : 'Ones (1–9)' ?></text>
                            </svg>
                            <div class="hand-foot"><span data-ab-bn="ডান হাত (একক):" data-ab-en="Right Hand (Ones):"><?= $initLang === 'bn' ? 'ডান হাত (একক):' : 'Right Hand (Ones):' ?></span> <strong id="rightHandVal"><?= $initLang === 'bn' ? '৭' : '7' ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== SECTION 3: YOUTUBE VIDEO LESSONS ==================== -->
        <div class="lab-section" id="sectionVideo" data-lab-section="video" hidden>
            <div class="video-lab-grid">
                <div class="video-player-card">
                    <div class="video-aspect">
                        <?php $firstEmbed = $videoLessons[0]['embed'] ?? 'https://www.youtube-nocookie.com/embed/M7lc1UVf-VE?rel=0'; ?>
                        <iframe id="abacusVideoFrame" src="<?= e($firstEmbed) ?>" title="Abacus Video Lesson" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                    <div class="video-now-playing">
                        <strong id="abacusVideoTitle"><?= e($videoLessons ? field_loc($videoLessons[0], 'title') : 'Abacus Intro Demo') ?></strong>
                        <a href="course.php?slug=abacus-hand-math" class="btn btn-dark btn-sm"><?= $initLang === 'bn' ? 'সম্পূর্ণ কোর্সে ভর্তি' : 'Enroll in Full Course' ?></a>
                    </div>
                </div>

                <div class="video-playlist">
                    <h3 style="margin-bottom:0.75rem;"><?= $initLang === 'bn' ? 'ভিডিও মডিউল (Abacus ও Hand-Math)' : 'Video Modules (Abacus & Hand-Math)' ?></h3>
                    <?php foreach ($videoLessons as $idx => $vl): ?>
                        <button type="button" class="v-item<?= $idx === 0 ? ' active' : '' ?>" data-video-src="<?= e($vl['embed']) ?>" data-video-title="<?= e(field_loc($vl, 'title')) ?>">
                            <span class="v-num"><?= bn_digits($idx + 1) ?></span>
                            <span class="v-meta">
                                <strong><?= e(field_loc($vl, 'title')) ?></strong>
                                <small><?= e($vl['mod_title']) ?> · <?= bn_digits((int) $vl['duration_min']) ?> <?= $initLang === 'bn' ? 'মি.' : 'min' ?></small>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="module" src="assets/js/soroban3d.js?v=4"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
