<?php
session_start();
ob_start();

require "../../../warehouse_mod/support/inc.all.php";

header('Content-Type: application/json');

$emp_id = isset($_REQUEST['emp_id']) ? (int)$_REQUEST['emp_id'] : 0;
$response = array(
	'found' => false,
	'message' => 'Please select a valid employee ID.'
);

if($emp_id > 0){
	$employee = find_all_field('personnel_basic_info','','PBI_ID='.$emp_id);
	if($employee){
		$group_id = isset($employee->PBI_ORG) ? (int)$employee->PBI_ORG : 0;
		$dept_id = isset($employee->PBI_DEPARTMENT) ? (int)$employee->PBI_DEPARTMENT : 0;
		if($dept_id <= 0 && isset($employee->DEPT_ID)){
			$dept_id = (int)$employee->DEPT_ID;
		}
		$desg_id = isset($employee->PBI_DESIGNATION) ? (int)$employee->PBI_DESIGNATION : 0;
		if($desg_id <= 0 && isset($employee->DESG_ID)){
			$desg_id = (int)$employee->DESG_ID;
		}

		$picture_name = isset($employee->PBI_PICTURE_ATT_PATH) ? trim($employee->PBI_PICTURE_ATT_PATH) : '';
		$picture_url = '';
		if($picture_name != ''){
			$picture_url = '../../../assets/support/upload_view.php?name='.urlencode($picture_name).'&folder=hrm_emp_pic';
			if(isset($_SESSION['proj_id']) && $_SESSION['proj_id'] != ''){
				$picture_url .= '&proj_id='.urlencode($_SESSION['proj_id']).'&mod=hrm_mod';
			}
		}

		$response = array(
			'found' => true,
			'message' => '',
			'emp_id' => $emp_id,
			'user_name' => $employee->PBI_NAME,
			'employee_name' => $employee->PBI_NAME,
			'group_id' => $group_id,
			'group_name' => ($group_id > 0) ? find_a_field('user_group','group_name','id='.$group_id) : '',
			'department' => ($dept_id > 0) ? find_a_field('department','DEPT_DESC','DEPT_ID='.$dept_id) : '',
			'designation' => ($desg_id > 0) ? find_a_field('designation','DESG_DESC','DESG_ID='.$desg_id) : '',
			'picture_url' => $picture_url
		);
	}else{
		$response['message'] = 'Employee not found.';
	}
}

echo json_encode($response);
