<?php
$trans_start = isset($trans_start) ? $trans_start : microtime(true);
$tr_from = isset($tr_from) ? $tr_from : '';
$tr_no = isset($tr_no) ? $tr_no : '';
$tr_id = isset($tr_id) ? $tr_id : '';
$tr_type = isset($tr_type) ? $tr_type : '';

$trans_end = microtime(true);
$execution_time = ($trans_end - $trans_start);

$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
$address1 = explode('/', $requestUri);
$address = preg_replace('/\\?.*/', '', $address1);
$s = count($address);

$moduleFile = $s >= 4 ? $address[$s - 4] : '';
$folderName = $s >= 2 ? $address[$s - 2] : '';
$pageLink = $s >= 1 ? $address[$s - 1] : '';

$module_id = $moduleFile ? find_a_field('user_module_manage', 'id', 'module_file="' . $moduleFile . '"') : '';
$page_all = ($pageLink && $folderName)
    ? find_all_field('user_page_manage', '', 'page_link = "' . $pageLink . '" and folder_name="' . $folderName . '"')
    : false;

$page_id = ($page_all && isset($page_all->id)) ? $page_all->id : 0;
$page_name = ($page_all && isset($page_all->page_name)) ? $page_all->page_name : '';

if ($execution_time > 10) {
    echo "<div style='background-color:red'>Error Load Time: " . $execution_time . "</div>";
}

$main_content = ob_get_contents();
ob_end_clean();

include ("../../template/main_layout.php");

$trans_end = microtime(true);
$execution_time = ($trans_end - $trans_start);

if (function_exists('activity_log')) {
    activity_log($module_id, $page_id, $page_name, $tr_from, $tr_no, $tr_id, $tr_type, $execution_time);
}
?>
