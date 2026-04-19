<?php
/**
 * 30 talik imtihon sahifasi
 * 30 ta random savol, oxirida natija
 */
require_once '../config.php';

// Foydalanuvchi tekshiruvi
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/register.php');
    exit;
}

// Subject ID
$subject_id = (int)($_GET['subject_id'] ?? 0);
if ($subject_id <= 0) {
    header('Location: ' . BASE_URL . '/pages/subjects.php');
    exit;
}

// Fan ma'lumotlari
$stmt = mysqli_prepare($conn, "SELECT * FROM subjects WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $subject_id);
mysqli_stmt_execute($stmt);
$subject = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$subject) {
    header('Location: ' . BASE_URL . '/pages/subjects.php');
    exit;
}

// Form yuborilganda - session dagi savollar bilan natijani hisoblash
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Session dan saqlangan savol ID larini olish
    $saved_ids = $_SESSION['exam_questions_' . $subject_id] ?? [];

    if (empty($saved_ids) || count($saved_ids) !== 30) {
        header('Location: ' . BASE_URL . '/pages/exam.php?subject_id=' . $subject_id);
        exit;
    }

    // Session dagi savollarni DB dan olish (aynan o'sha savollar)
    $placeholders = implode(',', array_fill(0, count($saved_ids), '?'));
    $types = str_repeat('i', count($saved_ids));
    $stmt = mysqli_prepare($conn, "SELECT * FROM questions WHERE id IN ($placeholders)");
    mysqli_stmt_bind_param($stmt, $types, ...$saved_ids);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $questions_map = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $questions_map[$row['id']] = $row;
    }
    mysqli_stmt_close($stmt);

    $correct_count = 0;
    $total = 30;

    foreach ($saved_ids as $qid) {
        if (!isset($questions_map[$qid])) continue;
        $answer = (int)($_POST['answer_' . $qid] ?? 0);
        if ($answer === (int)$questions_map[$qid]['correct_answer']) {
            $correct_count++;
        }
    }

    // Session dan tozalash
    unset($_SESSION['exam_questions_' . $subject_id]);

    // Natijani saqlash
    $user_id = (int)$_SESSION['user_id'];
    $stmt = mysqli_prepare($conn, "INSERT INTO results (user_id, subject_id, correct_count, total_questions, test_type) VALUES (?, ?, ?, ?, 'exam')");
    mysqli_stmt_bind_param($stmt, "iiii", $user_id, $subject_id, $correct_count, $total);
    mysqli_stmt_execute($stmt);
    $result_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // Natija sahifasiga yo'naltirish
    header('Location: ' . BASE_URL . '/pages/result.php?id=' . $result_id);
    exit;
}

// Savol sonini tekshirish
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) as cnt FROM questions WHERE subject_id = ?");
mysqli_stmt_bind_param($stmt, "i", $subject_id);
mysqli_stmt_execute($stmt);
$q_count = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

if ($q_count < 30) {
    header('Location: ' . BASE_URL . '/pages/test_type.php?subject_id=' . $subject_id);
    exit;
}

// Har safar 30 ta RANDOM savol olish (aralash)
$stmt = mysqli_prepare($conn, "SELECT * FROM questions WHERE subject_id = ? ORDER BY RAND() LIMIT 30");
mysqli_stmt_bind_param($stmt, "i", $subject_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$questions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $questions[] = $row;
}
mysqli_stmt_close($stmt);

// Session ga savollar ID larini saqlash (POST da aynan shu savollarni tekshirish uchun)
$_SESSION['exam_questions_' . $subject_id] = array_column($questions, 'id');

$page_title = htmlspecialchars($subject['name']) . ' - Imtihon';
require_once '../includes/header.php';

$labels = ['A', 'B', 'C', 'D'];
?>

<div class="content-container" style="padding-top: 20px;">
    <div class="page-header fade-in">
        <h2>🎯 <?php echo htmlspecialchars($subject['name']); ?></h2>
        <p>30 talik imtihon | O'tish bali: 18/30</p>
    </div>

    <!-- Progress bar -->
    <div class="exam-header fade-in">
        <div class="exam-info">
            <span class="exam-progress-text" id="progressText">0 / 30 javob berildi</span>
        </div>
        <div class="progress-glass mt-2">
            <div class="progress-fill" id="progressFill" style="width: 0%"></div>
        </div>
    </div>

    <form method="POST" action="" id="examForm">
        <?php foreach ($questions as $index => $q): ?>
            <div class="question-card fade-in" data-question="<?php echo $q['id']; ?>">
                <span class="question-number"><?php echo $index + 1; ?></span>
                <div class="question-text"><?php echo htmlspecialchars($q['question']); ?></div>

                <input type="hidden" name="answer_<?php echo $q['id']; ?>" id="answer_<?php echo $q['id']; ?>" value="0">

                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <button type="button"
                            class="exam-option"
                            data-option="<?php echo $i; ?>"
                            onclick="selectExamOption(this, <?php echo $q['id']; ?>)">
                        <span class="option-label"><?php echo $labels[$i - 1]; ?></span>
                        <?php echo htmlspecialchars($q['option' . $i]); ?>
                    </button>
                <?php endfor; ?>
            </div>
        <?php endforeach; ?>

        <div class="text-center mt-4 fade-in">
            <button type="submit" class="btn-glass btn-glass-success" style="font-size: 1.1rem; padding: 16px 40px;"
                    onclick="return confirm('Imtihonni yakunlashni xohlaysizmi?')">
                <i class="bi bi-check-circle me-2"></i>Yakunlash
            </button>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
