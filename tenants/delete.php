<?php
include $_SERVER['DOCUMENT_ROOT'] . '/real-estate/includes/auth.php';
include $_SERVER['DOCUMENT_ROOT'] . '/real-estate/config/db.php';

$id = intval($_POST['id']);
$user_id = $_SESSION['user']['id'];

// بدل DELETE → تحديث
$stmt = $conn->prepare("
    UPDATE tenants 
    SET deleted_at = NOW(), deleted_by = ?
    WHERE id = ?
");

$stmt->bind_param("ii", $user_id, $id);

if($stmt->execute()){

    // 🧾 تسجيل العملية
    $log = $conn->prepare("
        INSERT INTO logs (user_id, action, description)
        VALUES (?, 'DELETE', ?)
    ");

    $desc = "تم حذف مستأجر رقم ID = $id";
    $log->bind_param("is", $user_id, $desc);
    $log->execute();

    header("Location: list.php?deleted=1");
} else {
    header("Location: list.php?error=1");
}
exit;