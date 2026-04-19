<?php
/**
 * AJAX - Test natijasini saqlash
 * POST: user_id, subject_id, correct_count, total_questions, test_type
 */
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'POST method kerak']);
    exit;
}

$user_id = (int)($_POST['user_id'] ?? 0);
$subject_id = (int)($_POST['subject_id'] ?? 0);
$correct_count = (int)($_POST['correct_count'] ?? 0);
$total_questions = (int)($_POST['total_questions'] ?? 0);
$test_type = $_POST['test_type'] ?? 'oddiy';

// Validatsiya
if ($user_id <= 0 || $subject_id <= 0 || $total_questions <= 0) {
    echo json_encode(['error' => 'Noto\'g\'ri ma\'lumot']);
    exit;
}

// test_type faqat "oddiy", "exam" yoki "exam100" bo'lishi mumkin
if (!in_array($test_type, ['oddiy', 'exam', 'exam100'])) {
    $test_type = 'oddiy';
}

$stmt = mysqli_prepare($conn, "INSERT INTO results (user_id, subject_id, correct_count, total_questions, test_type) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iiiis", $user_id, $subject_id, $correct_count, $total_questions, $test_type);

if (mysqli_stmt_execute($stmt)) {
    $result_id = mysqli_insert_id($conn);
    echo json_encode(['success' => true, 'result_id' => $result_id]);
} else {
    echo json_encode(['error' => 'Saqlashda xatolik']);
}

mysqli_stmt_close($stmt);
