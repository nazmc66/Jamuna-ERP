<?php
session_start();
ob_start();
 require_once "../../../assets/support/inc.all.php";

// ::::: Edit This Section ::::: 

$title='User Management';			// Page Name and Page Title
$page="show_all_users.php";		// Show All button target page
$root='main';

$table='user_activity_management';		// Database Table Name Mainly related to this page
$unique='user_id';			// Primary Key of this Database table
$shown='username';				// For a New or Edit Data a must have data field

// ::::: End Edit Section :::::

//if(isset($_GET['proj_code'])) $proj_code=$_GET[$proj_code];
$crud      =new crud($table);

$$unique = $_GET[$unique];
if(isset($_POST[$shown]))
{
$$unique = $_POST[$unique];

if(isset($_POST['insert']))
{		
$proj_id			= $_SESSION['proj_id'];
$now				= time();


$crud->insert();
$type=1;
$msg='New Entry Successfully Inserted.';
unset($_POST);
unset($$unique);
}


//for Modify..................................

if(isset($_POST['update']))
{

		$crud->update($unique);
		$type=1;
		$msg='Successfully Updated.';
}
//for Delete..................................

if(isset($_POST['delete']))
{		$condition=$unique."=".$$unique;		$crud->delete($condition);
		unset($$unique);
		$type=1;
		$msg='Successfully Deleted.';
}
}

if(isset($$unique))
{
$condition=$unique."=".$$unique;
$data=db_fetch_object($table,$condition);
while (list($key, $value)=each($data))
{ $$key=$value;}
}
if(!isset($$unique)) $$unique=db_last_insert_id($table,$unique);

function crm_dashboard_scalar($sql, $field = 'total', $default = 0)
{
    $query = @mysql_query($sql);
    if (!$query) {
        return $default;
    }

    $row = mysql_fetch_assoc($query);
    if (!$row || !isset($row[$field])) {
        return $default;
    }

    return (float) $row[$field];
}

function crm_dashboard_pairs($sql, $labelField = 'label', $valueField = 'total', $fallbackLabel = 'No Data')
{
    $labels = array();
    $values = array();
    $query = @mysql_query($sql);

    if ($query) {
        while ($row = mysql_fetch_assoc($query)) {
            $label = trim((string) $row[$labelField]);
            $labels[] = $label !== '' ? $label : $fallbackLabel;
            $values[] = (float) $row[$valueField];
        }
    }

    if (empty($labels)) {
        $labels[] = $fallbackLabel;
        $values[] = 0;
    }

    return array('labels' => $labels, 'values' => $values);
}

function crm_dashboard_monthly_counts($table, $dateField, $months = 6, $condition = '1')
{
    $labels = array();
    $keys = array();
    $values = array();

    for ($i = $months - 1; $i >= 0; $i--) {
        $monthStamp = strtotime(date('Y-m-01') . ' -' . $i . ' month');
        $key = date('Y-m', $monthStamp);
        $keys[] = $key;
        $labels[] = date('M', $monthStamp);
        $values[$key] = 0;
    }

    $startDate = $keys[0] . '-01';
    $sql = "SELECT DATE_FORMAT($dateField, '%Y-%m') AS ym, COUNT(*) AS total
            FROM $table
            WHERE $condition AND $dateField IS NOT NULL AND $dateField <> '' AND DATE($dateField) >= '$startDate'
            GROUP BY DATE_FORMAT($dateField, '%Y-%m')";
    $query = @mysql_query($sql);

    if ($query) {
        while ($row = mysql_fetch_assoc($query)) {
            if (isset($values[$row['ym']])) {
                $values[$row['ym']] = (float) $row['total'];
            }
        }
    }

    return array('labels' => $labels, 'values' => array_values($values));
}

$leadCount = crm_dashboard_scalar("SELECT COUNT(*) AS total FROM crm_project_lead");
$customerCount = crm_dashboard_scalar("SELECT COUNT(*) AS total FROM crm_customer_info");
$activityCount = crm_dashboard_scalar("SELECT COUNT(*) AS total FROM crm_lead_activity");
$taskCount = crm_dashboard_scalar("SELECT COUNT(*) AS total FROM crm_comunication");

$leadMonthly = crm_dashboard_monthly_counts('crm_project_lead', 'entry_at');
$taskMonthly = crm_dashboard_monthly_counts('crm_comunication', 'c_date');
$activityMonthly = crm_dashboard_monthly_counts('crm_lead_activity', 'entry_at');

