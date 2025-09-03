<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM books WHERE user_id = $user_id");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ระบบยืม/คืนหนังสือ</title>
<style>
body { font-family:'Segoe UI'; background:#f4f6f8; margin:0; padding:0; }
.container { max-width:900px; margin:40px auto; background:#fff; padding:30px 40px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
h2, h3 { text-align:center; }
p.nav { text-align:center; margin:20px 0; }
p.nav a { margin:0 15px; text-decoration:none; color:#007BFF; font-weight:bold; }
p.nav a:hover { text-decoration:underline; }
table { width:100%; border-collapse:collapse; margin-top:25px; }
table, th, td { border:1px solid #dee2e6; }
th { background:#007BFF; color:white; padding:10px; }
td { padding:10px; text-align:center; background:#f9f9f9; }
tr:nth-child(even) td { background:#f1f1f1; }
</style>
</head>
<body>
<div class="container">
<h2>ระบบยืม/คืนหนังสือ</h2>
<p class="nav">
<a href="add_book.php">📚 ยืมหนังสือ</a>
<a href="return_book.php">🔄 คืนหนังสือ</a>
<a href="logout.php">🚪 ออกจากระบบ</a>
</p>

<h3>📖 รายการของฉัน</h3>
<table>
<tr><th>ชื่อหนังสือ</th><th>รหัสหนังสือ</th><th>สถานะ</th><th>เวลา</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['author']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td><?= htmlspecialchars($row['created_at']) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
