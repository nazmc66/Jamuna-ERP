<?php

define('SERVER_ENGINE', __DIR__ . '/../');
function check_for_login($cid,$uid,$passward,$type){

require_once(SERVER_ENGINE.'configure/db_connect_acc_main.php');

require_once(SERVER_ENGINE.'tools/inc.log.php');

require_once(SERVER_ENGINE.'tools/inc.database.php');

$today = date('Y-m-d');
$is_local = (
	strpos($_SERVER['HTTP_HOST'],'localhost') !== false
	|| @$_SERVER['SERVER_ADDR'] == '127.0.0.1'
	|| @$_SERVER['SERVER_ADDR'] == '::1'
);
$tenant_ready = false;
$proj = null;

$company_sql="SELECT b.db_user,b.db_pass,b.db_name,a.cid,a.id,a.company_name,a.address FROM 
company_info a,database_info b WHERE a.cid='$cid' and a.id=b.company_id and a.status='ON' and register_date>='".$today."' limit 1";

$sql=@mysql_query($company_sql);
if($sql){
	$proj=@mysql_fetch_object($sql);
}

// Localhost fallback if master-company mapping is missing/expired.
if(!$proj && $is_local){
	$company_sql="SELECT b.db_user,b.db_pass,b.db_name,a.cid,a.id,a.company_name,a.address FROM 
	company_info a,database_info b WHERE a.cid='$cid' and a.id=b.company_id and a.status='ON' limit 1";
	$sql=@mysql_query($company_sql);
	if($sql){
		$proj=@mysql_fetch_object($sql);
	}
}

if($proj){
	$_SESSION['proj_id']	= $proj->cid;
	$_SESSION['db_name']	= $proj->db_name;
	$_SESSION['db_user']	= $proj->db_user;
	$_SESSION['db_pass']	= $proj->db_pass;
	$tenant_ready = true;
}

// Local dev fallback when master DB/tables/users are unavailable.
if(!$tenant_ready && $is_local){
	$_SESSION['proj_id']	= $cid;
	$_SESSION['db_name']	= 'jsslerp';
	$_SESSION['db_user']	= 'root';
	$_SESSION['db_pass']	= '';
	$tenant_ready = true;
}

if(!$tenant_ready){
	return false;
}

require_once(SERVER_ENGINE.'configure/db_connect.php');

$user_sql="select * from user_activity_management where username='".$uid."' and expire_date>= '".$today."'";
$info = find_all_field_sql($user_sql);

$password_ok = false;
if($info){
	$stored_password = isset($info->password) ? trim((string)$info->password) : '';
	$input_password = trim((string)$passward);
	$password_ok = ($stored_password === $input_password || $stored_password === md5($input_password));
}

if($info && $password_ok){
	$module_id_local = isset($GLOBALS['module_id']) ? $GLOBALS['module_id'] : 0;
	$page_id_local = isset($GLOBALS['page_id']) ? $GLOBALS['page_id'] : 0;
	$page_name_local = isset($GLOBALS['page_name']) ? $GLOBALS['page_name'] : 'login';
	$tr_from_local = isset($GLOBALS['tr_from']) ? $GLOBALS['tr_from'] : '';
	$tr_no_local = isset($GLOBALS['tr_no']) ? $GLOBALS['tr_no'] : '';
	$tr_id_local = isset($GLOBALS['tr_id']) ? $GLOBALS['tr_id'] : 0;
	$tr_type_local = isset($GLOBALS['tr_type']) ? $GLOBALS['tr_type'] : '';
	$execution_time_local = isset($GLOBALS['execution_time']) ? $GLOBALS['execution_time'] : date('Y-m-d H:i:s');

	$_SESSION['user']['level']		= $info->level;
	$_SESSION['user']['id']			= $info->user_id;
	$_SESSION['user']['fname']		= $info->fname;
	$_SESSION['user']['designation']= $info->designation;
	$_SESSION['user']['depot']		= $info->warehouse_id;
	$_SESSION['user']['group']		= $info->group_for;
	$_SESSION['user']['username']	= $uid;

	$_SESSION['mhafuz']    ='Active';

	$_SESSION['company_name']=$_SESSION['proj_name']=find_a_field('user_group','group_name','id='.$info->group_for);
	$_SESSION['company_address']=$proj ? $proj->address : 'Localhost';
	if(!$proj) $_SESSION['company_name']=$_SESSION['proj_name']='Local JSSL ERP';

	$_SESSION['user']['access_id']	= activity_log($module_id_local,$page_id_local,$page_name_local,$tr_from_local,$tr_no_local,$tr_id_local,$tr_type_local,$execution_time_local);

	return true;
}

return false;

}

?>
