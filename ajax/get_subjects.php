<?php
/**
 * AJAX - Fanlar ro'yxatini qaytarish
 * JSON formatda
 */
require_once '../config.php';

header('Content-Type: application/json; charset=utf-8');

$query = "SELECT s.id, s.name, COUNT(q.id) as question_count
          FROM subjects s
          LEFT JOIN questions q ON s.id = q.subject_id
          GROUP BY s.id
          ORDER BY s.name";
$result = mysqli_query($conn, $query);

$subjects = [];
while ($row = mysqli_fetch_assoc($result)) {
    $subjects[] = [
        'id' => (int)$row['id'],
        'name' => $row['name'],
        'question_count' => (int)$row['question_count']
    ];
}

echo json_encode($subjects);
