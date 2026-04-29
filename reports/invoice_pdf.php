<?php
require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf(['mode'=>'utf-8']);

include '../config/db.php';

$id = intval($_GET['id']);

// بيانات الفاتورة
$invoice = $conn->query("
SELECT invoices.*, tenants.name, tenants.apartment_number, tenants.building_number
FROM invoices
JOIN tenants ON invoices.tenant_id = tenants.id
WHERE invoices.id = $id
")->fetch_assoc();

$html = "
<h2 style='text-align:center;'> Rent invoice</h2>

<p>Name: {$invoice['name']}</p>
<p>Flat no.: {$invoice['apartment_number']}</p>
<p>Building no.: {$invoice['building_number']}</p>

<p>Month: {$invoice['month']}/{$invoice['year']}</p>

<h3>Amount : {$invoice['rent_amount']} BD </h3>
";

$mpdf->WriteHTML($html);
$mpdf->Output("invoice.pdf","I");