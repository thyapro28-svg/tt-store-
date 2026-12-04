<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function require_customer(): void {
    if (empty($_SESSION['customer_id'])) {
        header('Location: ../auth/login.php');
        exit;
    }
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
