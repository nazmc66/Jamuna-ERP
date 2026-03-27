<?php 
session_start();
ob_start();
ini_set('display_startup_errors', 1);
ini_set('display_errors', 1);
error_reporting(-1);
require_once "../../../assets/support/inc.login.php";
$module_name="User Access Solution";
$_GET['module_id']=12;

function module_index_url($page){
	$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
	return rtrim($script_dir, '/') . '/' . ltrim($page, '/');
}

if(isset($_SESSION['mhafuz'], $_SESSION['user']['id']) && $_SESSION['mhafuz'] === 'Active'){
	header("Location:" . module_index_url('../main/home.php?mod_id=' . $_GET['module_id']));
	exit;
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(isset($_POST['ibssignin']))
{
	$passward 	= $_POST['pass'];
	$uid  		= $_POST['uid'];
	$cid  		= $_POST['cid'];
if(check_for_login($cid,$uid,$passward,1)){
	header("Location:" . module_index_url('../main/home.php?mod_id=' . $_GET['module_id']));
	exit;
}
}else session_destroy();



if(isset($_POST['ibssignin']))
{
$msg="Invalid Login Information!!!";
$type=0;
}

?>
<?php 

include '../../../assets/template/login_interface.php';
?>
