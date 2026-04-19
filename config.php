<?php
/**
 * Quiz App - Konfiguratsiya fayli
 * MySQL ulanish sozlamalari
 */

// Database sozlamalari
// HOSTING UCHUN: quyidagi qiymatlarni hosting paneldan olgan ma'lumotlaringiz bilan almashtiring
define('DB_HOST', 'localhost');       // Hostingda odatda 'localhost'
define('DB_USER', 'root');            // Hosting DB username
define('DB_PASS', '');                // Hosting DB password
define('DB_NAME', 'quiz_app');        // Hosting DB name

// MySQL ulanish
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Ulanishni tekshirish
if (!$conn) {
    die("MySQL ulanish xatosi: " . mysqli_connect_error());
}

// UTF-8 charset
mysqli_set_charset($conn, "utf8mb4");

// Session boshlash
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Asosiy URL
// HOSTING UCHUN: agar domen root ga qo'ysangiz '' qiling, subfolder bo'lsa '/Quiz-pro' qoldiring
define('BASE_URL', '/Quiz-pro');
