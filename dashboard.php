<?php include '../includes/auth.php'; ?>
<?php
$conn = new mysqli("localhost", "root", "", "real_estate");

// إجمالي المدفوعات
$totalPayments = $conn->query("SELECT SUM(amount) as total FROM payments")->fetch_assoc()['total'] ?? 0;

// إجمالي المتأخرات
$totalArrears = $conn->query("SELECT SUM(amount) as total FROM arrears WHERE amount > 0")->fetch_assoc()['total'] ?? 0;

// عدد الشقق الفارغة
$vacant = $conn->query("SELECT COUNT(*) as total FROM properties WHERE status='vacant'")->fetch_assoc()['total'];

// عدد الشقق المشغولة
$occupied = $conn->query("SELECT COUNT(*) as total FROM properties WHERE status='occupied'")->fetch_assoc()['total'];

// بيانات الرسم البياني
$chart = $conn->query("
    SELECT DATE_FORMAT(payment_date, '%Y-%m') as month, SUM(amount) as total
    FROM payments
    GROUP BY month
");

$months = [];
$amounts = [];

while($row = $chart->fetch_assoc()){
    $months[] = $row['month'];
    $amounts[] = $row['total'];
}
?>

<a href="tenants/list.php">المستأجرين</a>
<a href="properties/list.php">العقارات</a>
<a href="payments/list.php">المدفوعات</a>
<a href="arrears/list.php">المتأخرات</a>