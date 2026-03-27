<?php

$mod_id = isset($_SESSION['mod']) ? $_SESSION['mod'] : 0;
$mod_name = $mod_id ? find_a_field('user_module_manage','module_name','id='.$mod_id) : '';
$user_level = isset($_SESSION['user']['level']) ? $_SESSION['user']['level'] : '';
$user_id    = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : 0;

load_menu($mod_id,$mod_name,$user_id);

?>











