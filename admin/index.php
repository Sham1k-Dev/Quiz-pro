<?php
/**
 * Admin Panel - Login sahifasi
 */
require_once '../config.php';

// Agar admin allaqachon tizimda bo'lsa
if (isset($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Login va parolni kiriting!';
    } else {
        // SQL injection himoyasi
        $stmt = mysqli_prepare($conn, "SELECT * FROM admins WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
            exit;
        } else {
            $error = 'Login yoki parol noto\'g\'ri!';
        }
    }
}

$page_title = 'Admin kirish';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin kirish - Quiz App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="bg-animated">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
</div>

<div class="hero-section">
    <div class="content-container">
        <div class="text-center mb-4 fade-in">
            <div style="font-size: 3.5rem; margin-bottom: 10px;">🔐</div>
            <h2>Admin Panel</h2>
            <p class="text-light">Tizimga kirish</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-glass alert-glass-danger mb-3 fade-in">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="glass p-4 fade-in">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label-glass">Login</label>
                    <input type="text" name="username" class="form-control form-glass" placeholder="Admin login"
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label-glass">Parol</label>
                    <input type="password" name="password" class="form-control form-glass" placeholder="Parolni kiriting" required>
                </div>
                <button type="submit" class="btn-glass w-100 text-center">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Kirish
                </button>
            </form>
        </div>

        <div class="text-center mt-3">
            <a href="<?php echo BASE_URL; ?>/" class="btn-glass btn-glass-secondary">
                <i class="bi bi-arrow-left me-2"></i>Bosh sahifa
            </a>
        </div>

        <div class="text-center mt-3" style="opacity: 0.5; font-size: 0.8rem;">
            <p>Default: admin / admin123</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
