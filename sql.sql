DROP DATABASE IF EXISTS english_for_kids;
CREATE DATABASE english_for_kids DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE english_for_kids;

-- 1. جدول المستخدمين
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('student', 'parent', 'admin') DEFAULT 'student',
    stars_count INT DEFAULT 0
);

-- 2. جدول الدروس والمستويات الأولى
CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    level_num INT,
    title VARCHAR(255),
    image_url VARCHAR(255),
    english_text TEXT,
    arabic_translation TEXT
);

-- 3. جدول الأسئلة الشاملة (للمستوى السادس والامتحانات)
CREATE TABLE games_data (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    question_text VARCHAR(255),
    correct_answer VARCHAR(100),
    wrong_answer_1 VARCHAR(100),
    wrong_answer_2 VARCHAR(100),
    question_image VARCHAR(255)
);

-- 4. جدول متابعة تقدم الأطفال
CREATE TABLE user_progress (
    progress_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    level_completed INT,
    total_stars INT DEFAULT 0,
    last_played TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


-- ==========================================
--  4 جداول احتياطية للمستقبل (جاهزة للاستخدام في أي وقت)
-- ==========================================

-- الجدول الاحتياطي 1: لو حبيتي تضيفي نظام مكافآت أو شهادات هدايا للأطفال
CREATE TABLE certificates_rewards (
    reward_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    reward_title VARCHAR(150),
    earned_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    certificate_code VARCHAR(100) UNIQUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- الجدول الاحتياطي 2: لو حبيتي تضيفي بوكس رسايل أو تواصل بين أولياء الأمور والإدارة
CREATE TABLE contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100),
    sender_email VARCHAR(100),
    message_subject VARCHAR(200),
    message_body TEXT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- الجدول الاحتياطي 3: لو حبيتي تعملي إحصائيات وتقييم من الأطفال للألعاب (كام نجمة عجبتهم اللعبة)
CREATE TABLE game_reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    game_type_name VARCHAR(100),
    rating_stars INT DEFAULT 5,
    review_comment VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- الجدول الاحتياطي 4: لو حبيتي تخزني إعدادات الموقع العامة (اسم الموقع، تعطيل الصوت، الألوان الأساسية)
CREATE TABLE site_settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE,
    setting_value VARCHAR(255)
);


-- ==========================================
--  إدخال البيانات الأساسية للحروف والأسئلة
-- ==========================================

-- إدخال بيانات الحروف والمستويات الأساسية
INSERT INTO lessons (level_num, title, image_url, english_text) VALUES 
(1, 'Letter A', 'https://cdn-icons-png.flaticon.com/512/732/732178.png', 'A'),
(1, 'Letter B', 'https://cdn-icons-png.flaticon.com/512/732/732179.png', 'B'),
(1, 'Letter C', 'https://cdn-icons-png.flaticon.com/512/732/732180.png', 'C'),
(1, 'Letter D', 'https://cdn-icons-png.flaticon.com/512/732/732181.png', 'D'),
(1, 'Letter E', 'https://cdn-icons-png.flaticon.com/512/732/732182.png', 'E'),
(1, 'Letter F', 'https://cdn-icons-png.flaticon.com/512/732/732183.png', 'F'),
(1, 'Letter G', 'https://cdn-icons-png.flaticon.com/512/732/732184.png', 'G'),
(1, 'Letter H', 'https://cdn-icons-png.flaticon.com/512/732/732185.png', 'H'),
(1, 'Letter I', 'https://cdn-icons-png.flaticon.com/512/732/732186.png', 'I'),
(1, 'Letter J', 'https://cdn-icons-png.flaticon.com/512/732/732187.png', 'J'),
(1, 'Letter K', 'https://cdn-icons-png.flaticon.com/512/732/732188.png', 'K'),
(1, 'Letter L', 'https://cdn-icons-png.flaticon.com/512/732/732189.png', 'L'),
(1, 'Letter M', 'https://cdn-icons-png.flaticon.com/512/732/732190.png', 'M'),
(1, 'Letter N', 'https://cdn-icons-png.flaticon.com/512/732/732191.png', 'N'),
(1, 'Letter O', 'https://cdn-icons-png.flaticon.com/512/732/732192.png', 'O'),
(1, 'Letter P', 'https://cdn-icons-png.flaticon.com/512/732/732193.png', 'P'),
(1, 'Letter Q', 'https://cdn-icons-png.flaticon.com/512/732/732194.png', 'Q'),
(1, 'Letter R', 'https://cdn-icons-png.flaticon.com/512/732/732195.png', 'R'),
(1, 'Letter S', 'https://cdn-icons-png.flaticon.com/512/732/732196.png', 'S'),
(1, 'Letter T', 'https://cdn-icons-png.flaticon.com/512/732/732197.png', 'T'),
(1, 'Letter U', 'https://cdn-icons-png.flaticon.com/512/732/732198.png', 'U'),
(1, 'Letter V', 'https://cdn-icons-png.flaticon.com/512/732/732199.png', 'V'),
(1, 'Letter W', 'https://cdn-icons-png.flaticon.com/512/732/732200.png', 'W'),
(1, 'Letter X', 'https://cdn-icons-png.flaticon.com/512/732/732201.png', 'X'),
(1, 'Letter Y', 'https://cdn-icons-png.flaticon.com/512/732/732202.png', 'Y'),
(1, 'Letter Z', 'https://cdn-icons-png.flaticon.com/512/732/732203.png', 'Z');

