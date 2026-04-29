<?php
include '../config/db.php';

$month = date("m");
$year  = date("Y");

// جلب المستأجرين
$tenants = $conn->query("
SELECT * FROM tenants 
WHERE deleted_at IS NULL
");

while($t = $tenants->fetch_assoc()){

    $tenant_id = $t['id'];

    // تحقق هل الفاتورة موجودة
    $check = $conn->query("
    SELECT id FROM invoices 
    WHERE tenant_id=$tenant_id 
    AND month='$month' AND year=$year
    ");

    if($check->num_rows == 0){

        // إدخال فاتورة
        $conn->query("
        INSERT INTO invoices (tenant_id, month, year, rent_amount)
        VALUES ($tenant_id, '$month', $year, {$t['rent_amount']})
        ");
    }
}