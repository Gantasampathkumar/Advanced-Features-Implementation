<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php?msg=' . urlencode('Please login to access this page.'));
        exit;
    }
}

function isAdmin(): bool
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        header('Location: index.php?msg=' . urlencode('Admin access required.') . '&type=danger');
        exit;
    }
}

function getCurrentUserName(): string
{
    return $_SESSION['user_name'] ?? '';
}
