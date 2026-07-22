<?php
session_start();
if (empty($_SESSION["is_admin"])) {
    header("Location: login.php");
    exit;
}

require "config.php";

$search = trim($_GET["search"] ?? "");

if ($search !== "") {
    $stmt = $conn->prepare(
        "SELECT * FROM attendance
         WHERE student_name LIKE ? OR student_id LIKE ? OR exam_name LIKE ?
         ORDER BY created_at DESC"
    );
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM attendance ORDER BY created_at DESC");
}

$count = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة تحكم المدير - سجل الحضور</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-wrap">
        <div class="top-bar">
            <h1>سجل الحضور <span class="badge"><?= $count ?> سجل</span></h1>
            <a href="logout.php">تسجيل خروج</a>
        </div>

        <form method="GET" style="margin-bottom:16px;">
            <input type="text" name="search" placeholder="بحث بالاسم أو الرقم الجامعي أو المادة"
                   value="<?= htmlspecialchars($search) ?>"
                   style="width:100%;padding:10px;border:1px solid #ccc;border-radius:8px;">
        </form>

        <table>
            <tr>
                <th>#</th>
                <th>اسم الطالب</th>
                <th>الرقم الجامعي</th>
                <th>المادة / الامتحان</th>
                <th>التاريخ</th>
                <th>الوقت</th>
            </tr>
            <?php if ($count === 0): ?>
                <tr><td colspan="6" style="text-align:center;">لا توجد سجلات</td></tr>
            <?php else: ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= htmlspecialchars($row["student_name"]) ?></td>
                    <td><?= htmlspecialchars($row["student_id"]) ?></td>
                    <td><?= htmlspecialchars($row["exam_name"]) ?></td>
                    <td><?= $row["attendance_date"] ?></td>
                    <td><?= $row["attendance_time"] ?></td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
