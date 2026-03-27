<?php
session_start();
ob_start();

require_once "../../../assets/support/inc.login.php";

$_GET['module_id'] = 6;
$module_name = "MIS Management";

if (isset($_POST['ibssignin'])) {
	$passward = isset($_POST['pass']) ? $_POST['pass'] : '';
	$uid = isset($_POST['uid']) ? $_POST['uid'] : '';
	$cid = isset($_POST['cid']) && $_POST['cid'] !== '' ? $_POST['cid'] : 'localhost';

	if (check_for_login($cid, $uid, $passward, 1)) {
		header("Location:../inventory/home.php");
		exit;
	}

	$msg = "Invalid Login Information!!!";
	$type = 0;
} else {
	session_destroy();
}

?>

<?php 

include '../../../assets/template/login_interface.php';
?>
