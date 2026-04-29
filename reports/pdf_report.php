<?php include '../includes/auth.php'; ?>
<?php
require '../vendor/autoload.php';
use Dompdf\Dompdf;

include '../config/db.php';

$data = $conn->query("
SELECT tenants.name, balances.balance 
FROM balances
JOIN tenants ON balances.tenant_id = tenants.id
");

$html = "<h2>تقرير الأرصدة</h2><table border='1' width='100%'>";
$html .= "<tr><th>المستأجر</th><th>الرصيد</th></tr>";

while($row = $data->fetch_assoc()){
    $html .= "<tr><td>{$row['name']}</td><td>{$row['balance']}</td></tr>";
}

$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("report.pdf");

?>