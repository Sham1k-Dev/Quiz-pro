<?php
/**
 * Natija sahifasi
 * Imtihon natijasi, grafik (Chart.js)
 */
require_once '../config.php';

// Foydalanuvchi tekshiruvi
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/register.php');
    exit;
}

// Result ID
$result_id = (int)($_GET['id'] ?? 0);
if ($result_id <= 0) {
    header('Location: ' . BASE_URL . '/pages/subjects.php');
    exit;
}

// Natija ma'lumotlarini olish
$user_id = (int)$_SESSION['user_id'];
$stmt = mysqli_prepare($conn, "SELECT r.*, s.name as subject_name
                               FROM results r
                               JOIN subjects s ON r.subject_id = s.id
                               WHERE r.id = ? AND r.user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $result_id, $user_id);
mysqli_stmt_execute($stmt);
$result_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$result_data) {
    header('Location: ' . BASE_URL . '/pages/subjects.php');
    exit;
}

$correct = (int)$result_data['correct_count'];
$total = (int)$result_data['total_questions'];
$wrong = $total - $correct;
$percentage = round(($correct / $total) * 100);
$test_type = $result_data['test_type'];

// O'tish bali: 30 talik = 18, 100 talik = 60
if ($test_type === 'exam100') {
    $pass_threshold = 60;
} elseif ($test_type === 'exam') {
    $pass_threshold = 18;
} else {
    $pass_threshold = 0; // oddiy testda o'tish/o'tmaslik yo'q
}
$passed = ($test_type !== 'oddiy') && ($correct >= $pass_threshold);
$is_exam = in_array($test_type, ['exam', 'exam100']);

$page_title = 'Natija';
require_once '../includes/header.php';
?>

<div class="content-container" style="padding-top: 30px;">
    <div class="result-section fade-in">
        <?php if ($is_exam && $passed): ?>
            <div class="result-icon">🎉</div>
            <h2 class="mb-3">Tabriklaymiz!</h2>
            <p class="result-text">Siz <strong><?php echo htmlspecialchars($result_data['subject_name']); ?></strong> fanidan imtihondan muvaffaqiyatli o'tdingiz!</p>
        <?php elseif ($is_exam && !$passed): ?>
            <div class="result-icon">😔</div>
            <h2 class="mb-3">Afsuski...</h2>
            <p class="result-text">Siz <strong><?php echo htmlspecialchars($result_data['subject_name']); ?></strong> fanidan imtihondan o'ta olmadingiz. Qayta urinib ko'ring!</p>
        <?php else: ?>
            <div class="result-icon">📊</div>
            <h2 class="mb-3">Natijangiz</h2>
            <p class="result-text"><strong><?php echo htmlspecialchars($result_data['subject_name']); ?></strong> fanidan test natijangiz:</p>
        <?php endif; ?>

        <div class="result-score"><?php echo $correct; ?> / <?php echo $total; ?></div>
        <p class="mt-2" style="color: var(--text-light);"><?php echo $percentage; ?>% to'g'ri</p>
    </div>

    <!-- Grafik -->
    <div class="chart-container fade-in">
        <canvas id="resultChart" width="300" height="300"></canvas>
    </div>

    <!-- Tafsilotlar -->
    <div class="glass p-3 mb-4 fade-in">
        <div class="row text-center">
            <div class="col-4">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--success);"><?php echo $correct; ?></div>
                <small style="color: var(--text-light);">To'g'ri</small>
            </div>
            <div class="col-4">
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--danger);"><?php echo $wrong; ?></div>
                <small style="color: var(--text-light);">Noto'g'ri</small>
            </div>
            <div class="col-4">
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $total; ?></div>
                <small style="color: var(--text-light);">Jami</small>
            </div>
        </div>
    </div>

    <!-- Tugmalar -->
    <div class="text-center fade-in">
        <?php
        // Test turiga qarab qayta ishlash linki
        if ($test_type === 'exam100') {
            $retry_url = BASE_URL . '/pages/exam100.php?subject_id=' . (int)$result_data['subject_id'];
        } elseif ($test_type === 'exam') {
            $retry_url = BASE_URL . '/pages/exam.php?subject_id=' . (int)$result_data['subject_id'];
        } else {
            $retry_url = BASE_URL . '/pages/test.php?subject_id=' . (int)$result_data['subject_id'];
        }
        ?>
        <a href="<?php echo $retry_url; ?>" class="btn-glass mb-2 d-block">
            <i class="bi bi-arrow-repeat me-2"></i>Qayta ishlash
        </a>
        <a href="<?php echo BASE_URL; ?>/pages/subjects.php" class="btn-glass btn-glass-secondary mb-2 d-block">
            <i class="bi bi-book me-2"></i>Boshqa fan
        </a>
        <a href="<?php echo BASE_URL; ?>/pages/history.php" class="btn-glass btn-glass-warning d-block">
            <i class="bi bi-clock-history me-2"></i>Barcha natijalar
        </a>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('resultChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ["To'g'ri javoblar", "Noto'g'ri javoblar"],
            datasets: [{
                data: [<?php echo $correct; ?>, <?php echo $wrong; ?>],
                backgroundColor: [
                    'rgba(0, 200, 83, 0.8)',
                    'rgba(255, 23, 68, 0.8)'
                ],
                borderColor: [
                    'rgba(0, 200, 83, 1)',
                    'rgba(255, 23, 68, 1)'
                ],
                borderWidth: 2,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            cutout: '60%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: 'rgba(255,255,255,0.85)',
                        padding: 16,
                        font: { size: 13, weight: '500' }
                    }
                }
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
