<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /ithra/auth/login.php");
        exit();
    }
}

function getCurrentUser() {
    if (isLoggedIn()) {
        $db = require_once '../config/db.php';
        $stmt = $db->prepare("SELECT id, username, email, language, role FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    return null;
}
?>