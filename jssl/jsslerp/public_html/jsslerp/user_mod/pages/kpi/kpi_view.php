<?php
@session_start();
ob_start();
require_once "../../../assets/support/inc.all.php";

$title = 'Key Performance Indicator';
$page = "kpi_view.php";
$root = 'kpi';
$currentKpiYear = (int)date('Y');
$msg = '';
$type = 1;

if (isset($_POST['button'])) {
    $postedEmployeeId = isset($_POST['employee_selected']) ? preg_replace('/[^0-9]/', '', $_POST['employee_selected']) : '';
    if ($postedEmployeeId != '') {
        $_SESSION['employee_selected'] = (int)$postedEmployeeId;
    }
}

$loggedUserId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
$loggedEmployeeId = $loggedUserId > 0 ? (int)find_a_field('user_activity_management', 'PBI_ID', 'user_id=' . $loggedUserId) : 0;

if ((!isset($_SESSION['employee_selected']) || (int)$_SESSION['employee_selected'] <= 0) && $loggedEmployeeId > 0) {
    $_SESSION['employee_selected'] = $loggedEmployeeId;
}

$selectedEmployeeId = isset($_SESSION['employee_selected']) ? (int)$_SESSION['employee_selected'] : 0;

if ($selectedEmployeeId <= 0) {
    $msg = 'Please select a line manager first.';
    $type = 0;
}

$totalAssignedEmployees = 0;
$totalSubmittedEmployees = 0;
$totalPendingEmployees = 0;
$averageScore = 0;
$kpiListQuery = false;

