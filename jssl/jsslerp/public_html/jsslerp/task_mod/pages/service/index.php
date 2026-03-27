<?php
session_start();

$modId = isset($_GET['mod_id']) ? (int) $_GET['mod_id'] : 16;
header('Location: service.php?mod_id=' . $modId);
exit;
