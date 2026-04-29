<?php
require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'default_font' => 'dejavusans'
]);

include '../config/db.php';

// جلب البيانات
$sql = "
SELECT 
    tenants.name,
    tenants.apartment_number,
    tenants.building_number,
    tenants.rent_amount,
    IFNULL(SUM(payments.amount),0) AS total_paid,
    (tenants.rent_amount - IFNULL(SUM(payments.amount),0)) AS balance
FROM tenants
LEFT JOIN payments ON tenants.id = payments.tenant_id
WHERE tenants.deleted_at IS NULL
GROUP BY tenants.id
";

$result = $conn->query($sql);

$total_balance = 0;

// تصميم احترافي
$html = "
<style>
body {
    direction: rtl;
    font-family: dejavusans;
    background: #f5f7fa;
}

.header {
    text-align: center;
    border-bottom: 2px solid #4a90e2;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.header h2 {
    color: #4a90e2;
    margin: 0;
}

.sub-title {
    color: #777;
    font-size: 12px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th {
    background: #e3f2fd;
    color: #333;
}

td, th {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

.due { color: #dc3545; font-weight: bold; }
.paid { color: #28a745; font-weight: bold; }

.total {
    background: #f1f5f9;
    font-weight: bold;
}

.footer {
    margin-top: 40px;
    text-align: center;
    font-size: 14px;
}

.stamp {
    margin-top: 20px;
    padding: 10px;
    border: 2px dashed #4a90e2;
    display: inline-block;
    color: #4a90e2;
    font-weight: bold;
}
</style>

<div class='header'>
    <h2>Bahrain Jewelers</h2>
    <div class='sub-title'>تقرير رصيد الإيجارات</div>
</div>

<table>
<tr>
<th>الاسم</th>
<th>الشقة</th>
<th>العمارة</th>
<th>الإيجار</th>
<th>المدفوع</th>
<th>الرصيد</th>
</tr>
";

// البيانات
while($row = $result->fetch_assoc()){

    $balance = $row['balance'];
    $total_balance += $balance;

    $class = $balance > 0 ? 'due' : 'paid';

    $html .= "
    <tr>
        <td>{$row['name']}</td>
        <td>{$row['apartment_number']}</td>
        <td>{$row['building_number']}</td>
        <td>{$row['rent_amount']}</td>
        <td>{$row['total_paid']}</td>
        <td class='$class'>$balance</td>
    </tr>
    ";
}

// الإجمالي
$html .= "
<tr class='total'>
<td colspan='5'>الإجمالي</td>
<td>$total_balance</td>
</tr>
</table>

<div class='footer'>
    <div class='stamp'>
        Bahrain Jewelers<br>
        ختم رسمي
    </div>
    <br><br>
    ".date("Y-m-d")."
</div>
";

$mpdf->WriteHTML($html);
$mpdf->Output("rent_balance.pdf","I");