if ($selectedEmployeeId > 0) {
    $totalAssignedEmployees = (int)find_a_field(
        'hrm_kpi_set k, personnel_basic_info p',
        'COUNT(DISTINCT k.PBI_ID)',
        "k.PBI_ID=p.PBI_ID and k.status='Active' and p.PBI_JOB_STATUS='In Service' and k.LINE_MANAGER=" . $selectedEmployeeId
    );

    $totalSubmittedEmployees = (int)find_a_field(
        'kpi_final_score f, hrm_kpi_set k, personnel_basic_info p',
        'COUNT(DISTINCT f.PBI_ID)',
        "f.PBI_ID=k.PBI_ID and k.PBI_ID=p.PBI_ID and k.status='Active' and p.PBI_JOB_STATUS='In Service' and k.LINE_MANAGER=" . $selectedEmployeeId . " and f.YEAR=" . $currentKpiYear
    );

    $averageScore = find_a_field(
        'kpi_final_score f, hrm_kpi_set k, personnel_basic_info p',
        'ROUND(AVG(f.SCORE),2)',
        "f.PBI_ID=k.PBI_ID and k.PBI_ID=p.PBI_ID and k.status='Active' and p.PBI_JOB_STATUS='In Service' and k.LINE_MANAGER=" . $selectedEmployeeId . " and f.YEAR=" . $currentKpiYear
    );

    if ($averageScore == '') {
        $averageScore = 0;
    }

    $totalPendingEmployees = $totalAssignedEmployees - $totalSubmittedEmployees;
    if ($totalPendingEmployees < 0) {
        $totalPendingEmployees = 0;
    }

    $kpiListQuery = @mysql_query("
        SELECT
            k.id AS kpi_id,
            k.PBI_ID,
            k.LINE_MANAGER,
            k.DEPT_HEAD,
            k.status AS assignment_status,
            p.PBI_NAME,
            IF(p.PBI_DESIGNATION IS NULL OR p.PBI_DESIGNATION = '', p.DESG_ID, p.PBI_DESIGNATION) AS designation_id,
            IF(p.PBI_DEPARTMENT IS NULL OR p.PBI_DEPARTMENT = '', p.DEPT_ID, p.PBI_DEPARTMENT) AS department_id,
            p.JOB_LOCATION,
            d.DESG_DESC,
            dept.DEPT_DESC,
            proj.PROJECT_DESC,
            (
                SELECT f.WEEK
                FROM kpi_final_score f
                LEFT JOIN hrm_weeks w ON w.week_name = f.WEEK
                WHERE f.PBI_ID = p.PBI_ID
                ORDER BY f.YEAR DESC, IFNULL(w.s_date, '1900-01-01') DESC, f.WEEK DESC
                LIMIT 1
            ) AS latest_week,
            (
                SELECT f.SCORE
                FROM kpi_final_score f
                LEFT JOIN hrm_weeks w ON w.week_name = f.WEEK
                WHERE f.PBI_ID = p.PBI_ID
                ORDER BY f.YEAR DESC, IFNULL(w.s_date, '1900-01-01') DESC, f.WEEK DESC
                LIMIT 1
            ) AS latest_score,
            (
                SELECT f.GRADE
                FROM kpi_final_score f
                LEFT JOIN hrm_weeks w ON w.week_name = f.WEEK
                WHERE f.PBI_ID = p.PBI_ID
                ORDER BY f.YEAR DESC, IFNULL(w.s_date, '1900-01-01') DESC, f.WEEK DESC
                LIMIT 1
            ) AS latest_grade,
            (
                SELECT f.YEAR
                FROM kpi_final_score f
                LEFT JOIN hrm_weeks w ON w.week_name = f.WEEK
                WHERE f.PBI_ID = p.PBI_ID
                ORDER BY f.YEAR DESC, IFNULL(w.s_date, '1900-01-01') DESC, f.WEEK DESC
                LIMIT 1
            ) AS latest_score_year,
            (
                SELECT COUNT(1)
                FROM kpi_final_score f
                WHERE f.PBI_ID = p.PBI_ID AND f.YEAR = " . $currentKpiYear . "
            ) AS submitted_this_year,
            (
                SELECT COUNT(1)
                FROM kpi_task_details td
                WHERE td.PBI_ID = p.PBI_ID AND td.YEAR = " . $currentKpiYear . "
            ) AS task_rows_this_year,
            (
                SELECT COUNT(1)
                FROM kpi_log_sheet_details ld
                WHERE ld.PBI_ID = p.PBI_ID AND ld.YEAR = " . $currentKpiYear . "
            ) AS log_rows_this_year,
            (
                SELECT COUNT(1)
                FROM kpi_error_overtime_details ed
                WHERE ed.PBI_ID = p.PBI_ID AND ed.YEAR = " . $currentKpiYear . "
            ) AS error_rows_this_year
        FROM hrm_kpi_set k
        INNER JOIN personnel_basic_info p ON p.PBI_ID = k.PBI_ID
        LEFT JOIN designation d ON d.DESG_ID = IF(p.PBI_DESIGNATION IS NULL OR p.PBI_DESIGNATION = '', p.DESG_ID, p.PBI_DESIGNATION)
        LEFT JOIN department dept ON dept.DEPT_ID = IF(p.PBI_DEPARTMENT IS NULL OR p.PBI_DEPARTMENT = '', p.DEPT_ID, p.PBI_DEPARTMENT)
        LEFT JOIN project proj ON proj.PROJECT_ID = p.JOB_LOCATION
        WHERE k.status = 'Active'
          AND p.PBI_JOB_STATUS = 'In Service'
          AND k.LINE_MANAGER = " . $selectedEmployeeId . "
        ORDER BY p.PBI_NAME, p.PBI_ID
    ");

    if (!$kpiListQuery && $msg == '') {
        $msg = 'Unable to load KPI data right now. Please check the query or table setup.';
        $type = 0;
    }
}
?>
<style type="text/css">
.kpi-stats {
    margin-top: 15px;
    margin-bottom: 15px;
}

.kpi-stat-card {
    background: #f8f9ff;
    border: 1px solid #d8def7;
    border-radius: 12px;
    padding: 16px 18px;
    min-height: 96px;
    margin-bottom: 15px;
}

.kpi-stat-card h4 {
    margin: 0 0 6px;
    font-size: 14px;
    font-weight: 700;
    color: #4c5a7d;
    text-transform: uppercase;
}

.kpi-stat-card .stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #1f2d5c;
    line-height: 1.1;
}

.kpi-panel {
    background: #ffffff;
    border: 1px solid #dfe5f1;
    border-radius: 12px;
    padding: 18px;
    margin-top: 15px;
}

.kpi-panel-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    flex-wrap: wrap;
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
    margin-bottom: 0;
}

