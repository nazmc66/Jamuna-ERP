

<?php
$cid = explode('.', $_SERVER['HTTP_HOST'])[0];
$sql = "SELECT * FROM config_template WHERE status=1";
$template = mysql_query($sql);
$temp = $template ? mysql_fetch_object($template) : false;
$templateId = ($temp && isset($temp->template_id)) ? $temp->template_id : 1;
$sessionUser = isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : array();
$userId = isset($sessionUser['id']) ? $sessionUser['id'] : 0;
$userGroup = isset($sessionUser['group']) ? $sessionUser['group'] : 0;
$userDepot = isset($sessionUser['depot']) ? $sessionUser['depot'] : 0;

if($templateId==1){?>

    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-1 navbar-fixed-top" style="height: 60px !important;" >
        <div class="button-bar ml-0" style="display:inline-flex;align-items:center;margin-right:8px;position:relative;z-index:1100;">
            <button type="button" id="collapse_sidebar" style="display:inline-flex;align-items:center;justify-content:flex-end;width:46px;height:40px;padding:0 4px 0 0;margin:0 8px 0 0;text-align:center;border-radius:0 20px 20px 0;background:linear-gradient(180deg,#0f57b7 0%,#0b4ca7 100%);color:#fff;border:none;box-shadow:0 6px 14px rgba(11,84,186,.22);position:relative;z-index:1101;overflow:hidden;" onclick="collapse_sidebar()">
                <span class="sidebar-toggle-icon is-left" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:linear-gradient(180deg,#8db2df 0%,#6d96cb 100%);box-shadow:inset 0 2px 6px rgba(255,255,255,.18);color:#fff;font-size:22px;font-weight:800;line-height:1;transform:translateX(0);">&#10094;</span>
            </button>
            <button type="button" id="extract_sidebar" style="display:none;align-items:center;justify-content:center;width:34px;height:34px;padding:0;margin:0 8px 0 0;text-align:center;border-radius:50%;background:linear-gradient(180deg,#0f57b7 0%,#0b4ca7 100%);color:#fff;border:none;box-shadow:0 6px 14px rgba(11,84,186,.22);position:relative;z-index:1101;overflow:hidden;" onclick="extract_sidebar()">
                <span class="sidebar-toggle-icon is-right" style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:50%;background:linear-gradient(180deg,#8db2df 0%,#6d96cb 100%);box-shadow:inset 0 2px 6px rgba(255,255,255,.18);color:#fff;font-size:18px;font-weight:800;line-height:1;transform:translateX(1px);">&#10095;</span>
            </button>
        </div>
        <div class="container-fluid">

            <div class="navbar-header">
                <!-- Company name -->
                <span style="font-weight:bold;"><?= $userGroup ? find_a_field('user_group','group_name','id='.$userGroup) : ''; ?></span>

                <p class="company_name m-0">
                    <?= $userDepot ? find_a_field('warehouse','warehouse_name','warehouse_id='.$userDepot) : ''; ?>



                </p>

            </div>



            <!--<div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item active">
              <a class="nav-link" href="../../../../sales_mod/pages/main/home.php">Home <span class="sr-only">(current)</span></a>
            </li>
          </ul>
        </div>-->

            <div class="clear"></div>

            <div class="userblock" style="right:248px!important;">

                <div id="avatar-upload" class="right circle">

                    <div class="image-overlay dz-message"></div>

           	
					       <? 
						     $find = $userId ? find_a_field('user_activity_management','user_pic','user_id="'.$userId.'"') : '';
							 
							 if($find!=""){ ?>
							<img src="../../../assets/support/upload_view.php?name=<?=$find?>&folder=user_pic&folder=user_pic&proj_id=<?=$cid?>&mod=mis_mod" class="userimg" />
							
					        <? }else{ ?>
                           <img src="../../../user_pic/user.png" class="userimg" alt=""/>
                            <? } ?>
                </div>



                <div id="user-settings-overlay" class="userdetail right vertical-centre">

                    <div class="username">

                        <?
                        $user_info = $userId ? find_all_field('user_activity_management','fname,designation','user_id='.$userId) : false;
                        echo ($user_info && isset($user_info->fname)) ? $user_info->fname : '';
                        ?>            </div>

                    <div class="company_name">
                        <?=($user_info && isset($user_info->designation)) ? $user_info->designation : '';?>
                    </div>
                    <div class="company_name">
                        <?//=find_a_field('warehouse','warehouse_name','warehouse_id='.$_SESSION['user']['depot']);?>
                    </div>


                </div>

            </div>








            <div class="clear"></div>



            <div class="notificationblock" style="right:163px!important;">

                <a href="../../../login/pages/main/logout.php" class="help_tooltip" data-toggle="tooltip" data-placement="bottom" data-original-title="Signout"><i class="fas fa-sign-out-alt"></i></a>
            </div>

            <div id="clock" style="right:12px!important; width: 145px;">
                <span class="date" style="overflow: hidden!important;">{{ date }}</span>
                <span class="time" style="overflow: hidden!important;">{{ time }}</span>
                <span class="text" style="overflow: hidden!important;">IP: <?=$_SERVER['REMOTE_ADDR']?></span>
            </div>


            <!--<div class="helpblock">
                <div class="help-switch pointer vertical-centre">
                    <div class="on"><p>Help</p></div>
                </div>
            </div>-->



        </div>

    </nav>


    <?php
}


elseif($templateId==2){?>

    <nav class="navbar navbar-expand-lg navbar-light bg-light m-0 pl-0 navbar-fixed-top" style="height: 60px !important;" >
        <div class="button-bar ml-0" style="display:inline-flex;align-items:center;margin-right:8px;position:relative;z-index:1100;">
            <button type="button" id="collapse_sidebar" style="display:inline-flex;align-items:center;justify-content:flex-end;width:46px;height:40px;padding:0 4px 0 0;margin:0 8px 0 0;text-align:center;border-radius:0 20px 20px 0;background:linear-gradient(180deg,#0f57b7 0%,#0b4ca7 100%);color:#fff;border:none;box-shadow:0 6px 14px rgba(11,84,186,.22);position:relative;z-index:1101;overflow:hidden;" onclick="collapse_sidebar()">
                <span class="sidebar-toggle-icon is-left" style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:linear-gradient(180deg,#8db2df 0%,#6d96cb 100%);box-shadow:inset 0 2px 6px rgba(255,255,255,.18);color:#fff;font-size:22px;font-weight:800;line-height:1;transform:translateX(0);">&#10094;</span>
            </button>
            <button type="button" id="extract_sidebar" style="display:none;align-items:center;justify-content:center;width:34px;height:34px;padding:0;margin:0 8px 0 0;text-align:center;border-radius:50%;background:linear-gradient(180deg,#0f57b7 0%,#0b4ca7 100%);color:#fff;border:none;box-shadow:0 6px 14px rgba(11,84,186,.22);position:relative;z-index:1101;overflow:hidden;" onclick="extract_sidebar()">
                <span class="sidebar-toggle-icon is-right" style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:50%;background:linear-gradient(180deg,#8db2df 0%,#6d96cb 100%);box-shadow:inset 0 2px 6px rgba(255,255,255,.18);color:#fff;font-size:18px;font-weight:800;line-height:1;transform:translateX(1px);">&#10095;</span>
            </button>
        </div>

        <div class="sidemenu ml-0">
			<i class="open fa-duotone fa-circle-chevron-left"></i>
			<i class=" close1 fa-solid fa-circle-chevron-right"></i>
           
       
        </div>

        <div class="container-fluid">
            <div class="navbar-header" style=" margin-left: 30px;">

                <!-- Company name -->
                <span  class="theme_color" style="font-weight:bold;"><?= $userGroup ? find_a_field('user_group','group_name','id='.$userGroup) : ''; ?></span>

                <p class="company_name theme_color m-0">
                    <?= $userDepot ? find_a_field('warehouse','warehouse_name','warehouse_id='.$userDepot) : ''; ?>
                </p>
            </div>


            <div class="clear"></div>
            <div class="userblock" style="right:300px">
                <div id="avatar-upload" class="right circle">
                    <div class="image-overlay dz-message"></div>
					
	
					
					       <? 
						     $find = $userId ? find_a_field('user_activity_management','user_pic','user_id="'.$userId.'"') : '';
							 
							 if($find!=""){ ?>
                        
							<img src="../../../assets/support/upload_view.php?name=<?=$find?>&folder=user_pic&folder=user_pic&proj_id=<?=$cid?>&mod=mis_mod" class="userimg" />
							
					        <? }else{ ?>
                           <img src="../../../user_pic/user.png" class="userimg" alt=""/>
                            <? } ?>
							
							
					
                </div>

                <div id="user-settings-overlay" class="userdetail right vertical-centre theme_color">

                    <p class="username m-0 p-0" style="font-size: 14px;">

                        <?
                        $user_info = $userId ? find_all_field('user_activity_management','fname,designation','user_id='.$userId) : false;
                        echo ($user_info && isset($user_info->fname)) ? $user_info->fname : '';
                        ?>            </p>

                    <p class="company_name m-0 p-0" align="left">
                        <?=($user_info && isset($user_info->designation)) ? $user_info->designation : '';?>
                    </p>
                </div>

            </div>





            <div class="clear"></div>
            <div class="notificationblock" >
                <a href="../../../UserApps/notifications.php" class="bell-massage" data-toggle="tooltip" data-placement="bottom" data-original-title="Notifications">
                    <span class="badge animated zoomIn"></span>
                    <i class="fas fa-bell"></i>
                </a>

                <a href="../../../UserApps/message.php" class="bell-massage" data-toggle="tooltip" data-placement="bottom" data-original-title="Messages">
                    <span class="badge animated zoomIn"></span>
                    <i class="fas fa-envelope"></i>
                    <!-- <span class="badge badge-pill badge-danger">0</span>-->
                </a>

                <a href="../../../login/pages/main/logout.php" class="sing-out" data-toggle="tooltip" data-placement="bottom" data-original-title="Signout">
                    <i class="fas fa-sign-out-alt"></i>
					
					<!--<i class="fas fa-power-off"></i>-->
                </a>


            </div>




            <div id="clock" align="center">
                <span class="date">{{ date }}</span>

                <span class="time">{{ time }}</span>

                <span class="text">IP: <?=$_SERVER['REMOTE_ADDR']?></span>
            </div>



        </div>
    </nav>

    <!--Side Menu hide and open js start-->
    <script>
        let menuToggle = document.querySelector('.sidemenu');
        let sidebar = document.querySelector('.sidebar');
        let mainContent = document.querySelector('.main_content');
        let leftMenu = document.querySelector('.left1');
        let leftMenuButtons = document.querySelectorAll('.left1 .li1 > a[href="#"]');

        function toggleSidebarMenu() {
            if (!menuToggle || !sidebar || !mainContent || !leftMenu) return;
            menuToggle.classList.toggle('active');
            sidebar.classList.toggle('active');
            mainContent.classList.toggle('active');
            leftMenu.classList.toggle('active');
        }

        if (menuToggle) {
            menuToggle.onclick = toggleSidebarMenu;
        }

        if (leftMenuButtons && leftMenuButtons.length) {
            leftMenuButtons.forEach(function (button) {
                button.addEventListener('click', function (event) {
                    event.preventDefault();
                    document.querySelectorAll('.left1 .li1').forEach(function (item) {
                        item.classList.remove('active-icon');
                    });
                    if (button.parentElement) {
                        button.parentElement.classList.add('active-icon');
                    }
                    toggleSidebarMenu();
                });
            });
        }
    </script>
    <?php
}

else{

    echo "No records matching.";
}
?>


