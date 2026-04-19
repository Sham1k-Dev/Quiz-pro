<?php
/**
 * Quiz App - Asosiy sahifa (Landing Page)
 */
require_once 'config.php';

$page_title = 'Bosh sahifa';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="content-container fade-in">
            <div class="hero-icon">🧠</div>
            <h1>Online Test Platformasi</h1>
            <p>Bilimingizni sinab ko'ring! Turli fanlar bo'yicha testlarni ishlang, natijalaringizni kuzating va bilimingizni oshiring.</p>

            <div class="glass p-4 mb-4">
                <div class="row g-3 text-center">
                    <?php
                    // Statistika
                    $subjects_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM subjects"))['cnt'];
                    $questions_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM questions"))['cnt'];
                    $users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as cnt FROM users"))['cnt'];
                    ?>
                    <div class="col-4">
                        <div class="stat-number"><?php echo $subjects_count; ?></div>
                        <div class="stat-label">Fan</div>
                    </div>
                    <div class="col-4">
                        <div class="stat-number"><?php echo $questions_count; ?></div>
                        <div class="stat-label">Savol</div>
                    </div>
                    <div class="col-4">
                        <div class="stat-number"><?php echo $users_count; ?></div>
                        <div class="stat-label">Foydalanuvchi</div>
                    </div>
                </div>
            </div>

            <a href="<?php echo BASE_URL; ?>/pages/register.php" class="btn-glass btn-glass d-inline-block mb-3" style="font-size: 1.15rem; padding: 16px 40px;">
                <i class="bi bi-rocket-takeoff-fill me-2"></i>Boshlash
            </a>
            <br>
            <a href="<?php echo BASE_URL; ?>/admin/" class="btn-glass btn-glass-secondary d-inline-block">
                <i class="bi bi-shield-lock me-2"></i>Admin Panel
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
