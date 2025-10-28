<?php
// Basic DB config - change these if your XAMPP uses different credentials
session_start();
$host = '127.0.0.1';
$db   = 'attendance_db';
$user = 'root';
$pass = '';
$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    // try to let setup.php create DB if not exists
    // don't die with full error to keep pages friendlier
    die('Database connection failed. Make sure MySQL is running and the database exists. Run setup.php to create DB.');
}
function is_logged_in() { return isset($_SESSION['user_id']); }
function require_login(){ if(!is_logged_in()){ header('Location: index.php'); exit; } }
?>