<?php
require 'config.php'; require_login();
if ($_SESSION['role']!=='teacher') { header('Location: index.php'); exit; }
$tid = $_SESSION['user_id'];
$classes = $mysqli->query("SELECT * FROM classes WHERE teacher_id = $tid");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Teacher</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container"><h1>Teacher Dashboard - <?=htmlspecialchars($_SESSION['name'])?></h1>
<a class="btn" href="add_class.php">Add Class</a> <a class="btn" href="add_student.php">Add Student</a> <a class="btn" href="mark_attendance.php">Mark Attendance</a> <a class="btn" href="view_report.php">View Reports</a> <a class="btn" href="logout.php">Logout</a>
<h3>Your Classes</h3><ul><?php while($c=$classes->fetch_assoc()): ?><li><?=htmlspecialchars($c['class_name'])?></li><?php endwhile; ?></ul></div></body></html>