<div class="sidebar">
    <h4>نظام العقارات</h4>
    
    <hr>

    <a href="<?= BASE_URL ?>index.php">الرئيسية</a>
    <a href="<?= BASE_URL ?>tenants/list.php">المستأجرين</a>
    <a href="<?= BASE_URL ?>properties/list.php">العقارات</a>
    <a href="<?= BASE_URL ?>payments/list.php">المدفوعات</a>
    <a href="<?= BASE_URL ?>arrears/list.php">المتأخرات</a>
    <a href="<?= BASE_URL ?>logs/list.php">سجل العمليات</a>
    <a href="<?= BASE_URL ?>reports/rent_balance_mpdf.php" class="btn btn-danger"> طباعة PDF </a>
    <a href="<?= BASE_URL ?>cron/generate_invoices.php" > تصدير الفواتير </a>
    <a href="<?= BASE_URL ?>reports/rent_balance_official.php"> رصيد دفع ---</a>
    <a href="<?= BASE_URL ?>reports/export_all_monthly.php"> فواتير مستقلة</a>
    <a href="<?= BASE_URL ?>/reports/download_zip.php" class="btn btn-success">  📦 تحميل فواتير الشهر (ZIP)
</a>
   <form action="/real-estate/logout.php" method="POST">
    <button class="btn btn-light w-100 mt-3">تسجيل الخروج</button>
   </form>

    <?php
   
    echo "مرحباً، " . $_SESSION['user']['username'];
    ?>
</div>

<style>
.sidebar {
    position: fixed;s
    right: 0;
    top: 0;
    width: 140px;
    height: 100vh;
    background: linear-gradient(#42a5f5,#1e88e5);
    color: #fff;
    padding: 20px;
}
.sidebar a {
    display: block;
    color: white;
    margin: 10px 0;
    text-decoration: none;
}
.content {
    margin-right: 260px; /* نفس عرض sidebar */
    padding: 20px;
}

.card h3 {
    font-size: 18px;
    margin: 0;
}

.card h5 {
    font-size: 14px;
    margin: 0;
}
</style>
