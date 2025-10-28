<?php
require 'config.php'; require_login();
if ($_SESSION['role']!=='student') { header('Location: index.php'); exit; }
$uid = $_SESSION['user_id']; $class_id = $_SESSION['class_id'] ?? null;
if (!$class_id) {
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Student Dashboard</title><link rel="stylesheet" href="styles.css"></head><body><div class="container"><h1>Hello, '.htmlspecialchars($_SESSION['name']).'</h1><p style="color:red;">You are not assigned to any class yet. Please ask your teacher to add you to a class.</p><p><a href="logout.php" class="btn">Logout</a></p></div></body></html>'; exit;
}
$tot=0; $present=0;
$res = $mysqli->query("SELECT COUNT(DISTINCT `date`) AS days FROM attendance WHERE class_id = $class_id");
if ($res) { $r = $res->fetch_assoc(); $tot = intval($r['days']); }
$res2 = $mysqli->query("SELECT COUNT(*) AS p FROM attendance WHERE class_id = $class_id AND student_id = $uid AND status = 'P'"); if ($res2) { $r2 = $res2->fetch_assoc(); $present = intval($r2['p']); }
$percentage = $tot ? round($present/$tot*100,2) : 0;
$month = $_GET['month'] ?? date('Y-m'); $month_start = $month.'-01'; $month_end = date('Y-m-t', strtotime($month_start));
$monthly_days_res = $mysqli->query("SELECT COUNT(DISTINCT `date`) AS days FROM attendance WHERE class_id=$class_id AND `date` BETWEEN '$month_start' AND '$month_end'"); $m_tot=0; if ($monthly_days_res) { $md=$monthly_days_res->fetch_assoc(); $m_tot=intval($md['days']); }
$monthly_present_res = $mysqli->query("SELECT COUNT(*) AS p FROM attendance WHERE class_id=$class_id AND student_id=$uid AND status='P' AND `date` BETWEEN '$month_start' AND '$month_end'"); $m_present=0; if ($monthly_present_res) { $mp=$monthly_present_res->fetch_assoc(); $m_present=intval($mp['p']); }
$m_percentage = $m_tot ? round($m_present/$m_tot*100,2) : 0;
?>
<!doctype html><html><head><meta charset="utf-8"><title>Student Dashboard</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container"><h1>Hello, <?=htmlspecialchars($_SESSION['name'])?></h1>
<p>Overall attendance: <strong><?=$percentage?>%</strong> (<?=$present?> / <?=$tot?>)</p>
<form method="get"><label>Month (YYYY-MM)</label><input name="month" value="<?=htmlspecialchars($month)?>"><button class="btn" type="submit">View</button></form>
<p>For <?=htmlspecialchars($month)?> attendance: <strong><?=$m_percentage?>%</strong> (<?=$m_present?> / <?=$m_tot?>)</p>
<p><a href="logout.php" class="btn">Logout</a></p></div></body></html>