<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مرحباً بك في نظام المصادقة</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .main-container {
            background: #fff;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        .nav-link {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            padding: 15px 30px;
            border-radius: 5px;
            margin: 0 10px;
            font-size: 18px;
            transition: background-color 0.3s;
        }
        .login-btn {
            background-color: #28a745; /* أخضر */
        }
        .login-btn:hover {
            background-color: #218838;
        }
        .register-btn {
            background-color: #007bff; /* أزرق */
        }
        .register-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <h1>نظام المصادقة</h1>
        <p>اختر الإجراء الذي تريده:</p>
        <div>
            <a href="login.php" class="nav-link login-btn">تسجيل الدخول</a>
            <a href="register.php" class="nav-link register-btn">إنشاء حساب جديد</a>
        </div>
    </div>
</body>
</html>
