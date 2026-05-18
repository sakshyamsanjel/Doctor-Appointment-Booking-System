<?php
session_start();
include('../doctor/includes/dbconnection.php');
if(!isset($_SESSION['userid']) || empty($_SESSION['userid'])){
    header('location:login.php'); exit;
}
$uid=$_SESSION['userid'];
$uname=$_SESSION['username'];
$uemail=$_SESSION['useremail'];

// Get user appointments
$q=$dbh->prepare("SELECT a.*,d.FullName as DoctorName,s.Specialization as SpecName FROM tblappointment a LEFT JOIN tbldoctor d ON a.Doctor=d.ID LEFT JOIN tblspecialization s ON a.Specialization=s.ID WHERE a.Email=:e ORDER BY a.ApplyDate DESC");
$q->bindParam(':e',$uemail); $q->execute();
$appointments=$q->fetchAll(PDO::FETCH_OBJ);
$total=count($appointments);
$pending=0; $approved=0; $cancelled=0;
foreach($appointments as $a){
    $st=strtolower($a->Status??'');
    if($st=='approved') $approved++;
    elseif($st=='cancelled') $cancelled++;
    else $pending++;
}
?>
<!doctype html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Dashboard | DAMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="../css/bootstrap.min.css" rel="stylesheet">
<link href="../css/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--bg:#0a0e1a;--bg2:#0f1422;--card:#161c2d;--border:rgba(255,255,255,.07);--blue:#3b82f6;--blue-s:#1d4ed8;--text:#e2e8f0;--mid:#94a3b8;--dim:#475569}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
h1,h2,h3{font-family:'Syne',sans-serif}
.topbar{background:rgba(10,14,26,.95);border-bottom:1px solid var(--border);padding:14px 0;position:sticky;top:0;z-index:99}
.brand{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:800;color:#fff;text-decoration:none}
.brand span{color:var(--blue)}
.nav-link-d{color:var(--mid);text-decoration:none;font-size:.87rem;font-weight:500;padding:6px 12px;border-radius:8px;transition:all .2s}
.nav-link-d:hover{color:#fff;background:rgba(255,255,255,.05)}
.btn-logout{background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:6px 14px;font-size:.85rem;font-weight:600;text-decoration:none;transition:all .2s}
.btn-logout:hover{background:rgba(239,68,68,.2);color:#f87171}
.main{padding:36px 0}
.welcome{margin-bottom:28px}
.welcome h2{font-size:1.6rem;font-weight:800;color:#fff}
.welcome p{color:var(--mid);font-size:.9rem;margin-top:4px}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:22px;text-align:center}
.stat-num{font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:#fff}
.stat-lbl{font-size:.78rem;color:var(--mid);text-transform:uppercase;letter-spacing:.06em;margin-top:4px}
.btn-book{background:var(--blue);color:#fff;border:none;border-radius:10px;padding:10px 22px;font-weight:600;font-size:.9rem;text-decoration:none;display:inline-flex;align-items:center;gap:7px;transition:all .25s}
.btn-book:hover{background:var(--blue-s);color:#fff;transform:translateY(-1px)}
.section-title{font-size:1.1rem;font-weight:700;color:#fff;margin-bottom:16px}
.apt-card{background:var(--card);border:1px solid var(--border);border-left:3px solid var(--blue);border-radius:12px;padding:20px;margin-bottom:12px}
.apt-num{font-family:'Syne',sans-serif;font-size:1rem;font-weight:800;color:var(--blue)}
.sbadge{display:inline-block;padding:3px 12px;border-radius:20px;font-size:.76rem;font-weight:700}
.sp{background:rgba(251,191,36,.1);color:#fbbf24}
.sa{background:rgba(16,185,129,.1);color:#10b981}
.sc{background:rgba(239,68,68,.1);color:#f87171}
.igrid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:12px}
.iitem label{font-size:.7rem;text-transform:uppercase;letter-spacing:.05em;color:var(--dim);display:block}
.iitem span{font-size:.87rem;color:var(--text);font-weight:500}
.remark{margin-top:12px;padding:10px 14px;background:rgba(59,130,246,.06);border:1px solid rgba(59,130,246,.12);border-radius:9px}
.remark label{font-size:.7rem;text-transform:uppercase;color:var(--dim);font-weight:600;display:block;margin-bottom:3px}
.empty{text-align:center;padding:48px;color:var(--mid)}
.empty i{font-size:2.5rem;color:var(--dim);display:block;margin-bottom:12px}
@media(max-width:576px){.igrid{grid-template-columns:1fr 1fr}}
</style></head><body>
<div class="topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="../index.php" class="brand">DAMS<span>.</span></a>
    <div class="d-flex align-items-center gap-3">
      <a href="../index.php#booking" class="nav-link-d"><i class="bi bi-plus-circle me-1"></i>New Appointment</a>
      <a href="../check-appointment.php" class="nav-link-d">Check Status</a>
      <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </div>
  </div>
</div>
<div class="main">
  <div class="container">
    <div class="welcome d-flex justify-content-between align-items-start flex-wrap gap-3">
      <div>
        <h2>Welcome, <?php echo htmlentities($uname);?>!</h2>
        <p><i class="bi bi-envelope me-1"></i><?php echo htmlentities($uemail);?></p>
      </div>
      <a href="../index.php#booking" class="btn-book"><i class="bi bi-calendar-plus"></i>Book New Appointment</a>
    </div>
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num"><?php echo $total;?></div><div class="stat-lbl">Total</div></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num" style="color:#fbbf24"><?php echo $pending;?></div><div class="stat-lbl">Pending</div></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num" style="color:#10b981"><?php echo $approved;?></div><div class="stat-lbl">Approved</div></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-num" style="color:#f87171"><?php echo $cancelled;?></div><div class="stat-lbl">Cancelled</div></div></div>
    </div>
    <div class="section-title">My Appointments</div>
    <?php if(empty($appointments)):?>
    <div class="empty"><i class="bi bi-calendar-x"></i><h5 style="color:var(--mid)">No appointments yet</h5><a href="../index.php#booking" class="btn-book mt-3"><i class="bi bi-plus-circle"></i>Book Now</a></div>
    <?php else: foreach($appointments as $a):
      $st=strtolower($a->Status??'');
      $sc=empty($st)?'sp':($st=='approved'?'sa':'sc');
      $stxt=empty($a->Status)?'Pending':htmlentities($a->Status);
    ?>
    <div class="apt-card">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div><div class="apt-num"># <?php echo htmlentities($a->AppointmentNumber);?></div><div style="font-size:.78rem;color:var(--dim);margin-top:2px"><?php echo date('M d, Y',strtotime($a->ApplyDate));?></div></div>
        <span class="sbadge <?php echo $sc;?>"><?php echo $stxt;?></span>
      </div>
      <div class="igrid">
        <div class="iitem"><label>Date</label><span><?php echo date('M d, Y',strtotime($a->AppointmentDate));?></span></div>
        <div class="iitem"><label>Time</label><span><?php echo date('h:i A',strtotime($a->AppointmentTime));?></span></div>
        <div class="iitem"><label>Specialization</label><span><?php echo htmlentities($a->SpecName??'N/A');?></span></div>
        <div class="iitem"><label>Doctor</label><span><?php echo htmlentities($a->DoctorName??'Not Assigned');?></span></div>
      </div>
      <?php if(!empty($a->Remark)):?><div class="remark"><label>Doctor Remark</label><p style="margin:0;font-size:.87rem;color:var(--text)"><?php echo htmlentities($a->Remark);?></p></div><?php endif;?>
    </div>
    <?php endforeach; endif;?>
  </div>
</div>
</body></html>
