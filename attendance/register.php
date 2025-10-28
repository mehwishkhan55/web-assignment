<?php
require 'config.php';
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '') ?: null;
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $roll = trim($_POST['roll_no'] ?? '') ?: null;
    if (!$name || !$password || !$role) $msg='Please fill required fields.';
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('INSERT INTO users (name,email,password_hash,role,roll_no) VALUES (?,?,?,?,?)');
        $stmt->bind_param('sssss',$name,$email,$hash,$role,$roll);
        if ($stmt->execute()) { header('Location: index.php'); exit; } else $msg='Error: '.$mysqli->error;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="styles.css"></head>
<body><div class="form-card"><h2>Register</h2><?php if($msg):?><p style="color:red;"><?=htmlspecialchars($msg)?></p><?php endif; ?>
<form method="post"><label>Name</label><input name="name" required><label>Email (optional)</label><input name="email">
<label>Password</label><input type="password" name="password" required>
<label>Role</label><select name="role"><option value="teacher">Teacher</option><option value="student" selected>Student</option></select>
<div><label>Roll No (for students)</label><input name="roll_no"></div>
<button class="btn" type="submit">Register</button></form><p><a href="index.php">Login</a></p></div></body></html>