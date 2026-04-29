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
<style>
body {
    font-family: dejavusans;
    direction: rtl;
    background:#f5f7fa;
}

.header {
    text-align:center;
    border-bottom:2px solid #4a90e2;
    margin-bottom:20px;
    padding-bottom:10px;
}

.header h2 {
    margin:0;
    color:#4a90e2;
}

.sub {
    color:#777;
    font-size:12px;
}

.info {
    background:#eef5fb;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:13px;
}

table {
    width:100%;
    border-collapse: collapse;
}

th {
    background:#d6eaf8;
    color:#2c3e50;
}

td, th {
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
    font-size:13px;
}

tr:nth-child(even){
    background:#f9fbfd;
}

.due {
    color:#e74c3c;
    font-weight:bold;
}

.paid {
    color:#27ae60;
    font-weight:bold;
}

.footer {
    margin-top:30px;
    text-align:center;
    font-size:12px;
    color:#888;
}
</style>

<div class='header'>
    <h2>Bahrain Jewelers</h2>
    <div class='sub'>Payment Receipt / كشف حساب</div>
</div>

<div class='info'>
    <strong>الاسم:</strong> {$t['name']} <br>
    <strong>رقم الشقة:</strong> {$t['apartment_number']} <br>
    <strong>رقم العمارة:</strong> {$t['building_number']} <br>
</div>

<table>
<tr>
<th>الشهر</th>
<th>المدفوع</th>
<th>الإيجار</th>
<th>الرصيد</th>
</tr>

    ";

    while($p = $payments->fetch_assoc()){

        $monthName = $p['month'] . "/" . $p['year'];

        $class = $balance > 0 ? 'due' : 'paid';

        $html .= "
            <tr>
            <td>$monthName</td>
            <td>$paid</td>
            <td>$rent</td>
            <td class='$class'>$balance</td>
            </tr>
        ";
    }

    $html .= "
</table>

<div class='footer'>Bahrain Jewelers © ".date("Y")."</div> ";

    $mpdf->WriteHTML($html);

    // اسم الملف
    $filename = "{$t['name']}_شقة_{$t['apartment_number']}_عمارة_{$t['building_number']}.pdf";

    // تنظيف الاسم
    $filename = str_replace([' ', '/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $filename);
    // حفظ الملف
    $mpdf->Output(__DIR__ . "/exports/$filename", "F");
}


echo "تم تصدير جميع الملفات بنجاح";