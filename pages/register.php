<?php
/**
 * Ro'yxatdan o'tish sahifasi
 * Foydalanuvchi ism va familiyasini kiritadi
 */
require_once '../config.php';

// Agar foydalanuvchi allaqachon tizimda bo'lsa
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/pages/subjects.php');
    exit;
}

$error = '';

// Form yuborilganda
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ism = trim($_POST['ism'] ?? '');
    $familiya = trim($_POST['familiya'] ?? '');

    // Validatsiya
    if (empty($ism) || empty($familiya)) {
        $error = 'Iltimos, ism va familiyangizni kiriting!';
    } elseif (mb_strlen($ism) > 100 || mb_strlen($familiya) > 100) {
        $error = 'Ism yoki familiya juda uzun!';
    } else {
        // SQL injection himoyasi bilan saqlash
        $stmt = mysqli_prepare($conn, "INSERT INTO users (ism, familiya) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $ism, $familiya);

        if (mysqli_stmt_execute($stmt)) {
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $ism . ' ' . $familiya;

            header('Location: ' . BASE_URL . '/pages/subjects.php');
            exit;
        } else {
            $error = 'Xatolik yuz berdi. Qayta urinib ko\'ring.';
        }
        mysqli_stmt_close($stmt);
    }
}

$page_title = 'Testni boshlash';
require_once '../includes/header.php';
?>

<div class="content-container" style="padding-top: 40px;">
    <div class="text-center mb-4 fade-in">
        <div style="font-size: 3.5rem; margin-bottom: 10px;">👋</div>
        <h2>Xush kelibsiz!</h2>
        <p class="text-light">Testni boshlash uchun ismingizni kiriting</p>
    </div>

    <?php if ($error): ?>
        <div class="alert-glass alert-glass-danger mb-3 fade-in">
            <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="glass p-4 fade-in">
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label-glass">Ism</label>
                <input type="text" name="ism" class="form-control form-glass" placeholder="Ismingizni kiriting"
                       value="<?php echo htmlspecialchars($_POST['ism'] ?? ''); ?>" required maxlength="100">
            </div>
            <div class="mb-4">
                <label class="form-label-glass">Familiya</label>
                <input type="text" name="familiya" class="form-control form-glass" placeholder="Familiyangizni kiriting"
                       value="<?php echo htmlspecialchars($_POST['familiya'] ?? ''); ?>" required maxlength="100">
            </div>
            <button type="submit" class="btn-glass w-100 text-center">
                <i class="bi bi-arrow-right-circle me-2"></i>Davom etish
            </button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
