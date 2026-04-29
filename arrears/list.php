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
SELECT arrears.*, tenants.name
FROM arrears
JOIN tenants ON arrears.tenant_id = tenants.id
WHERE amount > 0
";

$result = $conn->query($sql);
?>



<table class="table">

<tr>
<th>المستأجر</th>
<th>المتأخر</th>
<th>تاريخ الاستحقاق</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['amount'] ?></td>
<td><?= $row['due_date'] ?></td>
</tr>
<?php } ?>

</table>