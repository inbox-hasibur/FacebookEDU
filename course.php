<?php
require __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/i18n.php';

$slug   = trim((string) ($_GET['slug'] ?? 'handwriting'));
$course = db_course_by_slug($slug);

if (!$course) {
    http_response_code(404);
    header('Location: courses.php');
    exit;
}

$modules = db_course_modules((int) $course['id']);
$batches = db_course_batches((int) $course['id']);
$errors  = [];
$old     = [];

// Handle Online Admission Form Submission (CSRF-protected + PRG Redirect)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'student_name'   => trim((string) ($_POST['student_name'] ?? '')),
        'student_class'  => trim((string) ($_POST['student_class'] ?? '')),
        'guardian_name'  => trim((string) ($_POST['guardian_name'] ?? '')),
        'phone'          => trim((string) ($_POST['phone'] ?? '')),
        'batch_id'       => (int) ($_POST['batch_id'] ?? 0),
        'payment_method' => (string) ($_POST['payment_method'] ?? 'pay_later'),
        'trx_id'         => trim((string) ($_POST['trx_id'] ?? '')),
    ];

    if (!fbedu_verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = fbedu_lang() === 'bn' ? 'সিকিউরিটি টোকেন সঠিক নয়। পেজ রিলোড করে আবার চেষ্টা করুন।' : 'Invalid security token. Please reload and try again.';
    }
    if ($old['student_name'] === '' || mb_strlen($old['student_name']) < 2) {
        $errors[] = fbedu_lang() === 'bn' ? 'শিক্ষার্থীর নাম লিখুন।' : 'Please enter the student name.';
    }
    if ($old['student_class'] === '') {
        $errors[] = fbedu_lang() === 'bn' ? 'শিক্ষার্থীর ক্লাস বা বয়স লিখুন।' : 'Please enter the student class or age.';
    }
    if ($old['guardian_name'] === '') {
        $errors[] = fbedu_lang() === 'bn' ? 'অভিভাবকের নাম লিখুন।' : 'Please enter the guardian name.';
    }
    if (!preg_match('/^[0-9+\-\s]{10,18}$/', $old['phone'])) {
        $errors[] = fbedu_lang() === 'bn' ? 'সঠিক ১১ সংখ্যার মোবাইল / WhatsApp নম্বর দিন।' : 'Please enter a valid phone / WhatsApp number.';
    }
    if (!in_array($old['payment_method'], ['bkash', 'nagad', 'pay_later'], true)) {
        $old['payment_method'] = 'pay_later';
    }
    if ($old['payment_method'] !== 'pay_later' && $old['trx_id'] === '') {
        $errors[] = fbedu_lang() === 'bn' ? 'bKash বা Nagad সিলেক্ট করলে Transaction ID (TrxID) লিখুন।' : 'Please enter your bKash/Nagad Transaction ID (TrxID).';
    }

    if (empty($errors)) {
        $ref = db_create_enrollment([
            'course_id'      => (int) $course['id'],
            'batch_id'       => $old['batch_id'] ?: null,
            'student_name'   => $old['student_name'],
            'student_class'  => $old['student_class'],
            'guardian_name'  => $old['guardian_name'],
            'phone'          => $old['phone'],
            'payment_method' => $old['payment_method'],
            'trx_id'         => $old['trx_id'],
            'amount_bdt'     => (int) $course['fee_bdt'],
            'notes'          => null,
        ]);

        header('Location: course.php?slug=' . rawurlencode($course['slug']) . '&enrolled=' . rawurlencode($ref) . '#admission');
        exit;
    }
}

$enrolledRef = trim((string) ($_GET['enrolled'] ?? ''));
$enrollment  = $enrolledRef !== '' ? db_enrollment_by_ref($enrolledRef) : null;

$activePage    = 'courses';
$pageTitle     = field_loc($course, 'title');
$pageDesc      = field_loc($course, 'summary');
$pageCanonical = 'https://facebookedu.page.gd/course.php?slug=' . rawurlencode($course['slug']);
$pageOgImage   = 'https://facebookedu.page.gd/' . course_image($course['category']);
$pageSchema    = [
    '@context' => 'https://schema.org',
    '@type' => 'Course',
    'name' => $course['title_en'],
    'alternateName' => $course['title_bn'],
    'description' => $course['description_en'],
    'inLanguage' => ['bn', 'en'],
    'provider' => [
        '@type' => 'EducationalOrganization',
        'name' => 'FacebookEDU Online Academy',
        'sameAs' => 'https://facebookedu.page.gd/',
    ],
    'offers' => [
        '@type' => 'Offer',
        'price' => (string) $course['fee_bdt'],
        'priceCurrency' => 'BDT',
        'availability' => 'https://schema.org/InStock',
        'url' => $pageCanonical,
    ],
];
$csrfToken  = fbedu_csrf_token();

