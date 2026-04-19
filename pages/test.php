<?php
/**
 * Oddiy test sahifasi
 * Savollar pastga scroll bo'lib chiqadi
 * Variant bosilganda darhol to'g'ri/xato ko'rsatiladi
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

// Savollarni olish (random tartibda)
$stmt = mysqli_prepare($conn, "SELECT * FROM questions WHERE subject_id = ? ORDER BY RAND()");
mysqli_stmt_bind_param($stmt, "i", $subject_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$questions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $questions[] = $row;
}
mysqli_stmt_close($stmt);

$page_title = htmlspecialchars($subject['name']) . ' - Oddiy test';
require_once '../includes/header.php';

$labels = ['A', 'B', 'C', 'D'];
?>

<div class="content-container" style="padding-top: 20px;">
    <div class="page-header fade-in">
        <h2><?php echo htmlspecialchars($subject['name']); ?></h2>
        <p>Oddiy test - <?php echo count($questions); ?> ta savol</p>
    </div>

    <?php if (empty($questions)): ?>
        <div class="alert-glass text-center">
            <i class="bi bi-info-circle me-2"></i>Bu fanda hali savollar mavjud emas.
        </div>
    <?php else: ?>
        <div id="questionsContainer">
            <?php foreach ($questions as $index => $q): ?>
                <div class="question-card fade-in" data-question="<?php echo $q['id']; ?>">
                    <span class="question-number"><?php echo $index + 1; ?></span>
                    <div class="question-text"><?php echo htmlspecialchars($q['question']); ?></div>

                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <button type="button"
                                class="option-btn"
                                data-option="<?php echo $i; ?>"
                                onclick="checkAnswer(this, <?php echo $q['id']; ?>, <?php echo $i; ?>, <?php echo (int)$q['correct_answer']; ?>)">
                            <span class="option-label"><?php echo $labels[$i - 1]; ?></span>
                            <?php echo htmlspecialchars($q['option' . $i]); ?>
                        </button>
                    <?php endfor; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4 fade-in">
            <a href="<?php echo BASE_URL; ?>/pages/test_type.php?subject_id=<?php echo $subject_id; ?>" class="btn-glass btn-glass-secondary me-2">
                <i class="bi bi-arrow-left me-1"></i>Orqaga
            </a>
            <a href="<?php echo BASE_URL; ?>/pages/subjects.php" class="btn-glass">
                <i class="bi bi-book me-1"></i>Boshqa fan
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
