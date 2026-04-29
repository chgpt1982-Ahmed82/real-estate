<?php
session_start();
include 'config/db.php';

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = $_POST['username'];
    $password = MD5($_POST['password']);

    $result = $conn->query("
        SELECT * FROM users 
        WHERE username='$username' AND password='$password'
    ");

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user;

        header("Location: index.php");
        exit;
    } else {
        $error = "❌ بيانات غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">

<link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Cairo', sans-serif;
    height: 100vh;
    background: linear-gradient(135deg,#5f6cff,#7c4dff);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* الكرت */
.login-card {
    background: #fff;
    width: 350px;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
}

/* العنوان */
h2 {
    margin-bottom: 10px;
}

/* الحقول */
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 14px;
    outline: none;
}

/* الزر */
button {
    width: 100%;
    padding: 12px;
    background: #22c55e;
    border: none;
    color: #fff;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #16a34a;
}

/* رسالة الخطأ */
.error {
    background: #ffe5e5;
    color: #d8000c;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
}
</style>

</head>

<body>

<div class="login-card">

<h2>🔐 تسجيل الدخول</h2>

<?php if($error != ""){ ?>
<div class="error"><?= $error ?></div>
<?php } ?>

<form method="POST">

<input name="username" placeholder="اسم المستخدم" required>

<input type="password" name="password" placeholder="كلمة المرور" required>

<button>دخول</button>

</form>

</div>

</body>
</html>