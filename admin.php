<?php
session_start();
require 'db.php';

// ตรวจสอบสิทธิ์ admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

// ดึงข้อมูลผู้ใช้ทั้งหมด
$sql_users = "SELECT id, username, email, created_at FROM users";
$result_users = $conn->query($sql_users);

// ดึงข้อมูลหนังสือทั้งหมดพร้อมชื่อผู้ใช้
$sql_books = "SELECT books.id, books.title, books.author, books.status, users.username
              FROM books
              JOIN users ON books.user_id = users.id";
$result_books = $conn->query($sql_books);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แผงควบคุมผู้ดูแลระบบ</title>
<style>
body { font-family:'Segoe UI'; background:#f4f6f8; margin:0; padding:0; }
.container { max-width:1200px; margin:40px auto; background:#fff; padding:30px 40px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
h2 { text-align:center; }
table { border-collapse: collapse; width: 100%; margin: 20px 0; }
th, td { border:1px solid #ccc; padding:10px; text-align:center; }
th { background:#007BFF; color:white; }
tr:nth-child(even) td { background:#f1f1f1; }
a.button { display:inline-block; padding:5px 10px; background:#007BFF; color:white; text-decoration:none; border-radius:5px; }
a.button:hover { background:#0056b3; }
p.nav { text-align:center; margin:20px 0; }
p.nav a { margin:0 15px; text-decoration:none; color:#007BFF; font-weight:bold; }
p.nav a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
<h2>👑 แผงควบคุมผู้ดูแลระบบ</h2>

<p class="nav">
<a href="dashboard.php">กลับหน้าผู้ใช้</a>
<a href="logout.php">ออกจากระบบ</a>
</p>

<h3>📋 รายชื่อผู้ใช้ทั้งหมด</h3>
<table>
<tr>
<th>ID</th>
<th>ชื่อผู้ใช้</th>
<th>Email</th>
<th>วันที่สมัคร</th>
</tr>
<?php while($row = $result_users->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['username']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>📚 หนังสือทั้งหมด</h3>
<table>
<tr>
<th>ID</th>
<th>ชื่อหนังสือ</th>
<th>รหัสหนังสือ</th>
<th>สถานะ</th>
<th>ผู้ยืม</th>
</tr>
<?php while($row = $result_books->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['author']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td><?= htmlspecialchars($row['username']) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
