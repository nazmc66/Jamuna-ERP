<?php
@session_start();
ob_start();
require_once "../../../assets/support/inc.all.php";

$title = 'Performance Appraisal';
$page = "pa_view.php";
$root = 'pa';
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
$latestDbYear = (int)find_a_field('performance_appraisal', 'MAX(year)', '1');
$currentYear = (int)date('Y');
$selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : 0;

if ($selectedYear <= 0) {
    $selectedYear = $latestDbYear > 0 ? max($latestDbYear, $currentYear) : $currentYear;
}

$yearOptions = array();
$yearStart = max(2019, $selectedYear - 5);
$yearEnd = max($selectedYear, $currentYear, $latestDbYear);
for ($yearOption = $yearEnd; $yearOption >= $yearStart; $yearOption--) {
    $yearOptions[] = $yearOption;
}

$teamMembers = array();
$totalTeamMembers = 0;
$completedAppraisals = 0;
$inProgressAppraisals = 0;
$pendingAppraisals = 0;
$averageScore = 0;
$scoreCount = 0;

if ($selectedEmployeeId <= 0) {
    $msg = 'Please select a line manager first.';
    $type = 0;
} else {
    $teamQuery = @mysql_query("
        SELECT
            p.PBI_ID,
            p.PBI_NAME,
            IF(p.PBI_DESIGNATION IS NULL OR p.PBI_DESIGNATION = '', p.DESG_ID, p.PBI_DESIGNATION) AS designation_id,
            IF(p.PBI_DEPARTMENT IS NULL OR p.PBI_DEPARTMENT = '', p.DEPT_ID, p.PBI_DEPARTMENT) AS department_id,
            p.JOB_LOCATION,
            d.DESG_DESC,
            dept.DEPT_DESC,
            proj.PROJECT_DESC,
            pa.id AS appraisal_id,
            pa.year AS appraisal_year,
            pa.status AS appraisal_status,
            pa.total_score,
            pa.recommendation,
            pa.submit_date,
            pa.entry_at,
            pa.part_11,
            pa.part_12,
            pa.part_13,
            pa.part_14,
            pa.part_15,
            pa.part_16,
            pa.part_17,
            pa.part_18,
            pa.part_19,
            pa.part_20,
            pa.question_1,
            pa.question_2,
            pa.question_3,
            pa.question_4,
            pa.question_5,
            pa.question_6,
            pa.question_7,
            pa.question_8,
            pa.question_9,
            pa.question_10,
            pa.question_11,
            pa.question_12,
            pa.question_13,
            pa.question_14,
            pa.question_comment
        FROM personnel_basic_info p
        INNER JOIN essential_info e ON e.PBI_ID = p.PBI_ID
        LEFT JOIN designation d ON d.DESG_ID = IF(p.PBI_DESIGNATION IS NULL OR p.PBI_DESIGNATION = '', p.DESG_ID, p.PBI_DESIGNATION)
        LEFT JOIN department dept ON dept.DEPT_ID = IF(p.PBI_DEPARTMENT IS NULL OR p.PBI_DEPARTMENT = '', p.DEPT_ID, p.PBI_DEPARTMENT)
        LEFT JOIN project proj ON proj.PROJECT_ID = p.JOB_LOCATION
        LEFT JOIN performance_appraisal pa ON pa.PBI_ID = p.PBI_ID AND pa.year = " . $selectedYear . "
        WHERE p.PBI_JOB_STATUS = 'In Service'
          AND e.ESSENTIAL_REPORTING = " . $selectedEmployeeId . "
        ORDER BY p.PBI_NAME, p.PBI_ID
    ");

    if ($teamQuery) {
        while ($row = mysql_fetch_object($teamQuery)) {
            $teamMembers[] = $row;
            $statusInfo = pa_status_details($row, $selectedYear);

            if ($statusInfo['state'] === 'completed') {
                $completedAppraisals++;
            } elseif ($statusInfo['state'] === 'progress') {
                $inProgressAppraisals++;
            } else {
                $pendingAppraisals++;
            }

            if ($row->total_score !== null && $row->total_score !== '') {
                $averageScore += (float)$row->total_score;
                $scoreCount++;
            }
        }

        $totalTeamMembers = count($teamMembers);
    } else {
        $msg = 'Unable to load performance appraisal data right now. Please check the appraisal setup and reporting structure.';
        $type = 0;
    }
}

if ($scoreCount > 0) {
    $averageScore = $averageScore / $scoreCount;
}
?>
<style type="text/css">
.pa-toolbar {
    margin-top: 15px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}

.pa-year-filter {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.pa-year-filter label {
    margin: 0;
    font-weight: 700;
    color: #36456d;
}

.pa-year-filter select {
    min-width: 130px;
    height: 40px;
    border: 1px solid #cfd6ea;
    border-radius: 8px;
    padding: 0 12px;
}

.pa-year-filter .btn,
.pa-quick-links .btn,
.pa-action-group .btn {
    border-radius: 8px;
    font-weight: 700;
}

.pa-quick-links {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.pa-stats {
    margin-top: 15px;
    margin-bottom: 15px;
}

.pa-stat-card {
    background: #f8f9ff;
    border: 1px solid #d8def7;
    border-radius: 12px;
    padding: 16px 18px;
    min-height: 96px;
    margin-bottom: 15px;
}

.pa-stat-card h4 {
    margin: 0 0 6px;
    font-size: 14px;
    font-weight: 700;
    color: #4c5a7d;
    text-transform: uppercase;
}

.pa-stat-card .stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #1f2d5c;
    line-height: 1.1;
}

.pa-panel {
    background: #ffffff;
    border: 1px solid #dfe5f1;
    border-radius: 12px;
    padding: 18px;
    margin-top: 15px;
}

.pa-panel-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    flex-wrap: wrap;
}

.pa-panel h3 {
    margin-top: 0;
    margin-bottom: 8px;
    font-size: 20px;
    font-weight: 700;
    color: #25345c;
}

.pa-help-text {
    color: #6b7390;
    margin-bottom: 0;
}

.pa-table-wrap {
    margin-top: 18px;
    overflow-x: auto;
}

.pa-table-wrap table {
    width: 100%;
    border-collapse: collapse;
}

.pa-table-wrap thead th {
    background: #273556;
    color: #ffffff;
    padding: 12px 10px;
    font-size: 14px;
    white-space: nowrap;
}

.pa-table-wrap tbody td {
    padding: 11px 10px;
    border-bottom: 1px solid #e5e9f4;
    color: #2c3550;
    vertical-align: middle;
}

.pa-table-wrap tbody tr:nth-child(even) {
    background: #fafbff;
}

.pa-status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.pa-status-completed {
    background: #e8f7ef;
    color: #1e824c;
}

.pa-status-progress {
    background: #fff4df;
    color: #a66b00;
}

.pa-status-pending {
    background: #fdecec;
    color: #c0392b;
}

.pa-action-group {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.pa-muted {
    color: #7b8197;
    font-size: 12px;
}

.pa-empty-state {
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

<div class="pa-toolbar">
    <form class="pa-year-filter" action="" method="get">
        <label for="year">Appraisal Year</label>
        <select name="year" id="year">
            <?php foreach ($yearOptions as $yearOption) { ?>
            <option value="<?=$yearOption?>" <?=$selectedYear == $yearOption ? 'selected="selected"' : ''?>><?=$yearOption?></option>
            <?php } ?>
        </select>
        <button class="btn btn-primary" type="submit">View</button>
    </form>

    <div class="pa-quick-links">
        <a class="btn btn-default" href="../kpi/kpi_view.php">KPI View</a>
        <a class="btn btn-default" href="../setup/kpi_set.php">KPI Setup</a>
        <a class="btn btn-default" href="../setup/user_access_control.php">User Access Control</a>
    </div>
</div>

<div class="row pa-stats">
    <div class="col-md-3 col-sm-6">
        <div class="pa-stat-card">
            <h4>Total Team Members</h4>
            <div class="stat-value"><?=$totalTeamMembers?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="pa-stat-card">
            <h4>Completed In <?=$selectedYear?></h4>
            <div class="stat-value"><?=$completedAppraisals?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="pa-stat-card">
            <h4>In Progress</h4>
            <div class="stat-value"><?=$inProgressAppraisals?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="pa-stat-card">
            <h4>Avg Score</h4>
            <div class="stat-value"><?=number_format((float)$averageScore, 2)?></div>
        </div>
    </div>
</div>

<div class="pa-panel">
    <div class="pa-panel-top">
        <div>
            <h3><?=$title?></h3>
            <div class="pa-help-text">Employees under the selected reporting manager are shown below for appraisal year <?=$selectedYear?>. Use the action button to start a new appraisal or continue the pending step.</div>
        </div>
    </div>

    <div class="pa-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Serial</th>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Designation</th>
                    <th>Department/Project</th>
                    <th>Status</th>
                    <th>Result</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $serial = 0;
                foreach ($teamMembers as $row) {
                    $serial++;
                    $statusInfo = pa_status_details($row, $selectedYear);
                    $departmentProjectLabel = pa_department_project_label($row);
                    $resultSummary = pa_result_summary($row, $selectedYear);
                ?>
                <tr>
                    <td><?=$serial?></td>
                    <td><?=$row->PBI_ID?></td>
                    <td><?=htmlspecialchars($row->PBI_NAME)?></td>
                    <td><?=htmlspecialchars($row->DESG_DESC)?></td>
                    <td><?=htmlspecialchars($departmentProjectLabel)?></td>
                    <td>
                        <span class="pa-status-badge <?=$statusInfo['class']?>"><?=$statusInfo['label']?></span>
                        <div class="pa-muted"><?=htmlspecialchars($statusInfo['stage'])?></div>
                    </td>
                    <td>
                        <?=htmlspecialchars($resultSummary)?>
                        <?php if ($row->submit_date != '') { ?>
                        <div class="pa-muted">Submitted: <?=htmlspecialchars($row->submit_date)?></div>
                        <?php } elseif ($row->entry_at != '') { ?>
                        <div class="pa-muted">Created: <?=htmlspecialchars($row->entry_at)?></div>
                        <?php } ?>
                    </td>
                    <td>
                        <div class="pa-action-group">
                            <a class="btn btn-primary btn-sm" href="<?=$statusInfo['action_href']?>"><?=$statusInfo['action_label']?></a>
                        </div>
                    </td>
                </tr>
                <?php } ?>

                <?php if ($serial === 0) { ?>
                <tr>
                    <td colspan="8" class="pa-empty-state">No active employee found under this reporting manager.</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php
function pa_status_details($row, $selectedYear) {
    $selectedYear = (int)$selectedYear;
    $employeeId = isset($row->PBI_ID) ? (int)$row->PBI_ID : 0;
    $hasRecord = isset($row->appraisal_id) && (int)$row->appraisal_id > 0;
    $status = isset($row->appraisal_status) ? strtolower(trim((string)$row->appraisal_status)) : '';
    $hasScoreStep = pa_has_score_step($row);
    $hasQuestionStep = pa_has_question_step($row);
    $hasRecommendation = isset($row->recommendation) && trim((string)$row->recommendation) !== '';

    if (!$hasRecord) {
        return array(
            'state' => 'pending',
            'label' => 'Pending',
            'class' => 'pa-status-pending',
            'stage' => 'Step 1 not started',
            'action_label' => 'Start Appraisal',
            'action_href' => 'performance_appraisal.php?id=' . $employeeId . '&year=' . $selectedYear,
        );
    }

    if ($status === 'done') {
        return array(
            'state' => 'completed',
            'label' => 'Completed',
            'class' => 'pa-status-completed',
            'stage' => 'Final step submitted',
            'action_label' => 'View Final',
            'action_href' => 'performance_appraisal_last.php?id=' . $employeeId . '&year=' . $selectedYear,
        );
    }

    if ($hasRecommendation || $hasQuestionStep) {
        return array(
            'state' => 'progress',
            'label' => 'In Progress',
            'class' => 'pa-status-progress',
            'stage' => $hasRecommendation ? 'Ready for final submission' : 'Step 3 completed',
            'action_label' => 'Open Final Step',
            'action_href' => 'performance_appraisal_last.php?id=' . $employeeId . '&year=' . $selectedYear,
        );
    }

    if ($hasScoreStep) {
        return array(
            'state' => 'progress',
            'label' => 'In Progress',
            'class' => 'pa-status-progress',
            'stage' => 'Step 2 completed',
            'action_label' => 'Continue Step 3',
            'action_href' => 'performance_appraisal_next.php?id=' . $employeeId . '&year=' . $selectedYear,
        );
    }

    return array(
        'state' => 'progress',
        'label' => 'In Progress',
        'class' => 'pa-status-progress',
        'stage' => 'Step 1 completed',
        'action_label' => 'Continue Step 2',
        'action_href' => 'performance_appraisal_2nd.php?id=' . $employeeId . '&year=' . $selectedYear,
    );
}

function pa_has_score_step($row) {
    $scoreFields = array(
        'part_11', 'part_12', 'part_13', 'part_14', 'part_15',
        'part_16', 'part_17', 'part_18', 'part_19', 'part_20',
        'total_score'
    );

    foreach ($scoreFields as $field) {
        if (isset($row->$field) && trim((string)$row->$field) !== '') {
            return true;
        }
    }

    return false;
}

function pa_has_question_step($row) {
    $questionFields = array(
        'question_1', 'question_2', 'question_3', 'question_4', 'question_5',
        'question_6', 'question_7', 'question_8', 'question_9', 'question_10',
        'question_11', 'question_12', 'question_13', 'question_14', 'question_comment'
    );

    foreach ($questionFields as $field) {
        if (isset($row->$field) && trim((string)$row->$field) !== '') {
            return true;
        }
    }

    return false;
}

function pa_department_project_label($row) {
    if ((int)$row->department_id == 13 && trim((string)$row->PROJECT_DESC) != '') {
        return $row->PROJECT_DESC;
    }

    if (trim((string)$row->DEPT_DESC) != '') {
        return $row->DEPT_DESC;
    }

    if (trim((string)$row->PROJECT_DESC) != '') {
        return $row->PROJECT_DESC;
    }

    return '';
}

function pa_result_summary($row, $selectedYear) {
    $summaryParts = array();

    if ((int)$selectedYear > 0) {
        $summaryParts[] = 'Year ' . (int)$selectedYear;
    }

    if ($row->total_score !== null && $row->total_score !== '') {
        $summaryParts[] = 'Score ' . number_format((float)$row->total_score, 2);
    }

    if (isset($row->recommendation) && trim((string)$row->recommendation) !== '') {
        $summaryParts[] = 'Recommendation: ' . trim((string)$row->recommendation);
    }

    if (empty($summaryParts)) {
        return 'No appraisal data entered yet.';
    }

    return implode(' | ', $summaryParts);
}

$main_content = ob_get_contents();
ob_end_clean();
include ("../../template/main_layout.php");
?>
