<?php
/**
 * Test turi tanlash sahifasi
 * Oddiy test yoki 30 talik imtihon
 */
require_once '../config.php';

// Foydalanuvchi tekshiruvi
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/register.php');
    exit;
}

// Subject ID tekshirish
$subject_id = (int)($_GET['subject_id'] ?? 0);
if ($subject_id <= 0) {
    header('Location: ' . BASE_URL . '/pages/subjects.php');
    exit;
}

// Fan ma'lumotlarini olish
$stmt = mysqli_prepare($conn, "SELECT * FROM subjects WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $subject_id);
mysqli_stmt_execute($stmt);
$subject = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$subject) {
    header('Location: ' . BASE_URL . '/pages/subjects.php');
    exit;
}

// Savol sonini olish
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) as cnt FROM questions WHERE subject_id = ?");
mysqli_stmt_bind_param($stmt, "i", $subject_id);
mysqli_stmt_execute($stmt);
$question_count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['cnt'];
mysqli_stmt_close($stmt);

$page_title = htmlspecialchars($subject['name']) . ' - Test turi';
require_once '../includes/header.php';
?>

<div class="content-container" style="padding-top: 30px;">
    <div class="page-header fade-in">
        <h2><?php echo htmlspecialchars($subject['name']); ?></h2>
        <p>Test turini tanlang (<?php echo (int)$question_count; ?> ta savol mavjud)</p>
    </div>

    <div class="row g-3">
        <!-- Oddiy test -->
        <div class="col-12 fade-in">
            <a href="<?php echo BASE_URL; ?>/pages/test.php?subject_id=<?php echo $subject_id; ?>" class="test-type-card">
                <span class="type-icon">🔁</span>
                <div class="type-name">Oddiy test</div>
                <div class="type-desc">Barcha savollar ko'rsatiladi. Variant bosilganda darhol to'g'ri/xato ko'rinadi.</div>
            </a>
        </div>

        <!-- 30 talik imtihon -->
        <div class="col-12 fade-in">
            <?php if ($question_count >= 30): ?>
                <a href="<?php echo BASE_URL; ?>/pages/exam.php?subject_id=<?php echo $subject_id; ?>" class="test-type-card">
                    <span class="type-icon">🎯</span>
                    <div class="type-name">30 talik imtihon</div>
                    <div class="type-desc">30 ta random savol. Oxirida natija va grafik ko'rsatiladi. O'tish bali: 18/30</div>
                </a>
            <?php else: ?>
                <div class="test-type-card" style="opacity: 0.5; cursor: not-allowed;">
                    <span class="type-icon">🎯</span>
                    <div class="type-name">30 talik imtihon</div>
                    <div class="type-desc">Kamida 30 ta savol kerak (hozir: <?php echo (int)$question_count; ?> ta)</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- 100 talik imtihon -->
        <div class="col-12 fade-in">
            <?php if ($question_count >= 100): ?>
                <a href="<?php echo BASE_URL; ?>/pages/exam100.php?subject_id=<?php echo $subject_id; ?>" class="test-type-card">
                    <span class="type-icon">🏆</span>
                    <div class="type-name">100 talik imtihon</div>
                    <div class="type-desc">100 ta random savol. Har safar aralash tartibda. O'tish bali: 60/100</div>
                </a>
            <?php else: ?>
                <div class="test-type-card" style="opacity: 0.5; cursor: not-allowed;">
                    <span class="type-icon">🏆</span>
                    <div class="type-name">100 talik imtihon</div>
                    <div class="type-desc">Kamida 100 ta savol kerak (hozir: <?php echo (int)$question_count; ?> ta)</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?php echo BASE_URL; ?>/pages/subjects.php" class="btn-glass btn-glass-secondary">
            <i class="bi bi-arrow-left me-2"></i>Orqaga
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
