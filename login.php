<?php
require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

if ($user = auth_user()) {
    header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'portal.php'));
    exit;
}

$error = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim((string) ($_POST['identifier'] ?? ''));
    $pass  = (string) ($_POST['password'] ?? '');

    if (!fbedu_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'সিকিউরিটি টোকেন সঠিক নয়। আবার চেষ্টা করুন।';
    } elseif (($wait = auth_rate_limited()) > 0) {
        $error = "অনেকবার ভুল চেষ্টা হয়েছে। {$wait} সেকেন্ড পর আবার চেষ্টা করুন।";
    } elseif ($phone === '' || $pass === '') {
        $error = 'মোবাইল নম্বর এবং পাসওয়ার্ড দিন।';
    } else {
        $u = auth_attempt($phone, $pass);
        if ($u) {
            header('Location: ' . ($u['role'] === 'admin' ? 'admin.php' : 'portal.php'));
            exit;
        }
        $error = 'ভুল মোবাইল নম্বর অথবা পাসওয়ার্ড।';
    }
}

$activePage = 'portal';
$pageTitle  = 'Login';
$pageRobots = 'noindex, nofollow';
$csrf       = fbedu_csrf_token();
require __DIR__ . '/includes/header.php';
?>

<section class="sec">
    <div class="wrap">
        <div class="auth-card">
            <h1>স্টুডেন্ট ও অ্যাডমিন <span class="tone-muted">লগইন</span></h1>
            <p style="margin-top:0.4rem;">আপনার ব্যাচের লাইভ Zoom লিংক, WhatsApp গ্রুপ এবং রেকর্ডেড ক্লাস দেখতে লগইন করুন।</p>

            <?php if ($error): ?>
                <div class="err-box" style="margin-top:1rem;" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="login.php" class="adm-form" style="margin-top:1.25rem;" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                <label class="fld">
                    <span>মোবাইল নম্বর বা ইমেইল</span>
                    <input type="text" name="identifier" id="loginIdentifier" required value="<?= e($phone) ?>" placeholder="017XXXXXXXX">
                </label>

                <label class="fld">
                    <span>পাসওয়ার্ড</span>
                    <input type="password" name="password" id="loginPassword" required placeholder="••••••••">
                </label>

                <button type="submit" class="btn btn-dark" style="width:100%;" id="loginSubmitBtn">লগইন করুন</button>
            </form>

            <div class="demo-creds">
                <strong>ডেমো লগইন (এক ক্লিকে অটো-ফিল):</strong>
                <div class="demo-btns">
                    <button type="button" class="btn btn-soft demo-fill-btn" data-id="01711111111" data-pass="student123">Student Demo</button>
                    <button type="button" class="btn btn-soft demo-fill-btn" data-id="01700000000" data-pass="admin123">Admin Demo</button>
                </div>
                <div><span>Student:</span> <code>01711111111</code> / <code>student123</code></div>
                <div><span>Admin:</span> <code>01700000000</code> / <code>admin123</code></div>
            </div>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.demo-fill-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var idInput = document.getElementById('loginIdentifier');
        var passInput = document.getElementById('loginPassword');
        if (idInput && passInput) {
            idInput.value = btn.getAttribute('data-id') || '';
            passInput.value = btn.getAttribute('data-pass') || '';
            document.getElementById('loginSubmitBtn')?.focus();
        }
    });
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
