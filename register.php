<?php
// --- المرحلة الثالثة: كود معالجة التسجيل ---

// متغيرات لتخزين رسائل النجاح أو الخطأ
$message = '';

// التحقق مما إذا كان الطلب هو POST (أي تم إرسال النموذج)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. الاتصال بقاعدة البيانات
    $db_host = 'localhost';
    $db_name = 'auth_system'; // اسم قاعدة البيانات التي أنشأناها
    $db_user = 'root';
    $db_pass = ''; // كلمة مرور قاعدة بيانات XAMPP الافتراضية فارغة

    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
        // ضبط PDO لإظهار الأخطاء لتسهيل التصحيح
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        // في حالة فشل الاتصال، أوقف كل شيء واعرض رسالة خطأ
        die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
    }

    // 2. استقبال البيانات من النموذج وتأمينها
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 3. التحقق من أن المدخلات ليست فارغة (حماية إضافية)
    if (empty($username) || empty($email) || empty($password)) {
        $message = '<p style="color: red;">الرجاء ملء جميع الحقول.</p>';
    } else {
        // 4. التحقق من عدم وجود المستخدم أو البريد الإلكتروني مسبقاً
        $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email]);
        $existing_user = $stmt->fetch();

        if ($existing_user) {
            // إذا وجدنا مستخدماً، نتحقق من سبب التكرار
            if ($existing_user['username'] === $username) {
                $message = '<p style="color: red;">اسم المستخدم هذا مستخدم بالفعل. الرجاء اختيار اسم آخر.</p>';
            } else {
                $message = '<p style="color: red;">هذا البريد الإلكتروني مسجل بالفعل.</p>';
            }
        } else {
            // 5. تشفير كلمة المرور (أهم خطوة أمنية)
            // لا تقم أبداً بتخزين كلمة المرور كنص عادي!
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            // 6. إدخال البيانات في قاعدة البيانات
            try {
                $sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$username, $email, $password_hash]);

                $message = '<p style="color: green;">تم إنشاء الحساب بنجاح! يمكنك الآن <a href="login.php">تسجيل الدخول</a>.</p>';

            } catch (PDOException $e) {
                $message = '<p style="color: red;">حدث خطأ أثناء إنشاء الحساب: ' . $e->getMessage() . '</p>';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box; /* Important */
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            text-align: center;
            padding: 10px;
            margin-bottom: 1rem;
            border-radius: 5px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>إنشاء حساب جديد</h1>
        
        <?php 
        // هذا الجزء سيعرض الرسالة للمستخدم
        if (!empty($message)) {
            // نتحقق من نوع الرسالة لنعطيها التنسيق المناسب
            if (strpos($message, 'بنجاح') !== false) {
                echo '<div class="message success">' . $message . '</div>';
            } else {
                echo '<div class="message error">' . $message . '</div>';
            }
        }
        ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="username">اسم المستخدم:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">البريد الإلكتروني:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">تسجيل</button>
        </form>
    </div>

</body>
</html>
