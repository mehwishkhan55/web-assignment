<?php
// Run this once from browser to create DB/tables and a default teacher for testing
$host='127.0.0.1'; $user='root'; $pass=''; $db='attendance_db';
$conn = new mysqli($host,$user,$pass);
if ($conn->connect_errno) die('Connect error: '.$conn->connect_error);
// Create DB and import schema
$schema = file_get_contents('init.sql');
if (!$conn->multi_query($schema)) {
    echo 'Could not create schema: '.htmlspecialchars($conn->error);
    exit;
}
// consume results if multi_query used
while ($conn->more_results() && $conn->next_result()) { /* skip */ }
// Connect to DB
$conn->select_db($db);
// Create default teacher if not exists
$email='teacher@example.com';
$check = $conn->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
$check->bind_param('s',$email); $check->execute(); $res=$check->get_result();
if ($res->num_rows===0) {
    $pass_plain = '12345';
    $hash = password_hash($pass_plain, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
    $name = 'Default Teacher'; $role = 'teacher';
    $stmt->bind_param('ssss',$name,$email,$hash,$role);
    $stmt->execute();
    $teacher_id = $stmt->insert_id;
    // Create sample class and student
    $stmt2 = $conn->prepare('INSERT INTO classes (class_name,teacher_id) VALUES (?,?)');
    $cname = 'Sample Class'; $stmt2->bind_param('si',$cname,$teacher_id); $stmt2->execute();
    $class_id = $stmt2->insert_id;
    $student_pass = password_hash('student123', PASSWORD_DEFAULT);
    $stmt3 = $conn->prepare('INSERT INTO users (name,roll_no,password_hash,role,class_id) VALUES (?,?,?,?,?)');
    $sname = 'Sample Student'; $sroll='S1001'; $srole='student';
    $stmt3->bind_param('ssssi',$sname,$sroll,$student_pass,$srole,$class_id); $stmt3->execute();
    echo 'Default teacher and sample data created. Email: '.$email.' Password: 12345';
} else {
    echo 'Setup already completed. Default teacher exists.';
}
?>