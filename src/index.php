
<?php
require_once "db.php";

// บันทึกข้อมูล
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($name !== "" && $class !== "") {
        $sql = "INSERT INTO students (name, class, email)
                VALUES (:name, :class, :email)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ":name" => $name,
            ":class" => $class,
            ":email" => $email
        ]);

        header("Location: index.php?success=1");
        exit;
    }
}

// ดึงข้อมูล
$stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ระบบบันทึกข้อมูลนักเรียน</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f4f8;
    margin: 0;
    padding: 30px;
}

.container {
    max-width: 800px;
    margin: auto;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px #ddd;
    margin-bottom: 25px;
}

h1, h2 {
    color: #2563eb;
}

input {
    width: 100%;
    padding: 12px;
    margin: 8px 0 15px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 6px;
}

button {
    background: #2563eb;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

th {
    background: #2563eb;
    color: white;
}

.success {
    color: green;
    font-weight: bold;
}
</style>
</head>

<body>
<div class="container">

<div class="card">
    <h1>ระบบบันทึกข้อมูลนักเรียน</h1>

    <?php if (isset($_GET["success"])): ?>
        <p class="success">บันทึกข้อมูลเรียบร้อยแล้ว!</p>
    <?php endif; ?>

    <form method="POST">
        <label>ชื่อ-นามสกุล</label>
        <input type="text" name="name"
               placeholder="กรอกชื่อ-นามสกุล" required>

        <label>ชั้นเรียน</label>
        <input type="text" name="class"
               placeholder="เช่น ทส.68.1" required>

        <label>อีเมล</label>
        <input type="email" name="email"
               placeholder="example@gmail.com">

        <button type="submit">บันทึกข้อมูล</button>
    </form>
</div>

<div class="card">
    <h2>ข้อมูลนักเรียนที่บันทึก</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>ชั้นเรียน</th>
            <th>อีเมล</th>
        </tr>

        <?php foreach ($students as $student): ?>
        <tr>
            <td><?= htmlspecialchars($student["id"]) ?></td>
            <td><?= htmlspecialchars($student["name"]) ?></td>
            <td><?= htmlspecialchars($student["class"]) ?></td>
            <td><?= htmlspecialchars($student["email"]) ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</div>
</body>
</html>
