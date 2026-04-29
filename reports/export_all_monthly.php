<?php
require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';

include '../config/db.php';

$tenants = $conn->query("
SELECT * FROM tenants 
WHERE deleted_at IS NULL
");

while($t = $tenants->fetch_assoc()){

    $tenant_id = $t['id'];

    // المدفوعات حسب الشهر
    $payments = $conn->query("
    SELECT 
        MONTH(payment_date) as month,
        YEAR(payment_date) as year,
        SUM(amount) as total_paid
    FROM payments
    WHERE tenant_id = $tenant_id
    GROUP BY YEAR(payment_date), MONTH(payment_date)
    ");

    // إنشاء PDF
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'default_font' => 'dejavusans'
    ]);

    $html = "
    <h2 style='text-align:center;'>Bahrain Jewelers</h2>
    <h3 style='text-align:center;'>  Payament Recipt</h3>

    <p><strong>Name:</strong> {$t['name']}</p>
    <p><strong>Flat no:</strong> {$t['apartment_number']}</p>
    <p><strong>Building no:</strong> {$t['building_number']}</p>

    <table border='1' width='100%' style='border-collapse: collapse; text-align:center;'>
    <tr>
    <th>Month</th>
    <th>Paid</th>
    <th>Rent</th>
    <th>Total Paid</th>
    </tr>
    ";

    while($p = $payments->fetch_assoc()){

        $rent = $t['rent_amount'];
        $paid = $p['total_paid'];
        $balance = $rent - $paid;

        $color = $balance > 0 ? 'red' : 'green';

        $html .= "
        <tr>
        <td>{$p['month']}/{$p['year']}</td>
        <td>$paid</td>
        <td>$rent</td>
        <td style='color:$color'>$balance</td>
        </tr>
        ";
    }

    $html .= "</table>";

    $mpdf->WriteHTML($html);

    // اسم الملف
    $filename = "{$t['name']}_شقة_{$t['apartment_number']}_عمارة_{$t['building_number']}.pdf";

    // تنظيف الاسم
    $filename = str_replace([' ', '/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $filename);
    // حفظ الملف
    $mpdf->Output(__DIR__ . "/exports/$filename", "F");
}


echo "تم تصدير جميع الملفات بنجاح";