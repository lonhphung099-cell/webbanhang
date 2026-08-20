<?php
/**
 * NOCTURNE STUDIO - KIỂM TRA QUYỀN ĐĂNG NHẬP ADMIN
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }
}
