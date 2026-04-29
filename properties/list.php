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
SELECT properties.*, tenants.name
FROM properties
LEFT JOIN tenants ON properties.tenant_id = tenants.id
";

$result = $conn->query($sql);
?>

<table class="table">

<tr>
<th>العقار</th>
<th>الشقة</th>
<th>المستأجر</th>
<th>الحالة</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['property_number'] ?></td>
<td><?= $row['apartment_number'] ?></td>
<td><?= $row['name'] ?? 'فارغ' ?></td>
<td><?= $row['status'] ?></td>
</tr>
<?php } ?>

</table>