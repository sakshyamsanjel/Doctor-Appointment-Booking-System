<?php
session_start();
include('includes/dbconnection.php');
if(!isset($_SESSION['adminid']) || empty($_SESSION['adminid'])){
    header('location:admin-login.php'); exit;
}

// Update appointment status
if(isset($_POST['update_status'])){
    $id=$_POST['apt_id'];
    $status=$_POST['status'];
    $remark=trim($_POST['remark']);
    $q=$dbh->prepare("UPDATE tblappointment SET Status=:s, Remark=:r WHERE ID=:id");
    $q->bindParam(':s',$status); $q->bindParam(':r',$remark); $q->bindParam(':id',$id);
    $q->execute();

    // Send email notification to patient
    $aq=$dbh->prepare("SELECT * FROM tblappointment WHERE ID=:id");
    $aq->bindParam(':id',$id); $aq->execute();
    $apt=$aq->fetch(PDO::FETCH_OBJ);
    if($apt){
        $to=$apt->Email;
        $subject="DAMS - Appointment Status Updated";
        $msg="Dear {$apt->Name},\n\nYour appointment #{$apt->AppointmentNumber} status has been updated to: $status\n\nRemark: $remark\n\nAppointment Date: {$apt->AppointmentDate}\nAppointment Time: {$apt->AppointmentTime}\n\nThank you!\nDAMS Team";
        $headers="From: noreply@dams.com";
        @mail($to,$subject,$msg,$headers);
    }
    header('location:admin-dashboard.php?msg=updated'); exit;
}

// Stats
$total=$dbh->query("SELECT COUNT(*) FROM tblappointment")->fetchColumn();
$pending=$dbh->query("SELECT COUNT(*) FROM tblappointment WHERE Status IS NULL OR Status=''")->fetchColumn();
$approved=$dbh->query("SELECT COUNT(*) FROM tblappointment WHERE Status='Approved'")->fetchColumn();
$cancelled=$dbh->query("SELECT COUNT(*) FROM tblappointment WHERE Status='Cancelled'")->fetchColumn();
$doctors=$dbh->query("SELECT COUNT(*) FROM tbldoctor")->fetchColumn();
$users=$dbh->query("SELECT COUNT(*) FROM tblusers")->fetchColumn();

