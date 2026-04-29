<?php
require $_SERVER['DOCUMENT_ROOT'] . '/real-estate/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => [140, 160], // عرض × ارتفاع بالملليمتر
    'orientation' => 'L',
    'margin_top' => 5,
    'margin_bottom' => 5,
    'margin_left' => 5,
    'margin_right' => 5
]);

include '../config/db.php';

$id = intval($_GET['id']);

$data = $conn->query("
SELECT 
    tenants.name,
    tenants.apartment_number,
    tenants.building_number,
    tenants.rent_amount,
    payments.amount,
    payments.payment_date,
    payments.id as receipt_no
FROM payments
JOIN tenants ON payments.tenant_id = tenants.id
WHERE payments.id = $id
")->fetch_assoc();

$total_paid = $conn->query("
SELECT SUM(amount) as total 
FROM payments 
WHERE tenant_id = (SELECT tenant_id FROM payments WHERE id = $id)
")->fetch_assoc()['total'];

$balance = $data['rent_amount'] - $total_paid;

$html = "
<style>
body {
    font-family: dejavusans;
    direction: ltr;
}

.page {
    width: 100%;
    height: 100%;
    border: 3px solid #2c3e50;
    border-radius: 25px;
    padding: 10px;
    box-sizing: border-box;
    page-break-inside: avoid;
}

.header {
  /*  display:flex;*/
   /* justify-content:space-between;*/
    font-size:12px;
}

.center-title {
    text-align:center;
    margin-top:10px;
}

.center-title h2 {
    color:#c0392b;
    margin:0;
}

.receipt-no {
    margin-top:10px;
    font-weight:bold;
}

.box {
    border: 2px solid #e74c3c;
    padding: 10px;
    margin-top: 10px;
    background-color:  #fdf9f975;
}

.row {
    margin:5px 0;
}

.line {
    display:inline-block;
    border-bottom:1px dotted #000;
    width: 180px;
    }

.label {
    width:150px;
    display:inline-block;
}

.signature {
    margin-top:40px;
    display:flex;
    justify-content:space-between;
}

body {
    font-size: 11px;
}

h2 {
    font-size: 12px;
}

h3 {
    font-size: 14px;
}
</style>

<div class='page'>

<div class='header'>

<table width='100%' style='font-size:11px; margin-bottom:10px;'>
<tr>

<!-- LEFT -->
<td width='33%' style='text-align:left;'>
Tel: 17 255112<br>
Branch: 17 255850<br>
Fax: 17 255112<br>
P.O Box 1259<br>
Manama - Bahrain
</td>

<!-- CENTER -->
<td width='34%' style='text-align:center;'>
<h3 style='margin:0;'>Bahrain Jewelers</h3>
<span style='font-size:12px;'>Prop: Mohammed Haji</span>
</td>

<!-- RIGHT -->
<td width='33%' style='text-align:right;'>
تليفون: 17255112<br>
الفرع: 17255850<br>
فاكس: 17255112<br>
المنامة - البحرين
</td>

</tr>
</table>





</div>

<div class='center-title'>
<h2>إيصال استلام<br>RECEIPT</h2>
</div>

<div class='receipt-no'>
No. {$data['receipt_no']}
</div>

<div class='box'>

    <table width=' 100%'  style=' font-size:12px; border-collapse: collapse;' >
    <tr>
    <td width=' 20%' >Date:</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td width=' 20%'  style=' text-align:right;' >:التاريخ</td>
    
    
    </tr>
    <tr>
    <td width=' 20%' >BD. :</td>
    <td width=' 30%'  style=' border-bottom:1px dotted #000;' >&nbsp;</td>

    <td width=' 30%'  style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td width=' 20%'  style=' text-align:right;' >: د.ب </td>
    

    </tr>

    <tr>
    <td>Received from: </td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' text-align:right;' >:وصل من السيد</td>

    </tr>

    <tr>
    <td>Flat No:</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' text-align:right;' >:رقم الشقة</td>

    </tr>

    <tr>
    <td>Building No:</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' text-align:right;' >:رقم العمارة</td>

    </tr>

    <tr>
    <td>Rent Amount:</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' text-align:right;' >:مبلغ الإيجار</td>

    </tr>

    <tr>
    <td>Balance:</td>
    <td style=' border-bottom:1px dotted #000;' >0</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' text-align:right;' >:المتبقي</td>

    </tr>

    <tr>
    <td colspan=' 1' >For the Month:</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td style=' border-bottom:1px dotted #000;' >&nbsp;</td>
    <td colspan=' 4'  style=' text-align:right;' >:وذلك عن</td>
    </tr>



    </table>

</div>

<div>

<table width='100%' style='margin-top:40px; font-size:12px;'>
<tr>

        <td width='50%' style='text-align:left;'>
        Signature<br><br>
        ________________________
        </td>

        <td width='50%' style='text-align:right;'>
        التوقيع<br><br>
        ________________________
        </td>

</tr>
</table>

</div>
</div>
";

$mpdf->WriteHTML($html);
$mpdf->Output("receipt.pdf", "I");