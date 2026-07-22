<?php
session_start();

// بيانات دخول المدير - غيّرها لبيانات خاصة بك
$admin_user = "admin";
$admin_pass = "admin123";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = $_POST["username"] ?? "";
    $p = $_POST["password"] ?? "";

    if ($u === $admin_user && $p === $admin_pass) {
        $_SESSION["is_admin"] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "بيانات الدخول غير صحيحة";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>دخول المدير</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>دخول المدير</h1>

        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>اسم المستخدم</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="text" name="password" required>
            </div>
            <button type="submit">دخول</button>
        </form>
    </div>
</body>
</html>
