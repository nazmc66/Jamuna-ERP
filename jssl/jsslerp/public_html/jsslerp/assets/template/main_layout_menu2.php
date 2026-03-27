<?  
$cid = explode('.', $_SERVER['HTTP_HOST'])[0];
 if($cid == 'rahimgroup'){ ?>
	<style>
		.logo-menu-cid-class{
			width: 55%;
			height: 60px;
		}
	</style>
 
 <? } elseif($cid == 'visionfin'){?>
 	<style>
		.logo-menu-cid-class{
			width: 35%;
			height: 60px;
		}
	</style>
 <? } else{ ?>
	<style>
		.logo-menu-cid-class{
			width: 65%;
			height: 50px;
		}
	</style>
<? } ?>
<style>
    .module-menu-search-wrap{
        position: relative;
        margin: 10px 12px 14px;
    }

    .module-menu-search{
        width: 100%;
        border: 1px solid #e1dff0;
        border-radius: 7px;
        height: 34px;
        padding: 6px 34px 6px 12px;
        background: #ffffff;
        color: #4d4568;
        font-size: 13px;
        box-shadow: inset 0 1px 2px rgba(28, 22, 56, 0.05);
    }

    .module-menu-search:focus{
        outline: none;
        border-color: #9c55ff;
        box-shadow: 0 0 0 3px rgba(156, 85, 255, 0.12);
    }

    .module-menu-search-icon{
        position: absolute;
        top: 50%;
        right: 11px;
        transform: translateY(-50%);
        color: #8b55d8;
        pointer-events: none;
        font-size: 13px;
    }
</style>


<?
$mod_id = isset($_SESSION['mod']) ? (int) $_SESSION['mod'] : 0;
$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';

if (preg_match('#/([a-z0-9_]+_mod(?:_[a-z0-9_]+)?)/#i', $requestUri, $moduleMatches)) {
    $currentModuleFolder = mysql_real_escape_string($moduleMatches[1]);
    $currentModuleQuery = mysql_query("select id, module_name from user_module_manage where module_link like '%" . $currentModuleFolder . "%' order by id asc limit 1");
    if ($currentModuleQuery && mysql_num_rows($currentModuleQuery) > 0) {
        $currentModule = mysql_fetch_object($currentModuleQuery);
        $mod_id = isset($currentModule->id) ? (int) $currentModule->id : $mod_id;
        if ($mod_id > 0) {
            $_SESSION['mod'] = $mod_id;
        }
    }
}

$mod_name = ($mod_id > 0) ? find_a_field('user_module_manage', 'module_name', 'id=' . $mod_id) : '';
$projectLogoId = isset($_SESSION['proj_id']) ? trim($_SESSION['proj_id']) : '';
$groupLogoId = isset($_SESSION['user']['group']) ? trim($_SESSION['user']['group']) : '';
$moduleLogoPath = '../../../logo/default.png';
$projectLogoPath = '../../../logo/' . $projectLogoId . '.png';
$groupLogoPath = '../../../logo/' . $groupLogoId . '.png';

if ($projectLogoId !== '' && file_exists($projectLogoPath)) {
    $moduleLogoPath = $projectLogoPath;
} elseif ($groupLogoId !== '' && file_exists($groupLogoPath)) {
    $moduleLogoPath = $groupLogoPath;
} elseif (file_exists('../../../logo/clouderplogo.png')) {
    $moduleLogoPath = '../../../logo/clouderplogo.png';
}

$user_level =  $_SESSION['user']['level'];
$user_id    =  $_SESSION['user']['id'];

