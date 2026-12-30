<?php
$activePage = 'abacus';
$pageTitle  = 'Interactive Abacus & Hand-Abacus Lab';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';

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
        <div class="sec-head">
            <h1><span data-i18n="ab_sec_t1"><?= e(t('ab_sec_t1')) ?></span> <span class="tone-muted">Hand-Abacus &amp; Soroban Lab</span></h1>
            <p><?= fbedu_lang() === 'bn' ? 'হাতের আঙুলে ০–৯৯ অ্যানিমেটেড গণনা, ওয়ালনাট Soroban কুইজ এবং ভিডিও লেসন এক জায়গায়।' : 'Interactive 0–99 animated Finger Math, Soroban Quiz Mode, and guided video lessons.' ?></p>
        </div>

        <!-- Clean 3-Tab Lab Switcher -->
        <div class="lab-tabs" role="tablist" aria-label="Abacus Lab modes">
            <button type="button" class="lab-tab active" role="tab" aria-selected="true" data-tab="hand" id="tabHand">✋ Hand Abacus (০–৯৯)</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-tab="soroban" id="tabSoroban">🧮 Soroban ও কুইজ</button>
            <button type="button" class="lab-tab" role="tab" aria-selected="false" data-tab="video" id="tabVideo">▶ ভিডিও লেসন</button>
        </div>

        <!-- ==================== TAB 1: ANIMATED 0-99 HAND ABACUS ==================== -->
        <div class="lab-panel" id="panelHand" data-tab-panel="hand">
            <div class="grid-2">
                <div>
                    <h2>হাতে আঙুলে গণনা <span class="tone-muted">(০ থেকে ৯৯)</span></h2>
                    <p style="margin-top:0.65rem;">ডান হাতে <strong>১ থেকে ৯</strong> (বুড়ো আঙুল = ৫, বাকি ৪টি = ১ করে) এবং বাম হাতে <strong>১০ থেকে ৯০</strong> (বুড়ো আঙুল = ৫০, বাকি ৪টি = ১০ করে)। যেকোনো আঙুলে ক্লিক করুন অথবা স্লাইডার টানুন!</p>

                    <!-- Number Stepper + Slider -->
                    <div class="hand-ctrl-box">
                        <div class="hand-ctrl-row">
                            <button type="button" class="btn btn-ghost btn-sm" id="handMinusBtn">− ১</button>
                            <input type="range" min="0" max="99" value="27" id="handNumberSlider" class="hand-slider" aria-label="Select number 0 to 99">
                            <button type="button" class="btn btn-ghost btn-sm" id="handPlusBtn">+ ১</button>
                        </div>
                        <div class="chips" style="margin-top:0.85rem;">
                            <button type="button" class="chip" data-hand-demo="count9">▶ ১–৯ অ্যানিমেশন</button>
                            <button type="button" class="chip" data-hand-demo="add45">▶ ৪ + ৫ = ৯</button>
                            <button type="button" class="chip" data-hand-demo="add2314">▶ ২৩ + ১৪ = ৩৭</button>
                            <button type="button" class="chip" data-hand-val="0">↺ ০ রিসেট</button>
                        </div>
                    </div>

                    <div class="actions">
                        <a href="course.php?slug=abacus-hand-math" class="btn btn-dark">Abacus কোর্সে ভর্তি হোন &rarr;</a>
                    </div>
                </div>

                <!-- Interactive Two-Hand SVG Stage -->
                <div class="hand-stage" id="handAbacusStage">
                    <div class="hand-readout-bar">
                        <span class="hand-big-num" id="handTotalDisplay">২৭</span>
                        <span class="hand-formula" id="handFormulaDisplay">২০ + ৭ = ২৭</span>
                        <span class="hand-step-msg" id="handStepMsg">আঙুলে ক্লিক করে চেষ্টা করুন</span>
                    </div>

                    <div class="hands-pair">
                        <!-- LEFT HAND (Tens: 10, 20, 30, 40, Thumb=50) -->
                        <div class="hand-box">
                            <svg viewBox="0 0 210 230" class="hand-svg" id="leftHandSvg" aria-label="Left hand representing tens 10 to 90">
                                <!-- 4 Tens Fingers (Pinky->Index from left to right on palm-facing view) -->
                                <g class="hf" data-side="L" data-val="40" data-kind="f" data-rank="4" role="button" tabindex="0" aria-label="Left pinky 10">
                                    <rect x="20" y="54" width="24" height="84" rx="12"/>
                                    <text x="32" y="76">১০</text>
                                </g>
                                <g class="hf" data-side="L" data-val="30" data-kind="f" data-rank="3" role="button" tabindex="0" aria-label="Left ring 10">
                                    <rect x="50" y="34" width="25" height="98" rx="12.5"/>
                                    <text x="62.5" y="58">১০</text>
                                </g>
                                <g class="hf" data-side="L" data-val="20" data-kind="f" data-rank="2" role="button" tabindex="0" aria-label="Left middle 10">
                                    <rect x="81" y="24" width="26" height="106" rx="13"/>
                                    <text x="94" y="48">১০</text>
                                </g>
                                <g class="hf" data-side="L" data-val="10" data-kind="f" data-rank="1" role="button" tabindex="0" aria-label="Left index 10">
                                    <rect x="113" y="34" width="26" height="98" rx="13"/>
                                    <text x="126" y="58">১০</text>
                                </g>
                                <!-- Left Thumb = 50 -->
                                <g class="hf hf-thumb" data-side="L" data-val="50" data-kind="t" role="button" tabindex="0" aria-label="Left thumb 50">
                                    <rect x="144" y="102" width="52" height="28" rx="14" transform="rotate(-18 144 116)"/>
                                    <text x="169" y="114">৫০</text>
                                </g>
                                <!-- Palm -->
                                <rect x="24" y="116" width="124" height="92" rx="34" class="hand-palm"/>
                                <text x="86" y="168" class="palm-lbl">দশক</text>
                            </svg>
                            <div class="hand-foot">বাম হাত (দশক): <strong id="leftHandVal">২০</strong></div>
                        </div>

                        <!-- RIGHT HAND (Ones: Thumb=5, Index->Pinky=1,2,3,4) -->
                        <div class="hand-box">
                            <svg viewBox="0 0 210 230" class="hand-svg" id="rightHandSvg" aria-label="Right hand representing ones 1 to 9">
                                <!-- Right Thumb = 5 -->
                                <g class="hf hf-thumb" data-side="R" data-val="5" data-kind="t" role="button" tabindex="0" aria-label="Right thumb 5">
                                    <rect x="14" y="102" width="52" height="28" rx="14" transform="rotate(18 66 116)"/>
                                    <text x="41" y="114">৫</text>
                                </g>
                                <!-- 4 Ones Fingers (Index->Pinky left to right) -->
                                <g class="hf" data-side="R" data-val="1" data-kind="f" data-rank="1" role="button" tabindex="0" aria-label="Right index 1">
                                    <rect x="71" y="34" width="26" height="98" rx="13"/>
                                    <text x="84" y="58">১</text>
                                </g>
                                <g class="hf" data-side="R" data-val="2" data-kind="f" data-rank="2" role="button" tabindex="0" aria-label="Right middle 1">
                                    <rect x="103" y="24" width="26" height="106" rx="13"/>
                                    <text x="116" y="48">১</text>
                                </g>
                                <g class="hf" data-side="R" data-val="3" data-kind="f" data-rank="3" role="button" tabindex="0" aria-label="Right ring 1">
                                    <rect x="135" y="34" width="25" height="98" rx="12.5"/>
                                    <text x="147.5" y="58">১</text>
                                </g>
                                <g class="hf" data-side="R" data-val="4" data-kind="f" data-rank="4" role="button" tabindex="0" aria-label="Right pinky 1">
                                    <rect x="166" y="54" width="24" height="84" rx="12"/>
                                    <text x="178" y="76">১</text>
                                </g>
                                <!-- Palm -->
                                <rect x="62" y="116" width="124" height="92" rx="34" class="hand-palm"/>
                                <text x="124" y="168" class="palm-lbl">একক</text>
                            </svg>
                            <div class="hand-foot">ডান হাত (একক): <strong id="rightHandVal">৭</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: WALNUT SOROBAN + QUIZ MODE ==================== -->
        <div class="lab-panel" id="panelSoroban" data-tab-panel="soroban" hidden>
            <div class="grid-2">
                <div>
                    <h2>Soroban <span class="tone-muted">কুইজ চ্যালেঞ্জ</span></h2>
                    <p style="margin-top:0.65rem;">লেভেল বেছে নিন এবং বিডস সরিয়ে সঠিক সংখ্যা মিলিয়ে স্কোর বাড়ান!</p>

                    <div class="quiz-box" id="sorobanQuizBox">
                        <div class="quiz-stats">
                            <span>🔥 স্ট্রিক: <strong id="quizStreak">০</strong></span>
                            <span>⭐ স্কোর: <strong id="quizScore">০</strong></span>
                        </div>
                        <div class="quiz-prompt" id="quizPrompt">লেভেল সিলেক্ট করে কুইজ শুরু করুন</div>
                        <div class="chips" style="margin-top:0.75rem;">
                            <button type="button" class="chip" data-quiz-level="easy" id="quizEasyBtn">সহজ (১–৯)</button>
                            <button type="button" class="chip" data-quiz-level="medium" id="quizMedBtn">মাঝারি (১০–৯৯)</button>
                            <button type="button" class="chip" data-quiz-level="pro" id="quizProBtn">প্রো (১০০–৯৯৯)</button>
                            <button type="button" class="chip" data-abacus-target="9">৯ (৪+৫)</button>
                        </div>
                    </div>
                </div>

                <?php require __DIR__ . '/includes/soroban.php'; ?>
            </div>
        </div>

        <!-- ==================== TAB 3: YOUTUBE VIDEO LESSONS ==================== -->
        <div class="lab-panel" id="panelVideo" data-tab-panel="video" hidden>
            <div class="video-lab-grid">
                <div class="video-player-card">
                    <div class="video-aspect">
                        <?php $firstEmbed = $videoLessons[0]['embed'] ?? 'https://www.youtube-nocookie.com/embed/M7lc1UVf-VE?rel=0'; ?>
                        <iframe id="abacusVideoFrame" src="<?= e($firstEmbed) ?>" title="Abacus Video Lesson" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                    <div class="video-now-playing">
                        <strong id="abacusVideoTitle"><?= e($videoLessons ? field_loc($videoLessons[0], 'title') : 'Abacus Intro Demo') ?></strong>
                        <a href="course.php?slug=abacus-hand-math" class="btn btn-dark btn-sm">সম্পূর্ণ কোর্সে ভর্তি &rarr;</a>
                    </div>
                </div>

                <div class="video-playlist">
                    <h3 style="margin-bottom:0.75rem;">ভিডিও মডিউল (Abacus &amp; Hand-Math)</h3>
                    <?php foreach ($videoLessons as $idx => $vl): ?>
                        <button type="button" class="v-item<?= $idx === 0 ? ' active' : '' ?>" data-video-src="<?= e($vl['embed']) ?>" data-video-title="<?= e(field_loc($vl, 'title')) ?>">
                            <span class="v-num"><?= bn_digits($idx + 1) ?></span>
                            <span class="v-meta">
                                <strong><?= e(field_loc($vl, 'title')) ?></strong>
                                <small><?= e($vl['mod_title']) ?> · <?= bn_digits((int) $vl['duration_min']) ?> মি.</small>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
