<?php
@session_start();
ob_start();
require_once "../../../assets/support/inc.all.php";

$title = 'Add Weeks';
$page = "add_week.php";
$input_page = "add_week_input.php";
$root = 'setup';

$table = 'hrm_weeks';
$unique = 'id';
$shown = 'week_name';

$crud = new crud($table);

$id = isset($_GET[$unique]) ? intval($_GET[$unique]) : 0;
$id = isset($_POST[$unique]) ? intval($_POST[$unique]) : $id;

$type = 0;
$msg = '';

if (isset($_POST['insert'])) {
    $crud->insert();
    $type = 1;
    $msg = 'New entry successfully inserted.';
    $_POST = array();
    $id = 0;
}

if (isset($_POST['update'])) {
    $crud->update($unique);
    $type = 1;
    $msg = 'Successfully updated.';
}

if (!empty($_GET['del']) && intval($_GET['del']) > 0) {
    $deleteId = intval($_GET['del']);
    @mysql_query('DELETE FROM hrm_weeks WHERE id=' . $deleteId . ' LIMIT 1');
    $type = 1;
    $msg = 'Successfully deleted.';
}

$employeeSelected = isset($_SESSION['employee_selected']) ? intval($_SESSION['employee_selected']) : 0;
if ($employeeSelected > 0) {
    $condition = $unique . "=" . $employeeSelected;
    $data = db_fetch_object($table, $condition);
    if ($data) {
        foreach ((array)$data as $key => $value) {
            $$key = $value;
        }
    }
}

if (!$id) {
    $id = db_last_insert_id($table, $unique);
}
?>

<style type="text/css">
input[type="radio"], input[type="checkbox"] {
    line-height: normal;
    margin: 4px 0 0;
    width: 20px;
}

.radio, .checkbox {
    min-height: 20px;
    padding-left: 20px;
}

.checkbox {
    margin-right: 4px !important;
}

.radio.inline, .checkbox.inline {
    display: inline-block;
    margin-bottom: 0;
    padding-top: 5px;
    vertical-align: middle;
}

.radio.inline + .radio.inline,
.checkbox.inline + .checkbox.inline {
    margin-left: 10px;
}

.add-week-toolbar {
    margin-top: 15px;
}

.add-week-panel {
    background: #ffffff;
    border: 1px solid #dfe5f1;
    border-radius: 12px;
    padding: 18px;
    margin-top: 15px;
}

.add-week-panel h3 {
    margin: 0 0 6px;
    font-size: 20px;
    font-weight: 700;
    color: #25345c;
}

.add-week-panel .help-text {
    color: #6b7390;
    margin-bottom: 18px;
}

.add-week-table-wrap {
    overflow-x: auto;
}

.add-week-table-wrap table {
    width: 100%;
}
</style>

<script type="text/javascript">
function DoNav(lk) {
    return GB_show('ggg', '../pages/<?=$root?>/<?=$input_page?>?<?=$unique?>=' + lk, 600, 940);
}
</script>

<?php include('../../common/title_bar.php'); ?>

<?php if ($msg != '') { ?>
<div class="alert alert-<?=$type == 1 ? 'success' : 'danger'?> add-week-toolbar">
    <?=htmlspecialchars($msg)?>
</div>
<?php } ?>

<div class="add-week-panel">
    <table width="100%" border="0" cellpadding="2" cellspacing="0" class="oe_form_group">
        <tbody>
            <?php include('../../common/report_bar.php'); ?>
        </tbody>
    </table>
</div>

<div class="add-week-panel">
    <h3><?=htmlspecialchars($title)?></h3>
    <div class="help-text">Configured week ranges are listed below. Click any row to edit an existing week.</div>

    <div class="add-week-table-wrap">
        <?php
        $res = 'select id,week_name,date_format(s_date,"%d-%b-%y") as start_date,date_format(e_date,"%d-%b-%y") as end_date from hrm_weeks where 1';
        echo $crud->link_report($res, '');
        ?>
    </div>
</div>

<?php
$main_content = ob_get_contents();
ob_end_clean();
include("../../template/main_layout.php");
?>
