<?php
require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'default_font' => 'dejavusans'
]);

include '../config/db.php';

// رقم المستأجر
$id = intval($_GET['id']);

// بيانات المستأجر
$tenant = $conn->query("
SELECT * FROM tenants WHERE id = $id
")->fetch_assoc();

// المدفوع
$total_paid = $conn->query("
SELECT IFNULL(SUM(amount),0) as total 
FROM payments WHERE tenant_id = $id
")->fetch_assoc()['total'];

$balance = $tenant['rent_amount'] - $total_paid;

// تصميم الفاتورة
$html = "
<style>
body { direction: rtl; font-family: dejavusans; }
.header {
    text-align:center;
    border-bottom:2px solid #000;
    margin-bottom:20px;
}
.box {
    border:1px solid #ccc;
    padding:10px;
    margin-bottom:10px;
}
table {
    width:100%;
    border-collapse: collapse;
}
td {
    padding:8px;
}
.total {
    font-size:18px;
    font-weight:bold;
}
.due { color:red; }
.paid { color:green; }
</style>

<div class='header'>
    <h2>فاتورة إيجار</h2>
    <p>شركة إدارة العقارات</p>
</div>

<div class='box'>
<strong>اسم المستأجر:</strong> {$tenant['name']} <br>
<strong>رقم الشقة:</strong> {$tenant['apartment_number']} <br>
<strong>رقم العمارة:</strong> {$tenant['building_number']} <br>
<strong>تاريخ الفاتورة:</strong> ".date("Y-m-d")."
</div>

<table>
<tr>
<td>الإيجار الشهري</td>
<td>{$tenant['rent_amount']} د.ب</td>
</tr>

<tr>
<td>إجمالي المدفوع</td>
<td>$total_paid د.ب</td>
</tr>

<tr class='total'>
<td>المتبقي</td>
<td class='".($balance>0?'due':'paid')."'>$balance د.ب</td>
</tr>
</table>

<br><br>

<div style='text-align:center'>
________________________ <br>
توقيع الإدارة
</div>
";

// إنشاء PDF
$mpdf->WriteHTML($html);
$mpdf->Output("invoice.pdf", "I");