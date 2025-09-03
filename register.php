<?php
require 'db.php';
session_start();
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "user";

    $stmt = $conn->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $username,$email,$password,$role);

    if($stmt->execute()){
        $message = "✅ สมัครสมาชิกสำเร็จ <a href='login.php'>เข้าสู่ระบบ</a>";
    }else{
        $message = "❌ มีข้อผิดพลาด: ".$stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สมัครสมาชิก</title>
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
    margin: 10px auto;
    display: block;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
}

button {
    width: 90%;           /* ปรับให้สวยพอดี */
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

p.message {
    color: green;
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
<h2>สมัครสมาชิก</h2>
<?php if($message) echo "<p class='message'>$message</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="ชื่อผู้ใช้" required>
<input type="email" name="email" placeholder="อีเมล" required>
<input type="password" name="password" placeholder="รหัสผ่าน" required>
<button type="submit">สมัครสมาชิก</button>
</form>
<a href="login.php">เข้าสู่ระบบ</a><br>
<a href="index.php">← กลับหน้าแรก</a>
</div>
</body>
</html>
