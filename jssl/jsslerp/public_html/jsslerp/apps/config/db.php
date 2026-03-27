<?php

date_default_timezone_set('Asia/Dhaka');

$host = '';
if (!empty($_SERVER['HTTP_HOST'])) {
    $host = strtolower($_SERVER['HTTP_HOST']);
} elseif (!empty($_SERVER['SERVER_NAME'])) {
    $host = strtolower($_SERVER['SERVER_NAME']);
}

$host = preg_replace('/:\d+$/', '', $host);
$serverAddr = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '';
$isLocal = in_array($host, array('localhost', '127.0.0.1', '::1'), true)
    || in_array($serverAddr, array('127.0.0.1', '::1'), true);

$dbConnections = $isLocal
    ? array(
        array("localhost", "root", "", "jsslerp"),
        array("localhost", "clouderp_new_erp_mobile", "Ly+vN0sPL_f#", "clouderp_master_new_erp")
    )
    : array(
        array("localhost", "clouderp_new_erp_mobile", "Ly+vN0sPL_f#", "clouderp_master_new_erp"),
        array("localhost", "root", "", "jsslerp")
    );

$conn = false;
foreach ($dbConnections as $db) {
    $tryConn = @mysqli_connect($db[0], $db[1], $db[2], $db[3]);
    if ($tryConn) {
        $conn = $tryConn;
        break;
    }
}

if (!$conn) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

?>