function build_sidebar_menu_href($folderName, $pageLink){
    $folderName = str_replace('\\', '/', trim((string)$folderName));
    $pageLink = str_replace('\\', '/', trim((string)$pageLink));
    $rawPath = trim($folderName.'/'.$pageLink, '/');

    if ($rawPath === '') {
        return '#';
    }

    if (preg_match('#^https?://#i', $rawPath)) {
        return $rawPath;
    }

    $rawPath = preg_replace('#^[.\/]+#', '', $rawPath);
    $rawPath = preg_replace('#^.*?/jsslerp/#', '', $rawPath);
    $rawPath = preg_replace('#^(public_html/jsslerp/)+#', '', $rawPath);
    $rawPath = preg_replace('#^(public_html/pages/)+#', '', $rawPath);
    $rawPath = preg_replace('#^(jsslerp/)+#', '', $rawPath);
    $rawPath = preg_replace('#^public_html/#', '', $rawPath);
    $rawPath = preg_replace('#^(pages/)+#', '', $rawPath);
    $rawPath = preg_replace('#/+#', '/', $rawPath);
    $rawPath = trim($rawPath, '/');

    $scriptFile = isset($_SERVER['SCRIPT_FILENAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']) : '';
    $scriptDir = $scriptFile !== '' ? dirname($scriptFile) : '';
    $webScript = isset($_SERVER['PHP_SELF']) ? str_replace('\\', '/', $_SERVER['PHP_SELF']) : '';
    $appRoot = str_replace('\\', '/', dirname(__DIR__, 2));
    $moduleFolder = '';
    $webRoot = '';

    if ($scriptFile !== '' && preg_match('#/jsslerp/([^/]+)/#', $scriptFile, $matches)) {
        $moduleFolder = isset($matches[1]) ? trim($matches[1]) : '';
    }

    if ($webScript !== '') {
        $normalizedWebScript = str_replace('\\', '/', $webScript);
        $marker = '/jsslerp/';
        $lastMarkerPos = strrpos($normalizedWebScript, $marker);
        if ($lastMarkerPos !== false) {
            $webRoot = substr($normalizedWebScript, 0, $lastMarkerPos + strlen('/jsslerp'));
            $webRoot = rtrim($webRoot, '/');
        }
    }

    $legacyMappings = array(
        'setup/user_access_control.php' => '/user_mod/pages/setup/user_access_control.php',
        'setup/kpi_set.php' => '/user_mod/pages/setup/kpi_set.php',
        'setup/add_week.php' => '/user_mod/pages/setup/add_week.php',
        'kpi/kpi_view.php' => '/user_mod/pages/kpi/kpi_view.php',
        'pa/pa_view.php' => '/user_mod/pages/pa/pa_view.php',
        'sec_mod/setup_region.php' => '/sec_mod/setup_region.php',
    );
    $legacyKey = $rawPath;
    if ($webRoot !== '' && isset($legacyMappings[$legacyKey])) {
        return $webRoot.$legacyMappings[$legacyKey];
    }

    $candidates = array();
    if ($moduleFolder !== '') {
        $candidates[] = array(
            'file' => $appRoot.'/'.$moduleFolder.'/'.$rawPath,
            'href' => $webRoot !== '' ? $webRoot.'/'.$moduleFolder.'/'.$rawPath : '../../../'.$moduleFolder.'/'.$rawPath
        );
        $candidates[] = array(
            'file' => $appRoot.'/'.$moduleFolder.'/pages/'.$rawPath,
            'href' => $webRoot !== '' ? $webRoot.'/'.$moduleFolder.'/pages/'.$rawPath : '../../../'.$moduleFolder.'/pages/'.$rawPath
        );
    }
    $candidates[] = array(
        'file' => $appRoot.'/'.$rawPath,
        'href' => $webRoot !== '' ? $webRoot.'/'.$rawPath : '../../../'.$rawPath
    );

    foreach ($candidates as $candidate) {
        if (!empty($candidate['file']) && file_exists($candidate['file'])) {
            return $candidate['href'];
        }
    }

    if ($webRoot !== '') {
        if ($moduleFolder !== '' && strpos($rawPath, 'pages/') === 0) {
            return $webRoot.'/'.$moduleFolder.'/'.$rawPath;
        }
        return $webRoot.'/'.$rawPath;
    }

    return '../'.$rawPath;
}

//load_menu($mod_id,$mod_name,$user_id);

