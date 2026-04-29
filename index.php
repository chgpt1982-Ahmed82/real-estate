<?php include 'config/db.php'; ?>
<?php include 'includes/auth.php'; ?>
<!DOCTYPE html>
<html dir="rtl">
<head>
<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'includes/sidebar.php'; ?>

<div class="content">

<h3>Dashboard</h3>

<?php
$totalPayments = $conn->query("SELECT SUM(amount) as total FROM payments")->fetch_assoc()['total'] ?? 0;
$totalArrears = $conn->query("SELECT SUM(amount) as total FROM arrears")->fetch_assoc()['total'] ?? 0;
$vacant = $conn->query("SELECT COUNT(*) as total FROM properties WHERE status='vacant'")->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) AS total FROM tenants WHERE deleted_at IS NULL");
$row = $result->fetch_assoc();
$totalTenants = $row['total'];

?>
<?php
$result = $conn->query("
SELECT SUM(rent_amount) AS total_rent 
FROM tenants 
WHERE deleted_at IS NULL
");

$row = $result->fetch_assoc();
$totalRent = $row['total_rent'] ?? 0;
?>

<div class="row">

<div class="col-md-2">
<div class="card p-3 bg-success text-white">
<h5>المدفوعات</h5>
<h3><?= $totalPayments ?></h3>
</div>
</div>

<div class="col-md-2">
<div class="card p-3 bg-danger text-white">
<h5>المتأخرات</h5>
<h3><?= $totalArrears ?></h3>
</div>
</div>
<div class="col-md-3">
    <div class="card p-2 text-center shadow">

        <h6 class="text-muted"><h6>💰 إجمالي الإيجارات</h6></h6>

        <h5 class="text-primary">
            <?= number_format($totalRent, 2) ?> د.ب
        </h5>

    </div>
</div>
<div class="col-md-3">
    <div class="card p-2 text-center shadow">

        <h6 class="text-muted">عدد المستأجرين</h6>

        <h5><?= $totalTenants ?></h5>

    </div>
</div>
<div class="col-md-2">
<div class="card p-3 bg-warning">
<h5>الشقق الفارغة</h5>
<h3><?= $vacant ?></h3>
</div>
</div>

</div>

</div>

</body>
</html>