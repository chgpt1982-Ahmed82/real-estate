<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';
include '../config/db.php';

// إنشاء PDF
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => [128, 140],
    'orientation' => 'L',
    'margin_top' => 5,
    'margin_bottom' => 5,
    'margin_left' => 5,
    'margin_right' => 5
]);

$id = intval($_GET['id'] ?? 0);

// جلب البيانات
$result = $conn->query("
SELECT 
    tenants.name,
    tenants.apartment_number,
    tenants.building_number,
    tenants.rent_amount,
    payments.amount,
    payments.payment_date,
    payments.id as receipt_no,
    payments.tenant_id
FROM payments
JOIN tenants ON payments.tenant_id = tenants.id
WHERE payments.id = $id
");

$data = $result ? $result->fetch_assoc() : null;

if(!$data){
    die("❌ لا توجد بيانات لهذا الإيصال");
}

// مجموع المدفوعات
$total_paid = $conn->query("
SELECT IFNULL(SUM(amount),0) as total 
FROM payments 
WHERE tenant_id = {$data['tenant_id']}
")->fetch_assoc()['total'];

$balance = $data['rent_amount'] - $total_paid;

// الشهر
$month = date('F Y', strtotime($data['payment_date']));

// HTML
$html = "
<style>
body { font-family: dejavusans; direction: ltr; font-size:11px; }

.page {
    border: 3px solid #2c3e50;
    border-radius: 20px;
    padding: 10px;
}

.box {
    border: 2px solid #e74c3c;
    padding: 10px;
    margin-top: 10px;
}

table { width:100%; border-collapse: collapse; }

td { padding:6px; }

.line {
    border-bottom:1px dotted #000;
}
</style>

<div class='page'>

<table>
<tr>

<td width='33%'>
Tel: 17 255112<br>
Branch: 17 255850<br>
Fax: 17 255112
</td>

<td width='34%' style='text-align:center;'>
<h3 style='margin:0;'>Bahrain Jewelers</h3>
</td>

<td width='33%' style='text-align:right;'>
تليفون: 17255112<br>
الفرع: 17255850<br>
فاكس: 17255112
</td>

</tr>
</table>

<h3 style='text-align:center;'>RECEIPT / إيصال استلام</h3>

<p>No: {$data["receipt_no"]}</p>

<div class='box'>

<table>

<tr>
<td>Date:</td>
<td class='line'>{$data["payment_date"]}</td>

<td style='text-align:right;'>:التاريخ</td>

</tr>

<tr>
<td>BD:</td>
<td class='line'>{$data["amount"]}</td>

<td style='text-align:right;'>:د.ب</td>

</tr>

<tr>
<td>Received:</td>
<td class='line'>{$data["name"]}</td>

<td style='text-align:right;'>:وصل من</td>
</tr>

<tr>
<td>Flat No:</td>
<td class='line'>{$data["apartment_number"]}</td>

<td style='text-align:right;'>:الشقة</td>

</tr>

<tr>
<td>Building:</td>
<td class='line'>{$data["building_number"]}</td>

<td style='text-align:right;'>:العمارة</td>

</tr>

<tr>
<td>Rent:</td>
<td class='line'>{$data["rent_amount"]}</td>

<td style='text-align:right;'>:الإيجار</td>
</tr>

<tr>
<td>Balance:</td>
<td class='line'>{$balance}</td>

<td style='text-align:right;'>:المتبقي</td>
</tr>

<tr>
<td>Month:</td>
<td  class='line'>{$month}</td>
<td style='text-align:right;'>:الشهر</td>
</tr>

</table>

</div>

<br>

<table>
<tr>
<td width='50%'>Signature<br>___________</td>
<td width='50%' style='text-align:right;'>التوقيع<br>___________</td>
</tr>
</table>

</div>
";

// إخراج PDF
$mpdf->WriteHTML($html);
// طباعة تلقائية
$mpdf->SetJS('this.print();');
// تنسيق التاريخ
$date = date('Y-m-d', strtotime($data["payment_date"]));

// تنظيف الاسم (إزالة الرموز الممنوعة)
$name = preg_replace('/[^\p{L}\p{N}_-]/u', '_', $data["name"]);

// إنشاء اسم الملف
$filename = $name 
    . "_شقة_" . $data["apartment_number"]
    . "_عمارة_" . $data["building_number"]
    . "_" . $date . ".pdf";

// التاريخ
$year = date('Y', strtotime($data["payment_date"]));
$month = date('m', strtotime($data["payment_date"]));

// مسار الحفظ
$dir = __DIR__ . "/exports/$year/$month/";

// إنشاء المجلد إذا غير موجود
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

// تنظيف الاسم
$name = preg_replace('/[^\p{L}\p{N}_-]/u', '_', $data["name"]);

$date = date('Y-m-d', strtotime($data["payment_date"]));

$filename = $name 
   . "_شقة_" . $data["apartment_number"]
   . "_عمارة_" . $data["building_number"]
    . "_" . $date . ".pdf";


    // حفظ في السيرفر
$mpdf->Output($dir . $filename, "F");


$mpdf->Output($filename, "I"); // عرض + اسم الملف
//$mpdf->Output("receipt.pdf", "I");