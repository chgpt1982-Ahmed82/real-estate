<?php include '../config/db.php'; ?>
<?php include '../includes/auth.php'; ?>
<!DOCTYPE html>
<html dir="rtl">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<!-- باقي الصفحة -->

<script>
setTimeout(function(){
    let alert = document.querySelector('.alert');
    if(alert){
        alert.style.transition = "opacity 0.5s";
        alert.style.opacity = "0";
        setTimeout(() => alert.remove(), 500);
    }
}, 3000);

function openPayModal(id, name, rent){

    document.getElementById('payModal').style.display = 'flex';

    document.getElementById('tenant_id').value = id;
    document.getElementById('tenantName').innerText = name;

    // 💰 تعبئة مبلغ الإيجار تلقائياً
    document.getElementById('amount').value = rent;

    // 📅 تاريخ اليوم
    let today = new Date().toISOString().split('T')[0];
    document.getElementById('payment_date').value = today;
}



window.onclick = function(e){
    let modal = document.getElementById('payModal');
    if(e.target === modal){
        modal.style.display = "none";
    }
}
</script>


<body>


<?php include '../includes/sidebar.php'; ?>

<div style="margin-right:260px; padding:20px;">

<h3>المستأجرين</h3>


<a href="/real-estate/reports/invoice.php?id=<?= $row['id'] ?>" 
   class="btn btn-success btn-sm">
   🧾 فاتورة
</a>


<a href="add.php" class="btn btn-primary mb-3">+ إضافة مستأجر</a>

<?php if(isset($_GET['deleted'])): ?>
<div class="alert alert-success">تم حذف المستأجر بنجاح</div>
<?php endif; ?>

<?php if(isset($_GET['error']) && $_GET['error']=='linked'): ?>
<div class="alert alert-danger">لا يمكن حذف المستأجر لأنه مرتبط بعقار</div>
<?php endif; ?>

<?php if(isset($_GET['error']) && $_GET['error']=='fail'): ?>
<div class="alert alert-danger">حدث خطأ أثناء الحذف</div>
<?php endif; ?>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success">تمت إضافة المستأجر بنجاح</div>
<?php endif; ?>

<?php

if(isset($_SESSION['success'])){
    echo "<div class='alert alert-success'>".$_SESSION['success']."</div>";
    unset($_SESSION['success']);
}
?>

<?php if(isset($_GET['success'])):?>
    <div class="alert alert-success">تم تسجيل الدفع بنجاح</div>
<?php endif; ?>  


<table class="table table-bordered">

<tr>
<th>Name</th>
<th>Mobile</th>
<th>CPR No.</th>
<th>CPR Copy</th>
<th>Flat No.</th>
<th>Builing No.</th>
<th>Rent BD</th>
<th>Contract Strat Date</th>
<th>Control</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM tenants WHERE deleted_at IS NULL");

while($row = $result->fetch_assoc()){
?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['personal_id'] ?></td>
<td><img src="../<?= $row['image'] ?>" width="50"></td>
<td><?= $row['apartment_number'] ?></td>
<td><?= $row['building_number'] ?></td>
<td><?= $row['rent_amount'] ?></td>
<td><?= $row['contract_start'] ?></td>

<td>

<a href="pay.php?id=<?= $row['id'] ?>" 
   class="btn btn-success btn-sm">
   💵 تسجيل دفع
</a>
<a href="/real-estate/reports/invoice_pdf.php?id=<?= $row['id'] ?>" 
   class="btn btn-success btn-sm">
   📄  الفاتورة PDF
</a>
<a href="/real-estate/reports/statement.php?id=<?= $row['id'] ?>" 
   class="btn btn-dark btn-sm">
   📄 كشف حساب
</a>
 <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">تعديل</a>

 <a href="delete.php?id=<?= $row['id'] ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('هل أنت متأكد من حذف المستأجر؟');">
       حذف
 </a>
<button class="btn btn-success btn-sm" 
        onclick="openPayModal(<?= $row['id'] ?>, '<?= $row['name'] ?>')">
    💵 تسجيل دفع
</button>

<button class="btn btn-success btn-sm"
        onclick="openPayModal(<?= $row['id'] ?>, '<?= $row['name'] ?>', <?= $row['rent_amount'] ?>)">
    💵 تسجيل دفع
</button>
</td>
</tr>
<?php } ?>

</table>

</div>
        <div id="payModal" style="
            display:none;
            position:fixed;
            top:0; left:0;
            width:100%; height:100%;
            background:rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center;
        ">

        <div style="
            background:#fff;
            padding:20px;
            width:300px;
            border-radius:10px;
        ">

        <h5 id="tenantName"></h5>

        <form action="save_payment.php" method="POST" target="_blank">

        <input type="hidden" name="tenant_id" id="tenant_id">

        <label>المبلغ</label>
        <input type="number" name="amount" id="amount" class="form-control" required>

        <label>التاريخ</label>
        <input type="date" name="payment_date" id="payment_date" class="form-control" required>

        <br>

        <button class="btn btn-success">حفظ</button>
        <button type="button" onclick="closeModal()" class="btn btn-secondary">إلغاء</button>

        </form>

        </div>
</div>


</body>
</html>