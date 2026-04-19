<?php
/**
 * Fan tanlash sahifasi
 * Foydalanuvchi test ishlash uchun fanni tanlaydi
 */
require_once '../config.php';

// Foydalanuvchi tekshiruvi
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/register.php');
    exit;
}

$page_title = 'Fan tanlash';
require_once '../includes/header.php';

// Fanlar va savol sonini olish
$query = "SELECT s.*, COUNT(q.id) as question_count
          FROM subjects s
          LEFT JOIN questions q ON s.id = q.subject_id
          GROUP BY s.id
          ORDER BY s.name";
$result = mysqli_query($conn, $query);
$subjects = [];
while ($row = mysqli_fetch_assoc($result)) {
    $subjects[] = $row;
}

$icons = ['📐', '📚', '🌍', '💻', '🔬', '📖', '🎨', '🎵', '⚽', '🎭'];
?>

<div class="content-container" style="padding-top: 30px;">
    <div class="page-header fade-in">
        <h2><i class="bi bi-book me-2"></i>Fan tanlang</h2>
        <p>Salom, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>! Qaysi fandan test ishlaysiz?</p>
    </div>

    <?php if (empty($subjects)): ?>
        <div class="alert-glass text-center fade-in">
            <i class="bi bi-info-circle me-2"></i>Hozircha fanlar mavjud emas. Admin fan qo'shishi kerak.
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($subjects as $index => $subject): ?>
                <div class="col-6 fade-in">
                    <a href="<?php echo BASE_URL; ?>/pages/test_type.php?subject_id=<?php echo (int)$subject['id']; ?>"
                       class="subject-card">
                        <span class="subject-icon"><?php echo $icons[$index % count($icons)]; ?></span>
                        <div class="subject-name"><?php echo htmlspecialchars($subject['name']); ?></div>
                        <div class="subject-count"><?php echo (int)$subject['question_count']; ?> ta savol</div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="<?php echo BASE_URL; ?>/pages/history.php" class="btn-glass btn-glass-secondary">
            <i class="bi bi-clock-history me-2"></i>Mening natijalarim
        </a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
