<?php
require 'config.php';
// If DB not ready, prompt to run setup
if (!$mysqli) {
    echo '<p>Database not available. Run <a href="setup.php">setup.php</a> first.</p>'; exit;
}
if (is_logged_in()) {
    header('Location: ' . ($_SESSION['role']==='teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php'));
    exit;
}
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare('SELECT id,name,password_hash,role,class_id FROM users WHERE email=? OR roll_no=? LIMIT 1');
    $stmt->bind_param('ss',$identifier,$identifier);
    $stmt->execute(); $res = $stmt->get_result();
    if ($res && $res->num_rows>0) {
        $row = $res->fetch_assoc();
        if (password_verify($password,$row['password_hash'])) {
            $_SESSION['user_id']=$row['id']; $_SESSION['name']=$row['name']; $_SESSION['role']=$row['role']; $_SESSION['class_id']=$row['class_id'];
            header('Location: '.($row['role']==='teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php')); exit;
        } else $msg='Invalid credentials.';
    } else $msg='Invalid credentials.';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="styles.css"></head>
<body><div class="form-card"><h2>Login</h2><?php if($msg): ?><p style="color:red;"><?=htmlspecialchars($msg)?></p><?php endif; ?>
<form method="post"><label>Email or Roll No</label><input name="identifier" required>
<label>Password</label><input type="password" name="password" required>
<button class="btn" type="submit">Login</button></form><p><a href="register.php">Register</a></p></div></body></html>