<?php
$mod_id = isset($_GET['mod_id']) ? $_GET['mod_id'] : 12;
header("Location:../main/home.php?mod_id=" . urlencode($mod_id));
exit;
