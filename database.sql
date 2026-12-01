CREATE DATABASE IF NOT EXISTS eduspace_db;
USE eduspace_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student'
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    author_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    level VARCHAR(30) DEFAULT 'Beginner',
    status ENUM('draft', 'pending', 'published', 'rejected') DEFAULT 'draft',
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    type ENUM('text', 'video', 'pdf') DEFAULT 'text',
    content TEXT NOT NULL,
    sort_order INT DEFAULT 1,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE learning_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    material_id INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (enrollment_id, material_id),
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (material_id) REFERENCES materials(id) ON DELETE CASCADE
);

CREATE TABLE quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text TEXT NOT NULL,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    answer_text VARCHAR(255) NOT NULL,
    is_correct TINYINT(1) DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);

CREATE TABLE quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT DEFAULT 0,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE discussions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Data Awal
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin EduSpace', 'admin@eduspace.id', 'admin123', 'admin'),
('Budi Santoso', 'budi@eduspace.id', 'student123', 'student'),
('Siti Rahma', 'siti@eduspace.id', 'student123', 'student');

INSERT INTO categories (name) VALUES
('Programming'),
('Database'),
('UI/UX Design'),
('Mathematics & Statistics'),
('Data Analytics');

INSERT INTO courses (category_id, author_id, title, description, level, status) VALUES
(1, 2, 'Dasar PHP & MySQL untuk Pemula', 'Belajar membuat website dinamis menggunakan PHP dan database MySQL di XAMPP dari nol.', 'Beginner', 'published'),
(2, 3, 'Perancangan Database & Normalisasi', 'Memahami ERD, Primary Key, Foreign Key, serta normalisasi 1NF sampai 3NF.', 'Intermediate', 'published'),
(5, 2, 'SQL untuk Analisis Data', 'Mengolah data menggunakan SELECT, JOIN, GROUP BY, dan agregasi SQL.', 'Beginner', 'published'),
(3, 3, 'Pengantar UI/UX Design', 'Belajar membuat wireframe, layout responsif, dan prinsip usability web.', 'Beginner', 'published'),
(4, 2, 'Statistika Dasar Mahasiswa', 'Materi probabilitas, mean, median, standar deviasi, dan regresi sederhana.', 'Intermediate', 'published'),
(1, 3, 'Algoritma & Struktur Data', 'Array, stack, queue, sorting, dan logika pemrograman untuk persiapan ujian.', 'Advanced', 'published'),
(2, 2, 'Optimasi Query MySQL', 'Contoh kelas yang masih menunggu persetujuan admin.', 'Advanced', 'pending');

INSERT INTO materials (course_id, title, type, content, sort_order) VALUES
(1, 'Pengenalan XAMPP dan PHP', 'text', 'XAMPP digunakan untuk menjalankan server lokal Apache dan database MySQL di laptop.

Simpan file PHP di folder C:\xampp\htdocs\eduspace lalu buka lewat http://localhost/eduspace.', 1),
(1, 'Koneksi Database dengan MySQLi', 'text', 'Gunakan fungsi mysqli_connect("localhost", "root", "", "eduspace_db") untuk menghubungkan PHP dengan MySQL.

Setelah terhubung, kita bisa menjalankan query SELECT, INSERT, UPDATE, dan DELETE menggunakan mysqli_query().', 2),
(1, 'Video Belajar PHP Dasar', 'video', 'https://www.youtube.com/embed/l1W2OwV5rgY', 3),
(2, 'Konsep ERD dan Relasi Tabel', 'text', 'ERD menggambarkan hubungan antar tabel di database menggunakan Primary Key dan Foreign Key.', 1),
(2, 'Normalisasi 1NF, 2NF, 3NF', 'text', 'Normalisasi bertujuan menghilangkan data ganda (redundansi) agar database tetap rapi dan konsisten.', 2);

INSERT INTO quizzes (course_id, title) VALUES
(1, 'Kuis Dasar PHP & MySQL'),
(2, 'Kuis ERD & Normalisasi');

INSERT INTO questions (quiz_id, question_text) VALUES
(1, 'Fungsi PHP untuk menghubungkan ke database MySQL menggunakan MySQLi adalah?'),
(1, 'Fungsi PHP yang dipakai untuk mengenkripsi/hash password secara aman adalah?'),
(2, 'Kunci yang menghubungkan satu tabel dengan tabel lain disebut?');

INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(1, 'mysqli_connect()', 1),
(1, 'mysql_open()', 0),
(1, 'connect_db()', 0),
(2, 'md5()', 0),
(2, 'password_hash()', 1),
(2, 'hash_text()', 0),
(3, 'Foreign Key', 1),
(3, 'Unique Key', 0),
(3, 'Super Key', 0);

INSERT INTO enrollments (user_id, course_id) VALUES (2, 1);
INSERT INTO learning_progress (enrollment_id, material_id) VALUES (1, 1);
INSERT INTO discussions (course_id, user_id, message) VALUES
(1, 2, 'Halo semua, kalau ada error di XAMPP bisa tanya di sini ya!');
