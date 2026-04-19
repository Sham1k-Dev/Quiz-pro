<?php
/**
 * AJAX - Savollarni qaytarish
 * JSON formatda
 */
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$subject_id = (int)($_GET['subject_id'] ?? 0);
$limit = (int)($_GET['limit'] ?? 0);

if ($subject_id <= 0) {
    echo json_encode(['error' => 'subject_id kerak']);
    exit;
}

$query = "SELECT id, question, option1, option2, option3, option4, correct_answer
          FROM questions WHERE subject_id = ? ORDER BY RAND()";

if ($limit > 0) {
    $query .= " LIMIT ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $subject_id, $limit);
} else {
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $subject_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$questions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $questions[] = [
        'id' => (int)$row['id'],
        'question' => $row['question'],
        'options' => [
            $row['option1'],
            $row['option2'],
            $row['option3'],
            $row['option4']
        ],
        'correct' => (int)$row['correct_answer']
    ];
}

mysqli_stmt_close($stmt);
echo json_encode($questions);
