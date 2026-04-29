<?php



require '../vendor/autoload.php';
use Dompdf\Dompdf;

include '../config/db.php';

$fontPath = $_SERVER['DOCUMENT_ROOT'] . '/real-estate/fonts/Cairo-Regular.ttf';

$html = "
<meta charset='UTF-8'>

<style>
@font-face {
    font-family: 'Cairo';
    src: url('file://$fontPath') format('truetype');
}

body {
    font-family: 'Cairo';
    direction: rtl;
}

table {
    width:100%;
    border-collapse: collapse;
}

th {
    background:#3498db;
    color:white;
}

td, th {
    padding:8px;
    border:1px solid #ddd;
}
</style>
";


// جلب البيانات
$sql = "
SELECT 
    tenants.name,
    tenants.apartment_number,
    tenants.rent_amount,
    IFNULL(SUM(payments.amount),0) AS total_paid,
    (tenants.rent_amount - IFNULL(SUM(payments.amount),0)) AS balance

FROM tenants
LEFT JOIN payments ON tenants.id = payments.tenant_id

WHERE tenants.deleted_at IS NULL

GROUP BY tenants.id
";

$result = $conn->query($sql);

// HTML
$html = "
<h2 style='text-align:center'>تقرير رصيد الإيجار</h2>

<table border='1' width='100%' style='border-collapse:collapse; text-align:center'>
<tr>
<th>الاسم</th>
<th>الشقة</th>
<th>الإيجار</th>
<th>المدفوع</th>
<th>الرصيد</th>
</tr>
";

while($row = $result->fetch_assoc()){

    $html .= "<tr>
    <td>{$row['name']}</td>
    <td>{$row['apartment_number']}</td>
    <td>{$row['rent_amount']}</td>
    <td>{$row['total_paid']}</td>
    <td>{$row['balance']}</td>
    </tr>";
}

$html .= "</table>";
use Dompdf\Options;

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
// إنشاء PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("rent_balance.pdf");

?>