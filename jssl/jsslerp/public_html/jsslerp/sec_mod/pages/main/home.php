<?php
$queryString = $_SERVER['QUERY_STRING'];
$target = '../../home.php';

if ($queryString !== '') {
    $target .= '?' . $queryString;
}

header('Location: ' . $target);
exit;
?>
