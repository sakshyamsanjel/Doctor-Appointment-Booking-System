<?php
session_start();
include('../doctor/includes/dbconnection.php');
if(isset($_SESSION['userid'])){ header('location:dashboard.php'); exit; }
$error='';
if(isset($_POST['login'])){
    $email=trim($_POST['email']);
    $pwd=md5(trim($_POST['password']));
    $q=$dbh->prepare("SELECT * FROM tblusers WHERE Email=:e AND Password=:p AND Status='Active'");
    $q->bindParam(':e',$email); $q->bindParam(':p',$pwd); $q->execute();
    if($q->rowCount()>0){
        $r=$q->fetch(PDO::FETCH_OBJ);
        $_SESSION['userid']=$r->ID;
        $_SESSION['username']=$r->FullName;
        $_SESSION['useremail']=$r->Email;
        header('location:dashboard.php'); exit;
    } else { $error="Invalid email or password."; }
}
?>
<!doctype html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Patient Login | DAMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="../css/bootstrap.min.css" rel="stylesheet">
<link href="../css/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--bg:#0a0e1a;--card:#161c2d;--border:rgba(255,255,255,.07);--blue:#3b82f6;--blue-s:#1d4ed8;--text:#e2e8f0;--mid:#94a3b8;--dim:#475569}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;background-image:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(59,130,246,.12),transparent)}
h2{font-family:'Syne',sans-serif}
.wrap{width:100%;max-width:420px}
.back{color:var(--mid);text-decoration:none;font-size:.87rem;display:inline-flex;align-items:center;gap:6px;margin-bottom:20px;transition:color .2s}
.back:hover{color:var(--blue)}
.card{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:44px 36px}
.brand{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;color:#fff;margin-bottom:4px}
.brand span{color:var(--blue)}
.lbl{font-weight:600;font-size:.78rem;color:var(--mid);margin-bottom:6px;text-transform:uppercase;letter-spacing:.05em;display:block;margin-top:14px}
.inp{width:100%;background:#0f1422!important;border:1px solid var(--border)!important;color:var(--text)!important;border-radius:10px;padding:12px 14px;font-size:.9rem;font-family:'Inter',sans-serif;transition:all .2s}
.inp::placeholder{color:var(--dim)!important}
.inp:focus{border-color:var(--blue)!important;box-shadow:0 0 0 3px rgba(59,130,246,.15)!important;outline:none}
.btn{background:var(--blue);color:#fff;border:none;border-radius:10px;padding:13px;font-weight:700;font-size:.95rem;width:100%;cursor:pointer;transition:all .25s;font-family:'Syne',sans-serif;margin-top:18px}
.btn:hover{background:var(--blue-s);transform:translateY(-1px)}
.ebox{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);border-radius:10px;padding:12px 16px;color:#f87171;font-size:.87rem;margin-bottom:10px}
.hr{border:none;border-top:1px solid var(--border);margin:22px 0}
.link{text-align:center;font-size:.87rem;color:var(--mid)}
.link a{color:var(--blue);font-weight:600;text-decoration:none}
</style></head><body>
<div class="wrap">
  <a href="../index.php" class="back"><i class="bi bi-arrow-left"></i> Back to Home</a>
  <div class="card">
    <div class="brand">DAMS<span>.</span></div>
    <h2 style="font-size:1.1rem;color:#fff;margin-bottom:4px">Patient Login</h2>
    <p style="font-size:.87rem;color:var(--mid);margin-bottom:22px">Sign in to manage your appointments</p>
    <?php if(!empty($error)):?><div class="ebox"><i class="bi bi-exclamation-circle me-2"></i><?php echo $error;?></div><?php endif;?>
    <form method="POST">
      <label class="lbl">Email Address</label>
      <input type="email" name="email" class="inp" placeholder="your@email.com" required>
      <label class="lbl">Password</label>
      <input type="password" name="password" class="inp" placeholder="Enter your password" required>
      <button type="submit" name="login" class="btn">Sign In</button>
    </form>
    <div class="hr"></div>
    <p class="link">Don't have an account? <a href="register.php">Register here</a></p>
  </div>
</div>
</body></html>
