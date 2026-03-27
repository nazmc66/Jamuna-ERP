<?php

date_default_timezone_set('Asia/Dhaka');

// Production first, then localhost fallback for local XAMPP setup.
$db_connections = array(
    array("localhost", "clouderp_new_erp_mobile", "Ly+vN0sPL_f#", "clouderp_master_new_hrm"),
    array("localhost", "root", "", "jsslerp")
);

$conn = false;
foreach ($db_connections as $db) {
    $try_conn = @mysqli_connect($db[0], $db[1], $db[2], $db[3]);
    if ($try_conn) {
        $conn = $try_conn;
        break;
    }
}

if (!$conn) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

?>
