<?php
require_once "../../../assets/template/layout.top.php";
date_default_timezone_set('Asia/Dhaka');

function hrm_user_access_get_employee_info($emp_id) {
	$emp_id = (int)$emp_id;
	if($emp_id <= 0){
		return null;
	}

	$employee = find_all_field('personnel_basic_info','','PBI_ID='.$emp_id);
	if(!$employee){
		return null;
	}

	$info = new stdClass();
	$info->emp_id = $emp_id;
	$info->employee_name = $employee->PBI_NAME;
	$info->user_name = $employee->PBI_NAME;
	$info->group_id = isset($employee->PBI_ORG) ? (int)$employee->PBI_ORG : 0;
	$info->group_name = ($info->group_id > 0) ? find_a_field('user_group','group_name','id='.$info->group_id) : '';

	$dept_id = isset($employee->PBI_DEPARTMENT) ? (int)$employee->PBI_DEPARTMENT : 0;
	if($dept_id <= 0 && isset($employee->DEPT_ID)){
		$dept_id = (int)$employee->DEPT_ID;
	}
	$info->department = ($dept_id > 0) ? find_a_field('department','DEPT_DESC','DEPT_ID='.$dept_id) : '';

	$desg_id = isset($employee->PBI_DESIGNATION) ? (int)$employee->PBI_DESIGNATION : 0;
	if($desg_id <= 0 && isset($employee->DESG_ID)){
		$desg_id = (int)$employee->DESG_ID;
	}
	$info->designation = ($desg_id > 0) ? find_a_field('designation','DESG_DESC','DESG_ID='.$desg_id) : '';

	$info->picture_name = isset($employee->PBI_PICTURE_ATT_PATH) ? trim($employee->PBI_PICTURE_ATT_PATH) : '';
	$info->picture_url = '';
	if($info->picture_name != ''){
		$info->picture_url = '../../../assets/support/upload_view.php?name='.urlencode($info->picture_name).'&folder=hrm_emp_pic';
		if(isset($_SESSION['proj_id']) && $_SESSION['proj_id'] != ''){
			$info->picture_url .= '&proj_id='.urlencode($_SESSION['proj_id']).'&mod=hrm_mod';
		}
	}

	return $info;
}

// ::::: Start Edit Section ::::: 
$title='Create User Access';
do_calander('#fdate');
// ::::: Edit This Section ::::: 
$table='hrm_user_access';
$unique='id';
$shown='user_name';
// ::::: End Edit Section :::::
$crud = new crud($table);
$employee_access_info = null;

if(!empty($_POST['emp_id'])){
	$employee_access_info = hrm_user_access_get_employee_info($_POST['emp_id']);
}

if(isset($_POST['search'])){
	if($employee_access_info){
		$_POST['user_name'] = $employee_access_info->user_name;
		$_POST['group_id'] = $employee_access_info->group_id;
		$_POST['status'] = isset($_POST['status']) ? $_POST['status'] : '';
		$crud->insert();
		$type = 1;
		$msg = 'Employee access created successfully.';
	}else{
		$type = 0;
		$msg = 'Please select a valid employee ID before creating access.';
	}
}

auto_complete_from_db('personnel_basic_info','concat(PBI_NAME,"-",PBI_ID)','PBI_ID','PBI_JOB_STATUS="In Service"','emp_id');
auto_complete_from_db('personnel_basic_info','concat(PBI_NAME,"-",PBI_ID)','PBI_ID','PBI_JOB_STATUS="In Service"','emp_id2');
if(!isset($$unique)) $$unique=db_last_insert_id($table,$unique);

if(isset($_POST['update'])){
	$id = isset($_POST['emp_id_update']) ? (int)$_POST['emp_id_update'] : 0;
	$password = isset($_POST['password_update']) ? trim($_POST['password_update']) : '';
	if($id > 0 && $password != ''){
		$res2 = "UPDATE hrm_user_access SET password = '".addslashes($password)."' WHERE emp_id =".$id." LIMIT 1";
		mysql_query($res2);
		$type = 1;
		$msg = 'Update Successful.';
	}else{
		$type = 0;
		$msg = 'Employee ID and password are required for update.';
	}
}

$selected_group_id = $employee_access_info ? $employee_access_info->group_id : '';
$selected_user_name = $employee_access_info ? $employee_access_info->user_name : '';
?>

