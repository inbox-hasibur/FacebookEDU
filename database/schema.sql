-- ============================================================================
-- FacebookEDU — Complete MySQL / MariaDB Schema (InfinityFree phpMyAdmin Ready)
-- Covers Sprint 2 (Catalog & Admissions), Sprint 3 (Abacus Lessons),
-- and Sprint 4 (Student Portal, Lesson Progress & Admin Dashboard).
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(160) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(80) NOT NULL UNIQUE,
    category ENUM('handwriting', 'drawing', 'academic', 'abacus') NOT NULL,
    title_bn VARCHAR(160) NOT NULL,
    title_en VARCHAR(160) NOT NULL,
    tag_bn VARCHAR(90) NOT NULL,
    tag_en VARCHAR(90) NOT NULL,
    summary_bn VARCHAR(280) NOT NULL,
    summary_en VARCHAR(280) NOT NULL,
    description_bn TEXT NOT NULL,
    description_en TEXT NOT NULL,
    duration_type ENUM('7-day', '25-day', 'monthly') NOT NULL,
    duration_bn VARCHAR(60) NOT NULL,
    duration_en VARCHAR(60) NOT NULL,
    fee_bdt INT UNSIGNED NOT NULL,
    billing_cycle ENUM('one_time', 'monthly') NOT NULL DEFAULT 'one_time',
    age_group_bn VARCHAR(80) NOT NULL,
    age_group_en VARCHAR(80) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS course_modules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    title_bn VARCHAR(160) NOT NULL,
    title_en VARCHAR(160) NOT NULL,
    CONSTRAINT fk_modules_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS module_lessons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id INT UNSIGNED NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    title_bn VARCHAR(180) NOT NULL,
    title_en VARCHAR(180) NOT NULL,
    duration_min SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    video_url VARCHAR(255) NULL,
    is_free_preview TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_lessons_module FOREIGN KEY (module_id) REFERENCES course_modules(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS batches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    name_bn VARCHAR(120) NOT NULL,
    name_en VARCHAR(120) NOT NULL,
    schedule_bn VARCHAR(140) NOT NULL,
    schedule_en VARCHAR(140) NOT NULL,
    start_date VARCHAR(40) NOT NULL,
    max_seats SMALLINT UNSIGNED NOT NULL DEFAULT 15,
    enrolled_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    zoom_link VARCHAR(255) NULL,
    whatsapp_link VARCHAR(255) NULL,
    is_open TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_batches_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enrollments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_code VARCHAR(24) NOT NULL UNIQUE,
    user_id INT UNSIGNED NULL,
    course_id INT UNSIGNED NOT NULL,
    batch_id INT UNSIGNED NULL,
    student_name VARCHAR(120) NOT NULL,
    student_class VARCHAR(60) NOT NULL,
    guardian_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    payment_method ENUM('bkash', 'nagad', 'pay_later') NOT NULL DEFAULT 'pay_later',
    trx_id VARCHAR(80) NULL,
    amount_bdt INT UNSIGNED NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    notes VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_enroll_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_enroll_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    CONSTRAINT fk_enroll_batch FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lesson_progress (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    lesson_id INT UNSIGNED NOT NULL,
    completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_lesson (user_id, lesson_id),
    CONSTRAINT fk_prog_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_prog_lesson FOREIGN KEY (lesson_id) REFERENCES module_lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(120) NOT NULL UNIQUE,
    post_type ENUM('article', 'video') NOT NULL DEFAULT 'article',
    category VARCHAR(60) NOT NULL DEFAULT 'handwriting',
    title_bn VARCHAR(200) NOT NULL,
    title_en VARCHAR(200) NOT NULL,
    excerpt_bn VARCHAR(320) NOT NULL,
    excerpt_en VARCHAR(320) NOT NULL,
    body_bn TEXT NOT NULL,
    body_en TEXT NOT NULL,
    cover_image VARCHAR(255) NULL,
    video_url VARCHAR(255) NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- Seed Demo Accounts (Change passwords right after deployment!)
-- Admin:   phone 01700000000 / password admin123
-- Student: phone 01711111111 / password student123
-- ============================================================================
INSERT INTO users (id, name, phone, email, password_hash, role) VALUES
(1, 'Lead Educator (Admin)', '01700000000', 'admin@facebookedu.example', '$2y$10$10HXTavYnfFRREB5m1Nkn.LJv3U.8lwSghGC92tRlCLScVxw/5e9y', 'admin'),
(2, 'আরিয়ান আহমেদ (Demo Student)', '01711111111', 'student@facebookedu.example', '$2y$10$YWpABUs9MPkvLwN/TDSkk.PaeAQy1wj11EzZvAkU5Jb84NHEmChqS', 'student');

-- ============================================================================
-- Seed Courses, Modules, Lessons, Active Batches & Sample Enrollment
-- ============================================================================
INSERT INTO courses (id, slug, category, title_bn, title_en, tag_bn, tag_en, summary_bn, summary_en, description_bn, description_en, duration_type, duration_bn, duration_en, fee_bdt, billing_cycle, age_group_bn, age_group_en, sort_order) VALUES
(1, 'handwriting', 'handwriting',
 'Handwriting Improvement Course', 'Handwriting Improvement Course',
 '২৫ দিন · বাংলা, English, আরবি', '25 Days · Bangla, English, Arabic',
 'পেন-গ্রিপ, মাত্রা ও লাইনের মাপ শিখে অগোছালো লেখা সুন্দর করার কমপ্লিট ব্যাচ।',
 'Master pen grip, letter shape, and spacing across Bangla, English, and Arabic.',
 'ছোট শিক্ষার্থীদের হাতের লেখা দ্রুত ও পরিচ্ছন্ন করার জন্য ২৫ দিনের প্র্যাকটিক্যাল কোর্স। প্রতিদিন Zoom লাইভ ক্লাসের পাশাপাশি ব্যাচের WhatsApp গ্রুপে খাতার ছবি দেখে ব্যক্তিগত ফিডব্যাক দেওয়া হয় এবং প্রতিটি ক্লাসের রেকর্ডিং মডিউলে সেভ থাকে।',
 'A structured 25-day practical program designed to transform messy handwriting into neat, legible pages. Includes live Zoom Pro demonstrations, daily WhatsApp khata review by the teacher, and saved module recordings.',
 '25-day', '২৫ দিন', '25 Days', 1500, 'one_time', 'বয়স ৫–১৪ বছর (ক্লাস ১–৮)', 'Ages 5–14 (Class 1–8)', 1),

(2, 'drawing', 'drawing',
 'Kids Drawing Course', 'Kids Drawing Course',
 '৭ দিন · ফ্রি-হ্যান্ড স্কিল', '7 Days · Creative Skill',
 'মজার ড্রয়িং অনুশীলনে বাচ্চাদের পেন্সিল কন্ট্রোল ও সৃজনশীলতা বৃদ্ধি।',
 'Fun 7-day guided drawing course building pencil control and confidence.',
 '৭ দিনের আনন্দদায়ক ড্রয়িং কোর্স যেখানে সহজ জ্যামিতিক আকৃতি থেকে প্রকৃতি, ঘরবাড়ি, ফলমূল ও সুন্দর শেডিং শেখানো হয়। এতে বাচ্চাদের হাতের পেন্সিল কন্ট্রোল শক্তিশালী হয় এবং হাতের লেখাও দ্রুত সুন্দর হয়।',
 'A joyful 7-day guided drawing camp taking young learners from basic shapes and line control to landscapes, shading, and color balance—strengthening fine motor skills along the way.',
 '7-day', '৭ দিন', '7 Days', 600, 'one_time', 'বয়স ৫–১২ বছর', 'Ages 5–12', 2),

(3, 'english-math-basic', 'academic',
 'English + Math Basic Course', 'English + Math Basic Course',
 'মাসিক · Class 3–8', 'Monthly · Class 3–8',
 'প্রাইভেটের মতো যত্নে Grammar, Reading ও গণিতের মূল ভিত্তি মজবুত করা।',
 'Private-tutoring care in small batches for grammar and core math clarity.',
 'ক্লাস ৩ থেকে ক্লাস ৮ এর শিক্ষার্থীদের জন্য মাসিক প্রাইভেট-কেয়ার অনলাইন ব্যাচ। ইংরেজি গ্রামার, ফ্রি-হ্যান্ড রাইটিং এবং গণিতের মৌলিক অধ্যায়গুলো (ভগ্নাংশ, বীজগণিত, জ্যামিতি) হাতেকলমে সহজভাবে শেখানো হয়।',
 'Small-group monthly online tutoring for Class 3 to Class 8 students. Builds rock-solid English grammar, reading comprehension, arithmetic, algebra basics, and school exam confidence.',
 'monthly', 'মাসিক ব্যাচ', 'Monthly Batch', 1200, 'monthly', 'ক্লাস ৩ – ক্লাস ৮', 'Class 3 – Class 8', 3),

(4, 'abacus-hand-math', 'abacus',
 'Abacus & Hand-Abacus Math', 'Abacus & Hand-Abacus Math',
 '২৫ দিন · Interactive + Video', '25 Days · Interactive + Video',
 'Soroban বিডস ও হাতের আঙুলে দ্রুত মানসিক হিসাব শেখার কোর্স।',
 'Fast mental calculation using Soroban beads and finger-math animation.',
 'ভার্চুয়াল Soroban অ্যাবাকাস এবং হাতে আঙুলের হিসাব (Hand Abacus / Finger Math) শিখে বাচ্চাদের ক্যালকুলেটরের মতো দ্রুত যোগ-বিয়োগ করার দক্ষতা ও মনোযোগ বাড়ানোর বিশেষ কোর্স।',
 'Learn rapid mental arithmetic using both the Japanese Soroban bead abacus and step-by-step Hand Abacus (Finger Math) techniques—boosting focus, memory, and speed with numbers.',
 '25-day', '২৫ দিন', '25 Days', 1000, 'one_time', 'বয়স ৬–১৩ বছর', 'Ages 6–13', 4);

INSERT INTO course_modules (id, course_id, sort_order, title_bn, title_en) VALUES
(1, 1, 1, 'মডিউল ১: সঠিক Pen Grip, বসার নিয়ম ও লাইন কন্ট্রোল', 'Module 1: Pen Grip, Posture & Stroke Control'),
(2, 1, 2, 'মডিউল ২: বাংলা বর্ণমালা, মাত্রা ও শব্দ স্পেসিং', 'Module 2: Bangla Matra, Letters & Word Spacing'),
(3, 1, 3, 'মডিউল ৩: English Print ও Cursive ব্যালেন্সড লেখা', 'Module 3: Balanced English Print & Cursive'),
(4, 1, 4, 'মডিউল ৪: গণিতের সংখ্যা, আরবি অক্ষর ও পরীক্ষার খাতা', 'Module 4: Numerals, Arabic Script & Exam Pages'),

(5, 2, 1, 'মডিউল ১: সহজ আকৃতি, রেখা ও পেন্সিল ব্যালেন্স', 'Module 1: Basic Shapes, Lines & Pencil Balance'),
(6, 2, 2, 'মডিউল ২: প্রকৃতি, গাছপালা ও গ্রামের দৃশ্য আঁকা', 'Module 2: Nature, Trees & Village Scenery'),
(7, 2, 3, 'মডিউল ৩: রঙের ব্যবহার, শেডিং ও ফাইনাল ড্রয়িং', 'Module 3: Color Blending, Shading & Final Art'),

(8, 3, 1, 'মডিউল ১: English Grammar ও Sentence Structure', 'Module 1: English Grammar & Sentence Structure'),
(9, 3, 2, 'মডিউল ২: Reading, Vocabulary ও ফ্রি-হ্যান্ড রাইটিং', 'Module 2: Reading, Vocabulary & Freehand Writing'),
(10, 3, 3, 'মডিউল ৩: পাটিগণিত, ভগ্নাংশ ও শতকরা বেসিক', 'Module 3: Arithmetic, Fractions & Percentages'),
(11, 3, 4, 'মডিউল ৪: বীজগণিত, জ্যামিতি ও সাপ্তাহিক টেস্ট', 'Module 4: Algebra Basics, Geometry & Weekly Quiz'),

(12, 4, 1, 'মডিউল ১: Soroban বিডস পরিচিতি (০–৯৯ গণনা)', 'Module 1: Soroban Beads Mastery (0–99 Counting)'),
(13, 4, 2, 'মডিউল ২: Small Friend ও Big Friend ফর্মুলা', 'Module 2: Small Friend & Big Friend Formulas'),
(14, 4, 3, 'মডিউল ৩: Hand Abacus (হাতে আঙুলে ০–৯৯ হিসাব)', 'Module 3: Hand Abacus (0–99 Finger Math)'),
(15, 4, 4, 'মডিউল ৪: দ্রুত মানসিক গণনা ও স্পিড ড্রিল', 'Module 4: Flash Mental Math & Speed Drills');

INSERT INTO module_lessons (module_id, sort_order, title_bn, title_en, duration_min, video_url, is_free_preview) VALUES
(1, 1, 'পেন্সিল ও কলম ধরার সঠিক নিয়ম (ডেমো ক্লাস)', 'Correct Pen & Pencil Grip Demo', 25, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 1),
(1, 2, 'সমান্তরাল রেখা, বৃত্ত ও হাতের জড়তা কাটানো', 'Parallel Strokes, Circles & Wrist Control', 30, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 0),
(2, 1, 'পূর্ণমাত্রা, অর্ধমাত্রা ও মাত্রাহীন বাংলা বর্ণ', 'Full, Half & No-Matra Bangla Letters', 35, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 0),
(2, 2, 'কার-চিহ্ন, যুক্তবর্ণ ও লাইন সোজা রাখা', 'Vowel Signs, Conjuncts & Line Alignment', 35, NULL, 0),
(3, 1, 'ইংরেজি অক্ষরের উচ্চতা (Ascender / Descender)', 'English Letter Height & Baseline Rules', 30, NULL, 0),
(3, 2, 'দ্রুত ও পরিষ্কার প্যারাগ্রাফ লেখার কৌশল', 'Neat & Fast Paragraph Writing Drills', 35, NULL, 0),
(4, 1, '১–০ সংখ্যা ও আরবি বর্ণের মূল স্ট্রোক', 'Clean Numerals & Core Arabic Strokes', 35, NULL, 0),
(4, 2, 'পরীক্ষার খাতায় মার্জিন ও পরিচ্ছন্ন উপস্থাপনা', 'Exam Script Margins & Presentation', 30, NULL, 0),

(5, 1, 'ফ্রি-হ্যান্ড লাইন ও সার্কেল প্র্যাকটিস (ডেমো)', 'Freehand Lines & Circles Demo', 25, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 1),
(5, 2, 'জ্যামিতিক আকৃতি থেকে কিউট প্রাণী আঁকা', 'Drawing Cute Animals from Shapes', 30, NULL, 0),
(6, 1, 'গ্রামবাংলার দৃশ্য: ঘর, গাছ ও নদী', 'Village Scenery: House, Tree & River', 35, NULL, 0),
(7, 1, 'পেন্সিল কালার শেডিং ও ফাইনাল প্রজেক্ট', 'Colored Pencil Shading & Final Artwork', 40, NULL, 0),

(8, 1, 'Parts of Speech ও Tense সহজ কৌশল (ডেমো)', 'Parts of Speech & Tense Made Easy', 40, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 1),
(8, 2, 'সঠিক বাক্য গঠন ও সাধারণ ভুল সংশোধন', 'Sentence Building & Error Correction', 40, NULL, 0),
(9, 1, 'প্যাসেজ বুঝে পড়া ও প্যারাগ্রাফ লেখা', 'Reading Comprehension & Paragraphs', 40, NULL, 0),
(10, 1, 'ভগ্নাংশ, লসাগু-গসাগু ও সহজ সমাধান', 'Fractions, LCM-GCD & Problem Solving', 45, NULL, 0),
(11, 1, 'মাসিক রিভিশন ও মূল্যায়ন টেস্ট', 'Monthly Revision & Assessment Test', 45, NULL, 0),

(12, 1, 'Soroban ফ্রেম ও ৫-মানের বিড পরিচিতি (ডেমো)', 'Soroban Frame & Heaven Bead Demo', 25, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 1),
(12, 2, '১ থেকে ৯৯ পর্যন্ত দ্রুত বিডস সেটিং', 'Fast Bead Counting from 1 to 99', 30, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 0),
(13, 1, '+৫ ও +১০ ফর্মুলা দিয়ে যোগ-বিয়োগ', 'Addition & Subtraction with Friend Rules', 35, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 0),
(14, 1, 'ডান হাতে ১–৯ এবং বাম হাতে ১০–৯০ গণনা', 'Right Hand (1–9) & Left Hand (10–90) Math', 35, 'https://www.youtube.com/watch?v=M7lc1UVf-VE', 1),
(15, 1, 'চোখ বন্ধ করে কল্পনায় অ্যাবাকাস হিসাব', 'Visualizing Mental Abacus Speed Drills', 30, NULL, 0);

INSERT INTO batches (id, course_id, name_bn, name_en, schedule_bn, schedule_en, start_date, max_seats, enrolled_count, zoom_link, whatsapp_link, is_open) VALUES
(1, 1, 'হ্যান্ডরাইটিং ব্যাচ #১২ (সন্ধ্যা)', 'Handwriting Batch #12 (Evening)', 'শনি – বুধ · সন্ধ্যা ৭:০০ – ৭:৪৫', 'Sat – Wed · 7:00 – 7:45 PM', 'প্রতি মাসের ৫ তারিখ', 15, 9, 'https://zoom.us/j/example-batch-12', 'https://chat.whatsapp.com/example-batch-12', 1),
(2, 1, 'হ্যান্ডরাইটিং ব্যাচ #১৩ (বিকেল)', 'Handwriting Batch #13 (Afternoon)', 'রবি – বৃহস্পতি · বিকেল ৪:৩০ – ৫:১৫', 'Sun – Thu · 4:30 – 5:15 PM', 'প্রতি মাসের ১৫ তারিখ', 15, 5, 'https://zoom.us/j/example-batch-13', 'https://chat.whatsapp.com/example-batch-13', 1),
(3, 2, 'ড্রয়িং ক্যাম্প #০৮', 'Drawing Camp #08', 'টানা ৭ দিন · বিকেল ৫:০০ – ৫:৪৫', '7 Consecutive Days · 5:00 – 5:45 PM', 'আগামী শুক্রবার', 15, 8, 'https://zoom.us/j/example-drawing-08', 'https://chat.whatsapp.com/example-drawing-08', 1),
(4, 3, 'ক্লাস ৩–৫ বেসিক ব্যাচ', 'Class 3–5 Basic Batch', 'শনি, সোম, বুধ · রাত ৮:০০ – ৯:০০', 'Sat, Mon, Wed · 8:00 – 9:00 PM', 'প্রতি মাসের ১ তারিখ', 12, 7, 'https://zoom.us/j/example-class35', 'https://chat.whatsapp.com/example-class35', 1),
(5, 3, 'ক্লাস ৬–৮ ফাউন্ডেশন ব্যাচ', 'Class 6–8 Foundation Batch', 'রবি, মঙ্গল, বৃহস্পতি · রাত ৮:০০ – ৯:০০', 'Sun, Tue, Thu · 8:00 – 9:00 PM', 'প্রতি মাসের ১ তারিখ', 12, 6, 'https://zoom.us/j/example-class68', 'https://chat.whatsapp.com/example-class68', 1),
(6, 4, 'অ্যাবাকাস ব্যাচ #০৫', 'Abacus Batch #05', 'শনি, সোম, বুধ · বিকেল ৫:৩০ – ৬:১৫', 'Sat, Mon, Wed · 5:30 – 6:15 PM', 'আগামী সোমবার', 15, 6, 'https://zoom.us/j/example-abacus-05', 'https://chat.whatsapp.com/example-abacus-05', 1);

INSERT INTO enrollments (reference_code, user_id, course_id, batch_id, student_name, student_class, guardian_name, phone, payment_method, trx_id, amount_bdt, status) VALUES
('FE-2612-DEMO', 2, 1, 1, 'আরিয়ান আহমেদ', 'Class 4', 'সাবরিনা আক্তার', '01711111111', 'bkash', 'DEMO9K4M7X', 1500, 'approved'),
('FE-2612-PEND', NULL, 4, 6, 'নুসরাত জাহান', 'Class 3', 'কামরুল হাসান', '01822334455', 'nagad', 'NGD88421KP', 1000, 'pending');
