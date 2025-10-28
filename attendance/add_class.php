<?php
require 'config.php'; require_login();
if ($_SESSION['role']!=='teacher') { header('Location: index.php'); exit; }
$msg=''; if ($_SERVER['REQUEST_METHOD']==='POST') { $cn = trim($_POST['class_name'] ?? ''); if ($cn) { $stmt=$mysqli->prepare('INSERT INTO classes (class_name,teacher_id) VALUES (?,?)'); $stmt->bind_param('si',$cn,$_SESSION['user_id']); $stmt->execute(); header('Location: teacher_dashboard.php'); exit; } else $msg='Enter class name.'; }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Class</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="form-card"><h2>Add Class</h2><?php if($msg):?><p style="color:red;"><?=htmlspecialchars($msg)?></p><?php endif; ?>
<form method="post"><label>Class Name</label><input name="class_name" required><button class="btn" type="submit">Create</button></form><p><a href="teacher_dashboard.php">Back</a></p></div></body></html>