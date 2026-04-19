<?php
/**
 * Admin Panel - Statistika
 * Foydalanuvchilar ro'yxati va natijalari
 */
$page_title = 'Statistika';
require_once 'admin_header.php';

// Foydalanuvchilar ro'yxati va ularning natijalari
$users = mysqli_query($conn, "SELECT u.*,
                                     COUNT(r.id) as test_count,
                                     COALESCE(SUM(r.correct_count), 0) as total_correct,
                                     COALESCE(SUM(r.total_questions), 0) as total_questions
                              FROM users u
                              LEFT JOIN results r ON u.id = r.user_id
                              GROUP BY u.id
                              ORDER BY u.created_at DESC");

// Tanlangan foydalanuvchi natijalari
$selected_user = (int)($_GET['user_id'] ?? 0);
$user_results = null;

if ($selected_user > 0) {
    $stmt = mysqli_prepare($conn, "SELECT r.*, s.name as subject_name
                                   FROM results r
                                   JOIN subjects s ON r.subject_id = s.id
                                   WHERE r.user_id = ?
                                   ORDER BY r.created_at DESC");
    mysqli_stmt_bind_param($stmt, "i", $selected_user);
    mysqli_stmt_execute($stmt);
    $user_results = mysqli_stmt_get_result($stmt);

    // Foydalanuvchi ma'lumotlari
    $stmt2 = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $selected_user);
    mysqli_stmt_execute($stmt2);
    $selected_user_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));
    mysqli_stmt_close($stmt2);
}
?>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="page-header fade-in">
            <h2><i class="bi bi-bar-chart me-2"></i>Statistika</h2>
        </div>

        <?php if ($selected_user > 0 && $selected_user_data): ?>
            <!-- Tanlangan foydalanuvchi natijalari -->
            <div class="glass-card mb-4 fade-in">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        <i class="bi bi-person-fill me-2"></i>
                        <?php echo htmlspecialchars($selected_user_data['ism'] . ' ' . $selected_user_data['familiya']); ?>
                    </h5>
                    <a href="<?php echo BASE_URL; ?>/admin/statistics.php" class="btn-glass btn-glass-secondary" style="padding: 6px 14px; font-size: 0.85rem;">
                        <i class="bi bi-arrow-left me-1"></i>Orqaga
                    </a>
                </div>

                <?php if (mysqli_num_rows($user_results) > 0): ?>
                    <div class="table-responsive table-glass">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Fan</th>
                                    <th>Tur</th>
                                    <th>Natija</th>
                                    <th>Holat</th>
                                    <th>Sana</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $num = 1; while ($r = mysqli_fetch_assoc($user_results)): ?>
                                    <?php $passed = ($r['test_type'] === 'exam' && $r['correct_count'] >= 18); ?>
                                    <tr>
                                        <td><?php echo $num++; ?></td>
                                        <td><?php echo htmlspecialchars($r['subject_name']); ?></td>
                                        <td>
                                            <span class="badge-glass" style="background: rgba(108,99,255,0.2);">
                                                <?php echo $r['test_type'] === 'exam' ? '🎯 Imtihon' : '🔁 Oddiy'; ?>
                                            </span>
                                        </td>
                                        <td><strong><?php echo (int)$r['correct_count']; ?>/<?php echo (int)$r['total_questions']; ?></strong></td>
                                        <td>
                                            <?php if ($r['test_type'] === 'exam'): ?>
                                                <span class="badge-glass <?php echo $passed ? 'badge-success' : 'badge-danger'; ?>">
                                                    <?php echo $passed ? "O'tdi" : "O'tmadi"; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-glass" style="background: rgba(255,255,255,0.1);">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><small><?php echo date('d.m.Y H:i', strtotime($r['created_at'])); ?></small></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center" style="color: var(--text-light);">Bu foydalanuvchi hali test ishlamagan</p>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- Foydalanuvchilar ro'yxati -->
            <div class="glass-card fade-in">
                <h5 class="mb-3"><i class="bi bi-people-fill me-2"></i>Foydalanuvchilar ro'yxati</h5>

                <?php if (mysqli_num_rows($users) > 0): ?>
                    <div class="table-responsive table-glass">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Ism Familiya</th>
                                    <th>Testlar</th>
                                    <th>Natija</th>
                                    <th>Ro'yxat</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $num = 1; while ($u = mysqli_fetch_assoc($users)): ?>
                                    <?php
                                    $avg = ($u['total_questions'] > 0) ? round(($u['total_correct'] / $u['total_questions']) * 100) : 0;
                                    ?>
                                    <tr>
                                        <td><?php echo $num++; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($u['ism'] . ' ' . $u['familiya']); ?></strong>
                                            <br><small style="color: var(--text-light);"><?php echo date('d.m.Y', strtotime($u['created_at'])); ?></small>
                                        </td>
                                        <td><strong><?php echo (int)$u['test_count']; ?></strong> ta</td>
                                        <td>
                                            <?php if ($u['test_count'] > 0): ?>
                                                <span class="badge-glass <?php echo ($avg >= 60) ? 'badge-success' : 'badge-danger'; ?>">
                                                    <?php echo $avg; ?>%
                                                </span>
                                            <?php else: ?>
                                                <span style="color: var(--text-light);">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo (int)$u['total_correct']; ?>/<?php echo (int)$u['total_questions']; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>/admin/statistics.php?user_id=<?php echo (int)$u['id']; ?>"
                                               class="btn-glass" style="padding: 6px 12px; font-size: 0.8rem;">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-center" style="color: var(--text-light);">Hali foydalanuvchilar mavjud emas</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'admin_footer.php'; ?>
