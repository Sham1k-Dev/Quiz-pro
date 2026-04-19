<?php
/**
 * Admin Panel - Chiqish
 */
require_once '../config.php';

unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

header('Location: ' . BASE_URL . '/admin/');
exit;
