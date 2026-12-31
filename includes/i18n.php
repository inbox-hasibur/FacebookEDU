<?php
/**
 * Lean Config, Bilingual (Bangla+ Default / EN) Helpers & Shared Category Icons
 */

function fbedu_config(?string $key = null, mixed $default = null): mixed
{
    static $cfg = null;
    $cfg ??= require __DIR__ . '/../config/site.php';
    return $key === null ? $cfg : ($cfg[$key] ?? $default);
}

function fbedu_lang(): string
{
    static $lang = null;
    if ($lang !== null) return $lang;
    $pick = $_GET['lang'] ?? $_COOKIE['fbedu_lang'] ?? fbedu_config('default_lang', 'bn');
    $lang = in_array($pick, ['bn', 'en'], true) ? $pick : 'bn';
    if (isset($_GET['lang']) && !headers_sent()) {
        setcookie('fbedu_lang', $lang, ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
    }
    return $lang;
}

function fbedu_dict(): array
{
    static $d = null;
    if ($d !== null) return $d;
    $name = fbedu_config('site_name', 'FacebookEDU');
    return $d = [
        'bn' => [
            'nav_home' => 'হোম', 'nav_courses' => 'কোর্স', 'nav_abacus' => 'অ্যাবাকাস',
            'nav_about' => 'পরিচিতি', 'nav_wa' => 'WhatsApp', 'nav_cta' => 'ভর্তি ও তথ্য', 'lang_btn' => 'EN',

            'hero_t1' => 'সুন্দর হাতের লেখা,', 'hero_t2' => 'মজবুত শেখার ভিত্তি।',
            'hero_sub' => 'অভিজ্ঞ শিক্ষিকার যত্নে বাংলা, English ও আরবি Handwriting, Drawing, Class 3–8 Math-English এবং Interactive Abacus।',
            'hero_b1' => 'কোর্স দেখুন', 'hero_b2' => 'Abacus খেলুন',
            'st1_v' => '২৫ দিন', 'st1_l' => 'Handwriting কোর্স',
            'st2_v' => 'Zoom + রেকর্ড', 'st2_l' => 'মডিউল সিস্টেম',
            'st3_v' => 'Class 1–8', 'st3_l' => 'ছোট যত্নশীল ব্যাচ',
            'ba_before' => 'Day 1 · আগে', 'ba_after' => 'Day 25 · পরে', 'ba_hint' => 'স্লাইডার টেনে আগে ও পরের লেখা দেখুন',

            'sec_courses_t1' => 'জনপ্রিয়', 'sec_courses_t2' => 'কোর্সসমূহ',
            'sec_courses_p' => 'ছোট ব্যাচে লাইভ ক্লাস, প্রতিদিন WhatsApp-এ খাতা চেক এবং সাজানো রেকর্ডিং।',
            'btn_all_courses' => 'সব কোর্স দেখুন', 'btn_details' => 'বিস্তারিত ও ভর্তি',

            'ab_sec_t1' => 'খেলার ছলে', 'ab_sec_t2' => 'Soroban Abacus',
            'ab_sec_p' => 'নিচের প্রতিটি ডেমো প্লে করে দেখুন কীভাবে ধাপে ধাপে বিডস সরিয়ে সংখ্যা বানাতে হয় — বাংলা বা English ভয়েসসহ!',
            'ab_cta' => 'পূর্ণাঙ্গ Abacus Lab',

            'gal_t1' => 'আন্তরিক ও আনন্দময়', 'gal_t2' => 'শেখার পরিবেশ',
            'gal_p' => 'প্রতিটি শিশুকে আলাদা মনোযোগ দিয়ে হাতের লেখা, ড্রয়িং, গণিত ও অ্যাবাকাসে দক্ষ করে তোলা হয়।',

            'how_t1' => 'সহজ ৩ ধাপে', 'how_t2' => 'অনলাইন ক্লাস',
            'h1_t' => '১. ব্যাচ ও WhatsApp গ্রুপ', 'h1_d' => 'প্রতিদিনের আপডেট ও খাতার ছবি দিয়ে সরাসরি শিক্ষিকার ফিডব্যাক।',
            'h2_t' => '২. Zoom লাইভ ক্লাস', 'h2_d' => 'নির্ধারিত সময়ে ওয়েবসাইটের ডেইলি লিংক থেকে এক ক্লিকে জয়েন।',
            'h3_t' => '৩. মডিউল রেকর্ডিং', 'h3_d' => 'ক্লাস মিস হলেও সমস্যা নেই — প্রতিটি ভিডিও মডিউলে সেভ থাকে।',

            'cta_t' => 'পরবর্তী ব্যাচে সিট বুক করতে চান?',
            'cta_p' => 'বাচ্চার খাতার একটি ছবি WhatsApp-এ পাঠিয়ে ফ্রি পরামর্শ ও ব্যাচ টাইম জেনে নিন।',
            'cta_wa' => 'Chat on WhatsApp',

            'about_t1' => $name . ' সম্পর্কে', 'about_t2' => 'ব্যক্তিগত যত্নে অনলাইন শিক্ষা।',
            'about_p' => 'অভিজ্ঞ স্কুল শিক্ষিকার তত্ত্বাবধানে ছোট শিক্ষার্থীদের হাতের লেখা ও বেসিক পড়াশোনায় আস্থা ও শৃঙ্খলা গড়ে তোলাই আমাদের লক্ষ্য।',
            'faq_t' => 'সাধারণ প্রশ্নোত্তর',
            'f1_q' => 'কোন বয়সীরা এই কোর্স করতে পারবে?', 'f1_a' => 'Handwriting, Drawing ও Abacus ৫–১৪ বছর বয়সীদের জন্য; English + Math ব্যাচ Class 3–8 এর জন্য।',
            'f2_q' => 'লাইভ ক্লাস মিস হলে কী হবে?', 'f2_a' => 'প্রতিটি Zoom ক্লাসের রেকর্ডিং ওয়েবসাইটের মডিউলে সাজানো থাকে, যেকোনো সময় রিভিশন দেওয়া যাবে।',
            'f3_q' => 'হাতের লেখা কীভাবে চেক করা হয়?', 'f3_a' => 'ব্যাচের WhatsApp গ্রুপে খাতার ছবি দিলে শিক্ষিকা নিজে ভুলগুলো ধরিয়ে দেন।',

            // Sprint 2 Catalog, Course Details & Admission
            'flt_all' => 'সব কোর্স', 'flt_hw' => 'Handwriting', 'flt_dr' => 'Drawing', 'flt_ac' => 'English + Math', 'flt_ab' => 'Abacus',
            'dur_all' => 'সব মেয়াদ', 'dur_7' => '৭ দিন', 'dur_25' => '২৫ দিন', 'dur_mo' => 'মাসিক',
            'sort_def' => 'সাজান: ডিফল্ট', 'sort_asc' => 'ফি: কম থেকে বেশি', 'sort_desc' => 'ফি: বেশি থেকে কম',
            'back_courses' => 'সব কোর্সে ফিরুন', 'lbl_batches' => 'চলমান ও আসন্ন ব্যাচ',
            'lbl_syllabus' => 'মডিউল সিলেবাস', 'lbl_free_demo' => 'ফ্রি ডেমো',
            'form_title' => 'অনলাইন ভর্তি ফর্ম', 'form_sub' => 'নিচের তথ্য পূরণ করে সিট কনফার্ম করুন।',
            'f_student' => 'শিক্ষার্থীর নাম', 'f_class' => 'ক্লাস / বয়স (যেমন: Class 4)',
            'f_guardian' => 'অভিভাবকের নাম', 'f_phone' => 'মোবাইল / WhatsApp নম্বর',
            'f_batch' => 'পছন্দের ব্যাচ নির্বাচন করুন', 'f_pay' => 'পেমেন্ট মাধ্যম',
            'pay_later' => 'আগে কথা বলে পেমেন্ট করব', 'pay_bkash' => 'bKash Send Money', 'pay_nagad' => 'Nagad Send Money',
            'f_trx' => 'Transaction ID (ঐচ্ছিক — পেমেন্ট করলে দিন)', 'f_submit' => 'ভর্তি আবেদন জমা দিন',
            'ok_title' => 'ভর্তি আবেদন গৃহীত হয়েছে!', 'ok_sub' => 'আপনার রেফারেন্স নম্বর সংরক্ষণ করুন এবং দ্রুত কনফার্মেশনের জন্য WhatsApp-এ পাঠান।',
            'ok_wa_btn' => 'WhatsApp-এ কনফার্মেশন পাঠান',

            'ft_about' => 'বাংলা, English ও আরবি Handwriting, Drawing, Class 3–8 English-Math এবং Abacus শেখার অনলাইন একাডেমি।',
            'ft_nav' => 'পেজসমূহ', 'ft_contact' => 'যোগাযোগ', 'ft_rights' => 'সর্বস্বত্ব সংরক্ষিত।',
        ],
        'en' => [
            'nav_home' => 'Home', 'nav_courses' => 'Courses', 'nav_abacus' => 'Abacus',
            'nav_about' => 'About', 'nav_wa' => 'WhatsApp', 'nav_cta' => 'Join Batch', 'lang_btn' => 'বাংলা',

            'hero_t1' => 'Neat handwriting,', 'hero_t2' => 'strong foundations.',
            'hero_sub' => 'Guided online batches by an experienced teacher — Bangla, English & Arabic handwriting, Drawing, Class 3–8 Math & English, and interactive Abacus.',
            'hero_b1' => 'Explore Courses', 'hero_b2' => 'Play Abacus',
            'st1_v' => '25 Days', 'st1_l' => 'Handwriting Course',
            'st2_v' => 'Zoom + VOD', 'st2_l' => 'Recorded Modules',
            'st3_v' => 'Class 1–8', 'st3_l' => 'Small Care Batches',
            'ba_before' => 'Day 1 · Before', 'ba_after' => 'Day 25 · After', 'ba_hint' => 'Drag slider to compare before and after',

            'sec_courses_t1' => 'Popular', 'sec_courses_t2' => 'Courses',
            'sec_courses_p' => 'Live Zoom batches, daily WhatsApp khata review, and clean module recordings.',
            'btn_all_courses' => 'All Courses', 'btn_details' => 'View & Enroll',

            'ab_sec_t1' => 'Play & Learn', 'ab_sec_t2' => 'Soroban Abacus',
            'ab_sec_p' => 'Tap any animated demo below to watch step-by-step how beads build numbers — with instant Bangla or English voice!',
            'ab_cta' => 'Open Abacus Lab',

            'gal_t1' => 'A warm, focused', 'gal_t2' => 'learning atmosphere',
            'gal_p' => 'Every child gets personal attention across handwriting, drawing, school basics, and mental math.',

            'how_t1' => 'How online batches', 'how_t2' => 'work',
            'h1_t' => '1. Batch & WhatsApp Group', 'h1_d' => 'Daily schedule alerts and personal teacher review on notebook photos.',
            'h2_t' => '2. Live Zoom Classes', 'h2_d' => 'Join interactive sessions with one click from your student portal.',
            'h3_t' => '3. Saved Video Modules', 'h3_d' => 'Missed a class? Revise anytime with cleanly organized recordings.',

            'cta_t' => 'Ready to join the next batch?',
            'cta_p' => 'Send a photo of your child’s current notebook on WhatsApp for free guidance and timings.',
            'cta_wa' => 'Chat on WhatsApp',

            'about_t1' => 'About ' . $name, 'about_t2' => 'warm personal teaching online.',
            'about_p' => 'Founded by a former school teacher focused on helping young learners build neat handwriting and confident school basics.',
            'faq_t' => 'Frequently Asked Questions',
            'f1_q' => 'What age group can join?', 'f1_a' => 'Handwriting, Drawing, and Abacus fit ages 5–14; English + Math monthly batches cover Class 3–8.',
            'f2_q' => 'What if we miss a live class?', 'f2_a' => 'Every Zoom session is saved module-by-module so students can revise anytime.',
            'f3_q' => 'How is homework checked?', 'f3_a' => 'Students share notebook photos in their batch WhatsApp group for personal feedback.',

            // Sprint 2 Catalog, Course Details & Admission
            'flt_all' => 'All', 'flt_hw' => 'Handwriting', 'flt_dr' => 'Drawing', 'flt_ac' => 'English + Math', 'flt_ab' => 'Abacus',
            'dur_all' => 'All Durations', 'dur_7' => '7 Days', 'dur_25' => '25 Days', 'dur_mo' => 'Monthly',
            'sort_def' => 'Sort: Default', 'sort_asc' => 'Fee: Low to High', 'sort_desc' => 'Fee: High to Low',
            'back_courses' => 'Back to Courses', 'lbl_batches' => 'Open Batches',
            'lbl_syllabus' => 'Module Syllabus', 'lbl_free_demo' => 'Free Demo',
            'form_title' => 'Online Admission Form', 'form_sub' => 'Reserve your child’s seat in the upcoming batch.',
            'f_student' => 'Student Name', 'f_class' => 'Class / Age (e.g. Class 4)',
            'f_guardian' => 'Guardian Name', 'f_phone' => 'Phone / WhatsApp Number',
            'f_batch' => 'Select Preferred Batch', 'f_pay' => 'Payment Method',
            'pay_later' => 'Confirm via WhatsApp first', 'pay_bkash' => 'bKash Send Money', 'pay_nagad' => 'Nagad Send Money',
            'f_trx' => 'Transaction ID (Optional if paying later)', 'f_submit' => 'Submit Admission Request',
            'ok_title' => 'Admission Request Received!', 'ok_sub' => 'Save your reference code and send it on WhatsApp for quick batch confirmation.',
            'ok_wa_btn' => 'Send Confirmation on WhatsApp',

            'ft_about' => 'Online academy for Bangla, English & Arabic Handwriting, Drawing, Class 3–8 Math & English, and Abacus.',
            'ft_nav' => 'Explore', 'ft_contact' => 'Contact', 'ft_rights' => 'All rights reserved.',
        ],
    ];
}

function t(string $k): string
{
    $d = fbedu_dict();
    return $d[fbedu_lang()][$k] ?? $d['bn'][$k] ?? $k;
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function bn_digits(string|int $val): string
{
    if (fbedu_lang() !== 'bn') return (string) $val;
    return strtr((string) $val, ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯']);
}

function fmt_fee(int $bdt, string $cycle = 'one_time'): string
{
    $num = bn_digits(number_format($bdt));
    $sym = fbedu_config('currency_symbol', '৳');
    if ($cycle === 'monthly') {
        return $sym . $num . (fbedu_lang() === 'bn' ? '/মাস' : '/mo');
    }
    return $sym . $num;
}

function field_loc(array $row, string $base): string
{
    $lang = fbedu_lang();
    return (string) ($row[$base . '_' . $lang] ?? $row[$base . '_bn'] ?? '');
}

function wa_url(string $msg = 'Assalamu Alaikum, আমি কোর্স ও ব্যাচ সম্পর্কে জানতে চাই।'): string
{
    $num = preg_replace('/\D+/', '', (string) fbedu_config('whatsapp_number', '8801700000000'));
    return 'https://wa.me/' . $num . '?text=' . rawurlencode($msg);
}

function brand_logo_svg(int $size = 34): string
{
    $id = 'fbG' . $size;
    return '<svg viewBox="0 0 64 64" width="' . $size . '" height="' . $size . '" fill="none" aria-hidden="true">'
        . '<defs><linearGradient id="' . $id . '" x1="6" y1="4" x2="58" y2="60" gradientUnits="userSpaceOnUse">'
        . '<stop offset="0%" stop-color="#14b8a6"/><stop offset="55%" stop-color="#0f766e"/><stop offset="100%" stop-color="#111827"/>'
        . '</linearGradient></defs>'
        . '<rect width="64" height="64" rx="18" fill="url(#' . $id . ')"/>'
        . '<path d="M16 44.5C21.5 41.2 27.2 41.2 32 44.5C36.8 41.2 42.5 41.2 48 44.5V23.5C42.5 20.5 36.8 20.5 32 23.8C27.2 20.5 21.5 20.5 16 23.5V44.5Z" stroke="#ffffff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<path d="M32 23.8V44.5" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round"/>'
        . '<path d="M32 13L35.4 19.6L32 22.8L28.6 19.6L32 13Z" fill="#fde68a"/>'
        . '<circle cx="48.5" cy="15.5" r="3" fill="#99f6e4"/>'
        . '</svg>';
}

function course_image(string $cat): string
{
    return match ($cat) {
        'handwriting' => 'assets/images/course-handwriting.jpg',
        'drawing'     => 'assets/images/course-drawing.jpg',
        'academic'    => 'assets/images/course-academic.jpg',
        default       => 'assets/images/course-abacus.jpg',
    };
}

function cat_icon(string $cat): string
{
    return match ($cat) {
        'handwriting' => '<path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/>',
        'drawing'     => '<circle cx="12" cy="12" r="9"/><circle cx="9.5" cy="9.5" r="1" fill="currentColor"/><circle cx="14.5" cy="9.5" r="1" fill="currentColor"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/>',
        'academic'    => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        default       => '<rect x="3" y="4" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="9" y1="4" x2="9" y2="20"/><line x1="15" y1="4" x2="15" y2="20"/>',
    };
}
