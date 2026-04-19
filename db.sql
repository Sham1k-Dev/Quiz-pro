-- Quiz Test Platformasi - Database
-- MySQL database yaratish

CREATE DATABASE IF NOT EXISTS quiz_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE quiz_app;

-- Foydalanuvchilar jadvali
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ism VARCHAR(100) NOT NULL,
    familiya VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Fanlar jadvali
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Savollar jadvali
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    question TEXT NOT NULL,
    option1 VARCHAR(255) NOT NULL,
    option2 VARCHAR(255) NOT NULL,
    option3 VARCHAR(255) NOT NULL,
    option4 VARCHAR(255) NOT NULL,
    correct_answer TINYINT NOT NULL COMMENT '1-4 orasida',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Natijalar jadvali
CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject_id INT NOT NULL,
    correct_count INT NOT NULL DEFAULT 0,
    total_questions INT NOT NULL DEFAULT 0,
    test_type VARCHAR(20) NOT NULL DEFAULT 'oddiy' COMMENT 'oddiy yoki exam',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin foydalanuvchi (login: admin, parol: admin123)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin qo'shish (parol: admin123)
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$8K1p/a0dR1xqM8k.GQbEReYDEJMWKCkh0dJnKJYxHAEB0h0jEMK2e');

-- Namuna fanlar
INSERT INTO subjects (name) VALUES 
('Matematika'),
('Ingliz tili'),
('Tarix'),
('Informatika');

-- Namuna savollar - Matematika
INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer) VALUES
(1, '2 + 2 = ?', '3', '4', '5', '6', 2),
(1, '10 * 5 = ?', '50', '40', '55', '45', 1),
(1, '100 / 4 = ?', '20', '25', '30', '15', 2),
(1, '15 - 7 = ?', '7', '9', '8', '6', 3),
(1, '3^3 = ?', '9', '18', '27', '81', 3),
(1, 'sqrt(144) = ?', '10', '11', '12', '13', 3),
(1, '7 * 8 = ?', '54', '56', '58', '48', 2),
(1, '999 + 1 = ?', '1001', '100', '1000', '999', 3),
(1, '45 / 9 = ?', '4', '5', '6', '7', 2),
(1, '12 * 12 = ?', '124', '134', '144', '154', 3);

-- Namuna savollar - Ingliz tili
INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer) VALUES
(2, '"Hello" so''zining tarjimasi nima?', 'Xayr', 'Salom', 'Rahmat', 'Kechirasiz', 2),
(2, '"Book" so''zining tarjimasi nima?', 'Daftar', 'Qalam', 'Kitob', 'Ruchka', 3),
(2, 'I ___ a student.', 'is', 'am', 'are', 'be', 2),
(2, 'She ___ to school every day.', 'go', 'going', 'goes', 'gone', 3),
(2, '"Apple" so''zining tarjimasi nima?', 'Nok', 'Olma', 'Uzum', 'Anor', 2),
(2, 'They ___ playing football.', 'is', 'am', 'are', 'be', 3),
(2, '"Water" so''zining tarjimasi nima?', 'Havo', 'Suv', 'Yer', 'Olov', 2),
(2, 'He ___ a doctor.', 'am', 'are', 'is', 'be', 3),
(2, '"Cat" so''zining tarjimasi nima?', 'It', 'Mushuk', 'Qush', 'Baliq', 2),
(2, 'We ___ friends.', 'is', 'am', 'are', 'be', 3);

-- Namuna savollar - Tarix
INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer) VALUES
(3, 'O''zbekiston qachon mustaqillikka erishdi?', '1990', '1991', '1992', '1993', 2),
(3, 'Amir Temur qachon tug''ilgan?', '1336', '1340', '1350', '1360', 1),
(3, 'Samarqand shahri necha yillik tarixga ega?', '2000', '2500', '2750', '2700', 3),
(3, 'Birinchi jahon urushi qachon boshlangan?', '1912', '1914', '1916', '1918', 2),
(3, 'Ikkinchi jahon urushi qachon tugagan?', '1943', '1944', '1945', '1946', 3),
(3, 'Buyuk Ipak yo''li qaysi davlatlarni bog''lagan?', 'Xitoy va Rim', 'Hindiston va Misr', 'Yaponiya va Gretsiya', 'Koreya va Eron', 1),
(3, 'Mirzo Ulug''bek rasadxonasi qayerda joylashgan?', 'Buxoro', 'Toshkent', 'Samarqand', 'Xiva', 3),
(3, 'O''zbekiston Respublikasining birinchi Prezidenti kim?', 'Sh.Mirziyoyev', 'I.Karimov', 'A.Aripov', 'N.Muhammadiyev', 2),
(3, 'Toshkent shahri necha yillik?', '2000', '2100', '2200', '2300', 3),
(3, 'Buxoro shahri qachon asos solingan?', 'Miloddan avvalgi 500-yil', 'Miloddan avvalgi 300-yil', 'Miloddan avvalgi 100-yil', 'Milodiy 100-yil', 1);

-- Namuna savollar - Informatika
INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer) VALUES
(4, 'HTML nimaning qisqartmasi?', 'Hyper Text Markup Language', 'High Tech Modern Language', 'Hyper Transfer Markup Language', 'Home Tool Markup Language', 1),
(4, 'CSS nimaning qisqartmasi?', 'Computer Style Sheet', 'Cascading Style Sheet', 'Creative Style System', 'Colorful Style Sheet', 2),
(4, '1 bayt necha bitdan iborat?', '4', '8', '16', '32', 2),
(4, 'JavaScript qaysi kompaniya tomonidan yaratilgan?', 'Microsoft', 'Google', 'Netscape', 'Apple', 3),
(4, 'PHP qanday dasturlash tili?', 'Frontend', 'Backend', 'Mobile', 'Desktop', 2),
(4, 'MySQL nima?', 'Dasturlash tili', 'Ma''lumotlar bazasi', 'Operatsion tizim', 'Brauzer', 2),
(4, 'RAM nimaning qisqartmasi?', 'Read Access Memory', 'Random Access Memory', 'Run Access Memory', 'Real Access Memory', 2),
(4, 'CPU nimaning qisqartmasi?', 'Central Processing Unit', 'Computer Personal Unit', 'Central Program Utility', 'Computer Processing Unit', 1),
(4, 'IP manzil nima uchun ishlatiladi?', 'Qurilmani aniqlash', 'Faylni saqlash', 'Dastur yaratish', 'Xotira tozalash', 1),
(4, 'Linux nima?', 'Brauzer', 'Dasturlash tili', 'Operatsion tizim', 'Ma''lumotlar bazasi', 3);
