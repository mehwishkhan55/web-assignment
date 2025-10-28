<?php
require 'config.php'; require_login();
if ($_SESSION['role']!=='teacher') { header('Location: index.php'); exit; }
$tid = $_SESSION['user_id']; $msg='';
$classes = $mysqli->query("SELECT id,class_name FROM classes WHERE teacher_id = $tid");
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name'] ?? ''); $roll = trim($_POST['roll_no'] ?? ''); $class_id = intval($_POST['class_id'] ?? 0);
    if (!$name || !$roll || !$class_id) $msg='Fill all fields.';
    else {
        $pass = password_hash('student123', PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('INSERT INTO users (name,roll_no,password_hash,role,class_id) VALUES (?,?,?,?,?)');
        $role='student'; $stmt->bind_param('ssssi',$name,$roll,$pass,$role,$class_id);
        if ($stmt->execute()) { $msg='Student added. Default password: student123'; } else $msg='Error: '.$stmt->error;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Add Student</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="form-card"><h2>Add Student</h2><?php if($msg):?><p style="color:<?=strpos($msg,'added')? 'green':'red'?>;"><?= $msg ?></p><?php endif; ?>
<form method="post"><label>Name</label><input name="name" required><label>Roll No</label><input name="roll_no" required><label>Class</label>
<select name="class_id" required><option value="">--Select--</option><?php while($c=$classes->fetch_assoc()): ?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['class_name'])?></option><?php endwhile; ?></select>
<button class="btn" type="submit">Add Student</button></form><p><a href="teacher_dashboard.php">Back</a></p></div></body></html>