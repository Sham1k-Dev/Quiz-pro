<?php
/**
 * Admin Panel - Dashboard
 * Umumiy statistika
 */
$page_title = 'Dashboard';
require_once 'admin_header.php';

// Statistikalar
$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users"))['cnt'];
$subjects_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM subjects"))['cnt'];
$questions_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM questions"))['cnt'];
$results_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM results"))['cnt'];

// Oxirgi 5 ta natija
$recent_results = mysqli_query($conn, "SELECT r.*, u.ism, u.familiya, s.name as subject_name
                                       FROM results r
                                       JOIN users u ON r.user_id = u.id
                                       JOIN subjects s ON r.subject_id = s.id
                                       ORDER BY r.created_at DESC LIMIT 5");
?>

<div class="page-header fade-in">
    <h2><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>
    <p>Xush kelibsiz, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>!</p>
</div>

<!-- Statistika kartalari -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3 fade-in">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-number"><?php echo $users_count; ?></div>
            <div class="stat-label">Foydalanuvchilar</div>
        </div>
    </div>
    <div class="col-6 col-md-3 fade-in">
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div class="stat-number"><?php echo $subjects_count; ?></div>
            <div class="stat-label">Fanlar</div>
        </div>
    </div>
    <div class="col-6 col-md-3 fade-in">
        <div class="stat-card">
            <div class="stat-icon">❓</div>
            <div class="stat-number"><?php echo $questions_count; ?></div>
            <div class="stat-label">Savollar</div>
        </div>
    </div>
    <div class="col-6 col-md-3 fade-in">
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-number"><?php echo $results_count; ?></div>
            <div class="stat-label">Ishlangan testlar</div>
        </div>
    </div>
</div>

<!-- Oxirgi natijalar -->
<div class="glass-card fade-in">
    <h5 class="mb-3"><i class="bi bi-clock-history me-2"></i>Oxirgi natijalar</h5>

    <?php if (mysqli_num_rows($recent_results) > 0): ?>
        <div class="table-responsive table-glass">
            <table class="table">
                <thead>
                    <tr>
                        <th>Foydalanuvchi</th>
                        <th>Fan</th>
                        <th>Natija</th>
                        <th>Sana</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($recent_results)): ?>
                        <?php $passed = ($row['test_type'] === 'exam' && $row['correct_count'] >= 18); ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['ism'] . ' ' . $row['familiya']); ?></td>
                            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                            <td>
                                <span class="badge-glass <?php echo ($row['test_type'] === 'exam') ? ($passed ? 'badge-success' : 'badge-danger') : ''; ?>">
                                    <?php echo (int)$row['correct_count']; ?>/<?php echo (int)$row['total_questions']; ?>
                                </span>
                            </td>
                            <td><small><?php echo date('d.m.Y H:i', strtotime($row['created_at'])); ?></small></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-center" style="color: var(--text-light);">Hali natijalar mavjud emas</p>
    <?php endif; ?>
</div>

<?php require_once 'admin_footer.php'; ?>