$leadStatusBreakdown = crm_dashboard_pairs("
    SELECT COALESCE(s.status, 'Undefined') AS label, COUNT(*) AS total
    FROM crm_project_lead l
    LEFT JOIN crm_lead_status s ON s.id = l.status
    GROUP BY label
    ORDER BY total DESC
    LIMIT 5
");

$productBreakdown = crm_dashboard_pairs("
    SELECT COALESCE(p.products, 'Unassigned') AS label, COUNT(*) AS total
    FROM crm_project_lead l
    LEFT JOIN crm_lead_products p ON p.id = l.product
    GROUP BY label
    ORDER BY total DESC
    LIMIT 4
");

$activityBreakdown = crm_dashboard_pairs("
    SELECT COALESCE(activity_type, 'Unknown') AS label, COUNT(*) AS total
    FROM crm_lead_activity
    GROUP BY label
    ORDER BY total DESC
    LIMIT 4
");

$communicationStatusBreakdown = crm_dashboard_pairs("
    SELECT COALESCE(s.status, 'Unspecified') AS label, COUNT(*) AS total
    FROM crm_comunication c
    LEFT JOIN crm_lead_status s ON s.id = c.lead_status
    GROUP BY label
    ORDER BY total DESC
    LIMIT 5
");

$assignedLeadBreakdown = crm_dashboard_pairs("
    SELECT COALESCE(p.PBI_NAME, CONCAT('ID-', l.assign_person), 'Unassigned') AS label, COUNT(*) AS total
    FROM crm_project_lead l
    LEFT JOIN personnel_basic_info p ON p.PBI_ID = l.assign_person
    GROUP BY label
    ORDER BY total DESC
    LIMIT 5
");

$organizationBreakdown = crm_dashboard_pairs("
    SELECT COALESCE(o.name, 'Unknown') AS label, COUNT(*) AS total
    FROM crm_project_lead l
    LEFT JOIN crm_project_org o ON o.id = l.organization
    GROUP BY label
    ORDER BY total DESC
    LIMIT 5
");

$pipelineBreakdown = crm_dashboard_pairs("
    SELECT COALESCE(s.status, 'Undefined') AS label, COUNT(*) AS total
    FROM crm_project_lead l
    LEFT JOIN crm_lead_status s ON s.id = l.status
    GROUP BY label
    ORDER BY total DESC
    LIMIT 5
");

$activityRadarLabels = array('Call', 'Visit', 'Meeting', 'Email', 'Demo', 'Other');
$activityRadarValues = array();
foreach ($activityRadarLabels as $activityLabel) {
    if ($activityLabel === 'Other') {
        $activityRadarValues[] = crm_dashboard_scalar("SELECT COUNT(*) AS total FROM crm_lead_activity WHERE activity_type NOT IN ('Call','Visit','Meeting','Email','Demo')");
    } else {
        $activityRadarValues[] = crm_dashboard_scalar("SELECT COUNT(*) AS total FROM crm_lead_activity WHERE activity_type='" . mysql_real_escape_string($activityLabel) . "'");
    }
}

$conversionRate = ($leadCount > 0) ? min(100, round(($customerCount / $leadCount) * 100, 2)) : 0;
$conversionRemaining = max(0, 100 - $conversionRate);
?>
<form action="" method="post">
<div class="oe_view_manager oe_view_manager_current">
        
    <? include('../../common/title_bar.php');?>
        <div class="oe_view_manager_body">
            
                <div  class="oe_view_manager_view_list"></div>
            
                <div class="oe_view_manager_view_form"><div style="opacity: 1;" class="oe_formview oe_view oe_form_editable">
        <div class="oe_form_buttons"></div>
        <div class="oe_form_sidebar"></div>
        <div class="oe_form_pager"></div>
        <div class="oe_form_container"><div class="oe_form">
          <div class="">
    <? include('../../common/input_bar.php');?>
<div class="oe_form_sheetbg">
        <div class="oe_form_sheet oe_form_sheet_width">
        <h1><label for="oe-field-input-27" title="" class=" oe_form_label oe_align_right">
        <?=$title?>
    </label><span class="oe_form_field oe_form_field_char oe_inline">
        
        
            <span class="oe_form_char_content"></span>
        
    </span></h1><table class="oe_form_group " border="0" cellpadding="0" cellspacing="0"><tbody><tr class="oe_form_group_row"><td colspan="1" class="oe_form_group_cell" width="50%"><table class="oe_form_group " border="0" cellpadding="0" cellspacing="0"><tbody>
                <tr class="oe_form_group_row">
                  <td colspan="1" class="oe_form_group_cell oe_form_group_cell_label">Full Name :</td>
                  <td colspan="1" class="oe_form_group_cell"><input name="<?=$unique?>" id="<?=$unique?>" value="<?=$$unique?>" type="hidden" />
                    <input name="fname" type="text" id="fname" value="<?=$fname?>" /></td>
                </tr>
                <tr class="oe_form_group_row">
                  <td colspan="1" class="oe_form_group_cell oe_form_group_cell_label"><label>Mobile No:</label></td>
                  <td colspan="1" class="oe_form_group_cell"><input name="mobile" type="text" id="mobile" value="<?=$mobile?>" /></td>
                </tr>
                <tr class="oe_form_group_row">
                  <td width="1%" colspan="1" class="oe_form_group_cell oe_form_group_cell_label"><label>Designation:</label></td>
                  <td width="99%" colspan="1" class="oe_form_group_cell"><input name="designation" type="text" id="designation" value="<?=$designation?>" /></td>
                </tr>
                </tbody></table></td><td colspan="1" class="oe_form_group_cell oe_group_right" width="50%"><table class="oe_form_group " border="0" cellpadding="0" cellspacing="0"><tbody><tr class="oe_form_group_row"><td colspan="1" class="oe_form_group_cell oe_form_group_cell_label" width="1%"><label>User Type:</label></td><td colspan="1" class="oe_form_group_cell" width="99%"><select name="level">
      <? foreign_relation('user_type','user_level','user_type_name_show',$level);?>
    </select></td></tr><tr class="oe_form_group_row"><td colspan="1" class="oe_form_group_cell oe_form_group_cell_label" width="1%"><label>UserName:</label></td><td colspan="1" class="oe_form_group_cell" width="99%"><span class="oe_form_field oe_datepicker_root oe_form_field_date"><span>
        
        <input value="" id="dp1358603602645" class="oe_datepicker_container hasDatepicker" disabled="disabled" style="display: none;" type="text">
        <input name="username" type="text" id="username" value="<?=$username?>" />
    </span></span></td></tr><tr class="oe_form_group_row"><td colspan="1" class="oe_form_group_cell oe_form_group_cell_label" width="1%"><label>Password:</label></td><td colspan="1" class="oe_form_group_cell" width="99%"><input name="password" type="text" id="password" value="<?=$password?>" /></td></tr></tbody></table></td></tr></tbody></table></div>
    </div>
    <div class="oe_chatter"><div class="oe_followers oe_form_invisible">
      <div class="oe_follower_list"></div>
    </div><div style="display: none;" class="oe_record_thread">
        <div class="oe_mail-placeholder">
        </div>
    </div></div></div></div></div>
    </div></div>
            
        </div>
    </div>
</form>

<div class="">
            
            
            
            <div class="row">
                      <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats">
                          <div class="icon"><i class="fa fa-caret-square-o-right"></i>
                          </div>
                          <div class="count"><?=number_format($leadCount)?></div>

                          <h3>Total Leads</h3>
                          <p>Live count from CRM lead records.</p>
                        </div>
                      </div>
                      <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats">
                          <div class="icon"><i class="fa fa-comments-o"></i>
                          </div>
                          <div class="count"><?=number_format($customerCount)?></div>

                          <h3>Total Customers</h3>
                          <p>Live count from CRM customer records.</p>
                        </div>
                      </div>
                      <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats">
                          <div class="icon"><i class="fa fa-sort-amount-desc"></i>
                          </div>
                          <div class="count"><?=number_format($activityCount)?></div>

                          <h3>Lead Activities</h3>
                          <p>Calls, visits, meetings and other actions.</p>
                        </div>
                      </div>
                      <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="tile-stats">
                          <div class="icon"><i class="fa fa-check-square-o"></i>
                          </div>
                          <div class="count"><?=number_format($taskCount)?></div>

                          <h3>Task Entries</h3>
                          <p>Daily CRM communication/task records.</p>
                        </div>
                      </div>
                    </div>
            
            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-8 col-sm-8 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Lead vs Task Trend</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="mainb" style="height:350px;"></div>

                  </div>
                </div>
              </div>

              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Lead Status Mix</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_mini_pie" style="height:350px;"></div>

                  </div>
                </div>
              </div>


              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Leads by Product</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_pie" style="height:350px;"></div>

                  </div>
                </div>
              </div>

              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Activity Type Share</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_pie2" style="height:350px;"></div>

                  </div>
                </div>
              </div>

              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Task Status Mix</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_donut" style="height:350px;"></div>

                  </div>
                </div>
              </div>


              <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Assigned vs Activity Bubble</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_scatter" style="height:350px;"></div>

                  </div>
                </div>
              </div>

              <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Activity Trend</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_line" style="height:350px;"></div>

                  </div>
                </div>
              </div>

              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Top Assigned Leads</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_bar_horizontal" style="height:370px;"></div>

                  </div>
                </div>
              </div>

              <div class="col-md-8 col-sm-8 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Organization Coverage</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_world_map" style="height:370px;"></div>

                  </div>
                </div>
              </div>


              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Pipeline Status</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_pyramid" style="min-height:200px;"></div>
                  
                  </div>
                </div>
              </div>

              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Activity Radar</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div id="echart_sonar" style="height:370px;"></div>

                  </div>
                </div>
              </div>


              <div class="col-md-4 col-sm-4 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Lead Conversion Rate</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="#">Settings 1</a>
                          </li>
                          <li><a href="#">Settings 2</a>
                          </li>
                        </ul>
                      </li>
                      <li><a class="close-link"><i class="fa fa-close"></i></a>
                      </li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <div id="echart_gauge" style="height:370px;"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

<script type="text/javascript" src="../../../assets/js/chart.js"></script>
<script type="text/javascript">
var crmDashboardData = {
    leadMonthlyLabels: <?=json_encode($leadMonthly['labels'])?>,
    leadMonthlyValues: <?=json_encode($leadMonthly['values'])?>,
    taskMonthlyValues: <?=json_encode($taskMonthly['values'])?>,
    activityMonthlyValues: <?=json_encode($activityMonthly['values'])?>,
    leadStatusLabels: <?=json_encode($leadStatusBreakdown['labels'])?>,
    leadStatusValues: <?=json_encode($leadStatusBreakdown['values'])?>,
    productLabels: <?=json_encode($productBreakdown['labels'])?>,
    productValues: <?=json_encode($productBreakdown['values'])?>,
    activityLabels: <?=json_encode($activityBreakdown['labels'])?>,
    activityValues: <?=json_encode($activityBreakdown['values'])?>,
    communicationStatusLabels: <?=json_encode($communicationStatusBreakdown['labels'])?>,
    communicationStatusValues: <?=json_encode($communicationStatusBreakdown['values'])?>,
    assignedLabels: <?=json_encode($assignedLeadBreakdown['labels'])?>,
    assignedValues: <?=json_encode($assignedLeadBreakdown['values'])?>,
    organizationLabels: <?=json_encode($organizationBreakdown['labels'])?>,
    organizationValues: <?=json_encode($organizationBreakdown['values'])?>,
    pipelineLabels: <?=json_encode($pipelineBreakdown['labels'])?>,
    pipelineValues: <?=json_encode($pipelineBreakdown['values'])?>,
    activityRadarLabels: <?=json_encode($activityRadarLabels)?>,
    activityRadarValues: <?=json_encode($activityRadarValues)?>,
    conversionRate: <?=json_encode($conversionRate)?>,
    conversionRemaining: <?=json_encode($conversionRemaining)?>
};

(function () {
    if (typeof Chart === 'undefined') {
        return;
    }

    function renderChart(holderId, type, config) {
        var holder = document.getElementById(holderId);
        if (!holder) {
            return;
        }

        holder.innerHTML = '<canvas id="' + holderId + '_canvas"></canvas>';
        var canvas = document.getElementById(holderId + '_canvas');
        if (!canvas) {
            return;
        }

        new Chart(canvas, {
            type: type,
            data: config.data,
            options: config.options || {}
        });
    }

    renderChart('mainb', 'bar', {
        data: {
            labels: crmDashboardData.leadMonthlyLabels,
            datasets: [{
                label: 'Leads',
                backgroundColor: 'rgba(54, 162, 235, 0.65)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                data: crmDashboardData.leadMonthlyValues
            }, {
                label: 'Tasks',
                backgroundColor: 'rgba(255, 99, 132, 0.55)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
                data: crmDashboardData.taskMonthlyValues
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_mini_pie', 'polarArea', {
        data: {
            labels: crmDashboardData.leadStatusLabels,
            datasets: [{
                data: crmDashboardData.leadStatusValues,
                backgroundColor: ['#FF6384', '#4BC0C0', '#FFCE56', '#E7E9ED', '#36A2EB']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_pie', 'pie', {
        data: {
            labels: crmDashboardData.productLabels,
            datasets: [{
                data: crmDashboardData.productValues,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_pie2', 'doughnut', {
        data: {
            labels: crmDashboardData.activityLabels,
            datasets: [{
                data: crmDashboardData.activityValues,
                backgroundColor: ['#845EC2', '#00C9A7', '#FFC75F', '#F9F871']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_donut', 'doughnut', {
        data: {
            labels: crmDashboardData.communicationStatusLabels,
            datasets: [{
                data: crmDashboardData.communicationStatusValues,
                backgroundColor: ['#2C73D2', '#008E9B', '#B39CD0']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_scatter', 'bubble', {
        data: {
            datasets: [{
                label: 'Leads',
                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                data: crmDashboardData.assignedLabels.map(function(label, index) {
                    return {
                        x: index + 1,
                        y: crmDashboardData.assignedValues[index],
                        r: Math.max(6, crmDashboardData.assignedValues[index])
                    };
                })
            }, {
                label: 'Activities',
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                data: crmDashboardData.activityLabels.map(function(label, index) {
                    return {
                        x: index + 1,
                        y: crmDashboardData.activityValues[index],
                        r: Math.max(6, crmDashboardData.activityValues[index])
                    };
                })
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_line', 'line', {
        data: {
            labels: crmDashboardData.leadMonthlyLabels,
            datasets: [{
                label: 'Activities',
                fill: false,
                lineTension: 0.25,
                backgroundColor: 'rgba(75, 192, 192, 0.4)',
                borderColor: 'rgba(75, 192, 192, 1)',
                pointBackgroundColor: '#fff',
                pointBorderColor: 'rgba(75, 192, 192, 1)',
                data: crmDashboardData.activityMonthlyValues
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_bar_horizontal', 'horizontalBar', {
        data: {
            labels: crmDashboardData.assignedLabels,
            datasets: [{
                label: 'Assigned Leads',
                backgroundColor: ['#4D8076', '#FF8066', '#FFBB28', '#A28FD0', '#5DA5DA'],
                data: crmDashboardData.assignedValues
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_world_map', 'radar', {
        data: {
            labels: crmDashboardData.organizationLabels,
            datasets: [{
                label: 'Organizations',
                backgroundColor: 'rgba(179, 181, 198, 0.2)',
                borderColor: 'rgba(179, 181, 198, 1)',
                pointBackgroundColor: 'rgba(179, 181, 198, 1)',
                data: crmDashboardData.organizationValues
            }, {
                label: 'Statuses',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                data: crmDashboardData.leadStatusValues.slice(0, crmDashboardData.organizationLabels.length)
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_pyramid', 'bar', {
        data: {
            labels: crmDashboardData.pipelineLabels,
            datasets: [{
                label: 'Pipeline',
                backgroundColor: '#7A77FF',
                data: crmDashboardData.pipelineValues
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false }
        }
    });

    renderChart('echart_sonar', 'radar', {
        data: {
            labels: crmDashboardData.activityRadarLabels,
            datasets: [{
                label: 'Current',
                backgroundColor: 'rgba(0, 201, 167, 0.2)',
                borderColor: 'rgba(0, 201, 167, 1)',
                pointBackgroundColor: 'rgba(0, 201, 167, 1)',
                data: crmDashboardData.activityRadarValues
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    renderChart('echart_gauge', 'doughnut', {
        data: {
            labels: ['Achieved', 'Remaining'],
            datasets: [{
                data: [crmDashboardData.conversionRate, crmDashboardData.conversionRemaining],
                backgroundColor: ['#00C853', '#E0E0E0'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            circumference: Math.PI,
            rotation: Math.PI,
            legend: { position: 'bottom' }
        }
    });
})();
</script>


<?
$main_content=ob_get_contents();
ob_end_clean();
include ("../../template/main_layout.php");
?>
