<?php

date_default_timezone_set('Asia/Dhaka');

$is_local = (
	strpos($_SERVER['HTTP_HOST'], 'localhost') !== false
	|| @$_SERVER['SERVER_ADDR'] == '127.0.0.1'
	|| @$_SERVER['SERVER_ADDR'] == '::1'
);

if(empty($_SESSION['dbName'])){
	if($is_local){
		$_SESSION['dbName'] = 'jsslerp';
		$_SESSION['dbuser'] = 'root';
		$_SESSION['dbPass'] = '';
	} else {
		$ser = explode(".cl", $_SERVER['HTTP_HOST']);
		$cid = $ser[0];
		@mysql_connect('localhost', 'erpengine_clouderpuser', 'clouderppassword224424');
		@mysql_select_db('erpengine_clouderpdb');
		$sql='select id from company_info where cid="'.$cid.'"';
		$query=mysql_query($sql);
		$row=mysql_fetch_row($query);
		if($row[0]!=''){
			$dsql='select db_name,db_user,db_pass from database_info where company_id='.$row[0].'';
			$dquery=mysql_query($dsql);
			$data=mysql_fetch_object($dquery);
			$_SESSION['dbName']=$data->db_name;
			$_SESSION['dbuser']=$data->db_user;
			$_SESSION['dbPass']=$data->db_pass;
		}else{
			die('Database configuration not found.');
		}
	}
}

$conn = mysqli_connect("localhost", $_SESSION['dbuser'], $_SESSION['dbPass'], $_SESSION['dbName']);

if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  exit();
}
