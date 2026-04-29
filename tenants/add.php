<?php
// حماية الصفحة
include $_SERVER['DOCUMENT_ROOT'] . '/real-estate/includes/auth.php';
include $_SERVER['DOCUMENT_ROOT'] . '/real-estate/config/db.php';
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/real-estate/includes/sidebar.php'; ?>

<div class="content">
    <div class="container mt-4">

        <h4 class="mb-4">إضافة مستأجر جديد</h4>
        <?php if(isset($_GET['error']) && $_GET['error'] == 'exists'): ?>
            <div class="alert alert-danger">
                ⚠️ الرقم الشخصي 
                <strong><?= htmlspecialchars($_GET['pid']) ?></strong>
                مسجل مسبقاً باسم:
                <strong><?= htmlspecialchars($_GET['name']) ?></strong>
            </div>
        <?php endif; ?>
        
        <form action="save.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>اسم المستأجر</label>
                <input type="text" name="name" class="form-control" required value="<?= $_GET['old_name'] ?? '' ?>">
            </div>

            <div class="mb-3">
                <label>رقم الهاتف</label>
                <input 
                    type="text" 
                    name="phone" 
                    class="form-control"
                    maxlength="8"
                    pattern="[0-9]{8}"
                    title="يجب إدخال 8 أرقام فقط"
                    value="<?= $_GET['old_phone'] ?? '' ?>"
                    required>

            </div>

            <div class="mb-3">
                <label>الرقم الشخصي (9 خانات)</label>
                <input 
                    type="text" 
                    name="personal_id" 
                    class="form-control"
                    maxlength="9"
                    pattern="[0-9]{9}"
                    title="يجب إدخال 9 أرقام فقط"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    value="<?= $_GET['old_pid'] ?? '' ?>"
                    required>
            </div>

            <div class="mb-3">
                <label>الصورة</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label>رقم الشقة</label>
                <input type="text" name="apartment_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>رقم العمارة</label>
                <input type="text" name="building_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>مبلغ الإيجار</label>
                <input type="number" name="rent_amount" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label>تاريخ بداية العقد</label>
                <input type="date" name="contract_start" class="form-control" required>
            </div>


            <button class="btn btn-primary">حفظ</button>

        </form>

    </div>
</div>

</body>
</html>