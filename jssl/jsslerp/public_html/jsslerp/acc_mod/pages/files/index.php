<?php 
session_start();
ob_start();

require_once "../../../assets/support/inc.login.php";
$_GET['module_id']=1;

 $module_name="Accounts Management Solution";

function acc_module_url($page){
	$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
	return rtrim($script_dir, '/') . '/' . ltrim($page, '/');
}

if(
	isset($_SESSION['mhafuz'], $_SESSION['user']['id'])
	&& $_SESSION['mhafuz'] === 'Active'
){
	header("Location:" . acc_module_url('home.php?mod_id=1'));
	exit;
}


if(isset($_POST['ibssignin']))
{
	$passward 	= $_POST['pass'];
	$uid  		= $_POST['uid'];
	$cid  		= $_POST['cid'];
if(check_for_login($cid,$uid,$passward,1)){
	header("Location:" . acc_module_url('home.php?mod_id=1'));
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
