<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
session_start();
require_once "../../../assets/support/inc.login.php";
$cid = 'jssl';

function login_main_url($page){
	$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
	return rtrim($script_dir, '/') . '/' . ltrim($page, '/');
}

if(isset($_SESSION['mhafuz'], $_SESSION['user']['id']) && $_SESSION['mhafuz'] === 'Active'){
	header("Location:" . login_main_url('home_2.php'));
	exit;
}





if(isset($_POST['ibssignin']))
{

	$passward 	= md5($_POST['pass']);
	$uid  		= $_POST['uid'];
	//$cid  		= $_POST['cid'];



if(check_for_login($cid,$uid,$passward,1)){

  //header("Location:index_varify.php");


header("Location:" . login_main_url('home_2.php'));
exit;






}else

{

session_destroy();

$msg="Invalid Login Information!!!";

}
}


 if($cid == 'robi' || $cid == 'mark' || $cid == 'mamun' || $cid == 'dailyrice'  || $cid == 'uniocean' || $cid == 'vcon'  || $cid == 'visiontouch' || $cid == 'visionfin' ){
 include '../../../assets/template/login_interface1.php';
 }
 elseif($cid == 'rahimgroup'){
  include '../../../assets/template/login_interface_rahimgroup.php';
 }
  elseif($cid == 'starline'){
  include '../../../assets/template/login_interface_starline.php';
 }
   elseif($cid == 'radisson'){
  include '../../../assets/template/login_interface_radisson.php';
 }

 else{
 include '../../../assets/template/login_interface.php';
 }

?>
