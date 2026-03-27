<?php
@session_start();
ob_start();
require_once "../../../assets/support/inc.all.php";

$title = 'Kpi Set';
$page = "kpi_set.php";
$input_page = "kpi_set_input.php";
$root = 'setup';
$table = 'hrm_kpi_set';
$unique = 'id';
$shown = 'PBI_ID';
$currentWebDir = isset($_SERVER['PHP_SELF']) ? str_replace('\\', '/', dirname($_SERVER['PHP_SELF'])) : '';
$popupInputUrl = rtrim($currentWebDir, '/') . '/' . $input_page;

$crud = new crud($table);

$id = isset($_GET[$unique]) ? (int)$_GET[$unique] : 0;
$id = isset($_POST[$unique]) ? (int)$_POST[$unique] : $id;
$type = 0;
$msg = '';

if (isset($_POST['insert'])) {
    $crud->insert();
    $type = 1;
    $msg = 'New Entry Successfully Inserted.';
    $_POST = array();
    $id = 0;
}

if (isset($_POST['update'])) {
    $crud->update($unique);
    $type = 1;
    $msg = 'Successfully Updated.';
}

if (isset($_GET['del']) && (int)$_GET['del'] > 0) {
    $deleteId = (int)$_GET['del'];
    if (@mysql_query('DELETE FROM hrm_kpi_set WHERE id=' . $deleteId . ' LIMIT 1')) {
        $type = 1;
        $msg = 'Successfully Deleted.';
    } else {
        $type = 0;
        $msg = 'Unable to delete right now.';
    }
}

$kpiListQuery = @mysql_query("
    SELECT
        k.id,
        k.PBI_ID,
        k.LINE_MANAGER,
        k.DEPT_HEAD,
        k.status
    FROM hrm_kpi_set k
    WHERE k.status='Active'
    ORDER BY k.id DESC
");
?>
<style type="text/css">
.kpi-panel {
    background: #ffffff;
    border: 1px solid #dfe5f1;
    border-radius: 12px;
    padding: 18px;
    margin-top: 15px;
}

.kpi-panel h3 {
    margin-top: 0;
    margin-bottom: 8px;
    font-size: 20px;
    font-weight: 700;
    color: #25345c;
}

.kpi-panel .help-text {
    color: #6b7390;
    margin-bottom: 18px;
}

.kpi-table-wrap {
    margin-top: 18px;
    overflow-x: auto;
}

.kpi-table-wrap table {
    width: 100%;
    border-collapse: collapse;
}

.kpi-table-wrap thead th {
    background: #273556;
    color: #ffffff;
    padding: 12px 10px;
    font-size: 14px;
}

.kpi-table-wrap tbody td {
    padding: 11px 10px;
    border-bottom: 1px solid #e5e9f4;
    color: #2c3550;
    vertical-align: middle;
}

.kpi-table-wrap tbody tr:nth-child(even) {
    background: #fafbff;
}

.kpi-status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background: #e8f7ef;
    color: #1e824c;
    font-size: 12px;
    font-weight: 700;
}

.kpi-action-link {
    display: inline-block;
    margin-right: 10px;
    font-weight: 700;
}

.kpi-action-link.delete {
    color: #d63031;
}

.kpi-empty-state {
    text-align: center;
    color: #6b7390;
    padding: 24px 10px;
}

.kpi-report-bar {
    margin-top: 15px;
}
</style>

<script type="text/javascript">
function DoNav(lk) {
    return GB_show('KPI Setup', '<?=$popupInputUrl?>?<?=$unique?>=' + lk, 600, 940);
}
</script>

<?php include('../../common/title_bar.php'); ?>

<?php if ($msg != '') { ?>
<div class="alert alert-<?=$type == 1 ? 'success' : 'danger'?>" style="margin-top:15px;">
    <?=htmlspecialchars($msg)?>
</div>
<?php } ?>

<div class="kpi-report-bar">
    <?php include('../../common/report_bar.php'); ?>
</div>

<div class="kpi-panel">
    <h3><?=$title?></h3>
    <div class="help-text">Active KPI assignments are listed below. Use Edit to update a row or Delete to remove it.</div>

    <div class="kpi-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Serial</th>
                    <th>KPI For (Employee)</th>
                    <th>Line Manager</th>
                    <th>Department Head</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $serial = 0;
                while ($row = $kpiListQuery ? mysql_fetch_object($kpiListQuery) : false) {
                    $serial++;
                    $employeeName = $row->PBI_ID ? find_a_field('personnel_basic_info', 'PBI_NAME', 'PBI_ID=' . (int)$row->PBI_ID) : '';
                    $lineManagerName = $row->LINE_MANAGER ? find_a_field('personnel_basic_info', 'PBI_NAME', 'PBI_ID=' . (int)$row->LINE_MANAGER) : '';
                    $departmentHeadName = $row->DEPT_HEAD ? find_a_field('personnel_basic_info', 'PBI_NAME', 'PBI_ID=' . (int)$row->DEPT_HEAD) : '';
                ?>
                <tr>
                    <td><?=$serial?></td>
                    <td><?=$employeeName?></td>
                    <td><?=$lineManagerName?></td>
                    <td><?=$departmentHeadName?></td>
                    <td><span class="kpi-status"><?=$row->status?></span></td>
                    <td>
                        <a class="kpi-action-link" href="javascript:void(0)" onclick="DoNav(<?=$row->id?>)">Edit</a>
                        <a class="kpi-action-link delete" href="kpi_set.php?del=<?=$row->id?>" onclick="return confirm('Delete this record?');">Delete</a>
                    </td>
                </tr>
                <?php } ?>

                <?php if ($serial === 0) { ?>
                <tr>
                    <td colspan="6" class="kpi-empty-state">No KPI records found.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$main_content = ob_get_contents();
ob_end_clean();
include ("../../template/main_layout.php");
?>
