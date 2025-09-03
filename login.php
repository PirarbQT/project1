<?php
require 'db.php';
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id,$hashed,$role);
    $stmt->fetch();

    if($stmt->num_rows>0 && password_verify($password,$hashed)){
        $_SESSION['user_id']=$id;
        $_SESSION['username']=$username;
        $_SESSION['role']=$role;

        if($role==='admin'){
            header("Location: admin.php");
        }else{
            header("Location: dashboard.php");
        }
        exit;
    }else{
        $error="❌ ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ</title>
<style>
html, body {
    height: 100%;
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #74ABE2, #5563DE);
    display: flex;
    justify-content: center;
    align-items: center;
}

.box {
    background: #ffffff;
    padding: 50px 40px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    width: 400px;
    text-align: center;
}

h2 {
    margin-bottom: 30px;
    color: #333;
    font-size: 28px;
}

input {
    width: 85%;          /* ลดความกว้าง */
    padding: 12px;
    margin: 10px auto;   /* จัดกึ่งกลาง */
    display: block;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
}

button {
    width: 90%;           /* ปรับให้เล็กลงเล็กน้อย */
    padding: 14px;
    margin-top: 20px;
    background: linear-gradient(90deg,#007BFF,#0056b3);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: linear-gradient(90deg,#0056b3,#003d80);
}

p.error {
    color: red;
    margin-bottom: 15px;
    font-weight: bold;
}

a {
    display: inline-block;
    margin-top: 15px;
    color: #007BFF;
    text-decoration: none;
    font-weight: bold;
}

a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="box">
<h2>เข้าสู่ระบบ</h2>
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
<input type="password" name="password" placeholder="รหัสผ่าน" required>
<button type="submit">เข้าสู่ระบบ</button>
</form>
<a href="register.php">สมัครสมาชิก</a><br>
<a href="index.php">← กลับหน้าแรก</a>
</div>
</body>
</html>
