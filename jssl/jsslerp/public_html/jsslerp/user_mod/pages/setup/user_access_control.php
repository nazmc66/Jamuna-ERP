<?php
@session_start();
ob_start();
require_once "../../../assets/support/inc.all.php";

$title = 'User Access Control';
$page = "user_access_control.php";
$root = 'setup';
$table = 'hrm_user_access';
$unique = 'id';
$shown = 'PBI_ID';
$kpiModule = 1;
$crud = new crud($table);

$msg = '';
$type = 0;
$selectedEmployeeId = isset($_POST['PBI_ID']) ? preg_replace('/[^0-9]/', '', $_POST['PBI_ID']) : '';

if (isset($_GET['del']) && (int)$_GET['del'] > 0) {
    $deleteId = (int)$_GET['del'];
    if (@mysql_query('DELETE FROM hrm_user_access WHERE id=' . $deleteId . ' LIMIT 1')) {
        $type = 1;
        $msg = 'Access removed successfully.';
    } else {
        $type = 0;
        $msg = 'Unable to remove access right now.';
    }
}

if (isset($_POST['insert'])) {
    $_POST['PBI_ID'] = $selectedEmployeeId;
    $_POST['kpi_module'] = $kpiModule;

    if ($selectedEmployeeId === '') {
        $type = 0;
        $msg = 'Please enter a valid employee ID.';
    } elseif ((int)find_a_field('personnel_basic_info', 'COUNT(1)', 'PBI_ID=' . $selectedEmployeeId) === 0) {
        $type = 0;
        $msg = 'Employee not found. Please select a valid employee ID.';
    } elseif ((int)find_a_field($table, 'COUNT(1)', 'PBI_ID=' . $selectedEmployeeId . ' and kpi_module=' . $kpiModule) > 0) {
        $type = 0;
        $msg = 'This employee already has access.';
    } else {
        $insertId = $crud->insert();
        if ($insertId) {
            $type = 1;
            $msg = 'Employee access added successfully.';
            $selectedEmployeeId = '';
            unset($_POST['PBI_ID']);
        } else {
            $type = 0;
            $msg = 'Unable to add employee access right now.';
        }
    }
}

