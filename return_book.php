<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = $_POST['book_id'];
    $stmt = $conn->prepare("UPDATE books SET status = 'คืน' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $book_id, $user_id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}

$result = $conn->query("SELECT id, title FROM books WHERE user_id = $user_id AND status = 'ยืม'");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>คืนหนังสือ</title>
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

select {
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
<h2>🔄 คืนหนังสือ</h2>
<form method="POST">
<select name="book_id" required>
<option value="" disabled selected>-- เลือกหนังสือที่ต้องการคืน --</option>
<?php while($row=$result->fetch_assoc()): ?>
<option value="<?= htmlspecialchars($row['id']) ?>"><?= htmlspecialchars($row['title']) ?></option>
<?php endwhile; ?>
</select>
<button type="submit">ยืนยันการคืน</button>
</form>
<a href="dashboard.php">← กลับไปหน้าหลัก</a>
</div>
</body>
</html>