.kpi-quick-links {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.kpi-quick-links .btn {
    border-radius: 8px;
    font-weight: 700;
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
    white-space: nowrap;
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

.kpi-status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.kpi-status-submitted {
    background: #e8f7ef;
    color: #1e824c;
}

.kpi-status-progress {
    background: #fff4df;
    color: #a66b00;
}

.kpi-status-pending {
    background: #fdecec;
    color: #c0392b;
}

.kpi-action-group {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.kpi-action-group .btn {
    border-radius: 8px;
    font-weight: 700;
    padding: 6px 12px;
}

.kpi-muted {
    color: #7b8197;
    font-size: 12px;
}

.kpi-empty-state {
    text-align: center;
    color: #6b7390;
    padding: 24px 10px;
}
</style>

<?php include('../../common/title_bar.php'); ?>

<?php if ($msg != '') { ?>
<div class="alert alert-<?=$type == 1 ? 'success' : 'danger'?>" style="margin-top:15px;">
    <?=htmlspecialchars($msg)?>
</div>
<?php } ?>

<div class="row kpi-stats">
    <div class="col-md-3 col-sm-6">
        <div class="kpi-stat-card">
            <h4>Assigned Employees</h4>
            <div class="stat-value"><?=$totalAssignedEmployees?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="kpi-stat-card">
            <h4>Submitted In <?=$currentKpiYear?></h4>
            <div class="stat-value"><?=$totalSubmittedEmployees?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="kpi-stat-card">
            <h4>Pending In <?=$currentKpiYear?></h4>
            <div class="stat-value"><?=$totalPendingEmployees?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="kpi-stat-card">
            <h4>Avg Score In <?=$currentKpiYear?></h4>
            <div class="stat-value"><?=number_format((float)$averageScore, 2)?></div>
        </div>
    </div>
</div>

<div class="kpi-panel">
    <div class="kpi-panel-top">
        <div>
            <h3><?=$title?></h3>
            <div class="help-text">Employees assigned under the selected line manager are shown below. Use Select Week to start KPI entry and Latest Report to review the most recent submitted week.</div>
        </div>

        <div class="kpi-quick-links">
            <a class="btn btn-default" href="../setup/kpi_set.php">KPI Setup</a>
            <a class="btn btn-default" href="../setup/user_access_control.php">User Access Control</a>
        </div>
    </div>

    <div class="kpi-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Serial</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Designation</th>
                    <th>Department/Project</th>
                    <th>Status</th>
                    <th>Latest KPI Result</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $serial = 0;
                while ($row = $kpiListQuery ? mysql_fetch_object($kpiListQuery) : false) {
                    $serial++;
                    $statusInfo = kpi_submission_status($row);
                    $departmentProjectLabel = kpi_department_project_label($row);
                    $latestWeekParam = $row->latest_week != '' ? str_replace(' ', '_', $row->latest_week) : '';
                    $latestResult = 'No submitted KPI yet';

                    if ($row->latest_week != '') {
                        $latestResult = $row->latest_week . ' (' . $row->latest_score_year . ')';
                        if ($row->latest_grade != '') {
                            $latestResult .= ' | Grade ' . $row->latest_grade;
                        }
                        if ($row->latest_score != '') {
                            $latestResult .= ' | Score ' . number_format((float)$row->latest_score, 2);
                        }
                    }
                ?>
                <tr>
                    <td><?=$serial?></td>
                    <td><?=$row->PBI_ID?></td>
                    <td><?=htmlspecialchars($row->PBI_NAME)?></td>
                    <td><?=htmlspecialchars($row->DESG_DESC)?></td>
                    <td><?=htmlspecialchars($departmentProjectLabel)?></td>
                    <td><span class="kpi-status-badge <?=$statusInfo['class']?>"><?=$statusInfo['label']?></span></td>
                    <td>
                        <?=htmlspecialchars($latestResult)?>
                        <?php if ($row->latest_week != '') { ?>
                        <div class="kpi-muted">Assignment: <?=htmlspecialchars($row->assignment_status)?></div>
                        <?php } ?>
                    </td>
                    <td>
                        <div class="kpi-action-group">
                            <a class="btn btn-primary btn-sm" href="select_week.php?id=<?=$row->PBI_ID?>">Select Week</a>
                            <?php if ($row->latest_week != '' && $row->latest_score_year != '') { ?>
                            <a class="btn btn-default btn-sm" target="_blank" href="../od_report/kpi_single_week_view.php?PBI_ID=<?=$row->PBI_ID?>&week=<?=urlencode($latestWeekParam)?>&year=<?=$row->latest_score_year?>">Latest Report</a>
                            <?php } else { ?>
                            <span class="kpi-muted">Report not available</span>
                            <?php } ?>
                        </div>
                    </td>
                </tr>
                <?php } ?>

                <?php if ($serial === 0) { ?>
                <tr>
                    <td colspan="8" class="kpi-empty-state">No active KPI employee found for this line manager.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php
function kpi_submission_status($row) {
    if ((int)$row->submitted_this_year > 0) {
        return array('label' => 'Submitted', 'class' => 'kpi-status-submitted');
    }

    if ((int)$row->task_rows_this_year > 0 || (int)$row->log_rows_this_year > 0 || (int)$row->error_rows_this_year > 0) {
        return array('label' => 'In Progress', 'class' => 'kpi-status-progress');
    }

    return array('label' => 'Pending', 'class' => 'kpi-status-pending');
}

function kpi_department_project_label($row) {
    if ((int)$row->department_id == 13 && trim($row->PROJECT_DESC) != '') {
        return $row->PROJECT_DESC;
    }

    if (trim($row->DEPT_DESC) != '') {
        return $row->DEPT_DESC;
    }

    if (trim($row->PROJECT_DESC) != '') {
        return $row->PROJECT_DESC;
    }

    return '';
}

$main_content = ob_get_contents();
ob_end_clean();
include ("../../template/main_layout.php");
?>