$activeEmployeesQuery = @mysql_query("
    SELECT PBI_ID, PBI_NAME
    FROM personnel_basic_info
    WHERE PBI_JOB_STATUS = 'In Service'
    ORDER BY PBI_NAME
");

$totalActiveEmployees = (int)find_a_field('personnel_basic_info', 'COUNT(1)', "PBI_JOB_STATUS='In Service'");
$totalGrantedAccess = (int)find_a_field($table, 'COUNT(1)', 'kpi_module=' . $kpiModule);
$totalCoveredDepartments = (int)find_a_field('hrm_user_access k, personnel_basic_info p', 'COUNT(DISTINCT p.PBI_DEPARTMENT)', 'k.kpi_module=' . $kpiModule . ' and k.PBI_ID=p.PBI_ID');

$accessListQuery = @mysql_query("
    SELECT
        k.id AS access_id,
        p.PBI_ID,
        p.PBI_NAME,
        p.PBI_DESIGNATION,
        p.PBI_DEPARTMENT,
        p.JOB_LOCATION
    FROM hrm_user_access k
    LEFT JOIN personnel_basic_info p ON k.PBI_ID = p.PBI_ID
    WHERE k.kpi_module = " . $kpiModule . "
    ORDER BY p.PBI_NAME, p.PBI_ID
");
?>
<style type="text/css">
.access-stats {
    margin-top: 15px;
    margin-bottom: 15px;
}

.access-stat-card {
    background: #f8f9ff;
    border: 1px solid #d8def7;
    border-radius: 12px;
    padding: 16px 18px;
    min-height: 96px;
    margin-bottom: 15px;
}

.access-stat-card h4 {
    margin: 0 0 6px;
    font-size: 14px;
    font-weight: 700;
    color: #4c5a7d;
    text-transform: uppercase;
}

.access-stat-card .stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #1f2d5c;
    line-height: 1.1;
}

.access-panel {
    background: #ffffff;
    border: 1px solid #dfe5f1;
    border-radius: 12px;
    padding: 18px;
    margin-top: 15px;
}

.access-panel h3 {
    margin-top: 0;
    margin-bottom: 8px;
    font-size: 20px;
    font-weight: 700;
    color: #25345c;
}

.access-panel .help-text {
    color: #6b7390;
    margin-bottom: 18px;
}

.employee-entry-row {
    display: flex;
    gap: 12px;
    align-items: flex-end;
    flex-wrap: wrap;
}

.employee-entry-row .field-wrap {
    min-width: 260px;
    flex: 1 1 320px;
}

.employee-entry-row label {
    display: block;
    margin-bottom: 6px;
    font-weight: 700;
    color: #36456d;
}

.employee-entry-row input[type="text"] {
    width: 100%;
    height: 42px;
    border: 1px solid #cfd6ea;
    border-radius: 8px;
    padding: 0 12px;
}

.employee-entry-row .btn {
    height: 42px;
    padding: 0 22px;
    border-radius: 8px;
    font-weight: 700;
}

.table-wrap {
    margin-top: 18px;
    overflow-x: auto;
}

.table-wrap table {
    width: 100%;
    border-collapse: collapse;
}

.table-wrap thead th {
    background: #273556;
    color: #ffffff;
    padding: 12px 10px;
    font-size: 14px;
}

.table-wrap tbody td {
    padding: 11px 10px;
    border-bottom: 1px solid #e5e9f4;
    color: #2c3550;
}

.table-wrap tbody tr:nth-child(even) {
    background: #fafbff;
}

.empty-state {
    text-align: center;
    color: #6b7390;
    padding: 24px 10px;
}

.remove-link {
    color: #d63031;
    font-weight: 700;
}
</style>

<?php include('../../common/title_bar.php'); ?>

<?php if ($msg != '') { ?>
<div class="alert alert-<?=$type == 1 ? 'success' : 'danger'?>" style="margin-top:15px;">
    <?=$msg?>
</div>
<?php } ?>

<div class="row access-stats">
    <div class="col-md-4 col-sm-6">
        <div class="access-stat-card">
            <h4>Total Active Employees</h4>
            <div class="stat-value"><?=$totalActiveEmployees?></div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="access-stat-card">
            <h4>Granted Access</h4>
            <div class="stat-value"><?=$totalGrantedAccess?></div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="access-stat-card">
            <h4>Covered Departments</h4>
            <div class="stat-value"><?=$totalCoveredDepartments?></div>
        </div>
    </div>
</div>

<div class="access-panel">
    <h3><?=$title?></h3>
    <div class="help-text">Search an employee by ID, then click Add to grant access for this module.</div>

    <form action="" method="post">
        <input name="kpi_module" type="hidden" id="kpi_module" value="<?=$kpiModule?>">

        <div class="employee-entry-row">
            <div class="field-wrap">
                <label for="PBI_ID">Employee ID</label>
                <input
                    name="PBI_ID"
                    type="text"
                    id="PBI_ID"
                    list="employee_access_list"
                    value="<?=$selectedEmployeeId?>"
                    placeholder="Type employee ID"
                >
                <datalist id="employee_access_list">
                    <?php while ($employeeRow = $activeEmployeesQuery ? mysql_fetch_object($activeEmployeesQuery) : false) { ?>
                    <option value="<?=$employeeRow->PBI_ID?>"><?=$employeeRow->PBI_NAME?></option>
                    <?php } ?>
                </datalist>
            </div>

            <div>
                <button name="insert" class="btn btn-primary" type="submit">Add Access</button>
            </div>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Serial</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Designation</th>
                    <th>Department/Project</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $serial = 0;
                while ($basic = $accessListQuery ? mysql_fetch_object($accessListQuery) : false) {
                    $serial++;
                    $designationName = '';
                    $departmentName = '';

                    if (!empty($basic->PBI_DESIGNATION)) {
                        $designationName = find_a_field('designation', 'DESG_DESC', 'DESG_ID=' . (int)$basic->PBI_DESIGNATION);
                    }

                    if (!empty($basic->PBI_DEPARTMENT) && (int)$basic->PBI_DEPARTMENT == 13) {
                        $departmentName = find_a_field('project', 'PROJECT_DESC', 'PROJECT_ID=' . (int)$basic->JOB_LOCATION);
                    } elseif (!empty($basic->PBI_DEPARTMENT)) {
                        $departmentName = find_a_field('department', 'DEPT_DESC', 'DEPT_ID=' . (int)$basic->PBI_DEPARTMENT);
                    }
                ?>
                <tr>
                    <td><?=$serial?></td>
                    <td><?=$basic->PBI_ID?></td>
                    <td><?=$basic->PBI_NAME?></td>
                    <td><?=$designationName?></td>
                    <td><?=$departmentName?></td>
                    <td><a class="remove-link" href="user_access_control.php?del=<?=$basic->access_id?>" onclick="return confirm('Remove this employee access?');">Remove</a></td>
                </tr>
                <?php } ?>

                <?php if ($serial === 0) { ?>
                <tr>
                    <td colspan="6" class="empty-state">No employee access has been added yet.</td>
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
