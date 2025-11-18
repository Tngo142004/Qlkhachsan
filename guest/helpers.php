<?php
// /guest/helpers.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/connect.php';

// Cau hinh URL goc (de redirect tuyet doi, tranh sai thu muc)
const BASE_URL = '/Qlkhachsan';

// Chi cho phep nguoi dung da dang nhap
function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/guest/login.php');
        exit;
    }
}

// Lay id user dang nhap hien tai
function current_user_id(): ?int {
    return $_SESSION['user_id'] ?? null;
}

// Escape HTML ngan loi XSS
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