require __DIR__ . '/includes/header.php';
?>

<section class="sec">
    <div class="wrap">
        <a href="courses.php" class="back-link">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            <span data-i18n="back_courses"><?= e(t('back_courses')) ?></span>
        </a>

        <div class="detail-grid">
            <!-- LEFT COLUMN: Overview, Batches & Module-by-Module Syllabus -->
            <div>
                <div class="detail-cover">
                    <img src="<?= e(course_image($course['category'])) ?>" alt="<?= e(field_loc($course, 'title')) ?>">
                </div>

                <div class="detail-badges">
                    <span class="pill-tag"><?= e(field_loc($course, 'duration')) ?></span>
                    <span class="pill-tag muted"><?= e(field_loc($course, 'age_group')) ?></span>
                    <span class="pill-tag fee"><?= e(fmt_fee((int) $course['fee_bdt'], $course['billing_cycle'])) ?></span>
                </div>

                <h1 class="detail-title"><?= e(field_loc($course, 'title')) ?></h1>
                <p class="detail-desc"><?= e(field_loc($course, 'description')) ?></p>

                <!-- Open Batches -->
                <div class="detail-block">
                    <h2 class="block-h2" data-i18n="lbl_batches"><?= e(t('lbl_batches')) ?></h2>
                    <div class="batch-list">
                        <?php foreach ($batches as $b):
                            $left = max(0, (int) $b['max_seats'] - (int) $b['enrolled_count']);
                        ?>
                            <div class="batch-card">
                                <div>
                                    <strong><?= e(field_loc($b, 'name')) ?></strong>
                                    <p><?= e(field_loc($b, 'schedule')) ?></p>
                                    <small><?= fbedu_lang() === 'bn' ? 'শুরু: ' : 'Starts: ' ?><?= e($b['start_date']) ?></small>
                                </div>
                                <span class="seat-pill"><?= bn_digits($left) ?> <?= fbedu_lang() === 'bn' ? 'সিট বাকি' : 'seats left' ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Module-by-Module Syllabus Accordion -->
                <div class="detail-block">
                    <h2 class="block-h2" data-i18n="lbl_syllabus"><?= e(t('lbl_syllabus')) ?></h2>
                    <div class="faq-list">
                        <?php foreach ($modules as $idx => $mod): ?>
                            <div class="faq-item">
                                <button type="button" class="faq-btn" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>" aria-controls="modPanel<?= $mod['id'] ?>" id="modBtn<?= $mod['id'] ?>">
                                    <span><?= e(field_loc($mod, 'title')) ?></span>
                                    <span class="mod-count"><?= bn_digits(count($mod['lessons'])) ?> <?= fbedu_lang() === 'bn' ? 'ক্লাস' : 'lessons' ?> +</span>
                                </button>
                                <div class="faq-body" id="modPanel<?= $mod['id'] ?>" <?= $idx === 0 ? '' : 'hidden' ?>>
                                    <ul class="lesson-list">
                                        <?php foreach ($mod['lessons'] as $lIdx => $les): ?>
                                            <li>
                                                <span class="lesson-title">
                                                    <span class="lesson-num"><?= bn_digits($lIdx + 1) ?>.</span>
                                                    <?= e(field_loc($les, 'title')) ?>
                                                    <?php if ((int) $les['is_free_preview'] === 1): ?>
                                                        <em class="demo-chip" data-i18n="lbl_free_demo"><?= e(t('lbl_free_demo')) ?></em>
                                                    <?php endif; ?>
                                                </span>
                                                <span class="lesson-dur"><?= bn_digits((int) $les['duration_min']) ?> <?= fbedu_lang() === 'bn' ? 'মি.' : 'min' ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Sticky Online Admission Form / Confirmation Card -->
            <aside id="admission">
                <div class="form-card">
                    <?php if ($enrollment):
                        $waConfirmMsg = sprintf(
                            "Assalamu Alaikum! ভর্তি আবেদন কনফার্মেশন:\nRef: %s\nCourse: %s\nStudent: %s (%s)\nPhone: %s\nPayment: %s %s",
                            $enrollment['reference_code'],
                            field_loc($enrollment, 'title'),
                            $enrollment['student_name'],
                            $enrollment['student_class'],
                            $enrollment['phone'],
                            strtoupper($enrollment['payment_method']),
                            $enrollment['trx_id'] ? '(TrxID: ' . $enrollment['trx_id'] . ')' : ''
                        );
                    ?>
                        <div class="ok-box" id="admissionSuccessCard">
                            <span class="ok-badge">&#10003; <?= e($enrollment['reference_code']) ?></span>
                            <h2 data-i18n="ok_title"><?= e(t('ok_title')) ?></h2>
                            <p data-i18n="ok_sub"><?= e(t('ok_sub')) ?></p>

                            <dl class="ok-summary">
                                <div><dt><?= e(t('f_student')) ?></dt><dd><?= e($enrollment['student_name']) ?> (<?= e($enrollment['student_class']) ?>)</dd></div>
                                <?php if (!empty($enrollment['batch_bn'])): ?>
                                    <div><dt><?= fbedu_lang() === 'bn' ? 'ব্যাচ' : 'Batch' ?></dt><dd><?= e(field_loc($enrollment, 'batch')) ?></dd></div>
                                <?php endif; ?>
                                <div><dt><?= fbedu_lang() === 'bn' ? 'কোর্স ফি' : 'Fee' ?></dt><dd><?= e(fmt_fee((int) $enrollment['amount_bdt'], $course['billing_cycle'])) ?></dd></div>
                                <?php if (!empty($enrollment['trx_id'])): ?>
                                    <div><dt>TrxID</dt><dd><?= e($enrollment['trx_id']) ?></dd></div>
                                <?php endif; ?>
                            </dl>

                            <a href="<?= e(wa_url($waConfirmMsg)) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa" style="width:100%;" id="waConfirmBtn" data-i18n="ok_wa_btn"><?= e(t('ok_wa_btn')) ?></a>
                        </div>
                    <?php else: ?>
                        <h2 class="form-h2" data-i18n="form_title"><?= e(t('form_title')) ?></h2>
                        <p class="form-sub" data-i18n="form_sub"><?= e(t('form_sub')) ?></p>

                        <?php if (!empty($errors)): ?>
                            <div class="err-box" role="alert">
                                <?php foreach ($errors as $err): ?>
                                    <div>&bull; <?= e($err) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="course.php?slug=<?= e($course['slug']) ?>#admission" class="adm-form" id="admissionForm" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                            <label class="fld">
                                <span data-i18n="f_student"><?= e(t('f_student')) ?> *</span>
                                <input type="text" name="student_name" id="studentName" required value="<?= e($old['student_name'] ?? '') ?>" placeholder="যেমন: আরিয়ান আহমেদ">
                            </label>

                            <label class="fld">
                                <span data-i18n="f_class"><?= e(t('f_class')) ?> *</span>
                                <input type="text" name="student_class" id="studentClass" required value="<?= e($old['student_class'] ?? '') ?>" placeholder="Class 4 / 9 years">
                            </label>

                            <label class="fld">
                                <span data-i18n="f_guardian"><?= e(t('f_guardian')) ?> *</span>
                                <input type="text" name="guardian_name" id="guardianName" required value="<?= e($old['guardian_name'] ?? '') ?>" placeholder="অভিভাবকের নাম">
                            </label>

                            <label class="fld">
                                <span data-i18n="f_phone"><?= e(t('f_phone')) ?> *</span>
                                <input type="tel" name="phone" id="guardianPhone" required value="<?= e($old['phone'] ?? '') ?>" placeholder="01XXXXXXXXX">
                            </label>

                            <?php if (!empty($batches)): ?>
                                <label class="fld">
                                    <span data-i18n="f_batch"><?= e(t('f_batch')) ?></span>
                                    <select name="batch_id" id="batchSelect">
                                        <?php foreach ($batches as $b): ?>
                                            <option value="<?= (int) $b['id'] ?>"<?= ((int) ($old['batch_id'] ?? 0) === (int) $b['id']) ? ' selected' : '' ?>>
                                                <?= e(field_loc($b, 'name')) ?> — <?= e(field_loc($b, 'schedule')) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            <?php endif; ?>

                            <label class="fld">
                                <span data-i18n="f_pay"><?= e(t('f_pay')) ?></span>
                                <select name="payment_method" id="paymentMethod">
                                    <option value="pay_later"<?= (($old['payment_method'] ?? '') === 'pay_later') ? ' selected' : '' ?>><?= e(t('pay_later')) ?></option>
                                    <option value="bkash"<?= (($old['payment_method'] ?? '') === 'bkash') ? ' selected' : '' ?>><?= e(t('pay_bkash')) ?></option>
                                    <option value="nagad"<?= (($old['payment_method'] ?? '') === 'nagad') ? ' selected' : '' ?>><?= e(t('pay_nagad')) ?></option>
                                </select>
                            </label>

                            <label class="fld" id="trxFieldWrap">
                                <span data-i18n="f_trx"><?= e(t('f_trx')) ?></span>
                                <input type="text" name="trx_id" id="trxId" value="<?= e($old['trx_id'] ?? '') ?>" placeholder="যেমন: 9K4M7X2P1Q">
                            </label>

                            <button type="submit" class="btn btn-dark" style="width:100%;" id="submitAdmissionBtn" data-i18n="f_submit"><?= e(t('f_submit')) ?></button>
                        </form>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