INSERT INTO lessons (level_num, title, image_url, english_text, arabic_translation) VALUES 
(2, 'Apple', 'https://cdn-icons-png.flaticon.com/512/415/415733.png', 'Apple', 'Apple'),
(5, 'The Little Star', 'https://cdn-icons-png.flaticon.com/512/1155/1155604.png', 'Once upon a time', 'Once upon a time');

-- إدخل أسئلة التحدي الشامل للمستوى السادس (من A إلى Z كاملة)
INSERT INTO games_data (question_text, correct_answer, wrong_answer_1, wrong_answer_2, question_image) VALUES 
('What letter is this?', 'A', 'B', 'C', 'https://cdn-icons-png.flaticon.com/512/732/732178.png'),
('What letter is this?', 'B', 'A', 'D', 'https://cdn-icons-png.flaticon.com/512/732/732179.png'),
('What letter is this?', 'C', 'E', 'F', 'https://cdn-icons-png.flaticon.com/512/732/732180.png'),
('What letter is this?', 'D', 'C', 'G', 'https://cdn-icons-png.flaticon.com/512/732/732181.png'),
('What letter is this?', 'E', 'H', 'I', 'https://cdn-icons-png.flaticon.com/512/732/732182.png'),
('What letter is this?', 'F', 'J', 'K', 'https://cdn-icons-png.flaticon.com/512/732/732183.png'),
('What letter is this?', 'G', 'L', 'M', 'https://cdn-icons-png.flaticon.com/512/732/732184.png'),
('What letter is this?', 'H', 'N', 'O', 'https://cdn-icons-png.flaticon.com/512/732/732185.png'),
('What letter is this?', 'I', 'P', 'Q', 'https://cdn-icons-png.flaticon.com/512/732/732186.png'),
('What letter is this?', 'J', 'R', 'S', 'https://cdn-icons-png.flaticon.com/512/732/732187.png'),
('What letter is this?', 'K', 'T', 'U', 'https://cdn-icons-png.flaticon.com/512/732/732188.png'),
('What letter is this?', 'L', 'V', 'W', 'https://cdn-icons-png.flaticon.com/512/732/732199.png'),
('What letter is this?', 'M', 'X', 'Y', 'https://cdn-icons-png.flaticon.com/512/732/732190.png'),
('What letter is this?', 'N', 'Z', 'A', 'https://cdn-icons-png.flaticon.com/512/732/732191.png'),
('What letter is this?', 'O', 'B', 'C', 'https://cdn-icons-png.flaticon.com/512/732/732192.png'),
('What letter is this?', 'P', 'D', 'E', 'https://cdn-icons-png.flaticon.com/512/732/732193.png'),
('What letter is this?', 'Q', 'F', 'G', 'https://cdn-icons-png.flaticon.com/512/732/732194.png'),
('What letter is this?', 'R', 'H', 'I', 'https://cdn-icons-png.flaticon.com/512/732/732195.png'),
('What letter is this?', 'S', 'J', 'K', 'https://cdn-icons-png.flaticon.com/512/732/732196.png'),
('What letter is this?', 'T', 'L', 'M', 'https://cdn-icons-png.flaticon.com/512/732/732197.png'),
('What letter is this?', 'U', 'N', 'O', 'https://cdn-icons-png.flaticon.com/512/732/732198.png'),
('What letter is this?', 'V', 'P', 'Q', 'https://cdn-icons-png.flaticon.com/512/732/732199.png'),
('What letter is this?', 'W', 'R', 'S', 'https://cdn-icons-png.flaticon.com/512/732/732200.png'),
('What letter is this?', 'X', 'T', 'U', 'https://cdn-icons-png.flaticon.com/512/732/732201.png'),
('What letter is this?', 'Y', 'V', 'W', 'https://cdn-icons-png.flaticon.com/512/732/732202.png'),
('What letter is this?', 'Z', 'X', 'A', 'https://cdn-icons-png.flaticon.com/512/732/732203.png');