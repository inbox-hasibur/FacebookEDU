<?php
require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

$admin = require_admin();
$tab   = $_GET['tab'] ?? 'admissions';
if (!in_array($tab, ['admissions', 'batches', 'videos', 'courses'], true)) {
    $tab = 'admissions';
}

// Handle Admin POST Actions (CSRF-protected + PRG flash messages)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!fbedu_verify_csrf($_POST['csrf_token'] ?? null)) {
        $_SESSION['admin_flash'] = ['type' => 'err', 'msg' => 'Invalid security token.'];
    } else {
        $act = $_POST['action'] ?? '';

        if ($act === 'approve_enrollment') {
            $res = db_approve_enrollment((int) ($_POST['enrollment_id'] ?? 0));
            if ($res['ok']) {
                $_SESSION['admin_flash'] = [
                    'type'      => 'ok',
                    'msg'       => "ভর্তি অ্যাপ্রুভ হয়েছে ({$res['ref']} · {$res['student']})।",
                    'phone'     => $res['phone'],
                    'student'   => $res['student'],
                    'temp_pass' => $res['temp_pass'],
                ];
            }
            $tab = 'admissions';
        } elseif ($act === 'reject_enrollment') {
            db_reject_enrollment((int) ($_POST['enrollment_id'] ?? 0));
            $_SESSION['admin_flash'] = ['type' => 'ok', 'msg' => 'আবেদনটি বাতিল (Rejected) করা হয়েছে।'];
            $tab = 'admissions';
        } elseif ($act === 'update_batch') {
            db_update_batch(
                (int) ($_POST['batch_id'] ?? 0),
                trim((string) ($_POST['schedule_bn'] ?? '')),
                trim((string) ($_POST['zoom_link'] ?? '')),
                trim((string) ($_POST['whatsapp_link'] ?? '')),
                isset($_POST['is_open']) ? 1 : 0
            );
            $_SESSION['admin_flash'] = ['type' => 'ok', 'msg' => 'ব্যাচের Zoom ও WhatsApp লিংক আপডেট হয়েছে!'];
            $tab = 'batches';
        } elseif ($act === 'add_module') {
            $cid = (int) ($_POST['course_id'] ?? 0);
            $tbn = trim((string) ($_POST['title_bn'] ?? ''));
            if ($cid > 0 && $tbn !== '') {
                db_add_module($cid, $tbn, trim((string) ($_POST['title_en'] ?? '')));
                $_SESSION['admin_flash'] = ['type' => 'ok', 'msg' => 'নতুন মডিউল যুক্ত হয়েছে!'];
            }
            $tab = 'videos';
        } elseif ($act === 'add_lesson') {
            $mid = (int) ($_POST['module_id'] ?? 0);
            $tbn = trim((string) ($_POST['title_bn'] ?? ''));
            if ($mid > 0 && $tbn !== '') {
                db_add_lesson(
                    $mid,
                    $tbn,
                    trim((string) ($_POST['title_en'] ?? '')),
                    (int) ($_POST['duration_min'] ?? 30),
                    trim((string) ($_POST['video_url'] ?? '')),
                    isset($_POST['is_free_preview']) ? 1 : 0
                );
                $_SESSION['admin_flash'] = ['type' => 'ok', 'msg' => 'নতুন ভিডিও লেসন যুক্ত হয়েছে!'];
            }
            $tab = 'videos';
        } elseif ($act === 'create_batch') {
            $cid = (int) ($_POST['course_id'] ?? 0);
            $nb  = trim((string) ($_POST['name_bn'] ?? ''));
            $sb  = trim((string) ($_POST['schedule_bn'] ?? ''));
            if ($cid > 0 && $nb !== '' && $sb !== '') {
                db_create_batch(
                    $cid,
                    $nb,
                    $sb,
                    trim((string) ($_POST['start_date'] ?? 'শীঘ্রই')),
                    (int) ($_POST['max_seats'] ?? 15),
                    trim((string) ($_POST['zoom_link'] ?? '')),
                    trim((string) ($_POST['whatsapp_link'] ?? ''))
                );
                $_SESSION['admin_flash'] = ['type' => 'ok', 'msg' => 'নতুন ব্যাচ তৈরি হয়েছে!'];
            }
            $tab = 'batches';
        } elseif ($act === 'update_course') {
            db_update_course_fee(
                (int) ($_POST['course_id'] ?? 0),
                (int) ($_POST['fee_bdt'] ?? 0),
                trim((string) ($_POST['duration_bn'] ?? ''))
            );
            $_SESSION['admin_flash'] = ['type' => 'ok', 'msg' => 'কোর্সের ফি ও মেয়াদ আপডেট হয়েছে!'];
            $tab = 'courses';
        } elseif ($act === 'change_password') {
            $newPass = trim((string) ($_POST['new_password'] ?? ''));
            if (strlen($newPass) < 6) {
                $_SESSION['admin_flash'] = ['type' => 'err', 'msg' => 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।'];
            } else {
                db_change_password((int) $admin['id'], $newPass);
                $_SESSION['admin_flash'] = ['type' => 'ok', 'msg' => 'আপনার অ্যাডমিন পাসওয়ার্ড সফলভাবে পরিবর্তন হয়েছে!'];
            }
            $tab = 'courses';
        }
    }

    $cidParam = !empty($_POST['course_id']) && $tab === 'videos' ? '&course=' . (int) $_POST['course_id'] : '';
    header("Location: admin.php?tab={$tab}{$cidParam}");
    exit;
}

