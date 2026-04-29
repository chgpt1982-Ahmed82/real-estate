<?php include '../config/db.php'; ?>
<?php include '../includes/auth.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<html dir="rtl">
<head>
<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>





<?php
$sql = "
SELECT payments.*, tenants.name
FROM payments
JOIN tenants ON payments.tenant_id = tenants.id
";

$result = $conn->query($sql);
?>

<table class="table">

<tr>
<th>المستأجر</th>
<th>المبلغ</th>
<th>التاريخ</th>
<th>الشهر</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['amount'] ?></td>
<td><?= $row['payment_date'] ?></td>
<td><?= $row['month'] ?></td>
</tr>
<?php } ?>

</table>