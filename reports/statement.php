<?php
require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'default_font' => 'dejavusans'
]);

include '../config/db.php';

$id = intval($_GET['id']);

// بيانات المستأجر
$tenant = $conn->query("
SELECT * FROM tenants WHERE id = $id
")->fetch_assoc();

// المدفوعات
$payments = $conn->query("
SELECT * FROM payments 
WHERE tenant_id = $id
ORDER BY payment_date DESC
");

// مجموع المدفوع
$total_paid = $conn->query("
SELECT IFNULL(SUM(amount),0) as total 
FROM payments WHERE tenant_id = $id
")->fetch_assoc()['total'];

$balance = $tenant['rent_amount'] - $total_paid;

// التصميم
$html = "
<style>
body { //direction: rtl;
 font-family: dejavusans; }

.header {
    text-align:center;
    border-bottom:2px solid #000;
    margin-bottom:20px;
}

.info {
    border:1px solid #ccc;
    padding:10px;
    margin-bottom:10px;
}

table {
    width:100%;
    border-collapse: collapse;
}

th {
    background:#007bff;
    color:white;
}

td, th {
    padding:8px;
    border:1px solid #ddd;
    text-align:center;
}

.total {
    font-weight:bold;
    font-size:16px;
}

.due { color:red; }
.paid { color:green; }
</style>

<div class='header'>
<h2>Tenant account statement</h2>
<p> Bahrain Jewellers</p>
</div>

<div class='info'>
<strong>Name:</strong> {$tenant['name']} <br>
<strong>Flat no:</strong> {$tenant['apartment_number']} <br>
<strong>Builing no:</strong> {$tenant['building_number']} <br>
<strong>Rent BD:</strong> {$tenant['rent_amount']} BD<br>
<strong>Statement Date:</strong> ".date("Y-m-d")."
</div>

<h3>Payments Records </h3>

<table>
<tr>
<th>Amount</th>
<th>Date</th>
<th>Month</th>
</tr>
";

// عرض المدفوعات
while($p = $payments->fetch_assoc()){
    $html .= "
    <tr>
        <td>{$p['amount']}</td>
        <td>{$p['payment_date']}</td>
        <td>{$p['month']}</td>
    </tr>
    ";
}

$html .= "</table><br>";

$html .= "
<table>
<tr>
<td>Toatal paid</td>
<td>$total_paid</td>
</tr>

<tr class='total'>
<td>Balance</td>
<td class='".($balance>0?'due':'paid')."'>$balance</td>
</tr>
</table>

<br><br>

<div style='text-align:center'>
____________________ <br>
توقيع الإدارة
</div>
";

// إنشاء PDF
$mpdf->WriteHTML($html);
$mpdf->Output("statement.pdf", "I");