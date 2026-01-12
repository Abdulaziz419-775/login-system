<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body>
<h1>مرحباً <?=$_SESSION['username']?> 👑</h1>
<a href="logout.php">تسجيل خروج</a>
</body>
</html>
