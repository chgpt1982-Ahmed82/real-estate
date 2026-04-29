<?php
define('BASE_URL', '/real-estate/');
$conn = new mysqli("localhost", "root", "", "real_estate");

if ($conn->connect_error) {
    die("فشل الاتصال");
}
?>