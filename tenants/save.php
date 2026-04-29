<?php
include $_SERVER['DOCUMENT_ROOT'] . '/real-estate/includes/auth.php';
include $_SERVER['DOCUMENT_ROOT'] . '/real-estate/config/db.php';

// استقبال البيانات
$name = $_POST['name'];
$phone = $_POST['phone'];
$personal_id = $_POST['personal_id'];
$apartment_number = $_POST['apartment_number'];
$building_number  = $_POST['building_number'];
$rent_amount      = $_POST['rent_amount'];
$contract_start   = $_POST['contract_start'];


// تحقق من الرقم الشخصي
if(strlen($personal_id) != 9){
    die("الرقم الشخصي يجب أن يكون 9 خانات");
}

// رفع الصورة
$imagePath = "";

if(!empty($_FILES['image']['name'])){
    $folder = $_SERVER['DOCUMENT_ROOT'] . '/real-estate/assets/uploads/';
    
    if(!file_exists($folder)){
        mkdir($folder, 0777, true);
    }

    $imageName = time() . "_" . $_FILES['image']['name'];
    $fullPath = $folder . $imageName;

    move_uploaded_file($_FILES['image']['tmp_name'], $fullPath);

    $imagePath = 'assets/uploads/' . $imageName;
}
$personal_id = $_POST['personal_id'];

// تحقق من التكرار + جلب الاسم
$check = $conn->prepare("SELECT name FROM tenants WHERE personal_id = ?");
$check->bind_param("s", $personal_id);
$check->execute();
$result = $check->get_result();
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $name = $row['name'];

    header("Location: add.php?error=exists"
        . "&name=" . urlencode($name)
        . "&pid=" . urlencode($personal_id)
        . "&old_name=" . urlencode($_POST['name'])
        . "&old_phone=" . urlencode($_POST['phone'])
        . "&old_pid=" . urlencode($_POST['personal_id'])
    );
    exit;
}
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    $name = $row['name'];

    // نمرر الاسم والرقم في الرابط
    header("Location: add.php?error=exists&name=" . urlencode($name) . "&pid=" . urlencode($personal_id));
    exit;
}
header("Location: add.php?error=exists&name=$name&pid=$personal_id&old_name=" . urlencode($_POST['name']));
// إدخال البيانات
$stmt = $conn->prepare("
    INSERT INTO tenants 
    (name, phone, personal_id, image, apartment_number, building_number, rent_amount, contract_start)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssssds",
    $name,
    $phone,
    $personal_id,
    $imagePath,
    $apartment_number,
    $building_number,
    $rent_amount,
    $contract_start
);

if($stmt->execute()){
    header("Location: list.php?success=1");
} else {
    echo "خطأ: " . $conn->error;
}