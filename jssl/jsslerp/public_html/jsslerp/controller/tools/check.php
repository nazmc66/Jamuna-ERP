<?php
if (!isset($_SESSION)) {
	session_start();
}

if(!isset($_SESSION['mhafuz']) || $_SESSION['mhafuz']!='Active'){
	$req = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
	if(strpos($req, '/login/pages/main/') !== false){
		echo '<script>location.href="index.php";</script>';
	}else{
		echo '<script>location.href="../index.php";</script>';
	}
}
?>