// All appointments
$apts=$dbh->query("SELECT a.*,d.FullName as DoctorName,s.Specialization as SpecName FROM tblappointment a LEFT JOIN tbldoctor d ON a.Doctor=d.ID LEFT JOIN tblspecialization s ON a.Specialization=s.ID ORDER BY a.ApplyDate DESC")->fetchAll(PDO::FETCH_OBJ);
?>
<!doctype html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard | DAMS</title>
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
.badge-a{background:rgba(59,130,246,.12);border:1px solid rgba(59,130,246,.2);color:var(--blue);border-radius:6px;padding:3px 10px;font-size:.72rem;font-weight:700;text-transform:uppercase}
.btn-logout{background:rgba(239,68,68,.1);color:#f87171;border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:6px 14px;font-size:.85rem;font-weight:600;text-decoration:none}
.main{padding:32px 0}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:22px}
.stat-num{font-family:'Syne',sans-serif;font-size:2.2rem;font-weight:800;color:#fff}
.stat-lbl{font-size:.75rem;color:var(--mid);text-transform:uppercase;letter-spacing:.06em;margin-top:4px}
.stat-icon{font-size:1.4rem;margin-bottom:8px}
.sec-title{font-size:1.05rem;font-weight:700;color:#fff;margin-bottom:16px}
.apt-row{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:18px;margin-bottom:10px}
.apt-num{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:800;color:var(--blue)}
.sbadge{display:inline-block;padding:3px 12px;border-radius:20px;font-size:.75rem;font-weight:700}
.sp{background:rgba(251,191,36,.1);color:#fbbf24}
.sa{background:rgba(16,185,129,.1);color:#10b981}
.sc{background:rgba(239,68,68,.1);color:#f87171}
.info-row{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:12px 0}
.ii label{font-size:.68rem;text-transform:uppercase;letter-spacing:.05em;color:var(--dim);display:block}
.ii span{font-size:.85rem;color:var(--text);font-weight:500}
.btn-upd{background:var(--blue);color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:.83rem;font-weight:600;cursor:pointer;transition:all .2s}
.btn-upd:hover{background:var(--blue-s)}
.upd-form{background:#0f1422;border:1px solid var(--border);border-radius:10px;padding:14px;margin-top:10px;display:none}
.sel{background:#0a0e1a!important;border:1px solid var(--border)!important;color:var(--text)!important;border-radius:8px;padding:8px 12px;font-size:.87rem;width:100%}
.remark-inp{background:#0a0e1a!important;border:1px solid var(--border)!important;color:var(--text)!important;border-radius:8px;padding:8px 12px;font-size:.87rem;width:100%;font-family:'Inter',sans-serif;margin-top:8px;resize:vertical}
.remark-inp::placeholder{color:var(--dim)!important}
.sbox{background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.25);border-radius:10px;padding:12px 16px;color:#10b981;font-size:.87rem;margin-bottom:16px}
@media(max-width:576px){.info-row{grid-template-columns:1fr 1fr}}
</style></head><body>
<div class="topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
      <a href="../index.php" class="brand">DAMS<span>.</span></a>
      <span class="badge-a"><i class="bi bi-shield-lock me-1"></i>Admin</span>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span style="font-size:.87rem;color:var(--mid)">Welcome, <?php echo htmlentities($_SESSION['adminname']);?></span>
      <a href="admin-logout.php" class="btn-logout"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </div>
  </div>
</div>
<div class="main">
  <div class="container">
    <?php if(isset($_GET['msg'])&&$_GET['msg']=='updated'):?>
    <div class="sbox"><i class="bi bi-check-circle me-2"></i>Appointment status updated and patient notified via email!</div>
    <?php endif;?>
    <div style="margin-bottom:24px"><h2 style="font-size:1.5rem;font-weight:800;color:#fff">Admin Dashboard</h2><p style="color:var(--mid);font-size:.87rem;margin-top:4px">Manage all appointments and users</p></div>

    <!-- STATS -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-2"><div class="stat-card"><div class="stat-icon">📋</div><div class="stat-num"><?php echo $total;?></div><div class="stat-lbl">Total</div></div></div>
      <div class="col-6 col-md-2"><div class="stat-card"><div class="stat-icon">⏳</div><div class="stat-num" style="color:#fbbf24"><?php echo $pending;?></div><div class="stat-lbl">Pending</div></div></div>
      <div class="col-6 col-md-2"><div class="stat-card"><div class="stat-icon">✅</div><div class="stat-num" style="color:#10b981"><?php echo $approved;?></div><div class="stat-lbl">Approved</div></div></div>
      <div class="col-6 col-md-2"><div class="stat-card"><div class="stat-icon">❌</div><div class="stat-num" style="color:#f87171"><?php echo $cancelled;?></div><div class="stat-lbl">Cancelled</div></div></div>
      <div class="col-6 col-md-2"><div class="stat-card"><div class="stat-icon">👨‍⚕️</div><div class="stat-num" style="color:var(--blue)"><?php echo $doctors;?></div><div class="stat-lbl">Doctors</div></div></div>
      <div class="col-6 col-md-2"><div class="stat-card"><div class="stat-icon">👤</div><div class="stat-num" style="color:#a78bfa"><?php echo $users;?></div><div class="stat-lbl">Users</div></div></div>
    </div>

    <!-- APPOINTMENTS -->
    <div class="sec-title">All Appointments</div>
    <?php foreach($apts as $a):
      $st=strtolower($a->Status??'');
      $sc=empty($st)?'sp':($st=='approved'?'sa':'sc');
      $stxt=empty($a->Status)?'Pending':htmlentities($a->Status);
    ?>
    <div class="apt-row">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
          <div class="apt-num"># <?php echo htmlentities($a->AppointmentNumber);?></div>
          <div style="font-size:.77rem;color:var(--dim);margin-top:2px"><?php echo date('M d, Y h:i A',strtotime($a->ApplyDate));?></div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="sbadge <?php echo $sc;?>"><?php echo $stxt;?></span>
          <button class="btn-upd" onclick="toggleForm(<?php echo $a->ID;?>)"><i class="bi bi-pencil me-1"></i>Update</button>
        </div>
      </div>
      <div class="info-row">
        <div class="ii"><label>Patient</label><span><?php echo htmlentities($a->Name);?></span></div>
        <div class="ii"><label>Mobile</label><span><?php echo htmlentities($a->MobileNumber);?></span></div>
        <div class="ii"><label>Date</label><span><?php echo date('M d, Y',strtotime($a->AppointmentDate));?></span></div>
        <div class="ii"><label>Time</label><span><?php echo date('h:i A',strtotime($a->AppointmentTime));?></span></div>
        <div class="ii"><label>Specialization</label><span><?php echo htmlentities($a->SpecName??'N/A');?></span></div>
        <div class="ii"><label>Doctor</label><span><?php echo htmlentities($a->DoctorName??'Not Assigned');?></span></div>
        <div class="ii"><label>Email</label><span><?php echo htmlentities($a->Email);?></span></div>
      </div>
      <?php if(!empty($a->Remark)):?><div style="padding:8px 12px;background:rgba(59,130,246,.06);border-radius:8px;font-size:.85rem;color:var(--mid)"><strong style="color:var(--text)">Remark:</strong> <?php echo htmlentities($a->Remark);?></div><?php endif;?>

      <!-- UPDATE FORM -->
      <div class="upd-form" id="form_<?php echo $a->ID;?>">
        <form method="POST">
          <input type="hidden" name="apt_id" value="<?php echo $a->ID;?>">
          <div class="row g-2">
            <div class="col-md-4">
              <label style="font-size:.75rem;color:var(--mid);display:block;margin-bottom:5px;text-transform:uppercase;letter-spacing:.05em">Status</label>
              <select name="status" class="sel">
                <option value="Pending" <?php echo ($a->Status=='Pending')?'selected':'';?>>Pending</option>
                <option value="Approved" <?php echo ($a->Status=='Approved')?'selected':'';?>>Approved</option>
                <option value="Cancelled" <?php echo ($a->Status=='Cancelled')?'selected':'';?>>Cancelled</option>
              </select>
            </div>
            <div class="col-md-8">
              <label style="font-size:.75rem;color:var(--mid);display:block;margin-bottom:5px;text-transform:uppercase;letter-spacing:.05em">Remark</label>
              <input type="text" name="remark" class="remark-inp" placeholder="Add remark for patient..." value="<?php echo htmlentities($a->Remark??'');?>">
            </div>
          </div>
          <button type="submit" name="update_status" class="btn-upd mt-2"><i class="bi bi-check-circle me-1"></i>Save & Notify Patient</button>
        </form>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</div>
<script src="../js/jquery.min.js"></script>
<script>
function toggleForm(id){
  var f=document.getElementById('form_'+id);
  f.style.display=f.style.display==='none'||f.style.display===''?'block':'none';
}
</script>
</body></html>
