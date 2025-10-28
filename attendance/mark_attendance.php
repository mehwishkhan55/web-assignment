<?php
require 'config.php'; require_login();
if ($_SESSION['role']!=='teacher') { header('Location: index.php'); exit; }
$tid = $_SESSION['user_id'];
$classes_res = $mysqli->query("SELECT id,class_name FROM classes WHERE teacher_id = $tid");
$classes = []; while($r=$classes_res->fetch_assoc()) $classes[]=$r;
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $date = $_POST['date']; $class_id = intval($_POST['class_id']);
    $st = $mysqli->query("SELECT id FROM users WHERE role='student' AND class_id = $class_id");
    while($s=$st->fetch_assoc()) {
        $sid=$s['id']; $status = isset($_POST['present_'.$sid]) ? 'P':'A';
        $ins = $mysqli->prepare("INSERT INTO attendance (student_id,class_id,`date`,status) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status)");
        $ins->bind_param('iiss',$sid,$class_id,$date,$status); $ins->execute();
    }
    $msg='Attendance saved for '.htmlspecialchars($date);
}
$selected_students = []; $cid=0;
if (isset($_GET['class_id'])) { $cid=intval($_GET['class_id']); $res=$mysqli->query("SELECT id,name,roll_no FROM users WHERE role='student' AND class_id = $cid"); while($r=$res->fetch_assoc()) $selected_students[]=$r; }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Mark Attendance</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="form-card"><h2>Mark Attendance</h2><?php if($msg):?><p style="color:green;"><?=htmlspecialchars($msg)?></p><?php endif; ?>
<form method="get"><label>Choose Class</label><select name="class_id" onchange="this.form.submit()"><option value="">--select--</option><?php foreach($classes as $c): ?><option value="<?=$c['id']?>" <?=isset($_GET['class_id']) && $_GET['class_id']==$c['id']? 'selected':''?>><?=htmlspecialchars($c['class_name'])?></option><?php endforeach; ?></select></form>
<?php if($selected_students): ?><form method="post"><input type="hidden" name="class_id" value="<?=htmlspecialchars($cid)?>"><label>Date</label><input type="date" name="date" value="<?=date('Y-m-d')?>" required><table><tr><th>Roll</th><th>Name</th><th>Present</th></tr><?php foreach($selected_students as $s): ?><tr><td><?=htmlspecialchars($s['roll_no'])?></td><td><?=htmlspecialchars($s['name'])?></td><td><input type="checkbox" name="present_<?=$s['id']?>"></td></tr><?php endforeach; ?></table><button class="btn" type="submit">Save Attendance</button></form><?php endif; ?><p><a href="teacher_dashboard.php">Back</a></p></div></body></html>