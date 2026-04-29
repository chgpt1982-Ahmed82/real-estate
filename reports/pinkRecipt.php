<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إيصال استلام - مجوهرات البحرين</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f0f0f0; display: flex; justify-content: center; padding: 20px; }
        
        /* الحاوية الرئيسية للرصيد */
        .receipt-card {
            width: 800px;
            background-color: white;
            border: 2px solid #2e3192;
            border-radius: 15px;
            padding: 20px;
            position: relative;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* الهيدر (العناوين واللوغو) */
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
        .contact-info { font-size: 14px; line-height: 1.6; color: #333; }
        .brand-section { text-align: center; }
        .brand-name-ar { font-size: 28px; color: #2e3192; font-weight: bold; margin: 0; }
        .brand-name-en { font-size: 24px; color: #d4145a; font-family: 'Times New Roman', serif; margin: 0; }
        .proprietor { font-size: 16px; margin-top: 5px; }

        /* رقم الرصيد والعنوان الوسطي */
       /*  .receipt-title-box { text-align: center; margin-bottom: 10px; }
        .receipt-no { color: #2e3192; font-weight: bold; float: right; font-size: 18px; }
        .receipt-title { color: #d4145a; border-bottom: 2px solid #d4145a; display: inline-block; padding: 0 20px; font-size: 20px; margin-top: 10px; }
        */
        /* منطقة البيانات */
        .content-box {
            border: 1px solid #d4145a;
            padding: 20px;
            margin-top: 10px;
            position: relative;
            background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), url('logo-watermark.png'); /* يمكن وضع لوغو شفاف هنا */
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }
/* التعديلات الجديدة على الصفوف */
    .row { 
        display: flex; 
        justify-content: space-between; 
        align-items: baseline; 
        margin-bottom: 25px; 
        border-bottom: 1px dotted #888; 
        padding-bottom: 5px;
    }
    
    .label-ar { 
        order: 1; /* يضمن بقاء العربي جهة اليمين */
        font-weight: bold;
        min-width: 120px;
        text-align: right;
    }
    
    .value-area { 
        order: 2; /* القيمة تكون في المنتصف */
        flex-grow: 1; 
        text-align: center; 
        color: #2e3192; 
        font-weight: bold;
        border-bottom: none;
    }
    
    .label-en { 
        order: 3; /* يضمن بقاء الإنجليزي جهة اليسار */
        font-weight: bold;
        min-width: 120px;
        text-align: left;
        direction: ltr;
    }
        .row { display: flex; align-items: baseline; margin-bottom: 20px; border-bottom: 1px dotted #888; }
        .label { font-weight: bold; min-width: 120px; color: #333; }
        .value { flex-grow: 1; padding-right: 10px; color: #2e3192; font-style: italic; }

        /* التوقيع */
        .footer { margin-top: 30px; display: flex; justify-content: space-between; }
        .signature-box { text-align: center; width: 200px; }
        .signature-line { border-top: 1px dotted #000; margin-top: 40px; }

    /* التعديل في قسم الـ CSS */
.receipt-title-box { 
    display: flex; 
    justify-content: space-between; /* يوزع العناصر بين الطرفين */
    align-items: center; 
    margin-bottom: 10px; 
    width: 100%;
}

.receipt-no { 
    color: #660c0cfa; 
    font-weight: bold; 
    font-size: 18px;
    order: 1; /* يضع الرقم في أقصى اليسار (حسب اتجاه الصفحة) */
    direction:ltr; /* لضمان ظهور رقم الإيصال بشكل صحيح من اليسار لليمين */
}

.receipt-title { 
    color: #d4145a; 
   /* border-bottom: 2px solid #d4145a;  */
    padding: 0 20px; 
    font-size: 20px; 
    order: 2; /* يضمن بقاء العنوان في المنتصف/الجهة الأخرى */
    text-align: center;
    flex-grow: 1; /* ليعطي مساحة للعنوان للتمركز */
}    
    </style>
</head>
<body>

<?php
    // بيانات تجريبية (يمكن جلبها من قاعدة البيانات)
 /*   $receiptNo = "13653";
    $amountBD = "150.000";
    $receivedFrom = "محمد أحمد علي";
    $sumOfWords = "مائة وخمسون ديناراً بحرينياً فقط لا غير";
    $date = date("d/m/Y");
    $forMonth = "أبريل 2026";*/



    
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
$mpdf->WriteHTML($html);

    // اسم الملف
    $filename = "{$t['name']}_شقة_{$t['apartment_number']}_عمارة_{$t['building_number']}.pdf";

    // تنظيف الاسم
    $filename = str_replace([' ', '/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $filename);
    // حفظ الملف
    $mpdf->Output(__DIR__ . "/exports/$filename", "F");
}


echo "تم تصدير جميع الملفات بنجاح";








?>

<div class="receipt-card">
    <div class="header">
       
         <div class="contact-info" style="text-align: right; direction: rtl;">
            تليفون : ١٧٢٥٥١١٢<br>
            الفرع : ١٧٢٥٥٨٥٠<br>
            فاكس : ١٧٢٥٥١١٢<br>
            ص.ب : ١٢٥٩<br>
            المنامة - مملكة البحرين
        </div>
        <div class="brand-section" >
            <h1 class="brand-name-ar">مجوهرات البحرين</h1>
            <h2 class="brand-name-en">Bahrain Jewellers</h2>
            <div class="proprietor">Prop: Mohammed Haji</div>
        </div>

       


         <div class="contact-info" style="text-align: left; direction: ltr;">
            Tel. : 17 255112<br>
            Branch : 17 255850<br>
            Fax : 17 255112<br>
            P.O. Box 1259<br>
            Manama, Kingdom of Bahrain
        </div>
    </div>

    <div class="receipt-title-box">
        <div class="receipt-no">No. <?php echo $receiptNo; ?></div>
    
         <div class="receipt-title">إيصال استلام<br>RECEIPT</div>
    </div>

    <div class="content-box">
    <div style="display: flex; gap: 20px;">
        <div class="row" style="flex: 1;">
            <span class="label-ar">د.ب. :</span>
            <span class="value-area"><?php echo $amountBD; ?></span>
            <span class="label-en"> BD:</span>
        </div>
        <div class="row" style="flex: 1;">
            <span class="label-ar">التاريخ :</span>
            <span class="value-area"><?php echo $date; ?></span>
            <span class="label-en"> Date:</span>
        </div>
    </div>

    <div class="row">
        <span class="label-ar">وصل من السيد :</span>
        <span class="value-area"><?php echo $receivedFrom; ?></span>
        <span class="label-en"> Received from Mr.:</span>
    </div>

    <div class="row">
        <span class="label-ar">مبلغ وقدره :</span>
        <span class="value-area"><?php echo $sumOfWords; ?></span>
        <span class="label-en"> The Sum of:</span>
    </div>

    <div class="row">
        <span class="label-ar">وذلك عن :</span>
        <span class="value-area"><?php echo $forMonth; ?></span>
        <span class="label-en"> For:</span>
    </div>
</div>

    <div class="footer">
        <div class="signature-box">
            <span>Signature / الإمضاء</span>
            <div class="signature-line"></div>
        </div>
    </div>
</div>

</body>
</html>