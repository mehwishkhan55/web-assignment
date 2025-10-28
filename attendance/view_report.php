<?php
require 'config.php'; require_login();
if ($_SESSION['role']!=='teacher') { header('Location: index.php'); exit; }
$tid=$_SESSION['user_id']; $classes=$mysqli->query("SELECT id,class_name FROM classes WHERE teacher_id=$tid");
$class_id = $_GET['class_id'] ?? null; $month = $_GET['month'] ?? date('Y-m'); $report=[];
if ($class_id) {
    $start = $month.'-01'; $end = date('Y-m-t', strtotime($start));
    $students = $mysqli->query("SELECT id,name,roll_no FROM users WHERE role='student' AND class_id=$class_id");
    while($s=$students->fetch_assoc()) {
        $sid=$s['id'];
        $totRes = $mysqli->query("SELECT COUNT(DISTINCT `date`) as days FROM attendance WHERE class_id=$class_id AND `date` BETWEEN '$start' AND '$end'"); $tot = $totRes->fetch_assoc()['days'];
        $pRes = $mysqli->query("SELECT COUNT(*) as p FROM attendance WHERE class_id=$class_id AND student_id=$sid AND status='P' AND `date` BETWEEN '$start' AND '$end'"); $p=$pRes->fetch_assoc()['p'];
        $perc = $tot ? round($p/$tot*100,2) : 0; $report[] = [$s['roll_no'],$s['name'],$p,$tot,$perc];
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Reports</title><link rel="stylesheet" href="styles.css"></head><body><div class="container"><h2>Reports</h2>
<form method="get"><label>Class</label><select name="class_id"><option value="">--select--</option><?php while($c=$classes->fetch_assoc()): ?><option value="<?=$c['id']?>" <?=isset($class_id) && $class_id==$c['id']? 'selected' : ''?>><?=htmlspecialchars($c['class_name'])?></option><?php endwhile; ?></select>
<label>Month (YYYY-MM)</label><input name="month" value="<?=$month?>"><button class="btn" type="submit">Generate</button></form>
<?php if($report): ?><table><tr><th>Roll</th><th>Name</th><th>Present</th><th>Total Days</th><th>%</th></tr><?php foreach($report as $r): ?><tr><td><?=htmlspecialchars($r[0])?></td><td><?=htmlspecialchars($r[1])?></td><td><?=$r[2]?></td><td><?=$r[3]?></td><td><?=$r[4]?>%</td></tr><?php endforeach; ?></table><?php endif; ?><p><a href="teacher_dashboard.php">Back</a></p></div></body></html>