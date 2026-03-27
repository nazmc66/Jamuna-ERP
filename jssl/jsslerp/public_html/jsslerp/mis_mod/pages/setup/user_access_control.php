<?php
$scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
$baseUrl = '';
$marker = '/jsslerp/';
$markerPos = strrpos($scriptName, $marker);

if ($markerPos !== false) {
    $baseUrl = substr($scriptName, 0, $markerPos + strlen('/jsslerp'));
}

header('Location: ' . rtrim($baseUrl, '/') . '/user_mod/pages/setup/user_access_control.php');
exit;
