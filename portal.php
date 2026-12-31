<?php
require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

$user = require_login();
if ($user['role'] === 'admin') {
    header('Location: admin.php');
    exit;
}

$ptab = $_GET['ptab'] ?? 'classroom';
if (!in_array($ptab, ['classroom', 'schedule', 'account'], true)) {
    $ptab = 'classroom';
}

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
        header("Location: portal.php?ptab=classroom&course={$redirectCourse}&lesson={$redirectLesson}");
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
        header('Location: portal.php?ptab=account');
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
$pageTitle  = 'স্টুডেন্ট ড্যাশবোর্ড';
$pageRobots = 'noindex, nofollow';
$csrf       = fbedu_csrf_token();
require __DIR__ . '/includes/header.php';
?>

<section class="sec dash-sec">
    <div class="wrap">
        <div class="dash-shell">
            <!-- Student Workspace Sidebar -->
            <aside class="dash-side">
                <div class="dash-profile">
                    <div class="dash-avatar"><?= e(mb_substr($user['name'], 0, 1)) ?></div>
                    <div>
                        <strong><?= e($user['name']) ?></strong>
                        <span><?= e($user['phone']) ?></span>
                    </div>
                </div>

                <nav class="dash-nav" aria-label="Student Dashboard Navigation">
                    <a href="portal.php?ptab=classroom<?= $activeEnroll ? '&course=' . (int) $activeEnroll['course_id'] : '' ?>" class="<?= $ptab === 'classroom' ? 'active' : '' ?>">ক্লাসরুম ও ভিডিও</a>
                    <a href="portal.php?ptab=schedule<?= $activeEnroll ? '&course=' . (int) $activeEnroll['course_id'] : '' ?>" class="<?= $ptab === 'schedule' ? 'active' : '' ?>">লাইভ রুটিন ও গ্রুপ</a>
                    <a href="portal.php?ptab=account" class="<?= $ptab === 'account' ? 'active' : '' ?>">অ্যাকাউন্ট ও পাসওয়ার্ড</a>
                </nav>

                <div class="dash-side-tools">
                    <span class="dash-side-lbl">প্র্যাকটিস টুলস</span>
                    <a href="abacus.php">Soroban &amp; Hand Abacus</a>
                    <a href="index.php#practice-pad">হাতের লেখা প্র্যাকটিস খাতা</a>
                    <a href="blog.php">ব্লগ ও ফ্রি ভিডিও</a>
                    <a href="logout.php" class="dash-logout" id="logoutBtn">Logout</a>
                </div>
            </aside>

            <!-- Main Student Workspace -->
            <div class="dash-main">
                <div class="dash-head">
                    <div>
                        <h1>স্টুডেন্ট <span class="tone-muted">ড্যাশবোর্ড</span></h1>
                        <p>লাইভ Zoom ক্লাস, ব্যাচ WhatsApp গ্রুপ ও রেকর্ডেড ভিডিও মডিউল।</p>
                    </div>
                    <?php if ($safeZoom): ?>
                        <a href="<?= e($safeZoom) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-brand btn-sm" id="portalZoomLink">Join Zoom Class</a>
                    <?php endif; ?>
                </div>

                <?php if ($flash): ?>
                    <div class="<?= $flash['type'] === 'err' ? 'err-box' : 'admin-ok' ?>" role="status"><?= e($flash['msg']) ?></div>
                <?php endif; ?>

                <?php if ($ptab === 'account'): ?>
                    <div class="dash-panel">
                        <h3>অ্যাকাউন্ট তথ্য</h3>
                        <div class="grid-2" style="margin-top:0.85rem;gap:0.85rem;">
                            <div class="stat-card"><span>শিক্ষার্থীর নাম</span><strong style="font-size:1.1rem;"><?= e($user['name']) ?></strong></div>
                            <div class="stat-card"><span>লগইন মোবাইল নম্বর</span><strong style="font-size:1.1rem;"><?= e($user['phone']) ?></strong></div>
                        </div>

                        <hr class="dash-hr">

                        <h3>পাসওয়ার্ড পরিবর্তন করুন</h3>
                        <p style="font-size:0.88rem;margin-top:0.3rem;">প্রথমবার লগইন করলে অস্থায়ী পাসওয়ার্ড পাল্টে নিজের নিরাপদ পাসওয়ার্ড সেট করে নিন।</p>
                        <form method="post" action="portal.php?ptab=account" class="adm-form" style="margin-top:1rem;max-width:440px;">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <input type="hidden" name="action" value="change_student_password">
                            <label class="fld">
                                <span>বর্তমান পাসওয়ার্ড</span>
                                <input type="password" name="current_password" required placeholder="বর্তমান পাসওয়ার্ড">
                            </label>
                            <label class="fld">
                                <span>নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)</span>
                                <input type="password" name="new_password" minlength="6" required placeholder="নতুন পাসওয়ার্ড">
                            </label>
                            <button type="submit" class="btn btn-brand btn-sm" style="justify-self:start;">পাসওয়ার্ড আপডেট করুন</button>
                        </form>
                    </div>

                <?php elseif (empty($enrollments)): ?>
                    <div class="dash-panel">
                        <h3>এখনো কোনো অ্যাপ্রুভড কোর্স নেই</h3>
                        <p style="margin-top:0.35rem;">ভর্তি আবেদন কনফার্ম হলেই আপনার ব্যাচের Zoom লিংক ও রেকর্ডেড ভিডিও এখানে চালু হবে।</p>
                        <div class="actions">
                            <a href="courses.php" class="btn btn-brand btn-sm">কোর্স দেখুন ও ভর্তি হোন</a>
                            <a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm">WhatsApp সাপোর্ট</a>
                        </div>
                    </div>

                <?php else: ?>
                    <?php if (count($enrollments) > 1): ?>
                        <div class="chips" style="margin-top:0;margin-bottom:1.1rem;">
                            <?php foreach ($enrollments as $en): ?>
                                <a href="portal.php?ptab=<?= e($ptab) ?>&course=<?= (int) $en['course_id'] ?>" class="chip<?= ((int) $en['course_id'] === (int) $activeEnroll['course_id']) ? ' active' : '' ?>">
                                    <?= e(field_loc($en, 'title')) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Student KPI Strip -->
                    <div class="grid-3" style="margin-bottom:1.25rem;">
                        <div class="stat-card">
                            <span>চলমান ব্যাচ</span>
                            <strong style="font-size:1.05rem;"><?= e(field_loc($activeEnroll, 'batch') ?: field_loc($activeEnroll, 'title')) ?></strong>
                            <small class="stat-sub"><?= e(field_loc($activeEnroll, 'schedule') ?: 'সময়সূচি শীঘ্রই') ?></small>
                        </div>
                        <div class="stat-card">
                            <span>কোর্স প্রোগ্রেস</span>
                            <strong><?= bn_digits($pct) ?>%</strong>
                            <div class="prog-track"><div class="prog-fill" style="width:<?= $pct ?>%;"></div></div>
                        </div>
                        <div class="stat-card">
                            <span>সম্পন্ন ক্লাস</span>
                            <strong><?= bn_digits($doneCount) ?> / <?= bn_digits($totalLessons) ?></strong>
                            <small class="stat-sub">রেকর্ডেড মডিউল লেসন</small>
                        </div>
                    </div>

                    <?php if ($ptab === 'schedule'): ?>
                        <div class="grid-2" style="align-items:stretch;">
                            <div class="dash-panel">
                                <span class="meta-tag">লাইভ ক্লাস</span>
                                <h3><?= e(field_loc($activeEnroll, 'batch') ?: field_loc($activeEnroll, 'title')) ?></h3>
                                <p style="margin-top:0.35rem;"><?= e(field_loc($activeEnroll, 'schedule') ?: 'সময়সূচি শীঘ্রই যুক্ত হবে') ?></p>
                                <div class="actions">
                                    <?php if ($safeZoom): ?>
                                        <a href="<?= e($safeZoom) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-brand btn-sm">Zoom লাইভ ক্লাসে জয়েন করুন</a>
                                    <?php else: ?>
                                        <span class="pill-tag muted">Zoom লিংক শীঘ্রই যুক্ত হবে</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="dash-panel">
                                <span class="meta-tag">খাতা চেক ও কমিউনিটি</span>
                                <h3>ব্যাচ WhatsApp গ্রুপ</h3>
                                <p style="margin-top:0.35rem;">প্রতিদিনের অনুশীলন খাতার ছবি গ্রুপে পাঠিয়ে সরাসরি শিক্ষিকার ফিডব্যাক নিন।</p>
                                <div class="actions">
                                    <a href="<?= e($safeWa ?: wa_url()) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-sm" id="portalWaLink">WhatsApp গ্রুপে যান</a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Video Classroom -->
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
                                                <a href="portal.php?ptab=classroom&course=<?= (int) $activeEnroll['course_id'] ?>&lesson=<?= (int) $prevLesson['id'] ?>" class="btn btn-ghost btn-sm">আগের</a>
                                            <?php endif; ?>
                                            <form method="post" action="portal.php">
                                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                                <input type="hidden" name="course_id" value="<?= (int) $activeEnroll['course_id'] ?>">
                                                <input type="hidden" name="toggle_lesson_id" value="<?= (int) $activeLesson['id'] ?>">
                                                <button type="submit" class="btn <?= $isDone ? 'btn-brand' : 'btn-dark' ?> btn-sm" id="toggleCompleteBtn">
                                                    <?= $isDone ? '✓ সম্পন্ন' : 'সম্পন্ন চিহ্নিত করুন' ?>
                                                </button>
                                            </form>
                                            <?php if ($nextLesson): ?>
                                                <a href="portal.php?ptab=classroom&course=<?= (int) $activeEnroll['course_id'] ?>&lesson=<?= (int) $nextLesson['id'] ?>" class="btn btn-ghost btn-sm">পরের</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="video-playlist">
                                <h3 style="margin-bottom:0.75rem;">রেকর্ডেড মডিউল</h3>
                                <?php foreach ($modules as $m): ?>
                                    <div class="mod-group">
                                        <div class="mod-group-title"><?= e(field_loc($m, 'title')) ?></div>
                                        <?php foreach ($m['lessons'] as $l):
                                            $done = in_array((int) $l['id'], $completed, true);
                                            $isCur = $activeLesson && (int) $activeLesson['id'] === (int) $l['id'];
                                        ?>
                                            <a href="portal.php?ptab=classroom&course=<?= (int) $activeEnroll['course_id'] ?>&lesson=<?= (int) $l['id'] ?>" class="v-item<?= $isCur ? ' active' : '' ?>">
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
