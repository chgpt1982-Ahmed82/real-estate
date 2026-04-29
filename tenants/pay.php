<?php
include '../config/db.php';

$id = intval($_GET['id']);

// جلب بيانات المستأجر
$tenant = $conn->query("
SELECT * FROM tenants WHERE id = $id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
<title>تسجيل دفع</title>
<link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>

<body class="p-4">

<h4>تسجيل دفع للمستأجر</h4>

<form action="save_payment.php" method="POST" target="_blank">

<input type="hidden" name="tenant_id" value="<?= $id ?>">

<div class="mb-3">
<label>اسم المستأجر</label>
<input type="text" class="form-control" 
value="<?= $tenant['name'] ?>" readonly>
</div>

<div class="mb-3">
<label>المبلغ</label>
<input type="number" name="amount" 
class="form-control" required>
</div>

<div class="mb-3">
<label>التاريخ</label>
<input type="date" name="payment_date" 
class="form-control" required>
</div>

<button class="btn btn-success">حفظ الدفع</button>

</form>

</body>
</html>