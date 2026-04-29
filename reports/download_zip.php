<?php
$month = date("m");
$year  = date("Y");

$zipName = "فواتير_{$month}_{$year}.zip";

$zipPath = __DIR__ . "/" . $zipName;
$folder  = __DIR__ . "/exports/";

// إنشاء ZIP
$zip = new ZipArchive();

if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {

    $files = scandir($folder);

    foreach ($files as $file) {

        if ($file != "." && $file != "..") {

            $filePath = $folder . $file;

            // فقط ملفات PDF
            if(pathinfo($filePath, PATHINFO_EXTENSION) == 'pdf'){
                $zip->addFile($filePath, $file);
            }
        }
    }

    $zip->close();
}

// تحميل الملف
header('Content-Type: application/zip');
header("Content-Disposition: attachment; filename=$zipName");
header('Content-Length: ' . filesize($zipPath));

readfile($zipPath);

// حذف الملف بعد التحميل (اختياري)
unlink($zipPath);
exit;