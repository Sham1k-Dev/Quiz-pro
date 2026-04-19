<?php
/**
 * Admin Panel - Fanlar boshqaruvi
 * Fan qo'shish, o'chirish
 */
$page_title = 'Fanlar';
require_once 'admin_header.php';

$success = '';
$error = '';

// Fan qo'shish
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $name = trim($_POST['name'] ?? '');

        if (empty($name)) {
            $error = 'Fan nomini kiriting!';
        } elseif (mb_strlen($name) > 255) {
            $error = 'Fan nomi juda uzun!';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO subjects (name) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $name);
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Fan muvaffaqiyatli qo\'shildi!';
            } else {
                $error = 'Xatolik yuz berdi!';
            }
            mysqli_stmt_close($stmt);
        }
    }

    if ($_POST['action'] === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = mysqli_prepare($conn, "DELETE FROM subjects WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Fan o\'chirildi!';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Fanlar ro'yxati
$subjects = mysqli_query($conn, "SELECT s.*, COUNT(q.id) as question_count
                                 FROM subjects s
                                 LEFT JOIN questions q ON s.id = q.subject_id
                                 GROUP BY s.id
                                 ORDER BY s.name");
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="page-header fade-in">
            <h2><i class="bi bi-book me-2"></i>Fanlar boshqaruvi</h2>
        </div>

        <?php if ($success): ?>
            <div class="alert-glass alert-glass-success mb-3 fade-in">
                <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-glass alert-glass-danger mb-3 fade-in">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Fan qo'shish formasi -->
        <div class="glass-card mb-4 fade-in">
            <h5 class="mb-3"><i class="bi bi-plus-circle me-2"></i>Yangi fan qo'shish</h5>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                <div class="input-group">
                    <input type="text" name="name" class="form-control form-glass" placeholder="Fan nomini kiriting" required maxlength="255">
                    <button type="submit" class="btn-glass" style="border-radius: 0 12px 12px 0;">
                        <i class="bi bi-plus-lg"></i> Qo'shish
                    </button>
                </div>
            </form>
        </div>

        <!-- Fanlar ro'yxati -->
        <div class="glass-card fade-in">
            <h5 class="mb-3"><i class="bi bi-list-ul me-2"></i>Fanlar ro'yxati</h5>

            <?php if (mysqli_num_rows($subjects) > 0): ?>
                <?php while ($subject = mysqli_fetch_assoc($subjects)): ?>
                    <div class="d-flex justify-content-between align-items-center p-3 mb-2"
                         style="background: rgba(255,255,255,0.05); border-radius: 12px;">
                        <div>
                            <strong><?php echo htmlspecialchars($subject['name']); ?></strong>
                            <br><small style="color: var(--text-light);"><?php echo (int)$subject['question_count']; ?> ta savol</small>
                        </div>
                        <form method="POST" action="" style="display: inline;"
                              onsubmit="return confirm('Bu fanni o\'chirmoqchimisiz? Barcha savollar ham o\'chiriladi!')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo (int)$subject['id']; ?>">
                            <button type="submit" class="btn-glass btn-glass-danger" style="padding: 8px 16px; font-size: 0.85rem;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center" style="color: var(--text-light);">Hali fanlar mavjud emas</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'admin_footer.php'; ?>
