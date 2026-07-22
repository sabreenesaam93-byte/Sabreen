<?php
require "config.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_name = trim($_POST["student_name"] ?? "");
    $student_id   = trim($_POST["student_id"] ?? "");
    $exam_name    = trim($_POST["exam_name"] ?? "");

    if ($student_name === "" || $student_id === "" || $exam_name === "") {
        $message = "الرجاء تعبئة جميع الحقول";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO attendance (student_name, student_id, exam_name, attendance_date, attendance_time)
             VALUES (?, ?, ?, CURDATE(), CURTIME())"
        );
        $stmt->bind_param("sss", $student_name, $student_id, $exam_name);

        if ($stmt->execute()) {
            $message = "تم تسجيل الحضور بنجاح";
            $message_type = "success";
        } else {
            $message = "حدث خطأ أثناء التسجيل";
            $message_type = "error";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل حضور الامتحان</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>تسجيل حضور الامتحان</h1>

        <?php if ($message): ?>
            <div class="message <?= $message_type ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>اسم الطالب</label>
                <input type="text" name="student_name" required>
            </div>
            <div class="form-group">
                <label>الرقم الجامعي</label>
                <input type="text" name="student_id" required>
            </div>
            <div class="form-group">
                <label>اسم المادة / الامتحان</label>
                <input type="text" name="exam_name" required>
            </div>
            <button type="submit">تسجيل الحضور</button>
        </form>
    </div>
</body>
</html>
