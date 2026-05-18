<?php
session_start();
include('../doctor/includes/dbconnection.php');
if(isset($_SESSION['userid'])){ header('location:dashboard.php'); exit; }
$error=''; $success='';
if(isset($_POST['register'])){
    $name=trim($_POST['fullname']); $email=trim($_POST['email']);
    $mobile=trim($_POST['mobile']); $pwd=$_POST['password']; $cpwd=$_POST['confirm_password'];
    if($pwd!==$cpwd){ $error="Passwords do not match!"; }
    elseif(strlen($pwd)<6){ $error="Password must be at least 6 characters."; }
    else {
        $chk=$dbh->prepare("SELECT ID FROM tblusers WHERE Email=:e");
        $chk->bindParam(':e',$email); $chk->execute();
        if($chk->rowCount()>0){ $error="Email already registered. Please login."; }
        else {
            $hash=md5($pwd);
            $q=$dbh->prepare("INSERT INTO tblusers(FullName,Email,MobileNumber,Password,Status) VALUES(:n,:e,:m,:p,'Active')");
            $q->bindParam(':n',$name); $q->bindParam(':e',$email);
            $q->bindParam(':m',$mobile); $q->bindParam(':p',$hash);
            $q->execute();
            if($dbh->lastInsertId()>0){
                $success="Registration successful!";
                // Send welcome email
                $to=$email;
                $subject="Welcome to DAMS - Registration Successful";
                $msg="Dear $name,\n\nWelcome to Doctor Appointment Management System!\nYour account has been created successfully.\n\nYou can now login and book appointments.\n\nThank you!\nDAMS Team";
                $headers="From: noreply@dams.com";
                @mail($to,$subject,$msg,$headers);
            } else { $error="Something went wrong. Please try again."; }
        }
    }
}
?>
<!doctype html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Patient Register | DAMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="../css/bootstrap.min.css" rel="stylesheet">
<link href="../css/bootstrap-icons.css" rel="stylesheet">
<style>
:root{--bg:#0a0e1a;--card:#161c2d;--border:rgba(255,255,255,.07);--blue:#3b82f6;--blue-s:#1d4ed8;--text:#e2e8f0;--mid:#94a3b8;--dim:#475569}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;background-image:radial-gradient(ellipse 60% 50% at 50% 0%,rgba(59,130,246,.12),transparent)}
.wrap{width:100%;max-width:460px}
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
.sbox{background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.25);border-radius:10px;padding:12px 16px;color:#10b981;font-size:.87rem;margin-bottom:10px}
.hr{border:none;border-top:1px solid var(--border);margin:22px 0}
.link{text-align:center;font-size:.87rem;color:var(--mid)}
.link a{color:var(--blue);font-weight:600;text-decoration:none}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:480px){.row2{grid-template-columns:1fr}}
</style></head><body>
<div class="wrap">
  <a href="../index.php" class="back"><i class="bi bi-arrow-left"></i> Back to Home</a>
  <div class="card">
    <div class="brand">DAMS<span>.</span></div>
    <h2 style="font-family:'Syne',sans-serif;font-size:1.1rem;color:#fff;margin-bottom:4px">Create Account</h2>
    <p style="font-size:.87rem;color:var(--mid);margin-bottom:22px">Register to track and manage your appointments</p>
    <?php if(!empty($error)):?><div class="ebox"><i class="bi bi-exclamation-circle me-2"></i><?php echo $error;?></div><?php endif;?>
    <?php if(!empty($success)):?><div class="sbox"><i class="bi bi-check-circle me-2"></i><?php echo $success;?> <a href="login.php" style="color:#10b981;font-weight:700">Login Now &rarr;</a></div><?php endif;?>
    <form method="POST">
      <label class="lbl">Full Name</label>
      <input type="text" name="fullname" class="inp" placeholder="Your full name" pattern="[A-Za-z\s]+" required>
      <label class="lbl">Email Address</label>
      <input type="email" name="email" class="inp" placeholder="your@email.com" required>
      <label class="lbl">Phone Number</label>
      <input type="tel" name="mobile" class="inp" placeholder="98XXXXXXXX" pattern="[0-9]{10}" maxlength="10" required>
      <div class="row2">
        <div><label class="lbl">Password</label><input type="password" name="password" class="inp" placeholder="Min 6 chars" minlength="6" required></div>
        <div><label class="lbl">Confirm Password</label><input type="password" name="confirm_password" class="inp" placeholder="Re-enter" required></div>
      </div>
      <button type="submit" name="register" class="btn">Create Account</button>
    </form>
    <div class="hr"></div>
    <p class="link">Already have an account? <a href="login.php">Login here</a></p>
  </div>
</div>
</body></html>
