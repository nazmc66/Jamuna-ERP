<?php
session_start();
ob_start();

require_once "../../../assets/support/inc.login.php";

$_GET['module_id'] = 13;
$module_name = "Damage & Wastage Management";

function damage_module_url($page) {
    $script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim($script_dir, '/') . '/' . ltrim($page, '/');
}

if (isset($_SESSION['mhafuz'], $_SESSION['user']['id']) && $_SESSION['mhafuz'] === 'Active') {
    header("Location:" . damage_module_url('home.php?mod_id=' . $_GET['module_id']));
    exit;
}

if (isset($_POST['ibssignin'])) {
    $passward = $_POST['pass'];
    $uid = $_POST['uid'];
    $cid = $_POST['cid'];

    if (check_for_login($cid, $uid, $passward, 1)) {
        header("Location:" . damage_module_url('home.php?mod_id=' . $_GET['module_id']));
        exit;
    }

    $msg = "Invalid Login Information!!!";
    $type = 0;
} else {
    session_destroy();
}
?>
<?php include '../../../assets/template/login_interface.php'; ?>
