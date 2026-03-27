<?php
if (!isset($_SESSION)) {
    session_start();
}

$loggedUserId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
$loggedEmployeeId = $loggedUserId > 0 ? (int)find_a_field('user_activity_management', 'PBI_ID', 'user_id=' . $loggedUserId) : 0;

if (isset($_POST['button'])) {
    $postedEmployeeId = isset($_POST['employee_selected']) ? preg_replace('/[^0-9]/', '', $_POST['employee_selected']) : '';
    if ($postedEmployeeId !== '') {
        $_SESSION['employee_selected'] = (int)$postedEmployeeId;
    }
}

if ((!isset($_SESSION['employee_selected']) || (int)$_SESSION['employee_selected'] <= 0) && $loggedEmployeeId > 0) {
    $_SESSION['employee_selected'] = $loggedEmployeeId;
}

$selectedEmployeeId = isset($_SESSION['employee_selected']) ? (int)$_SESSION['employee_selected'] : 0;
$selectedEmployee = false;
$employeeNameLabel = 'Employee Name & ID';
$employeeDesignationLabel = 'Employee Designation';
$employeeDepartmentLabel = 'Employee Department';
$employeeImagePath = '../../common/images.png';

if ($selectedEmployeeId > 0) {
    $selectedEmployeeSql = "
        SELECT
            PBI_ID,
            PBI_NAME,
            PBI_PICTURE_ATT_PATH,
            IF(PBI_DESIGNATION IS NULL OR PBI_DESIGNATION = '', DESG_ID, PBI_DESIGNATION) AS designation_id,
            IF(PBI_DEPARTMENT IS NULL OR PBI_DEPARTMENT = '', DEPT_ID, PBI_DEPARTMENT) AS department_id
        FROM personnel_basic_info
        WHERE PBI_ID = " . $selectedEmployeeId . "
        LIMIT 1
    ";
    $selectedEmployeeQuery = @mysql_query($selectedEmployeeSql);
    $selectedEmployee = $selectedEmployeeQuery ? @mysql_fetch_object($selectedEmployeeQuery) : false;

    if ($selectedEmployee) {
        $employeeNameLabel = 'Name : ' . $selectedEmployee->PBI_NAME . ' (' . $selectedEmployee->PBI_ID . ')';
        $employeeDesignationLabel = 'Designation: ' . find_a_field('designation', 'DESG_DESC', 'DESG_ID=' . (int)$selectedEmployee->designation_id);
        $employeeDepartmentLabel = 'Department: ' . find_a_field('department', 'DEPT_DESC', 'DEPT_ID=' . (int)$selectedEmployee->department_id);

        if (!empty($selectedEmployee->PBI_PICTURE_ATT_PATH)) {
            $employeeImagePath = $selectedEmployee->PBI_PICTURE_ATT_PATH;
        }
    }
}

$employeeSearchValue = $selectedEmployeeId > 0 ? $selectedEmployeeId : '';
$employeeOptionsQuery = @mysql_query("
    SELECT PBI_ID, PBI_NAME
    FROM personnel_basic_info
    WHERE PBI_JOB_STATUS = 'In Service'
    ORDER BY PBI_NAME
    LIMIT 200
");
?>
<style>
.profile_info img {
    max-width: 87px;
    max-height: 87px;
    border-radius: 50%;
    border: 2px solid #a5adc6;
    cursor: pointer;
    object-fit: cover;
}
</style>

<div class="card" style="margin-top:0; padding:0;">
  <div class="card-body border border-danger rounded" style="background-color:#494BA4; color:#FFFFFF;">
    <div class="row align-items-center">
      <div class="col-md-2 col-sm-3 text-center">
        <div class="profile_info">
          <img src="<?=$employeeImagePath?>" alt="Employee Image" onerror="this.src='../../common/images.png';">
        </div>
      </div>

      <div class="col-md-5 col-sm-9">
        <ul class="list-unstyled" style="margin-bottom:0;">
          <li style="font-family:verdana; font-weight:bold; font-size:18px;"><?=$employeeNameLabel?></li>
          <li style="font-family:'Courier New'; font-weight:bold; font-style:italic; font-size:16px; padding-top:5px;"><?=$employeeDesignationLabel?></li>
          <li style="font-family:'Courier New'; font-weight:bold; font-style:italic; font-size:16px;"><?=$employeeDepartmentLabel?></li>
        </ul>
      </div>

      <div class="col-md-5 col-sm-12">
        <form action="" method="post" style="margin-bottom:0;">
          <div class="p-1 bg-danger rounded rounded-pill shadow-sm mb-0">
            <div class="input-group">
              <input
                type="search"
                list="eip_ids"
                name="employee_selected"
                id="employee_selected"
                value="<?=$employeeSearchValue?>"
                placeholder="Search Employee Name & ID"
                aria-describedby="button-addon1"
                class="form-control border-0 bg-light"
              >
              <div class="input-group-append">
                <button id="button-addon1" name="button" type="submit" class="btn btn-danger">
                  <i class="fa fa-search"></i>
                </button>
              </div>
            </div>
          </div>

          <datalist id="eip_ids">
            <?php while ($employeeOption = $employeeOptionsQuery ? mysql_fetch_object($employeeOptionsQuery) : false) { ?>
              <option value="<?=$employeeOption->PBI_ID?>"><?=$employeeOption->PBI_NAME?></option>
            <?php } ?>
          </datalist>
        </form>
      </div>
    </div>
  </div>
</div>
