<?php
$currentScript = isset($_SERVER['PHP_SELF']) ? str_replace('\\', '/', $_SERVER['PHP_SELF']) : '';
$targetPath = '/mis_mod/pages/error/template_error.php';
$pathMarker = '/jsslerp/';
$pathPos = strrpos($currentScript, $pathMarker);

if ($pathPos !== false) {
    $webRoot = rtrim(substr($currentScript, 0, $pathPos + strlen('/jsslerp')), '/');
    $targetPath = $webRoot . $targetPath;
}

header('Location: ' . $targetPath, true, 302);
exit;
