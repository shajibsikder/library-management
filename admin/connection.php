<?php
require_once __DIR__ . '/../config.php';

mysqli_report(MYSQLI_REPORT_OFF);
$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$db) {
    die('Database connection failed. Please check DB settings in config.php. (' . mysqli_connect_error() . ')');
}

mysqli_set_charset($db, 'utf8mb4');
