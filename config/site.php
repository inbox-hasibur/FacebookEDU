<?php
/**
 * Central Site Configuration
 * Update these values once to customize brand name, WhatsApp contact,
 * teacher details, and Cloudinary/YouTube media across the entire website.
 */

if (!defined('FBEDU_BOOTSTRAPPED')) {
    define('FBEDU_BOOTSTRAPPED', true);
}

return [
    // Brand identity (change here anytime when your final domain is ready)
    'site_name'         => 'FacebookEDU',
    'site_short_mark'   => 'FE',
    'tagline_en'        => 'Handwriting, Drawing, Academic & Abacus Academy',
    'tagline_bn'        => 'হাতের লেখা, ড্রয়িং, একাডেমিক ও অ্যাবাকাস একাডেমি',

    // Teacher / Instructor profile (update with the lead educator's real name & Cloudinary photo URL)
    'teacher_name_en'   => 'Lead Educator & Founder',
    'teacher_name_bn'   => 'প্রধান শিক্ষিকা ও প্রতিষ্ঠাতা',
    'teacher_photo_url' => '', // Optional Cloudinary URL; defaults to custom illustrated studio

    // Before / After Handwriting Slider photos (Optional Cloudinary URLs; defaults to built-in khata images)
    'before_photo_url'  => '',
    'after_photo_url'   => '',

    // Contact & Community links (replace placeholder digits before going live)
    'whatsapp_number'   => '8801700000000',
    'display_phone'     => '+880 17XX-XXXXXX',
    'contact_email'     => 'contact@facebookedu.example',
    'facebook_url'      => 'https://facebook.com/',
    'youtube_url'       => 'https://youtube.com/',

    // Media integrations (Sprint 2 & Sprint 4 will store per-lesson YouTube/Cloudinary URLs in MySQL)
    'cloudinary_cloud'  => '',

    // Default language ('bn' = Bangla+ natural mix, 'en' = English)
    'default_lang'      => 'bn',

    // Currency
    'currency_symbol'   => '৳',
];
