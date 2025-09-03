<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO books (user_id, title, author, status) VALUES (?, ?, ?, 'ยืม')");
    $stmt->bind_param("iss", $user_id, $title, $author);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ยืมหนังสือ</title>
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
    background: #fff;
    padding: 50px 40px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    width: 400px;
    text-align: center;
}

h2 {
    margin-bottom: 30px;
    color: #333;
    font-size: 26px;
}

input {
    width: 85%;
    padding: 12px;
    margin: 10px auto;
    display: block;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
}

button {
    width: 90%;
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

a {
    display: inline-block;
    margin-top: 15px;
    color: #ff0000ff;
    text-decoration: none;
    font-weight: bold;
}

a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="box">
<h2>📚 ยืมหนังสือ</h2>
<form method="POST">
<input type="text" name="title" placeholder="ชื่อหนังสือ" required>
<input type="text" name="author" placeholder="รหัสหนังสือ" required>
<button type="submit">บันทึก</button>
</form>
<a href="dashboard.php">← กลับไปหน้าหลัก</a>
</div>
</body>
</html>
