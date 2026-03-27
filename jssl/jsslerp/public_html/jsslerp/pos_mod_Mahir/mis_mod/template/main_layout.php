<?php
if(!isset($_SESSION))
session_start();
$level=isset($_SESSION['user']['level']) ? $_SESSION['user']['level'] : '';
$module_name = 'MIS Module';

require_once "../../../assets/template/inc.main_layout.php";

?>
