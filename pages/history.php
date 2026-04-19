<?php
/**
 * Tarix sahifasi
 * Foydalanuvchi barcha test natijalarini ko'radi
 * Qayta ishlash imkoniyati
 */
require_once '../config.php';

// Foydalanuvchi tekshiruvi
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/register.php');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Natijalarni olish
$stmt = mysqli_prepare($conn, "SELECT r.*, s.name as subject_name
                               FROM results r
                               JOIN subjects s ON r.subject_id = s.id
                               WHERE r.user_id = ?
                               ORDER BY r.created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$results = mysqli_stmt_get_result($stmt);
$history = [];
while ($row = mysqli_fetch_assoc($results)) {
    $history[] = $row;
}
mysqli_stmt_close($stmt);

$page_title = 'Mening natijalarim';
require_once '../includes/header.php';
?>

<div class="content-container" style="padding-top: 30px;">
    <div class="page-header fade-in">
        <h2><i class="bi bi-clock-history me-2"></i>Mening natijalarim</h2>
        <p><?php echo htmlspecialchars($_SESSION['user_name']); ?> - jami <?php echo count($history); ?> ta test</p>
    </div>

    <?php if (empty($history)): ?>
        <div class="alert-glass text-center fade-in">
            <div style="font-size: 3rem; margin-bottom: 10px;">📝</div>
            <p>Siz hali test ishlamagansiz.</p>
            <a href="<?php echo BASE_URL; ?>/pages/subjects.php" class="btn-glass mt-3 d-inline-block">
                <i class="bi bi-play-fill me-2"></i>Testni boshlash
            </a>
        </div>
    <?php else: ?>
        <?php foreach ($history as $item): ?>
            <?php
            $percentage = round(($item['correct_count'] / $item['total_questions']) * 100);
            $passed = $item['correct_count'] >= 18;
            $type_label = $item['test_type'] === 'exam' ? '🎯 Imtihon' : '🔁 Oddiy';
            ?>
            <div class="history-card fade-in">
                <div class="history-info">
                    <h6><?php echo htmlspecialchars($item['subject_name']); ?></h6>
                    <small><?php echo $type_label; ?> &bull; <?php echo date('d.m.Y H:i', strtotime($item['created_at'])); ?></small>
                </div>
                <div>
                    <span class="history-score <?php echo ($item['test_type'] === 'exam' && $passed) ? 'text-success' : (($item['test_type'] === 'exam' && !$passed) ? 'text-danger' : ''); ?>">
                        <?php echo (int)$item['correct_count']; ?>/<?php echo (int)$item['total_questions']; ?>
                    </span>
                    <?php if ($item['test_type'] === 'exam'): ?>
                        <br>
                        <span class="badge-glass <?php echo $passed ? 'badge-success' : 'badge-danger'; ?>">
                            <?php echo $passed ? "O'tdi" : "O'tmadi"; ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="text-center mt-4 fade-in">
            <a href="<?php echo BASE_URL; ?>/pages/subjects.php" class="btn-glass">
                <i class="bi bi-arrow-repeat me-2"></i>Barcha testlarni takrorlash
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