<script>
function clearEmployeePreview() {
	$("#group_id").val("");
	$("#user_name").val("");
	$("#employee_name_view").text("");
	$("#employee_id_view").text("");
	$("#employee_department_view").text("");
	$("#employee_designation_view").text("");
	$("#employee_group_view").text("");
	$("#employee_preview").hide();
	$("#employee_picture").attr("src", "").hide();
	$("#employee_picture_empty").show();
	$("#employee_fetch_status").text("");
}

function getgroupid() {
	var emp_id = $.trim($("#emp_id").val());
	if(emp_id === ""){
		clearEmployeePreview();
		return;
	}

	$.ajax({
		type: "POST",
		url: "hrm_user_access_ajax.php",
		dataType: "json",
		data: {emp_id: emp_id},
		success: function(data){
			if(data && data.found){
				$("#group_id").val(data.group_id);
				$("#user_name").val(data.user_name);
				$("#employee_name_view").text(data.employee_name || "");
				$("#employee_id_view").text(data.emp_id || emp_id);
				$("#employee_department_view").text(data.department || "");
				$("#employee_designation_view").text(data.designation || "");
				$("#employee_group_view").text(data.group_name || "");
				if(data.picture_url){
					$("#employee_picture").attr("src", data.picture_url).show();
					$("#employee_picture_empty").hide();
				}else{
					$("#employee_picture").attr("src", "").hide();
					$("#employee_picture_empty").show();
				}
				$("#employee_preview").show();
				$("#employee_fetch_status").text("");
			}else{
				clearEmployeePreview();
				if(data && data.message){
					$("#employee_fetch_status").text(data.message);
				}
			}
		},
		error: function(){
			clearEmployeePreview();
			$("#employee_fetch_status").text("Employee info could not be loaded right now.");
		}
	});
}

$(document).ready(function(){
	$("#emp_id").on("change blur", function(){
		getgroupid();
	});

	if($.isFunction($("#emp_id").result)){
		$("#emp_id").result(function(){
			getgroupid();
		});
	}

	if($.trim($("#emp_id").val()) !== ""){
		getgroupid();
	}
});
</script>

<div class="oe_view_manager oe_view_manager_current">
	<? include('../../common/title_bar.php');?>
	<div class="oe_view_manager_body">
		<div class="oe_view_manager_view_list"></div>
		<div class="oe_view_manager_view_form">
			<div style="opacity: 1;" class="oe_formview oe_view oe_form_editable">
				<div class="oe_form_buttons"></div>
				<div class="oe_form_sidebar"></div>
				<div class="oe_form_pager"></div>
				<div class="oe_form_container">
					<div class="oe_form">
						<div class="">
							<div class="oe_form_sheetbg" style="min-height:10px;">
								<div class="oe_form_sheet oe_form_sheet_width">
									<div class="oe_view_manager_view_list">
										<div class="oe_list oe_view">

