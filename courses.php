<?php
$activePage = 'courses';
$pageTitle  = 'কোর্স ও ফি';
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/header.php';

$cat  = $_GET['cat']  ?? '';
$dur  = $_GET['dur']  ?? '';
$sort = $_GET['sort'] ?? 'default';

$courses = db_courses($cat ?: null, $dur ?: null, $sort);
$cats = [
    ''            => 'flt_all',
    'handwriting' => 'flt_hw',
    'drawing'     => 'flt_dr',
    'academic'    => 'flt_ac',
    'abacus'      => 'flt_ab',
];
?>

<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h1><span data-i18n="sec_courses_t1"><?= e(t('sec_courses_t1')) ?></span> <span class="tone-muted" data-i18n="sec_courses_t2"><?= e(t('sec_courses_t2')) ?></span></h1>
            <p data-i18n="sec_courses_p"><?= e(t('sec_courses_p')) ?></p>
        </div>

        <!-- Clean DB Filter Toolbar (Category + Duration + Fee Sort) -->
        <form method="get" action="courses.php" class="filter-bar" id="courseFilterForm">
            <div class="chips" style="margin-top:0;">
                <?php foreach ($cats as $key => $labelKey):
                    $qs = http_build_query(array_filter(['cat' => $key, 'dur' => $dur, 'sort' => $sort !== 'default' ? $sort : '']));
                ?>
                    <a href="courses.php<?= $qs ? '?' . e($qs) : '' ?>" class="chip<?= $cat === $key ? ' active' : '' ?>" data-i18n="<?= $labelKey ?>"><?= e(t($labelKey)) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="filter-selects">
                <?php if ($cat): ?><input type="hidden" name="cat" value="<?= e($cat) ?>"><?php endif; ?>
                <select name="dur" class="select-sm" aria-label="Filter by duration" onchange="this.form.submit()">
                    <option value=""<?= $dur === '' ? ' selected' : '' ?>><?= e(t('dur_all')) ?></option>
                    <option value="7-day"<?= $dur === '7-day' ? ' selected' : '' ?>><?= e(t('dur_7')) ?></option>
                    <option value="25-day"<?= $dur === '25-day' ? ' selected' : '' ?>><?= e(t('dur_25')) ?></option>
                    <option value="monthly"<?= $dur === 'monthly' ? ' selected' : '' ?>><?= e(t('dur_mo')) ?></option>
                </select>
                <select name="sort" class="select-sm" aria-label="Sort by fee" onchange="this.form.submit()">
                    <option value="default"<?= $sort === 'default' ? ' selected' : '' ?>><?= e(t('sort_def')) ?></option>
                    <option value="fee_asc"<?= $sort === 'fee_asc' ? ' selected' : '' ?>><?= e(t('sort_asc')) ?></option>
                    <option value="fee_desc"<?= $sort === 'fee_desc' ? ' selected' : '' ?>><?= e(t('sort_desc')) ?></option>
                </select>
            </div>
        </form>

        <?php if (empty($courses)): ?>
            <div class="notice">
                <?= fbedu_lang() === 'bn' ? 'এই ফিল্টারে কোনো কোর্স পাওয়া যায়নি।' : 'No courses match these filters.' ?>
                <a href="courses.php" style="color:var(--accent);font-weight:700;margin-left:0.5rem;"><?= e(t('flt_all')) ?></a>
            </div>
        <?php else: ?>
            <div class="grid-4">
                <?php foreach ($courses as $c): ?>
                    <a href="course.php?slug=<?= e($c['slug']) ?>" class="card course-card" id="<?= e($c['slug']) ?>">
                        <div class="course-thumb">
                            <img src="<?= e(course_image($c['category'])) ?>" alt="<?= e(field_loc($c, 'title')) ?>" loading="lazy">
                            <span class="thumb-pill"><?= e(field_loc($c, 'duration')) ?></span>
                        </div>
                        <div class="course-body">
                            <span class="meta-tag"><?= e(field_loc($c, 'tag')) ?></span>
                            <h3><?= e(field_loc($c, 'title')) ?></h3>
                            <p><?= e(field_loc($c, 'summary')) ?></p>
                            <div class="course-submeta">
                                <span><?= bn_digits((int) $c['module_count']) ?> <?= fbedu_lang() === 'bn' ? 'মডিউল' : 'Modules' ?></span>
                                <span>&middot;</span>
                                <span><?= bn_digits((int) $c['open_batches']) ?> <?= fbedu_lang() === 'bn' ? 'চলমান ব্যাচ' : 'Open Batches' ?></span>
                            </div>
                            <div class="card-foot">
                                <span class="fee-val"><?= e(fmt_fee((int) $c['fee_bdt'], $c['billing_cycle'])) ?></span>
                                <span class="card-cta" data-i18n="btn_details"><?= e(t('btn_details')) ?></span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
