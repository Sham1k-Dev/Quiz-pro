<?php
/**
 * Admin Panel - Savollar boshqaruvi
 * Savol qo'shish, ko'rish, o'chirish
 */
$page_title = 'Savollar';
require_once 'admin_header.php';

$success = '';
$error = '';

// Savol qo'shish
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $subject_id = (int)($_POST['subject_id'] ?? 0);
        $question = trim($_POST['question'] ?? '');
        $option1 = trim($_POST['option1'] ?? '');
        $option2 = trim($_POST['option2'] ?? '');
        $option3 = trim($_POST['option3'] ?? '');
        $option4 = trim($_POST['option4'] ?? '');
        $correct_answer = (int)($_POST['correct_answer'] ?? 0);

        if ($subject_id <= 0 || empty($question) || empty($option1) || empty($option2) || empty($option3) || empty($option4) || $correct_answer < 1 || $correct_answer > 4) {
            $error = 'Barcha maydonlarni to\'ldiring!';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO questions (subject_id, question, option1, option2, option3, option4, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "isssssi", $subject_id, $question, $option1, $option2, $option3, $option4, $correct_answer);
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Savol muvaffaqiyatli qo\'shildi!';
            } else {
                $error = 'Xatolik yuz berdi!';
            }
            mysqli_stmt_close($stmt);
        }
    }

    if ($_POST['action'] === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = mysqli_prepare($conn, "DELETE FROM questions WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Savol o\'chirildi!';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Fanlar ro'yxati (select uchun)
$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY name");
$subjects_arr = [];
while ($s = mysqli_fetch_assoc($subjects)) {
    $subjects_arr[] = $s;
}

// Filtrlash
$filter_subject = (int)($_GET['subject_id'] ?? 0);

// Savollar ro'yxati
if ($filter_subject > 0) {
    $stmt = mysqli_prepare($conn, "SELECT q.*, s.name as subject_name
                                   FROM questions q
                                   JOIN subjects s ON q.subject_id = s.id
                                   WHERE q.subject_id = ?
                                   ORDER BY q.id DESC");
    mysqli_stmt_bind_param($stmt, "i", $filter_subject);
    mysqli_stmt_execute($stmt);
    $questions = mysqli_stmt_get_result($stmt);
} else {
    $questions = mysqli_query($conn, "SELECT q.*, s.name as subject_name
                                      FROM questions q
                                      JOIN subjects s ON q.subject_id = s.id
                                      ORDER BY q.id DESC LIMIT 50");
}

$labels = ['A', 'B', 'C', 'D'];
?>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="page-header fade-in">
            <h2><i class="bi bi-question-circle me-2"></i>Savollar boshqaruvi</h2>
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

        <!-- Savol qo'shish formasi -->
        <div class="glass-card mb-4 fade-in">
            <h5 class="mb-3"><i class="bi bi-plus-circle me-2"></i>Yangi savol qo'shish</h5>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label-glass">Fan</label>
                    <select name="subject_id" class="form-select select-glass" required>
                        <option value="">-- Fan tanlang --</option>
                        <?php foreach ($subjects_arr as $s): ?>
                            <option value="<?php echo (int)$s['id']; ?>"
                                <?php echo ((int)($_POST['subject_id'] ?? 0) === (int)$s['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label-glass">Savol</label>
                    <textarea name="question" class="form-control form-glass" rows="2" placeholder="Savolni kiriting" required><?php echo htmlspecialchars($_POST['question'] ?? ''); ?></textarea>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label-glass">A variant</label>
                        <input type="text" name="option1" class="form-control form-glass" placeholder="A variant" required
                               value="<?php echo htmlspecialchars($_POST['option1'] ?? ''); ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label-glass">B variant</label>
                        <input type="text" name="option2" class="form-control form-glass" placeholder="B variant" required
                               value="<?php echo htmlspecialchars($_POST['option2'] ?? ''); ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label-glass">C variant</label>
                        <input type="text" name="option3" class="form-control form-glass" placeholder="C variant" required
                               value="<?php echo htmlspecialchars($_POST['option3'] ?? ''); ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label-glass">D variant</label>
                        <input type="text" name="option4" class="form-control form-glass" placeholder="D variant" required
                               value="<?php echo htmlspecialchars($_POST['option4'] ?? ''); ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label-glass">To'g'ri javob</label>
                    <select name="correct_answer" class="form-select select-glass" required>
                        <option value="">-- Tanlang --</option>
                        <option value="1" <?php echo (($_POST['correct_answer'] ?? '') == '1') ? 'selected' : ''; ?>>A variant</option>
                        <option value="2" <?php echo (($_POST['correct_answer'] ?? '') == '2') ? 'selected' : ''; ?>>B variant</option>
                        <option value="3" <?php echo (($_POST['correct_answer'] ?? '') == '3') ? 'selected' : ''; ?>>C variant</option>
                        <option value="4" <?php echo (($_POST['correct_answer'] ?? '') == '4') ? 'selected' : ''; ?>>D variant</option>
                    </select>
                </div>

                <button type="submit" class="btn-glass w-100 text-center">
                    <i class="bi bi-plus-circle me-2"></i>Savol qo'shish
                </button>
            </form>
        </div>

        <!-- Filtr -->
        <div class="glass-card mb-4 fade-in">
            <form method="GET" action="" class="d-flex gap-2 align-items-end">
                <div class="flex-grow-1">
                    <label class="form-label-glass">Fanga ko'ra filtrlash</label>
                    <select name="subject_id" class="form-select select-glass" onchange="this.form.submit()">
                        <option value="0">Barchasi</option>
                        <?php foreach ($subjects_arr as $s): ?>
                            <option value="<?php echo (int)$s['id']; ?>"
                                <?php echo ($filter_subject === (int)$s['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>

        <!-- Savollar ro'yxati -->
        <div class="glass-card fade-in">
            <h5 class="mb-3"><i class="bi bi-list-ul me-2"></i>Savollar ro'yxati</h5>

            <?php if (mysqli_num_rows($questions) > 0): ?>
                <?php while ($q = mysqli_fetch_assoc($questions)): ?>
                    <div class="p-3 mb-3" style="background: rgba(255,255,255,0.05); border-radius: 14px;">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge-glass" style="background: rgba(108,99,255,0.3); color: #c7c5ff;">
                                    <?php echo htmlspecialchars($q['subject_name']); ?>
                                </span>
                            </div>
                            <form method="POST" action="" style="display: inline;"
                                  onsubmit="return confirm('Bu savolni o\'chirmoqchimisiz?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$q['id']; ?>">
                                <button type="submit" class="btn-glass btn-glass-danger" style="padding: 4px 10px; font-size: 0.75rem;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                        <p class="mb-2" style="font-weight: 600;"><?php echo htmlspecialchars($q['question']); ?></p>
                        <div class="row g-1">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <div class="col-6">
                                    <small style="color: <?php echo ((int)$q['correct_answer'] === $i) ? 'var(--success)' : 'var(--text-light)'; ?>; font-weight: <?php echo ((int)$q['correct_answer'] === $i) ? '700' : '400'; ?>;">
                                        <?php echo $labels[$i-1]; ?>. <?php echo htmlspecialchars($q['option' . $i]); ?>
                                        <?php if ((int)$q['correct_answer'] === $i): ?> ✓<?php endif; ?>
                                    </small>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center" style="color: var(--text-light);">Savollar mavjud emas</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'admin_footer.php'; ?>
