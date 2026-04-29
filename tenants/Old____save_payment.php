<?php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['success'] = "تم تسجيل الدفع بنجاح";

//header("Location: list.php");
//<?php
//include '../config/db.php';

$tenant_id = $_POST['tenant_id'];
$amount = $_POST['amount'];
$date = $_POST['payment_date'];

// إدخال الدفع
$conn->query("
INSERT INTO payments (tenant_id, amount, payment_date)
VALUES ($tenant_id, $amount, '$date')
");

// الحصول على رقم الإيصال (آخر ID)
$receipt_id = $conn->insert_id;

// تحويل مباشرة إلى الإيصال
header("Location: /real-estate/reports/receipt_pro.php?id=$receipt_id");
exit;



//$tenant_id = $_POST['tenant_id'];
//$amount = $_POST['amount'];
//$date = $_POST['payment_date'];

// منع التكرار (اختياري)
$check = $conn->query("
SELECT * FROM payments 
WHERE tenant_id = $tenant_id 
AND payment_date = '$date'
");

if($check->num_rows > 0){
    die("⚠️ تم تسجيل دفعة مسبقاً في نفس التاريخ");
}

// إدخال الدفع
//$conn->query("
//INSERT INTO payments (tenant_id, amount, payment_date)
//VALUES ($tenant_id, $amount, '$date')
//");

// الرجوع
//header("Location: list.php?success=1");
//exit;