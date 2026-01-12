<?php
session_start();
$message = '';

$pdo = new PDO("mysql:host=localhost;dbname=auth_system;charset=utf8","root","");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password_hash'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<style>
body{background:#f4f4f4;font-family:tahoma}
.box{width:350px;margin:120px auto;background:white;padding:25px;border-radius:10px}
input,button{width:100%;padding:10px;margin:6px 0}
button{background:#007bff;color:white;border:0}
</style>
</head>
<body>
<div class="box">
<h2>تسجيل الدخول</h2>
<p style="color:red"><?=$message?></p>
<form method="POST">
<input type="email" name="email" placeholder="البريد الإلكتروني" required>
<input type="password" name="password" placeholder="كلمة المرور" required>
<button>دخول</button>
</form>
</div>
</body>
</html>
