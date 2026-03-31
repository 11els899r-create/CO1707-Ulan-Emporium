<?php
// ============================================================
//  logout.php  –  Destroys the session and redirects home
// ============================================================

session_start();
$_SESSION = [];                       // Clear all session variables
session_destroy();                    // Destroy the session on the server
header('Location: index.php');
exit;
