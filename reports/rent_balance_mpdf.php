<?php
require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'default_font' => 'dejavusans'
]);

include '../config/db.php';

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

$html = "<h2 style='text-align:center;'>تقرير رصيد الإيجارات</h2>";

$html .= "<table border='1' width='100%' style='border-collapse: collapse; text-align:center;'>
<tr style='background:#007bff; color:white;'>
<th>الاسم</th>
<th>الشقة</th>
<th>العمارة</th>
<th>الإيجار</th>
<th>المدفوع</th>
<th>الرصيد</th>
</tr>";

$total = 0;

while($row = $result->fetch_assoc()){
    $balance = $row['balance'];
    $total += $balance;

    $color = $balance > 0 ? 'red' : 'green';

    $html .= "
    <tr>
        <td>{$row['name']}</td>
        <td>{$row['apartment_number']}</td>
        <td>{$row['building_number']}</td>
        <td>{$row['rent_amount']}</td>
        <td>{$row['total_paid']}</td>
        <td style='color:$color; font-weight:bold;'>$balance</td>
    </tr>";
}

$html .= "<tr>
<td colspan='5'><strong>الإجمالي</strong></td>
<td><strong>$total</strong></td>
</tr>";

$html .= "</table>";

$mpdf->WriteHTML($html);
$mpdf->Output();