function load_menu2($mod_id,$mod_name,$user_id){
    $currentScript = isset($_SERVER['PHP_SELF']) ? str_replace('\\', '/', $_SERVER['PHP_SELF']) : '';
    $currentFolderModule = '';
    $webRoot = '';
    $misDashboardModuleId = function_exists('resolve_mis_module_id') ? resolve_mis_module_id() : 10;
    $misDashboardHref = function_exists('resolve_mis_dashboard_href')
        ? resolve_mis_dashboard_href('inventory/home.php')
        : '/mis_mod/pages/inventory/home.php?mod_id='.$misDashboardModuleId;
    $isMisDashboardContext = $currentScript !== '' && strpos($currentScript, '/mis_mod/') !== false;
    if (preg_match('#/jsslerp/([^/]+)/#', $currentScript, $matches)) {
        $currentFolderModule = isset($matches[1]) ? trim($matches[1]) : '';
    }
    $isUserManagementContext = $currentFolderModule === 'user_mod';
    if ($currentScript !== '') {
        $marker = '/jsslerp/';
        $lastMarkerPos = strrpos($currentScript, $marker);
        if ($lastMarkerPos !== false) {
            $webRoot = rtrim(substr($currentScript, 0, $lastMarkerPos + strlen('/jsslerp')), '/');
        }
    }

    $resolvedCurrentModuleId = (int)$mod_id;
    if ($currentFolderModule !== '') {
        $currentFolderSql = "select id,module_name,module_link,module_description,module_menu_icon from user_module_manage where module_link like '".mysql_real_escape_string($currentFolderModule.'/%')."' order by id limit 1";
        $currentFolderQuery = mysql_query($currentFolderSql);
        $currentFolderData = $currentFolderQuery ? mysql_fetch_object($currentFolderQuery) : false;
        if ($currentFolderData && isset($currentFolderData->id) && (int)$currentFolderData->id > 0) {
            $resolvedCurrentModuleId = (int)$currentFolderData->id;
        }
    }
    if ($isMisDashboardContext) {
        $resolvedCurrentModuleId = $misDashboardModuleId;
    }

    $currentModuleSql = "select id,module_name,module_link,module_description,module_menu_icon from user_module_manage where id=".$resolvedCurrentModuleId." limit 1";
    $currentModuleQuery = mysql_query($currentModuleSql);
    $currentModule = $currentModuleQuery ? mysql_fetch_object($currentModuleQuery) : false;
    $currentModuleName = $currentModule && isset($currentModule->module_name) ? $currentModule->module_name : $mod_name;
    $currentModuleDesc = $currentModule && isset($currentModule->module_description) ? $currentModule->module_description : '';
    $currentModuleLink = $currentModule && isset($currentModule->module_link) ? $currentModule->module_link : '';
    $currentModuleHref = $currentModuleLink !== '' ? '../../../'.$currentModuleLink.'?mod_id='.$resolvedCurrentModuleId : '#';

    if ($isMisDashboardContext || $isUserManagementContext) {
        $currentModuleHref = ($webRoot !== '' ? $webRoot : '').$misDashboardHref;
    }
    ?>
    
                    <style type="text/css">
                        .page_title{
                            border: solid .1rem #dfdfdf;
                            border-radius: 5px;
                            margin-bottom: 10px;
                            background: transparent;
                            border: none;
                            float: left;
                            top: 3px;
                            margin-bottom: 15px;
                        }

                        .breadcrumb {
                            background-color: transparent;
                            border: none;
                            padding: 9px 13px;
                            margin-bottom: 0px;
                            padding-left: 0;
                            padding-bottom: 0;
                        }

                        .ol {
                            list-style-position: outside;
                            padding-left: 22px;
                        }


                        ol, ul {
                            margin-top: 0;
                            margin-bottom: 10px;
                        }


                        * {
                            -webkit-box-sizing: border-box;
                            -moz-box-sizing: border-box;
                            box-sizing: border-box;
                        }

                        ol {
                            display: block;
                            list-style-type: decimal;
                            margin-block-start: 1em;
                            margin-block-end: 1em;
                            margin-inline-start: 0px;
                            margin-inline-end: 0px;
                            padding-inline-start: 40px;
                        }

                        .sidebar::before, .off-canvas-sidebar nav .navbar-collapse::before{
                            height:auto!important;
                        }

                        @media only screen and  (max-width: 1023px) {
                            .main_content
                            {
                                position: relative;
                                float: left;
                                width: 100%;
                            }
                            .sidebar{width:50%;}
                        }



                        @media only screen and  (max-width: 3000px) {
                            .main_content{
                                position: relative;
                                float:right;
                                width: 82%;
                            }
                            .sidebar{width:18%;}
                        }

                        .sidebar::-webkit-scrollbar {
                            width: .2em;
                            height: .0em;
                        }


                        .sidebar::-webkit-scrollbar-track {
                            box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
                        }

                        /*.sidebar::-webkit-scrollbar-thumb {*/
                        /*background-color: green;*/
                        /*outline: 1px solid slategrey;*/
                        /*}*/


                        .sidebar{
                            height:100%;
                            overflow:scroll;
                            scrollbar-width: none;
                        }

                        .main_content{
                            position: relative; float: right;
                        }

                        #collapse_sidebar{
                            display: none;
                        }

                        @media only screen and (max-width: 991px)  {
                            .main_content{
                                width: 100% !important;
                            }
                            .navbar-brand{
                                margin-left: 50px !important;
                            }
                            .navbar .navbar-toggler{
                                margin-top:7px;
                                z-index: 1000;
                                background: #c5c5d2;
                                color: white;
                                padding: 5px;
                            }
                        }

                        @media only screen and (max-width: 700px)  {
                            #user-settings-overlay{
                                display: none !important;
                            }
                            #clock{
                                display: none !important;
                            }

                            #avatar-upload{
                                display: none !important;
                            }
                            .help_tooltip{
                                display: none !important;
                            }

                            .sidebar{
                                /*width: 18% !important;*/
                                width: 260px !important;
                            }
                        }

                        @media only screen and (min-width: 992px)  {
                            .sidebar{
                                width: 18% !important;
                            }

                            .main_content{
                                width: 82% !important;
                            }
                        }

                        .nav-open .sidebar{
                            left:0px !important;
                            z-index: 10;
                        }

                        .sidebar{
                            background: white !important;
                        }

                        .module-hover-card{
                            background: linear-gradient(180deg, #ffffff 0%, #f4f9ff 100%);
                            border: 1px solid rgba(21, 81, 168, 0.16);
                            border-radius: 16px;
                            box-shadow: 0 18px 40px rgba(12, 55, 120, 0.18);
                            padding: 14px 14px 12px;
                            min-width: 250px;
                            list-style: none;
                            margin: 0;
                            height: auto;
                        }

                        .module-hover-title{
                            display: block;
                            margin: 0 0 6px;
                            color: #123a77;
                            font-size: 14px;
                            font-weight: 700;
                            line-height: 1.3;
                        }

                        .module-hover-desc{
                            display: block;
                            margin: 0 0 12px;
                            color: #4c5e78;
                            font-size: 12px;
                            line-height: 1.5;
                        }

                        .module-hover-action{
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            padding: 8px 12px;
                            border-radius: 999px;
                            background: linear-gradient(180deg, #1f6ad7 0%, #0b4aa8 100%);
                            color: #fff !important;
                            font-size: 12px;
                            font-weight: 700;
                            text-decoration: none;
                            box-shadow: 0 10px 20px rgba(14, 76, 170, 0.2);
                        }

                        .module-hover-action:hover{
                            color: #fff !important;
                            text-decoration: none;
                            transform: translateY(-1px);
                        }

                        .module-hover-action:active{
                            transform: translateY(1px) scale(0.98);
                            box-shadow: 0 6px 12px rgba(14, 76, 170, 0.18);
                        }

                        .module-floating-popover{
                            position: fixed;
                            left: 0;
                            top: 0;
                            width: 250px;
                            z-index: 99999;
                            display: none;
                            pointer-events: none;
                        }

                        .module-floating-popover.visible{
                            display: block;
                        }

                        .module-floating-popover .module-hover-card{
                            pointer-events: auto;
                        }

                        .module-hover-arrow{
                            position: absolute;
                            left: -8px;
                            top: 50%;
                            width: 16px;
                            height: 16px;
                            background: #ffffff;
                            border-left: 1px solid rgba(21, 81, 168, 0.16);
                            border-top: 1px solid rgba(21, 81, 168, 0.16);
                            transform: translateY(-50%) rotate(-45deg);
                        }

                        @media only screen and (max-width: 700px) {
                            .module-floating-popover{
                                width: 220px;
                            }

                            .module-hover-card{
                                min-width: 220px;
                                padding: 12px;
                            }
                        }
                    </style>
                    <!--full menu start-->
<div class="sidebar p-0">
                        <!--menu left side start-->
                        <div class="left1 theme_color_bg" align="center">
<!--                            <br/>
                            <br/>-->
                            <ul class="ul1 pt-2">
                                <li class="li1 active-icon">
                                    <b></b>
                                    <b></b>
                                    <a href="<?=$currentModuleHref?>" class="module-home-trigger module-popover-trigger" data-title="<?=htmlspecialchars($currentModuleName, ENT_QUOTES, 'UTF-8')?>" data-desc="<?=htmlspecialchars($currentModuleDesc, ENT_QUOTES, 'UTF-8')?>" data-href="<?=htmlspecialchars($currentModuleHref, ENT_QUOTES, 'UTF-8')?>" data-action-label="Open Dashboard"><i class="fas fa-store"></i></a>
                                </li>
                                <div style="height: 14px;"></div>


                                <?

$user_id=$_SESSION['user']['id'];
$module_sql='select m.module_name,m.id,m.module_link,m.module_icon_img,m.module_menu_icon,m.module_description,d.module_id,d.user_id from user_module_define d,user_module_manage m where d.module_id=m.id and d.status="enable" and d.user_id="'.$user_id.'" and m.id!='.$mod_id.' ';
$module_query=mysql_query($module_sql);

while($module_data=mysql_fetch_object($module_query))
{
    $moduleName = isset($module_data->module_name) ? $module_data->module_name : '';
    $moduleDesc = isset($module_data->module_description) ? $module_data->module_description : '';
    $moduleHref = '../../../'.$module_data->module_link.'?mod_id='.$module_data->module_id;
    ?>
<!--                                 <li class="li1 mt-1"><a href="../../../--><?//=$module_data->module_link;?><!--?mod_id=--><?//=$module_data->module_id;?><!--"><img src="../../../home/--><?//=$module_data->module_icon_img?><!--" style="width: 50%;position: absolute; left: 10px; padding-top: 5px;"></a><ul class="ul2"><li class="li2">--><?//=$module_data->module_name; ?><!--</li></ul></li>-->
                                 <li class="li1">

                                         <a href="<?=$moduleHref?>" class="menu-moule-icon module-icon-trigger module-popover-trigger" data-module-card="<?=$module_data->module_id?>" data-title="<?=htmlspecialchars($moduleName, ENT_QUOTES, 'UTF-8')?>" data-desc="<?=htmlspecialchars($moduleDesc, ENT_QUOTES, 'UTF-8')?>" data-href="<?=htmlspecialchars($moduleHref, ENT_QUOTES, 'UTF-8')?>" data-action-label="Open Module" style="padding: 0px;    line-height: 0.0em !important;">
<!--                                         <a href="../../../--><?//=$module_data->module_link;?><!--?mod_id=--><?//=$module_data->module_id;?><!--" class="menu-moule-icon" style="padding: 0px;    line-height: 2.2em !important;">-->

                                             <!--                                             <img src="../../../home/module_icon/--><?//=$module_data->module_menu_icon?><!--" style="width: 75%;position: absolute; left: 7px; padding-top: 3px; ">-->

                                             <i class="<?=$module_data->module_menu_icon; ?>"></i>

                                         </a>



                                 </li>




    <?
}
?>


                            </ul>

                            <br/>
                            <br/>
<!---->
<!--                            <footer>-->
<!--                                <a href="../../../" class="help_tooltip" data-toggle="tooltip" data-placement="bottom" data-original-title="Signout">-->
<!--                                    <i class="fas fa-power-off"></i>-->
<!--                                </a>-->
<!--                            </footer>-->
                        </div>


                        <!--menu right side start-->
                        <div class="right1" align="right">
                            <!--image start-->
							<a href="../../../login/pages/main/index.php">
								<div  class="title-image " style="padding-top: 5px !important;">
						<!--			<img src="../../../logo/<?=$_SESSION['proj_id']?>.png" style="width:65%;" height="50px">-->
									<img src="<?=$moduleLogoPath?>" class="logo-menu-cid-class">
								</div>
							</a>

                            <!--menu and dropdown menu start-->
                            <h1 id="title_text" class="module-title" ><?=$mod_name?></h1>
                            <div class="module-menu-search-wrap">
                                <input type="text" id="sidebar-menu-search" class="module-menu-search" placeholder="Type to menu search...">
                                <span class="module-menu-search-icon"><i class="fas fa-search"></i></span>
                            </div>
                            <div class="menu_bg" align="center">
<?

    $sb_count = array();
    $sb_id = array();
    $sb_folder = array();
    $sb_link = array();
    $sb_name = array();
    $sb_title = array();

    $subsql="select p.* from user_roll_activity r, user_page_manage p where r.access>0 and p.id=r.page_id and p.status='Yes'  and r.user_id=".$user_id." order by p.ordering,p.feature_id,p.id ";
    $subquery=mysql_query($subsql);
    while($subquery && ($submenu=mysql_fetch_object($subquery)))
    {
        
    if(!isset($sb_count[$submenu->feature_id]) || $sb_count[$submenu->feature_id]==0) $sb_count[$submenu->feature_id] = 1;
    else $sb_count[$submenu->feature_id] = $sb_count[$submenu->feature_id] + 1;
   
    $sb_id[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->id;     
    $sb_folder[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->folder_name;
    $sb_link[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->page_link;
    $sb_name[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->page_name;
    $sb_title[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->page_title;
    }
    

    
    $sql="select distinct f.id, f.feature_name, f.icon
    from user_feature_manage f, user_roll_activity r, user_page_manage p 
    where r.access>0 and p.id=r.page_id and p.feature_id=f.id and r.user_id=".$user_id." and f.module_id=".$mod_id."  order by f.ordering,f.id";
    $query=mysql_query($sql);
    $count = $query ? mysql_num_rows($query) : 0;

    if($count<=0)
    {
        $fallbackSubSql = "select p.* from user_page_manage p inner join user_feature_manage f on f.id=p.feature_id where p.status='Yes' and f.module_id=".$mod_id." order by f.ordering,p.ordering,p.id";
        $fallbackSubQuery = mysql_query($fallbackSubSql);
        while($fallbackSubQuery && ($submenu=mysql_fetch_object($fallbackSubQuery)))
        {
            if(!isset($sb_count[$submenu->feature_id]) || $sb_count[$submenu->feature_id]==0) $sb_count[$submenu->feature_id] = 1;
            else $sb_count[$submenu->feature_id] = $sb_count[$submenu->feature_id] + 1;

            $sb_id[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->id;
            $sb_folder[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->folder_name;
            $sb_link[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->page_link;
            $sb_name[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->page_name;
            $sb_title[$submenu->feature_id][$sb_count[$submenu->feature_id]] = $submenu->page_title;
        }

        $sql = "select distinct f.id, f.feature_name, f.icon
        from user_feature_manage f
        inner join user_page_manage p on p.feature_id=f.id and p.status='Yes'
        where f.module_id=".$mod_id." order by f.ordering,f.id";
        $query = mysql_query($sql);
        $count = $query ? mysql_num_rows($query) : 0;
    }

    if($count>0)
    {
        $m = 1;
        while($menu = mysql_fetch_object($query))
        { if($m==4) $m=1; else $m++;
            

                        echo '<div class="dashboard1-nav-dropdown">';
                            echo '<a class="dashboard1-nav-item  dashboard1-nav-dropdown-toggle"><i class="fas fa-clipboard-list"></i>'.$menu->feature_name.' </a>';
                                    echo '<div class="dashboard1-nav-dropdown-menu">';
                                        $menuCount = isset($sb_count[$menu->id]) ? $sb_count[$menu->id] : 0;
                                        for($x=1;$x<$menuCount+1;$x++)
                                        {
                                        $menuHref = build_sidebar_menu_href($sb_folder[$menu->id][$x], $sb_link[$menu->id][$x]);
                                        echo '<a href="'.$menuHref.'" class="dashboard1-nav-dropdown-item">'.$sb_name[$menu->id][$x].'</a>';
                                        
                //   if($_SESSION['notify'][$sb_id[$menu->id][$x]]>0)
                //	echo '<span class="badge badge-pill badge-danger float-right" style="padding:4px 6px!important;border-radius:0px;font-size:80%;">'.$_SESSION['notify'][$sb_id[$menu->id][$x]].'</span>' ;

                                        }
                                echo '</div>';
                                echo '</div>';
        }
            
    }
?>
</div>
</div>
</div>

<div id="module-floating-popover" class="module-floating-popover" aria-hidden="true">
    <div class="module-hover-card">
        <span class="module-hover-arrow"></span>
        <span class="module-hover-title" id="module-floating-title"></span>
        <span class="module-hover-desc" id="module-floating-desc"></span>
        <a href="#" class="module-hover-action" id="module-floating-action">Open Module</a>
    </div>
</div>

<script>
(function () {
    var triggers = document.querySelectorAll('.module-popover-trigger');
    var floatingPopover = document.getElementById('module-floating-popover');
    var floatingTitle = document.getElementById('module-floating-title');
    var floatingDesc = document.getElementById('module-floating-desc');
    var floatingAction = document.getElementById('module-floating-action');
    var activeTrigger = null;
    var hideTimer = null;

    if (!triggers.length || !floatingPopover || !floatingTitle || !floatingDesc || !floatingAction) {
        return;
    }

    function hidePopover() {
        floatingPopover.classList.remove('visible');
        floatingPopover.setAttribute('aria-hidden', 'true');
        activeTrigger = null;
    }

    function scheduleHide() {
        clearTimeout(hideTimer);
        hideTimer = setTimeout(hidePopover, 120);
    }

    function showPopover(trigger) {
        clearTimeout(hideTimer);
        activeTrigger = trigger;

        var rect = trigger.getBoundingClientRect();
        var title = trigger.getAttribute('data-title') || '';
        var desc = trigger.getAttribute('data-desc') || '';
        var href = trigger.getAttribute('data-href') || '#';
        var actionLabel = trigger.getAttribute('data-action-label') || 'Open Module';

        floatingTitle.textContent = title;
        floatingDesc.textContent = desc;
        floatingDesc.style.display = desc ? 'block' : 'none';
        floatingAction.textContent = actionLabel;
        floatingAction.setAttribute('href', href);

        var top = rect.top + (rect.height / 2);
        floatingPopover.style.left = (rect.right + 14) + 'px';
        floatingPopover.style.top = top + 'px';
        floatingPopover.style.transform = 'translateY(-50%)';
        floatingPopover.classList.add('visible');
        floatingPopover.setAttribute('aria-hidden', 'false');
    }

    triggers.forEach(function (trigger) {
        trigger.addEventListener('mouseenter', function () {
            if (!window.matchMedia('(hover: hover)').matches) {
                return;
            }
            showPopover(trigger);
        });

        trigger.addEventListener('mouseleave', function () {
            if (!window.matchMedia('(hover: hover)').matches) {
                return;
            }
            scheduleHide();
        });

        trigger.addEventListener('focus', function () {
            showPopover(trigger);
        });

        trigger.addEventListener('blur', function () {
            scheduleHide();
        });

        trigger.addEventListener('click', function (event) {
            if (!window.matchMedia('(hover: none)').matches) {
                return;
            }

            if (activeTrigger !== trigger || !floatingPopover.classList.contains('visible')) {
                event.preventDefault();
                showPopover(trigger);
            }
        });
    });

    floatingPopover.addEventListener('mouseenter', function () {
        clearTimeout(hideTimer);
    });

    floatingPopover.addEventListener('mouseleave', function () {
        scheduleHide();
    });

    floatingAction.addEventListener('click', function (event) {
        var actionHref = floatingAction.getAttribute('href') || '#';
        if (actionHref === '#') {
            return;
        }

        if (actionHref.indexOf('/mis_mod/pages/inventory/home.php?mod_id=<?=$misDashboardModuleId?>') !== -1) {
            event.preventDefault();
            window.location.assign('/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/mis_mod/pages/inventory/home.php?mod_id=<?=$misDashboardModuleId?>');
        }
    });

    document.addEventListener('click', function (event) {
        var insideTrigger = event.target.closest('.module-popover-trigger');
        var insidePopover = event.target.closest('#module-floating-popover');
        if (!insideTrigger && !insidePopover) {
            hidePopover();
        }
    });
})();

(function () {
    var searchInput = document.getElementById('sidebar-menu-search');
    var dropdowns = document.querySelectorAll('.dashboard1-nav-dropdown');

    if (!searchInput || !dropdowns.length) {
        return;
    }

    searchInput.addEventListener('input', function () {
        var keyword = searchInput.value.toLowerCase().trim();

        dropdowns.forEach(function (dropdown) {
            var toggle = dropdown.querySelector('.dashboard1-nav-dropdown-toggle');
            var items = dropdown.querySelectorAll('.dashboard1-nav-dropdown-item');
            var featureText = toggle ? toggle.textContent.toLowerCase() : '';
            var matchedItems = 0;

            items.forEach(function (item) {
                var itemText = item.textContent.toLowerCase();
                var matched = keyword === '' || featureText.indexOf(keyword) !== -1 || itemText.indexOf(keyword) !== -1;
                item.style.display = matched ? '' : 'none';
                if (matched) {
                    matchedItems++;
                }
            });

            var showDropdown = keyword === '' || featureText.indexOf(keyword) !== -1 || matchedItems > 0;
            dropdown.style.display = showDropdown ? '' : 'none';

            if (keyword !== '' && matchedItems > 0) {
                dropdown.classList.add('show');
            } else if (keyword === '') {
                dropdown.classList.remove('show');
            }
        });
    });
})();
</script>

    <?
}

load_menu2($mod_id,$mod_name,$user_id);
?>
