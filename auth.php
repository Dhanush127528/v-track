<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Function to check role permission
function requireRole($allowed_roles) {
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        // Simple access denied message or pretty page
        die("<h1>403 Access Denied</h1><p>You do not have permission to view this page.</p><a href='index.php'>Go Back</a>");
    }
}

