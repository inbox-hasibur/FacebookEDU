<?php
require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

$user = require_login();
if ($user['role'] === 'admin') {
    header('Location: admin.php');
    exit;
}

// Handle POST Actions (Lesson Complete Toggle + Student Password Change)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!fbedu_verify_csrf($_POST['csrf_token'] ?? null)) {
        $_SESSION['portal_flash'] = ['type' => 'err', 'msg' => 'সিকিউরিটি টোকেন সঠিক নয়। আবার চেষ্টা করুন।'];
        header('Location: portal.php');
        exit;
    }

    if (isset($_POST['toggle_lesson_id'])) {
        db_toggle_lesson_progress((int) $user['id'], (int) $_POST['toggle_lesson_id']);
        $redirectCourse = (int) ($_POST['course_id'] ?? 0);
        $redirectLesson = (int) ($_POST['toggle_lesson_id'] ?? 0);
        header("Location: portal.php?course={$redirectCourse}&lesson={$redirectLesson}");
        exit;
    }

    if (($_POST['action'] ?? '') === 'change_student_password') {
        $cur = (string) ($_POST['current_password'] ?? '');
        $new = trim((string) ($_POST['new_password'] ?? ''));
        if (!db_verify_user_password((int) $user['id'], $cur)) {
            $_SESSION['portal_flash'] = ['type' => 'err', 'msg' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।'];
        } elseif (strlen($new) < 6) {
            $_SESSION['portal_flash'] = ['type' => 'err', 'msg' => 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।'];
        } else {
            db_change_password((int) $user['id'], $new);
            $_SESSION['portal_flash'] = ['type' => 'ok', 'msg' => 'আপনার পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে।'];
        }
        header('Location: portal.php#account-security');
        exit;
    }
}

$flash = $_SESSION['portal_flash'] ?? null;
unset($_SESSION['portal_flash']);

$enrollments = db_student_enrollments((int) $user['id']);
$completed   = db_completed_lesson_ids((int) $user['id']);

$selectedCourseId = (int) ($_GET['course'] ?? ($enrollments[0]['course_id'] ?? 0));
$activeEnroll     = null;
foreach ($enrollments as $en) {
    if ((int) $en['course_id'] === $selectedCourseId) {
        $activeEnroll = $en;
        break;
    }
}
if (!$activeEnroll && !empty($enrollments)) {
    $activeEnroll = $enrollments[0];
}

$modules = $activeEnroll ? db_course_modules((int) $activeEnroll['course_id']) : [];
$allLessons = [];
foreach ($modules as $m) {
    foreach ($m['lessons'] as $l) {
        $l['module_title'] = field_loc($m, 'title');
        $allLessons[] = $l;
    }
}

$doneCount = 0;
foreach ($allLessons as $l) {
    if (in_array((int) $l['id'], $completed, true)) $doneCount++;
}
$totalLessons = count($allLessons);
$pct = $totalLessons > 0 ? (int) round(($doneCount / $totalLessons) * 100) : 0;

$reqLessonId = (int) ($_GET['lesson'] ?? ($allLessons[0]['id'] ?? 0));
$activeIndex = 0;
foreach ($allLessons as $idx => $l) {
    if ((int) $l['id'] === $reqLessonId) {
        $activeIndex = $idx;
        break;
    }
}
$activeLesson = $allLessons[$activeIndex] ?? null;
$prevLesson   = $activeIndex > 0 ? $allLessons[$activeIndex - 1] : null;
$nextLesson   = $activeIndex < ($totalLessons - 1) ? $allLessons[$activeIndex + 1] : null;

$safeZoom = $activeEnroll ? safe_http_url($activeEnroll['zoom_link'] ?? null) : null;
$safeWa   = $activeEnroll ? safe_http_url($activeEnroll['whatsapp_link'] ?? null) : null;

$activePage = 'portal';
$pageTitle  = 'স্টুডেন্ট ক্লাসরুম';
$pageRobots = 'noindex, nofollow';
$csrf       = fbedu_csrf_token();
require __DIR__ . '/includes/header.php';
?>

<section class="sec">
    <div class="wrap">
        <div class="portal-head">
            <div>
                <span class="eyebrow-pill">Student Portal</span>
                <h1>স্বাগতম, <span class="tone-muted"><?= e($user['name']) ?></span></h1>
                <p>আপনার ব্যাচের লাইভ Zoom লিংক, WhatsApp গ্রুপ, রেকর্ডেড ক্লাস ও প্র্যাকটিস ল্যাব এক জায়গায়।</p>
            </div>
            <div class="actions" style="margin-top:0;">
                <a href="abacus.php" class="btn btn-ghost btn-sm">3D Abacus Lab</a>
                <a href="index.php#practice-pad" class="btn btn-ghost btn-sm">খাতা প্র্যাকটিস</a>
                <a href="logout.php" class="btn btn-dark btn-sm" id="logoutBtn">Logout</a>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="<?= $flash['type'] === 'err' ? 'err-box' : 'admin-ok' ?>" role="status"><?= e($flash['msg']) ?></div>
        <?php endif; ?>

        <?php if (empty($enrollments)): ?>
            <div class="notice">
                এখনো কোনো অ্যাপ্রুভড কোর্স নেই। <a href="courses.php" style="color:var(--ink);font-weight:700;text-decoration:underline;">কোর্স দেখুন ও ভর্তি হোন</a>
            </div>
        <?php else: ?>
            <?php if (count($enrollments) > 1): ?>
                <div class="chips" style="margin-bottom:1.25rem;">
                    <?php foreach ($enrollments as $en): ?>
                        <a href="portal.php?course=<?= (int) $en['course_id'] ?>" class="chip<?= ((int) $en['course_id'] === (int) $activeEnroll['course_id']) ? ' active' : '' ?>">
                            <?= e(field_loc($en, 'title')) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Live Class & Batch Action Strip -->
            <div class="grid-3" style="margin-bottom:1.75rem;">
                <div class="card">
                    <span class="meta-tag">লাইভ ক্লাস</span>
                    <h3><?= e(field_loc($activeEnroll, 'batch') ?: field_loc($activeEnroll, 'title')) ?></h3>
                    <p><?= e(field_loc($activeEnroll, 'schedule') ?: 'সময়সূচি শীঘ্রই যুক্ত হবে') ?></p>
                    <div class="actions" style="margin-top:1rem;">
                        <?php if ($safeZoom): ?>
                            <a href="<?= e($safeZoom) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-sm" id="portalZoomLink">Join Zoom Class</a>
                        <?php else: ?>
                            <span class="pill-tag muted">লিংক শীঘ্রই যুক্ত হবে</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <span class="meta-tag">খাতা রিভিউ ও সাপোর্ট</span>
                    <h3>ব্যাচ WhatsApp গ্রুপ</h3>
                    <p>প্রতিদিনের অনুশীলন খাতার ছবি গ্রুপে পাঠিয়ে শিক্ষিকার ফিডব্যাক নিন।</p>
                    <div class="actions" style="margin-top:1rem;">
                        <?php if ($safeWa): ?>
                            <a href="<?= e($safeWa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-sm" id="portalWaLink">WhatsApp গ্রুপ</a>
                        <?php else: ?>
                            <a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-sm">WhatsApp সাপোর্ট</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <span class="meta-tag">কোর্স প্রোগ্রেস</span>
                    <h3><?= bn_digits($pct) ?>% সম্পন্ন</h3>
                    <p><?= bn_digits($doneCount) ?> / <?= bn_digits($totalLessons) ?> টি রেকর্ডেড ক্লাস দেখা হয়েছে</p>
                    <div class="prog-track" aria-label="Course progress">
                        <div class="prog-fill" style="width:<?= $pct ?>%;"></div>
                    </div>
                </div>
            </div>

            <!-- Module-by-Module Video Classroom -->
            <div class="video-lab-grid">
                <div class="video-player-card">
                    <?php $embed = $activeLesson ? youtube_embed_url($activeLesson['video_url']) : null; ?>
                    <div class="video-aspect">
                        <?php if ($embed): ?>
                            <iframe src="<?= e($embed) ?>" title="<?= e(field_loc($activeLesson, 'title')) ?>" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        <?php else: ?>
                            <div class="video-placeholder">
                                <strong>এই ক্লাসের রেকর্ডিং এখনো আপলোড হয়নি</strong>
                                <p>লাইভ Zoom ক্লাস শেষ হলেই এখানে রেকর্ডিং যুক্ত করা হবে।</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($activeLesson):
                        $isDone = in_array((int) $activeLesson['id'], $completed, true);
                    ?>
                        <div class="video-now-playing">
                            <div>
                                <small style="color:var(--muted);display:block;"><?= e($activeLesson['module_title']) ?></small>
                                <strong><?= e(field_loc($activeLesson, 'title')) ?></strong>
                            </div>
                            <div class="lesson-nav-actions">
                                <?php if ($prevLesson): ?>
                                    <a href="portal.php?course=<?= (int) $activeEnroll['course_id'] ?>&lesson=<?= (int) $prevLesson['id'] ?>" class="btn btn-ghost btn-sm">আগের ক্লাস</a>
                                <?php endif; ?>
                                <form method="post" action="portal.php">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="course_id" value="<?= (int) $activeEnroll['course_id'] ?>">
                                    <input type="hidden" name="toggle_lesson_id" value="<?= (int) $activeLesson['id'] ?>">
                                    <button type="submit" class="btn <?= $isDone ? 'btn-wa' : 'btn-dark' ?> btn-sm" id="toggleCompleteBtn">
                                        <?= $isDone ? '✓ সম্পন্ন হয়েছে' : 'সম্পন্ন চিহ্নিত করুন' ?>
                                    </button>
                                </form>
                                <?php if ($nextLesson): ?>
                                    <a href="portal.php?course=<?= (int) $activeEnroll['course_id'] ?>&lesson=<?= (int) $nextLesson['id'] ?>" class="btn btn-ghost btn-sm">পরের ক্লাস</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Module Playlist Sidebar -->
                <div class="video-playlist">
                    <h3 style="margin-bottom:0.75rem;">রেকর্ডেড মডিউলসমূহ</h3>
                    <?php foreach ($modules as $m): ?>
                        <div class="mod-group">
                            <div class="mod-group-title"><?= e(field_loc($m, 'title')) ?></div>
                            <?php foreach ($m['lessons'] as $l):
                                $done = in_array((int) $l['id'], $completed, true);
                                $isCur = $activeLesson && (int) $activeLesson['id'] === (int) $l['id'];
                            ?>
                                <a href="portal.php?course=<?= (int) $activeEnroll['course_id'] ?>&lesson=<?= (int) $l['id'] ?>" class="v-item<?= $isCur ? ' active' : '' ?>">
                                    <span class="v-num<?= $done ? ' done' : '' ?>"><?= $done ? '✓' : '▶' ?></span>
                                    <span class="v-meta">
                                        <strong><?= e(field_loc($l, 'title')) ?></strong>
                                        <small><?= bn_digits((int) $l['duration_min']) ?> মি. <?= !empty($l['video_url']) ? '· ভিডিও' : '· আসন্ন' ?></small>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Student Account Password Security -->
        <div class="card" id="account-security" style="margin-top:2rem;">
            <details>
                <summary class="sec-summary">অ্যাকাউন্ট পাসওয়ার্ড পরিবর্তন করুন</summary>
                <form method="post" action="portal.php" class="adm-form" style="margin-top:1rem;max-width:460px;">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="change_student_password">
                    <label class="fld">
                        <span>বর্তমান পাসওয়ার্ড</span>
                        <input type="password" name="current_password" required placeholder="বর্তমান পাসওয়ার্ড দিন">
                    </label>
                    <label class="fld">
                        <span>নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)</span>
                        <input type="password" name="new_password" minlength="6" required placeholder="নতুন পাসওয়ার্ড লিখুন">
                    </label>
                    <button type="submit" class="btn btn-dark btn-sm" style="justify-self:start;">পাসওয়ার্ড আপডেট করুন</button>
                </form>
            </details>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