<form action="" method="post" id="user-access-form">
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td width="10%" height="35" colspan="3" align="right"><strong>Employee ID :</strong></td>
    <td><strong>
	<input name="<?=$unique?>" id="<?=$unique?>" value="<?=$$unique?>" type="hidden" />
	<input name="entry_by" id="entry_by" value="<?=$_SESSION['user']['id']?>" type="hidden" />
	<input name="group_id" id="group_id" value="<?=$selected_group_id?>" type="hidden" />
	<input name="user_name" id="user_name" value="<?=$selected_user_name?>" type="hidden" />
	<input name="entry_at" id="entry_at" value="<?=date('Y-m-d H:i:s');?>" type="hidden" />
	<input name="status" id="status" value="" type="hidden" />
      <input type="text" name="emp_id" id="emp_id" style="width:200px;" value="<?=($_POST['emp_id']!='')?$_POST['emp_id']:'';?>" required class="form-control"/>
    </strong></td>
    </tr>
  <tr>
    <td height="35" colspan="3" align="right" valign="top"><strong>Selected Employee :</strong></td>
    <td>
		<div id="employee_preview" style="display:<?=$employee_access_info ? 'block' : 'none'?>; border:1px solid #d7d7d7; padding:10px; border-radius:4px; max-width:520px;">
			<div style="display:flex; align-items:flex-start; gap:12px;">
				<div style="width:100px; text-align:center;">
					<img id="employee_picture" src="<?=$employee_access_info ? $employee_access_info->picture_url : ''?>" alt="Employee Picture" style="width:90px; height:110px; border:1px solid #ccc; object-fit:cover; <?=$employee_access_info && $employee_access_info->picture_url != '' ? '' : 'display:none;'?>" />
					<div id="employee_picture_empty" style="<?=$employee_access_info && $employee_access_info->picture_url != '' ? 'display:none;' : ''?>">No picture</div>
				</div>
				<div style="line-height:1.8;">
					<div><strong>Name:</strong> <span id="employee_name_view"><?=$employee_access_info ? $employee_access_info->employee_name : ''?></span></div>
					<div><strong>ID:</strong> <span id="employee_id_view"><?=$employee_access_info ? $employee_access_info->emp_id : ''?></span></div>
					<div><strong>Department:</strong> <span id="employee_department_view"><?=$employee_access_info ? $employee_access_info->department : ''?></span></div>
					<div><strong>Designation:</strong> <span id="employee_designation_view"><?=$employee_access_info ? $employee_access_info->designation : ''?></span></div>
					<div><strong>Group:</strong> <span id="employee_group_view"><?=$employee_access_info ? $employee_access_info->group_name : ''?></span></div>
				</div>
			</div>
		</div>
		<div id="employee_fetch_status" style="margin-top:6px; color:#A00000;"></div>
	</td>
  </tr>
  <tr>
    <td height="35" colspan="3" align="right"><strong>Password:</strong></td>
    <td><strong>
      <input type="password" name="password" id="password" style="width:200px;" required="required" class="form-control" />
    </strong></td>
  </tr>
  <tr>
    <td height="35" colspan="4"><div align="center">
      <input name="search" type="submit" id="search" value="Create" class="btn1 btn1-bg-submit" />
    </div></td>
    </tr>
</table>
</form>

<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
<tr><td height="35" colspan="3" align="right">&nbsp;</td><td>&nbsp;</td></tr>
<tr><td height="35" colspan="3" align="right">&nbsp;</td><td>&nbsp;</td></tr>
<tr><td height="35" colspan="3" align="right">&nbsp;</td><td>&nbsp;</td></tr>

<form method="post" action="">
<tr><td height="35" colspan="3" align="right">Code</td>
    <td><input type="text" name="emp_id_update" style="width:200px;" class="form-control"/></td>
</tr>
<tr><td height="35" colspan="3" align="right">Password</td><td><input type="text" name="password_update" style="width:200px;" class="form-control"/></td></tr>
<tr><td scope="row">&nbsp;</td><td><input name="update" type="submit" value="Update" class="btn1 btn1-bg-update" /></td></tr>
</form>

<tr><td height="35" colspan="3" align="right">&nbsp;</td><td>&nbsp;</td></tr>
<tr><td height="35" colspan="3" align="right">&nbsp;</td><td>&nbsp;</td></tr>
<tr><td height="35" colspan="3" align="right">&nbsp;</td><td>&nbsp;</td></tr>

<form method="post" action="">
<tr>
    <td height="35" align="right"><strong>Employee ID :</strong></td>
    <td colspan="2"><strong><input type="text" name="emp_id2" id="emp_id2" style="width:200px;" value="<?=($_POST['emp_id2']!='')?$_POST['emp_id2']:'';?>" class="form-control"/></strong></td>
	<td height="35"><input name="search2" type="submit" id="search2" value="SEARCH" class="btn1 btn1-bg-submit" /></td>
</tr>
</table>

<?
if(isset($_POST['search2']) && (int)$_POST['emp_id2'] > 0){
	$id = (int)$_POST['emp_id2'];
	$res = "select 
a.emp_id, a.emp_id, a.user_name, a.password, u.group_name 
from hrm_user_access a, user_group u 
where 
a.group_id=u.id 
and a.emp_id =".$id;
	echo $crud->link_report($res,$link);
}
?>
</form>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="oe_chatter"><div class="oe_followers oe_form_invisible"><div class="oe_follower_list"></div></div></div>
				</div>
			</div>
		</div>
	</div>
</div>

<?
require_once "../../../assets/template/layout.bottom.php";
?>
