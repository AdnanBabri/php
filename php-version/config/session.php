<?php
require_once __DIR__ . '/config.php';

session_name(SESSION_NAME);
session_start();

// Check if session is still valid
if (isset($_SESSION['student_id'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        // Session expired
        session_destroy();
        $_SESSION = array();
        header("Location: " . APP_URL . "/index.php?expired=true");
        exit();
    }
    $_SESSION['last_activity'] = time();
}

// Helper functions for session management
function setSession($key, $value) {
    $_SESSION[$key] = $value;
}

function getSession($key, $default = null) {
    return $_SESSION[$key] ?? $default;
}

function hasSession($key) {
    return isset($_SESSION[$key]);
}

function clearSession($key) {
    if (isset($_SESSION[$key])) {
        unset($_SESSION[$key]);
    }
}

function destroySession() {
    $_SESSION = array();
    session_destroy();
}

function isLoggedIn() {
    return isset($_SESSION['student_id']) && isset($_SESSION['user_id']);
}
