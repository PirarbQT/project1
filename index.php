<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ระบบยืม/คืนหนังสือ</title>
<style>
body { font-family: 'Segoe UI'; background: #f4f6f8; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.box { background:#fff; padding:40px; border-radius:10px; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center; width:320px; }
h2 { margin-bottom:25px; }
a { display:block; margin:10px 0; padding:12px; background:#007BFF; color:white; text-decoration:none; border-radius:6px; font-weight:bold; transition:0.3s; }
a:hover { background:#0056b3; }
</style>
</head>
<body>
<div class="box">
<h2>📚 ระบบยืม/คืนหนังสือ</h2>
<a href="login.php">เข้าสู่ระบบ</a>
<a href="register.php">สมัครสมาชิก</a>
</div>
</body>
</html>
