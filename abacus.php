<?php
$activePage   = 'abacus';
$pageTitle    = 'Soroban & Hand-Abacus Online Lab — বাংলা ও English প্র্যাকটিস';
$pageDesc     = 'ফ্রি ইন্টারেক্টিভ Soroban অ্যাবাকাস ও ০–৯৯ Hand Abacus (আঙুলে গণনা) প্র্যাকটিস ল্যাব, ধাপে ধাপে অ্যানিমেটেড ডেমো ও বাচ্চাদের কুইজ।';
$pageKeywords = 'abacus online practice bangladesh, soroban abacus, hand abacus finger math, অ্যাবাকাস শেখার উপায়, বাচ্চাদের গণিত প্র্যাকটিস, mental math kids bangladesh';
$pageSchema   = [
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'FacebookEDU Soroban & Hand-Abacus Lab',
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
                <span class="eyebrow-pill"><?= $initLang === 'bn' ? 'ইন্টারেক্টিভ লার্নিং ল্যাব' : 'Interactive Learning Lab' ?></span>
                <h1><span data-i18n="ab_sec_t1"><?= e(t('ab_sec_t1')) ?></span> <span class="tone-muted">Soroban &amp; Hand-Abacus</span></h1>
                <p><?= $initLang === 'bn' ? 'Soroban বিডস এবং হাতের আঙুলে ০–৯৯ গণনা একসাথে প্র্যাকটিস করুন — বাংলা ও English ভয়েসসহ।' : 'Practice both Soroban beads and 0–99 Finger Math together with step-by-step animated guides in Bangla or English.' ?></p>
            </div>

            <div class="lab-lang-card">
                <span class="lab-lang-lbl"><?= $initLang === 'bn' ? 'ভাষা ও ভয়েস:' : 'Voice & Digits:' ?></span>
                <div class="ab-lang-pill light" role="group" aria-label="Abacus Lab Language">
                    <button type="button" class="ab-lang-opt<?= $initLang === 'bn' ? ' active' : '' ?>" data-ab-lang="bn">বাংলা</button>
                    <button type="button" class="ab-lang-opt<?= $initLang === 'en' ? ' active' : '' ?>" data-ab-lang="en">EN</button>
                </div>
            </div>
        </div>

        <div class="lab-tabs" role="tablist" aria-label="Abacus Lab modes">
            <button type="button" class="lab-tab active" role="tab" aria-selected="true" data-lab-view="both" id="tabBoth">একসাথে (Soroban + Hand)</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-lab-view="soroban" id="tabSoroban">Soroban ও কুইজ</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-lab-view="hand" id="tabHand">Hand Abacus (০–৯৯)</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-lab-view="video" id="tabVideo">ভিডিও লেসন</button>
        </div>

        <!-- ==================== SECTION 1: CLEAN ROUNDED SOROBAN + DEMOS + QUIZ ==================== -->
        <div class="lab-section" id="sectionSoroban" data-lab-section="soroban">
            <div class="grid-2">
                <div>
                    <h2>Soroban <span class="tone-muted" data-ab-bn="বিডস অ্যাবাকাস ও কুইজ" data-ab-en="Bead Abacus & Quiz"><?= $initLang === 'bn' ? 'বিডস অ্যাবাকাস ও কুইজ' : 'Bead Abacus & Quiz' ?></span></h2>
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

        <!-- ==================== SECTION 2: CLEAN STANDARD ANIMATED 0-99 HAND ABACUS ==================== -->
        <div class="lab-section" id="sectionHand" data-lab-section="hand">
            <div class="grid-2">
                <div>
                    <h2><span data-ab-bn="হাতে আঙুলে গণনা" data-ab-en="Hand Abacus"><?= $initLang === 'bn' ? 'হাতে আঙুলে গণনা' : 'Hand Abacus' ?></span> <span class="tone-muted" data-ab-bn="(০ থেকে ৯৯)" data-ab-en="(0 to 99)"><?= $initLang === 'bn' ? '(০ থেকে ৯৯)' : '(0 to 99)' ?></span></h2>
                    <p style="margin-top:0.55rem;" data-ab-bn="ডান হাতে ১–৯ (বুড়ো আঙুল = ৫, বাকি ৪টি = ১ করে) এবং বাম হাতে ১০–৯০ (বুড়ো আঙুল = ৫০, বাকি ৪টি = ১০ করে)। যেকোনো আঙুলে ট্যাপ করুন বা অ্যানিমেশন প্লে করুন।" data-ab-en="Right hand represents 1–9 (Thumb = 5, fingers = 1 each) and Left hand represents 10–90 (Thumb = 50, fingers = 10 each). Tap any finger or play an animated guide."><?= $initLang === 'bn' ? 'ডান হাতে ১–৯ (বুড়ো আঙুল = ৫, বাকি ৪টি = ১ করে) এবং বাম হাতে ১০–৯০ (বুড়ো আঙুল = ৫০, বাকি ৪টি = ১০ করে)। যেকোনো আঙুলে ট্যাপ করুন বা অ্যানিমেশন প্লে করুন।' : 'Right hand represents 1–9 (Thumb = 5, fingers = 1 each) and Left hand represents 10–90 (Thumb = 50, fingers = 10 each). Tap any finger or play an animated guide.' ?></p>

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
                        <a href="course.php?slug=abacus-hand-math" class="btn btn-brand" data-ab-bn="Abacus কোর্সে ভর্তি হোন" data-ab-en="Enroll in Abacus Course"><?= $initLang === 'bn' ? 'Abacus কোর্সে ভর্তি হোন' : 'Enroll in Abacus Course' ?></a>
                    </div>
                </div>

                <!-- Clean Standard Interactive Finger-Math Card Board -->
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
                        <!-- LEFT HAND (Anatomical Human Hand: Tens 10–90) -->
                        <div class="hand-card">
                            <div class="hand-card-head">
                                <span data-ab-bn="বাম হাত · দশক" data-ab-en="Left Hand · Tens"><?= $initLang === 'bn' ? 'বাম হাত · দশক' : 'Left Hand · Tens' ?></span>
                                <strong id="leftHandVal"><?= $initLang === 'bn' ? '২০' : '20' ?></strong>
                            </div>
                            <svg viewBox="0 0 260 285" class="real-hand-svg" id="leftHandSvg" aria-label="Left hand representing tens 10 to 90">
                                <!-- Wrist & Anatomical Palm Silhouette -->
                                <path class="rh-skin" d="M84 278 L84 226 C64 218 48 196 46 168 L44 134 C44 124 56 118 68 118 L156 118 C170 118 180 128 182 142 L188 182 C188 208 172 224 156 228 L156 278 Z"/>
                                <path class="rh-crease" d="M72 162 Q115 152 160 166"/>
                                <path class="rh-crease" d="M132 182 Q158 186 172 212"/>

                                <!-- Left Pinky = 10 (Rank 4) -->
                                <g class="hf" data-side="L" data-val="40" data-kind="f" data-rank="4" role="button" tabindex="0" aria-label="Left pinky 10">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M44 136 L34 72 C32 60 40 52 50 53 C60 54 66 62 67 74 L72 132 Z"/>
                                        <ellipse class="rh-nail" cx="50" cy="65" rx="7" ry="8" transform="rotate(-8 50 65)"/>
                                        <circle class="rh-badge" cx="51" cy="95" r="12"/>
                                        <text class="rh-val" x="51" y="99" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="45" y="114" width="27" height="36" rx="13"/>
                                        <path class="rh-crease" d="M51 132 Q58 136 66 132"/>
                                    </g>
                                </g>

                                <!-- Left Ring = 10 (Rank 3) -->
                                <g class="hf" data-side="L" data-val="30" data-kind="f" data-rank="3" role="button" tabindex="0" aria-label="Left ring 10">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M74 128 L69 44 C69 32 77 25 87 26 C97 26 104 34 104 46 L104 126 Z"/>
                                        <ellipse class="rh-nail" cx="87" cy="39" rx="7.5" ry="9"/>
                                        <circle class="rh-badge" cx="87" cy="76" r="12.5"/>
                                        <text class="rh-val" x="87" y="80" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="74" y="112" width="30" height="40" rx="14"/>
                                        <path class="rh-crease" d="M81 132 Q89 137 97 132"/>
                                    </g>
                                </g>

                                <!-- Left Middle = 10 (Rank 2) -->
                                <g class="hf" data-side="L" data-val="20" data-kind="f" data-rank="2" role="button" tabindex="0" aria-label="Left middle 10">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M107 126 L107 30 C107 18 115 11 125 11 C135 11 143 18 143 30 L141 126 Z"/>
                                        <ellipse class="rh-nail" cx="125" cy="25" rx="8" ry="9.5"/>
                                        <circle class="rh-badge" cx="125" cy="68" r="12.5"/>
                                        <text class="rh-val" x="125" y="72" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="107" y="111" width="32" height="42" rx="15"/>
                                        <path class="rh-crease" d="M114 133 Q123 138 132 133"/>
                                    </g>
                                </g>

                                <!-- Left Index = 10 (Rank 1) -->
                                <g class="hf" data-side="L" data-val="10" data-kind="f" data-rank="1" role="button" tabindex="0" aria-label="Left index 10">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M144 128 L149 44 C150 32 158 25 168 26 C178 27 184 36 183 48 L175 134 Z"/>
                                        <ellipse class="rh-nail" cx="166" cy="40" rx="7.5" ry="9" transform="rotate(6 166 40)"/>
                                        <circle class="rh-badge" cx="164" cy="78" r="12.5"/>
                                        <text class="rh-val" x="164" y="82" data-bn="১০" data-en="10"><?= $initLang === 'bn' ? '১০' : '10' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="142" y="113" width="31" height="40" rx="14"/>
                                        <path class="rh-crease" d="M149 133 Q157 137 166 133"/>
                                    </g>
                                </g>

                                <!-- Left Thumb = 50 -->
                                <g class="hf hf-thumb" data-side="L" data-val="50" data-kind="t" role="button" tabindex="0" aria-label="Left thumb 50">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M174 172 L218 124 C227 115 239 116 245 124 C251 133 248 145 238 154 L182 212 Z"/>
                                        <ellipse class="rh-nail" cx="231" cy="134" rx="7.5" ry="9" transform="rotate(42 231 134)"/>
                                        <circle class="rh-badge thumb" cx="206" cy="160" r="13.5"/>
                                        <text class="rh-val" x="206" y="164" data-bn="৫০" data-en="50"><?= $initLang === 'bn' ? '৫০' : '50' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <path class="rh-curl" d="M180 186 L138 154 C129 148 126 138 132 131 C138 124 150 125 160 132 L188 158 Z"/>
                                    </g>
                                </g>

                                <text class="rh-palm-lbl" x="116" y="210" data-bn="দশক" data-en="TENS"><?= $initLang === 'bn' ? 'দশক' : 'TENS' ?></text>
                            </svg>
                        </div>

                        <!-- RIGHT HAND (Anatomical Human Hand: Ones 1–9, Exact Mirror) -->
                        <div class="hand-card">
                            <div class="hand-card-head">
                                <span data-ab-bn="ডান হাত · একক" data-ab-en="Right Hand · Ones"><?= $initLang === 'bn' ? 'ডান হাত · একক' : 'Right Hand · Ones' ?></span>
                                <strong id="rightHandVal"><?= $initLang === 'bn' ? '৭' : '7' ?></strong>
                            </div>
                            <svg viewBox="0 0 260 285" class="real-hand-svg" id="rightHandSvg" aria-label="Right hand representing ones 1 to 9">
                                <!-- Wrist & Anatomical Palm Silhouette -->
                                <path class="rh-skin" d="M104 278 L104 228 C88 224 72 208 72 182 L78 142 C80 128 90 118 104 118 L192 118 C204 118 216 124 216 134 L214 168 C212 196 196 218 176 226 L176 278 Z"/>
                                <path class="rh-crease" d="M100 166 Q145 152 188 162"/>
                                <path class="rh-crease" d="M128 182 Q102 186 88 212"/>

                                <!-- Right Thumb = 5 -->
                                <g class="hf hf-thumb" data-side="R" data-val="5" data-kind="t" role="button" tabindex="0" aria-label="Right thumb 5">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M86 172 L42 124 C33 115 21 116 15 124 C9 133 12 145 22 154 L78 212 Z"/>
                                        <ellipse class="rh-nail" cx="29" cy="134" rx="7.5" ry="9" transform="rotate(-42 29 134)"/>
                                        <circle class="rh-badge thumb" cx="54" cy="160" r="13.5"/>
                                        <text class="rh-val" x="54" y="164" data-bn="৫" data-en="5"><?= $initLang === 'bn' ? '৫' : '5' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <path class="rh-curl" d="M80 186 L122 154 C131 148 134 138 128 131 C122 124 110 125 100 132 L72 158 Z"/>
                                    </g>
                                </g>

                                <!-- Right Index = 1 (Rank 1) -->
                                <g class="hf" data-side="R" data-val="1" data-kind="f" data-rank="1" role="button" tabindex="0" aria-label="Right index 1">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M116 128 L111 44 C110 32 102 25 92 26 C82 27 76 36 77 48 L85 134 Z"/>
                                        <ellipse class="rh-nail" cx="94" cy="40" rx="7.5" ry="9" transform="rotate(-6 94 40)"/>
                                        <circle class="rh-badge" cx="96" cy="78" r="12.5"/>
                                        <text class="rh-val" x="96" y="82" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="87" y="113" width="31" height="40" rx="14"/>
                                        <path class="rh-crease" d="M94 133 Q102 137 111 133"/>
                                    </g>
                                </g>

                                <!-- Right Middle = 1 (Rank 2) -->
                                <g class="hf" data-side="R" data-val="2" data-kind="f" data-rank="2" role="button" tabindex="0" aria-label="Right middle 1">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M153 126 L153 30 C153 18 145 11 135 11 C125 11 117 18 117 30 L119 126 Z"/>
                                        <ellipse class="rh-nail" cx="135" cy="25" rx="8" ry="9.5"/>
                                        <circle class="rh-badge" cx="135" cy="68" r="12.5"/>
                                        <text class="rh-val" x="135" y="72" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="121" y="111" width="32" height="42" rx="15"/>
                                        <path class="rh-crease" d="M128 133 Q137 138 146 133"/>
                                    </g>
                                </g>

                                <!-- Right Ring = 1 (Rank 3) -->
                                <g class="hf" data-side="R" data-val="3" data-kind="f" data-rank="3" role="button" tabindex="0" aria-label="Right ring 1">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M186 128 L191 44 C191 32 183 25 173 26 C163 26 156 34 156 46 L156 126 Z"/>
                                        <ellipse class="rh-nail" cx="173" cy="39" rx="7.5" ry="9"/>
                                        <circle class="rh-badge" cx="173" cy="76" r="12.5"/>
                                        <text class="rh-val" x="173" y="80" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="156" y="112" width="30" height="40" rx="14"/>
                                        <path class="rh-crease" d="M163 132 Q171 137 179 132"/>
                                    </g>
                                </g>

                                <!-- Right Pinky = 1 (Rank 4) -->
                                <g class="hf" data-side="R" data-val="4" data-kind="f" data-rank="4" role="button" tabindex="0" aria-label="Right pinky 1">
                                    <g class="f-open">
                                        <path class="rh-finger" d="M216 136 L226 72 C228 60 220 52 210 53 C200 54 194 62 193 74 L188 132 Z"/>
                                        <ellipse class="rh-nail" cx="210" cy="65" rx="7" ry="8" transform="rotate(8 210 65)"/>
                                        <circle class="rh-badge" cx="209" cy="95" r="12"/>
                                        <text class="rh-val" x="209" y="99" data-bn="১" data-en="1"><?= $initLang === 'bn' ? '১' : '1' ?></text>
                                    </g>
                                    <g class="f-closed">
                                        <rect class="rh-curl" x="188" y="114" width="27" height="36" rx="13"/>
                                        <path class="rh-crease" d="M194 132 Q202 136 209 132"/>
                                    </g>
                                </g>

                                <text class="rh-palm-lbl" x="144" y="210" data-bn="একক" data-en="ONES"><?= $initLang === 'bn' ? 'একক' : 'ONES' ?></text>
                            </svg>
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
                        <a href="course.php?slug=abacus-hand-math" class="btn btn-brand btn-sm"><?= $initLang === 'bn' ? 'সম্পূর্ণ কোর্সে ভর্তি' : 'Enroll in Full Course' ?></a>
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

<?php require __DIR__ . '/includes/footer.php'; ?>
