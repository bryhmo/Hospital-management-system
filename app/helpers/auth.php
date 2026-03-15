<?php
// /app/helpers/auth.php

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function isActiveAccount()
{
    if (!isLoggedIn()) {
        return false;
    }
    
    // Check database for real-time status using direct query
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT status, role, username, email FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$currentUser) {
            // User no longer exists in database
            return false;
        }
        
        // Update session with current status
        $_SESSION['user']['status'] = $currentUser['status'];
        $_SESSION['user']['role'] = $currentUser['role'];
        $_SESSION['user']['username'] = $currentUser['username'];
        $_SESSION['user']['email'] = $currentUser['email'];
        
        return $currentUser['status'] === 'active';
    } catch (Exception $e) {
        // If there's any database error, assume inactive for safety
        error_log("Database error in isActiveAccount: " . $e->getMessage());
        return false;
    }
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "auth/login.php");
        exit;
    }
    
    // Automatically check account status on every requireLogin() call
    if (!isActiveAccount()) {
        // Store the inactive account error in session
        $_SESSION['login_error'] = "Your account has been deactivated. Please contact the administrator.";

        // Logout the user
        logout();

        // Redirect to login page
        header("Location: " . BASE_URL . "auth/login.php");
        exit;
    }
}

function requireActiveAccount()
{
    requireLogin(); // This now includes the automatic database check
}

function hasRole($role)
{
    if (!isLoggedIn()) {
        return false;
    }
    
    // Use the updated role from session (which gets refreshed in requireLogin)
    return $_SESSION['user']['role'] === $role;
}

function requireRole($role)
{
    requireLogin(); // This now includes the automatic database check

    if (!hasRole($role)) {
        header("Location: " . BASE_URL . "errors/403.php");
        exit;
    }
}

function logout()
{
    session_unset();
    session_destroy();
}

function getCurrentUser()
{
    if (!isLoggedIn()) {
        return null;
    }
    
    // Return session data (which is now kept updated by requireLogin)
    return $_SESSION['user'];
}

function getCurrentUserId()
{
    return isLoggedIn() ? $_SESSION['user']['id'] : null;
}

function getCurrentUserRole()
{
    return isLoggedIn() ? $_SESSION['user']['role'] : null;
}

function refreshUserSession()
{
    if (!isLoggedIn()) {
        return false;
    }
    
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT id, username, role, email, status FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($currentUser) {
            $_SESSION['user'] = [
                'id' => $currentUser['id'],
                'username' => $currentUser['username'],
                'role' => $currentUser['role'],
                'email' => $currentUser['email'],
                'status' => $currentUser['status']
            ];
            return true;
        }
    } catch (Exception $e) {
        error_log("Database error in refreshUserSession: " . $e->getMessage());
    }
    
    return false;
}