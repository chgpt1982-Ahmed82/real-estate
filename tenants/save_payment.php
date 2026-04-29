<?php
include '../config/db.php';

$tenant_id = $_POST['tenant_id'];
$amount = $_POST['amount'];
$date = $_POST['payment_date'];

$month = date('m', strtotime($date));
$year  = date('Y', strtotime($date));

// 🔍 تحقق قبل الإدخال
$check = $conn->query("
SELECT id FROM payments 
WHERE tenant_id = $tenant_id 
AND month = $month 
AND year = $year
");

if($check->num_rows > 0){
    die("⚠️ هذا المستأجر دفع بالفعل لهذا الشهر");
}

// ✅ إدخال
$conn->query("
INSERT INTO payments (tenant_id, amount, payment_date, month, year)
VALUES ($tenant_id, $amount, '$date', $month, $year)
");

// فتح الإيصال مباشرة
$receipt_id = $conn->insert_id;

header("Location: /real-estate/reports/receipt_pro.php?id=$receipt_id");
exit;