$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

$enrollments = db_all_enrollments();
$batches     = db_all_batches();
$courses     = db_courses(null, null, 'default', true);

$pendingCount  = count(array_filter($enrollments, fn($x) => $x['status'] === 'pending'));
$approvedCount = count(array_filter($enrollments, fn($x) => $x['status'] === 'approved'));
$openBatches   = count(array_filter($batches, fn($x) => (int) $x['is_open'] === 1));

$selectedCourseId = (int) ($_GET['course'] ?? ($courses[0]['id'] ?? 1));
$courseModules    = db_course_modules($selectedCourseId);

$activePage = 'portal';
$pageTitle  = 'শিক্ষিকা অ্যাডমিন প্যানেল';
$csrf       = fbedu_csrf_token();
require __DIR__ . '/includes/header.php';
?>

<section class="sec">
    <div class="wrap">
        <div class="portal-head">
            <div>
                <h1>অ্যাডমিন <span class="tone-muted">ড্যাশবোর্ড</span></h1>
                <p>ভর্তি অ্যাপ্রুভ, ডেইলি Zoom/WhatsApp লিংক আপডেট এবং রেকর্ডেড ভিডিও মডিউল পরিচালনা করুন।</p>
            </div>
            <a href="logout.php" class="btn btn-ghost btn-sm" id="adminLogoutBtn">লগআউট</a>
        </div>

        <!-- Quick Stats -->
        <div class="grid-4" style="margin-bottom:1.5rem;">
            <div class="stat-card"><span>অপেক্ষমাণ ভর্তি</span><strong><?= bn_digits($pendingCount) ?></strong></div>
            <div class="stat-card"><span>অ্যাপ্রুভড শিক্ষার্থী</span><strong><?= bn_digits($approvedCount) ?></strong></div>
            <div class="stat-card"><span>চলমান ব্যাচ</span><strong><?= bn_digits($openBatches) ?></strong></div>
            <div class="stat-card"><span>মোট কোর্স</span><strong><?= bn_digits(count($courses)) ?></strong></div>
        </div>

        <!-- Flash Feedback + Auto-Created Student Login Share Card -->
        <?php if ($flash): ?>
            <div class="<?= $flash['type'] === 'err' ? 'err-box' : 'admin-ok' ?>" id="adminFlashBox">
                <strong><?= e($flash['msg']) ?></strong>
                <?php if (!empty($flash['phone'])): ?>
                    <div style="margin-top:0.45rem;font-size:0.86rem;">
                        পোর্টাল লগইন: <code><?= e($flash['phone']) ?></code>
                        <?php if (!empty($flash['temp_pass'])): ?>
                            · অস্থায়ী পাসওয়ার্ড: <code><?= e($flash['temp_pass']) ?></code>
                        <?php else: ?>
                            · (আগের একাউন্টের সাথে যুক্ত হয়েছে)
                        <?php endif; ?>
                    </div>
                    <?php
                    $waLoginMsg = "Assalamu Alaikum! {$flash['student']}-এর ভর্তি কনফার্ম হয়েছে।\nStudent Portal লগইন:\nPhone: {$flash['phone']}"
                        . (!empty($flash['temp_pass']) ? "\nPassword: {$flash['temp_pass']}" : "\n(আপনার আগের পাসওয়ার্ড দিয়ে লগইন করুন)")
                        . "\nপোর্টালে গিয়ে Zoom লাইভ লিংক ও রেকর্ডেড ক্লাস দেখতে পারবেন।";
                    $studentWa = 'https://wa.me/' . preg_replace('/\D+/', '', (str_starts_with($flash['phone'], '0') ? '88' . $flash['phone'] : $flash['phone'])) . '?text=' . rawurlencode($waLoginMsg);
                    ?>
                    <a href="<?= e($studentWa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-sm" style="margin-top:0.65rem;">WhatsApp-এ লগইন তথ্য পাঠান</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Admin Navigation Tabs -->
        <div class="lab-tabs">
            <a href="admin.php?tab=admissions" class="lab-tab<?= $tab === 'admissions' ? ' active' : '' ?>" id="adminTabAdmissions">ভর্তি আবেদন (<?= bn_digits($pendingCount) ?>)</a>
            <a href="admin.php?tab=batches" class="lab-tab<?= $tab === 'batches' ? ' active' : '' ?>" id="adminTabBatches">Zoom ও ব্যাচ লিংক</a>
            <a href="admin.php?tab=videos" class="lab-tab<?= $tab === 'videos' ? ' active' : '' ?>" id="adminTabVideos">মডিউল ও ভিডিও</a>
            <a href="admin.php?tab=courses" class="lab-tab<?= $tab === 'courses' ? ' active' : '' ?>" id="adminTabCourses">কোর্স ফি</a>
        </div>

        <!-- ==================== TAB 1: ADMISSIONS ==================== -->
        <?php if ($tab === 'admissions'): ?>
            <div class="admin-list">
                <?php foreach ($enrollments as $en): ?>
                    <div class="admin-row">
                        <div>
                            <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                                <strong><?= e($en['student_name']) ?></strong>
                                <span class="pill-tag <?= $en['status'] === 'approved' ? '' : ($en['status'] === 'rejected' ? 'muted' : 'fee') ?>">
                                    <?= e(strtoupper($en['status'])) ?>
                                </span>
                                <small style="color:var(--muted);"><?= e($en['reference_code']) ?></small>
                            </div>
                            <p style="font-size:0.86rem;margin-top:0.25rem;">
                                <?= e($en['title_bn']) ?> · <?= e($en['batch_bn'] ?: 'No Batch') ?> · <?= e($en['student_class']) ?>
                            </p>
                            <small style="color:var(--muted);">
                                অভিভাবক: <?= e($en['guardian_name']) ?> · ফোন: <?= e($en['phone']) ?> ·
                                <?= strtoupper(e($en['payment_method'])) ?>
                                <?= $en['trx_id'] ? ' · TrxID: ' . e($en['trx_id']) : '' ?>
                                · <?= e(fmt_fee((int) $en['amount_bdt'])) ?>
                            </small>
                        </div>

                        <?php if ($en['status'] === 'pending'): ?>
                            <div class="admin-row-actions">
                                <form method="post" action="admin.php?tab=admissions">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="action" value="approve_enrollment">
                                    <input type="hidden" name="enrollment_id" value="<?= (int) $en['id'] ?>">
                                    <button type="submit" class="btn btn-wa btn-sm" id="approveBtn<?= (int) $en['id'] ?>">✓ Approve</button>
                                </form>
                                <form method="post" action="admin.php?tab=admissions">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="action" value="reject_enrollment">
                                    <input type="hidden" name="enrollment_id" value="<?= (int) $en['id'] ?>">
                                    <button type="submit" class="btn btn-ghost btn-sm">✕ Reject</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

        <!-- ==================== TAB 2: BATCHES (ZOOM & WHATSAPP LINKS) ==================== -->
        <?php elseif ($tab === 'batches'): ?>
            <div class="admin-list">
                <form method="post" action="admin.php?tab=batches" class="card" style="gap:0.75rem;">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="create_batch">
                    <h3>+ নতুন ব্যাচ চালু করুন</h3>
                    <div class="grid-3">
                        <label class="fld">
                            <span>কোর্স</span>
                            <select name="course_id" required>
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= (int) $c['id'] ?>"><?= e($c['title_bn']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="fld">
                            <span>ব্যাচের নাম</span>
                            <input type="text" name="name_bn" required placeholder="যেমন: হ্যান্ডরাইটিং ব্যাচ #১৪">
                        </label>
                        <label class="fld">
                            <span>সময়সূচি</span>
                            <input type="text" name="schedule_bn" required placeholder="শনি – বুধ · সন্ধ্যা ৭টা">
                        </label>
                        <label class="fld">
                            <span>শুরুর তারিখ</span>
                            <input type="text" name="start_date" value="আগামী সোমবার">
                        </label>
                        <label class="fld">
                            <span>মোট সিট</span>
                            <input type="number" name="max_seats" value="15" min="1" max="200">
                        </label>
                        <label class="fld">
                            <span>Zoom Link (ঐচ্ছিক)</span>
                            <input type="url" name="zoom_link" placeholder="https://zoom.us/j/...">
                        </label>
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm" style="align-self:start;">ব্যাচ তৈরি করুন</button>
                </form>

                <?php foreach ($batches as $b): ?>
                    <form method="post" action="admin.php?tab=batches" class="card" style="gap:0.75rem;">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="update_batch">
                        <input type="hidden" name="batch_id" value="<?= (int) $b['id'] ?>">

                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
                            <div>
                                <span class="meta-tag"><?= e($b['course_bn']) ?></span>
                                <h3><?= e($b['name_bn']) ?></h3>
                            </div>
                            <span class="seat-pill"><?= bn_digits((int) $b['enrolled_count']) ?> / <?= bn_digits((int) $b['max_seats']) ?> সিট</span>
                        </div>

                        <div class="grid-3">
                            <label class="fld">
                                <span>সময়সূচি</span>
                                <input type="text" name="schedule_bn" value="<?= e($b['schedule_bn']) ?>" required>
                            </label>
                            <label class="fld">
                                <span>Daily Zoom Link</span>
                                <input type="url" name="zoom_link" value="<?= e($b['zoom_link'] ?? '') ?>" placeholder="https://zoom.us/j/...">
                            </label>
                            <label class="fld">
                                <span>Batch WhatsApp Group Link</span>
                                <input type="url" name="whatsapp_link" value="<?= e($b['whatsapp_link'] ?? '') ?>" placeholder="https://chat.whatsapp.com/...">
                            </label>
                        </div>

                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;">
                            <label style="display:inline-flex;align-items:center;gap:0.45rem;font-size:0.84rem;font-weight:600;cursor:pointer;">
                                <input type="checkbox" name="is_open" value="1"<?= (int) $b['is_open'] === 1 ? ' checked' : '' ?>> ভর্তি চালু আছে
                            </label>
                            <button type="submit" class="btn btn-dark btn-sm">সেভ করুন</button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>

        <!-- ==================== TAB 3: MODULES & RECORDED VIDEOS ==================== -->
        <?php elseif ($tab === 'videos'): ?>
            <div class="chips" style="margin-bottom:1.25rem;">
                <?php foreach ($courses as $c): ?>
                    <a href="admin.php?tab=videos&course=<?= (int) $c['id'] ?>" class="chip<?= ((int) $c['id'] === $selectedCourseId) ? ' active' : '' ?>">
                        <?= e($c['title_bn']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="grid-2" style="align-items:start;">
                <!-- Existing Modules & Lessons -->
                <div class="admin-list">
                    <?php foreach ($courseModules as $m): ?>
                        <div class="card">
                            <h3><?= e($m['title_bn']) ?></h3>
                            <ul class="lesson-list" style="margin-top:0.65rem;">
                                <?php foreach ($m['lessons'] as $idx => $l): ?>
                                    <li>
                                        <span><strong><?= bn_digits($idx + 1) ?>.</strong> <?= e($l['title_bn']) ?></span>
                                        <span class="lesson-dur"><?= !empty($l['video_url']) ? '▶ ভিডিও যুক্ত' : 'ভিডিও নেই' ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Add Lesson & Add Module Forms -->
                <div class="admin-list">
                    <form method="post" action="admin.php?tab=videos" class="card adm-form" id="addLessonForm">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="add_lesson">
                        <input type="hidden" name="course_id" value="<?= $selectedCourseId ?>">
                        <h3>+ নতুন রেকর্ডেড ভিডিও ক্লাস যুক্ত করুন</h3>

                        <label class="fld">
                            <span>মডিউল নির্বাচন</span>
                            <select name="module_id" required>
                                <?php foreach ($courseModules as $m): ?>
                                    <option value="<?= (int) $m['id'] ?>"><?= e($m['title_bn']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="fld">
                            <span>ক্লাসের শিরোনাম (বাংলা)</span>
                            <input type="text" name="title_bn" id="newLessonTitle" required placeholder="যেমন: ক্লাস ৩ — বাংলা যুক্তবর্ণ প্র্যাকটিস">
                        </label>
                        <label class="fld">
                            <span>Unlisted YouTube লিংক</span>
                            <input type="url" name="video_url" id="newLessonUrl" placeholder="https://youtu.be/... বা youtube.com/watch?v=...">
                        </label>
                        <label class="fld">
                            <span>সময় (মিনিট)</span>
                            <input type="number" name="duration_min" value="30" min="5" max="180">
                        </label>
                        <label style="display:inline-flex;align-items:center;gap:0.45rem;font-size:0.84rem;font-weight:600;">
                            <input type="checkbox" name="is_free_preview" value="1"> ফ্রি ডেমো ক্লাস হিসেবে দেখান
                        </label>
                        <button type="submit" class="btn btn-dark btn-sm" id="addLessonBtn">ভিডিও লেসন সেভ করুন</button>
                    </form>

                    <form method="post" action="admin.php?tab=videos" class="card adm-form">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="add_module">
                        <input type="hidden" name="course_id" value="<?= $selectedCourseId ?>">
                        <h3>+ নতুন মডিউল তৈরি করুন</h3>
                        <label class="fld">
                            <span>মডিউলের নাম</span>
                            <input type="text" name="title_bn" required placeholder="যেমন: মডিউল ৫: ফাইনাল রিভিশন">
                        </label>
                        <button type="submit" class="btn btn-ghost btn-sm">মডিউল যুক্ত করুন</button>
                    </form>
                </div>
            </div>

        <!-- ==================== TAB 4: COURSES FEE & SECURITY ==================== -->
        <?php elseif ($tab === 'courses'): ?>
            <div class="admin-list">
                <?php foreach ($courses as $c): ?>
                    <form method="post" action="admin.php?tab=courses" class="card" style="gap:0.75rem;">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                        <input type="hidden" name="action" value="update_course">
                        <input type="hidden" name="course_id" value="<?= (int) $c['id'] ?>">
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
                            <h3><?= e($c['title_bn']) ?></h3>
                            <span class="pill-tag muted"><?= e($c['slug']) ?></span>
                        </div>
                        <div class="grid-2" style="gap:0.85rem;">
                            <label class="fld">
                                <span>কোর্স ফি (BDT ৳)</span>
                                <input type="number" name="fee_bdt" value="<?= (int) $c['fee_bdt'] ?>" min="0" required>
                            </label>
                            <label class="fld">
                                <span>মেয়াদ</span>
                                <input type="text" name="duration_bn" value="<?= e($c['duration_bn']) ?>" required>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-dark btn-sm" style="align-self:start;">আপডেট করুন</button>
                    </form>
                <?php endforeach; ?>

                <form method="post" action="admin.php?tab=courses" class="card" style="gap:0.75rem;">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <input type="hidden" name="action" value="change_password">
                    <h3>🔐 অ্যাডমিন পাসওয়ার্ড পরিবর্তন করুন</h3>
                    <p style="font-size:0.86rem;">লাইভে যাওয়ার পর ডিফল্ট <code>admin123</code> পাসওয়ার্ড পরিবর্তন করে নিজের নিরাপদ পাসওয়ার্ড সেট করুন।</p>
                    <label class="fld" style="max-width:340px;">
                        <span>নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)</span>
                        <input type="password" name="new_password" minlength="6" required placeholder="নতুন পাসওয়ার্ড লিখুন">
                    </label>
                    <button type="submit" class="btn btn-wa btn-sm" style="align-self:start;">পাসওয়ার্ড আপডেট করুন</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
