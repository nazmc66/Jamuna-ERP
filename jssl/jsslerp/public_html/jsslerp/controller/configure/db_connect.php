<?php
@session_start();
$host	='localhost';
date_default_timezone_set('Asia/Dhaka');
$user 	= isset($_SESSION['db_user']) ? $_SESSION['db_user'] : '';
$pass 	= isset($_SESSION['db_pass']) ? $_SESSION['db_pass'] : '';
$db 	= isset($_SESSION['db_name']) ? $_SESSION['db_name'] : '';

$link 	= @mysql_connect($host, $user, $pass);
if (!$link) die('Could not connect: ' . mysql_error());
if ($db !== '') {
	@mysql_select_db($db);
}
?>
