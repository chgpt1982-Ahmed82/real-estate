<?php include '../config/db.php'; ?>
<?php include '../includes/auth.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<!DOCTYPE html>
<html dir="rtl">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<?php


$result = $conn->query("
    SELECT logs.*, users.username 
    FROM logs
    JOIN users ON logs.user_id = users.id
    ORDER BY logs.created_at DESC
");
?>

<table class="table">
<tr>
<th>المستخدم</th>
<th>العملية</th>
<th>الوصف</th>
<th>التاريخ</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['username'] ?></td>
<td><?= $row['action'] ?></td>
<td><?= $row['description'] ?></td>
<td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>

</table>