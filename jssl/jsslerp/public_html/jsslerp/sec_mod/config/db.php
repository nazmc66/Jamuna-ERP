<?php
error_reporting(0);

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
        array("localhost", "clouderp_clouduser23", "cloudpass224423", "clouderp_master_robidb")
    )
    : array(
        array("localhost", "clouderp_clouduser23", "cloudpass224423", "clouderp_master_robidb"),
        array("localhost", "root", "", "jsslerp")
    );

$conn = false;
foreach ($dbConnections as $db) {
    $tryConn = @new mysqli($db[0], $db[1], $db[2], $db[3]);
    if (!$tryConn->connect_error) {
        $conn = $tryConn;
        break;
    }
}

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

define("DEVELOPER", "ERP.COM.BD");
?>
