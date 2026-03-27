<?php session_start();
if(!isset($_SESSION['user']['id'])){
    header("Location:index.php");
    exit;
}
require_once "../../../assets/support/inc.all.php";
 $cid = explode('.', $_SERVER['HTTP_HOST'])[0];

$display_company_name = !empty($_SESSION['company_name']) ? $_SESSION['company_name'] : find_a_field('project_info','company_name','1');
$support_phone = '';
$support_email = '';
$support_address = '';

$project_info_sql = @mysql_query("SELECT * FROM project_info LIMIT 1");
if($project_info_sql){
    $project_info = @mysql_fetch_object($project_info_sql);
    if($project_info){
        if(empty($display_company_name) && !empty($project_info->company_name)) $display_company_name = $project_info->company_name;
        if(isset($project_info->mobile) && !empty($project_info->mobile)) $support_phone = $project_info->mobile;
        elseif(isset($project_info->mobile_no) && !empty($project_info->mobile_no)) $support_phone = $project_info->mobile_no;
        elseif(isset($project_info->contact_no) && !empty($project_info->contact_no)) $support_phone = $project_info->contact_no;
        elseif(isset($project_info->telephone) && !empty($project_info->telephone)) $support_phone = $project_info->telephone;

        if(isset($project_info->email) && !empty($project_info->email)) $support_email = $project_info->email;
        if(isset($project_info->proj_address) && !empty($project_info->proj_address)) $support_address = $project_info->proj_address;
        elseif(isset($project_info->address) && !empty($project_info->address)) $support_address = $project_info->address;
    }
}

$module_cards = array();
$module_ids = array();
$u_id = (int)$_SESSION['user']['id'];

$sort_qry = "SELECT module FROM user_module_order_list WHERE order_list <> 0 AND user='".$u_id."' ORDER BY order_list";
$sort_rslt = @mysql_query($sort_qry);
while($sort_rslt && $sort = @mysql_fetch_object($sort_rslt)){
    $sql22 = "SELECT a.id,a.module_name,a.module_link,a.module_icon_img,a.module_description
              FROM user_module_manage a,user_module_define b
              WHERE b.module_id=a.id
              AND b.user_id='".$u_id."'
              AND a.id='".$sort->module."'
              AND b.status='enable'";
    $query22 = @mysql_query($sql22);
    while($query22 && $data22 = @mysql_fetch_object($query22)){
        if(!isset($module_ids[$data22->id])){
            $module_ids[$data22->id] = true;
            $module_cards[] = $data22;
        }
    }
}

$sql22 = "SELECT a.id,a.module_name,a.module_link,a.module_icon_img,a.module_description
          FROM user_module_manage a,user_module_define b
          WHERE b.module_id=a.id
          AND b.user_id='".$u_id."'
          AND b.status='enable'";
$query22 = @mysql_query($sql22);
while($query22 && $data22 = @mysql_fetch_object($query22)){
    if(!isset($module_ids[$data22->id])){
        $module_ids[$data22->id] = true;
        $module_cards[] = $data22;
    }
}

if(empty($module_cards) && isset($_SESSION['user']['level']) && $_SESSION['user']['level'] == 1){
    $admin_module_sql = @mysql_query("SELECT id,module_name,module_link,module_icon_img,module_description FROM user_module_manage ORDER BY id");
    while($admin_module_sql && $data22 = @mysql_fetch_object($admin_module_sql)){
        if(!isset($module_ids[$data22->id])){
            $module_ids[$data22->id] = true;
            $module_cards[] = $data22;
        }
    }
}
?>
<!DOCTYPE html>

<html class="no-js no-touch no-touch">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">



        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

        <title><?=htmlspecialchars($display_company_name)?> || ERP Software</title>
<link rel="icon" type="image/x-icon" href="../../../assets/images/login/erp_favicon-32x32.png"> 
<!--        <script src="../../../home/files/ga.js" async="" type="text/javascript"></script>-->
        <script src="../../../home/files/jquery-1.js"></script>

        <link href="../../../home/files/stylesheet.css" rel="stylesheet" type="text/css">
        <link href="../../../home/files/css.css" rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="../../../home/files/normalize.css">
        <link rel="stylesheet" href="../../../home/files/common.css">
        <link rel="stylesheet" href="../../../home/files/website.css">
        <link rel="stylesheet" href="../../../home/files/font-awesome.css">

</head>

<style>



.oe_slide.oe_website_builder_slide {

    background-color: #f0f0f0;

    background: url(../../../files/front_img3.png)!important;

    color: #404040;

}

.oe_slide.oe_home_slide {

    background-color: #f0f0f0;

    background: url(../../../files/front_img1.png)!important;

    color: #404040;

}

.download_text{

    font-size: 16px!important;

    font-weight: 600!important;

    margin-bottom: 5px;

}

.download_a{

    padding: 28px 16px;

}

.download_apk{

    width: 100%;

background: #39991a;

color: white;

font-weight: bold;

padding: 5px 5px;

border: 1px solid #39991a;

}

.support-bar{
    margin: 24px auto 0;
    max-width: 1100px;
    background: #f7f9fc;
    border: 1px solid #d8e1ef;
    border-radius: 12px;
    padding: 12px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: #28415c;
    box-shadow: 0 6px 18px rgba(25, 56, 99, 0.08);
}

.support-bar-title{
    font-size: 15px;
    font-weight: 600;
    color: #17324d;
}

.support-bar-items{
    display: flex;
    flex-wrap: wrap;
    justify-content: flex-end;
    gap: 10px;
}

.support-chip{
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #d8e1ef;
    color: #28415c;
    font-size: 13px;
    line-height: 1.4;
}

.support-chip i{
    color: #1e5fa3;
}

@media screen and (max-width: 768px) {
    .support-bar{
        flex-direction: column;
        align-items: flex-start;
    }

    .support-bar-items{
        justify-content: flex-start;
    }
}

</style>

<body class="oe_styling_v8">

    <div class="oe_website_contents">

    <header class="oe_website_header">

      <div class="oe_row oe_fit">

        <div align="left" style="float:left">
            <?
            $cloud_logo = "../../../logo/clouderplogo.png";
            $project_logo = "../../../logo/".$cid.".png";
            if(is_file($project_logo)) {
                $show_logo = $project_logo;
            } else {
                $show_logo = $cloud_logo;
            }
            ?>
            <img src="<?=$show_logo?>" width="200px" height="60px">

        </div>

        <div align="right" style="float:right">
            <img src="../../../logo/erp1.png" width="100%" height="60px">
        </div>

      </div>

      

    </header>

    

 <?php/*>  

<section class="oe_hero oe_home_hero oe_container">

    <div class="oe_slider">



       <!--<div class='oe_slide oe_indiegogo_pos_campaign'>

            <div class='oe_row'>

                <div class='oe_titlebox'>

                    <div class='oe_title oe_title_font'>Affordable POS Hardware?</div>

                     <div class='oe_subtitle'>Support our Campaign for an Affordable POS Hardware Kit<br /><a class='oe_button' href='http://www.indiegogo.com/projects/opensource-your-shop/x/5121155'>More Info</a></div>

                </div>

            </div>

        </div> -->

        

        <a href="../../../files/slide3.png"><div class="oe_slide oe_website_builder_slide">

            <!--<div class="oe_row">

                <div class="oe_slide_title oe_title_font"><span class="oe_erp">ERP</span><span class="oe_version">.COM.BD</span></div>

                <div class="oe_slide_subtitle">

                  World Class Manufacturing ERP <br> Live, Cloud Office from ANYWHERE<br>

                    <a href="http://erp.com.bd/" class="oe_button oe_medium oe_tacky ab_banner_freetrial"     >Discover <span class="oe_emph">now</span> <i class="icon-arrow-right"></i></a>

                </div>

            </div>-->

        </div></a>





        <a href="../../../files/slide4.png"    ><div class="oe_slide oe_home_slide oe_invisible">

            <!--<div class="oe_row">

                <div class="oe_slide_title oe_title_font"><span class="oe_version">v3.01</span><span class="oe_erp">&nbsp;ERP.COM.BD</span></div>

                <div class="oe_slide_subtitle">

                    

                    Warehouse, Sales, Purchase, HRM, MIS,<br>

					Production on Online &amp; Mobile LIVE<br>

                    <a href="#" class="oe_button oe_medium oe_tacky ab_banner_freetrial"    >Welcome at <span class="oe_emph">ERP.COM.BD&nbsp;</span><i class="icon-arrow-right"></i></a>

                </div>

            </div>-->

        </div></a>



    </div>

    <span class="oe_slider_arrow oe_left"><i class="icon-chevron-left"></i></span>

    <span class="oe_slider_arrow oe_right"><i class="icon-chevron-right"></i></span>

    <script> 

        $(function(){

            var cur_slide = 0;

            var slides = $('.oe_hero .oe_slider .oe_slide');

            var slide_interval = null;



            slides.each(function(index){

                if(index === cur_slide){

                    $(this).removeClass('oe_invisible');

                }else{

                    $(this).addClass('oe_invisible');

                }

            });



            function show_slide(index){

                index = index % slides.length;

                index = index < 0 ? slides.length + index : index;



                var $cur = $(slides.get(cur_slide));

                var $nxt = $(slides.get(index));

                

                $nxt.removeClass('oe_invisible');

                if(cur_slide !== index){

                    $cur.addClass('oe_invisible');

                }

                cur_slide = index;

                slideshow();

            }



            $('.oe_slider_arrow.oe_left').click(function(){

                show_slide(cur_slide-1);

            });

            $('.oe_slider_arrow.oe_right').click(function(){

                show_slide(cur_slide+1);

            });

            

            // (re)starts the slideshow with 10000 secs between slides 

            function slideshow(){

                clearInterval(slide_interval);

                slide_interval = setInterval(function(){

                    show_slide(cur_slide+1);

                },10000);

            }



            // prevent the slide to disappear just as the user wants to click it

            $('.oe_slider').mouseover(function(){ slideshow(); });



            slideshow();

        });

    </script>

</section>





<*/?>

            

<article class="oe_page">
    <section class="oe_container">
        <h4 class="oe_slogan">Choose Your Department</h4>
        <div class="oe_row oe_appstore">


<?php foreach($module_cards as $data22){ ?>



            <a href="../../../<?=$data22->module_link?>?mod_id=<?=$data22->id?>" title="<?=$data22->module_name?>" class="oe_app ab_app_descr" >

                

                <div class="oe_app_icon"><img src="../../../home/<?=$data22->module_icon_img?>"></div>

                <div class="oe_app_name"><?=$data22->module_name?> </div>

                <div class="oe_app_descr"><?=$data22->module_description?></div>

            </a>

<?php } ?>

<?php if(empty($module_cards)){ ?>
            <div class="oe_row oe_centeralign" style="padding: 40px 20px; color: #666;">
                No department/module is assigned for this user yet. Please enable module access from `user_module_define`.
            </div>
<?php } ?>

        </div>



		

        <h4 class="oe_slogan new-apps">Download Our Apps</h4>

        <div class="oe_row oe_appstore new-apps">

            <a href="../../../all_module_apk/SecondarySales.apk" title="Secondary Sales.apk" class="oe_app ab_app_descr download_a">

                <div class="oe_app_icon"><img src="../../../home/SecondarySales.png"></div>

                <div class="oe_app_name download_text ">Secondary Sales Apps </div>

                <div class="oe_app_descr" align="center"><button class="download_apk">Download</button></div>

            </a>



            <a href="../../../all_module_apk/EmployeePortal.apk" title="EmployeePortal.apk" class="oe_app ab_app_descr download_a">

                <div class="oe_app_icon"><img src="../../../home/user_portal.png"></div>

                <div class="oe_app_name download_text ">Employee Portal Apps </div>

                <div class="oe_app_descr" align="center"><button class="download_apk">Download</button></div>

            </a>
			
			
			
			<a href="../../../all_module_apk/EmployeePortal.apk" title="vehicle.apk" class="oe_app ab_app_descr download_a">

                <div class="oe_app_icon"><img src="../../../home/vehicle.png"></div>

                <div class="oe_app_name download_text ">Vehicle Module Apps </div>

                <div class="oe_app_descr" align="center"><button class="download_apk">Download</button></div>

            </a>

        </div>
		
<!-- this code for apps show and hide robi and dev -->
<?php if($cid == 'robi'){?> 
<style>
.new-apps{
	display:block;
}
</style>
<?php } 
elseif($cid == 'dev'){?>
<style>
.new-apps{
	display:block;
}
</style>
<?php }
else{?>

<style>
.new-apps{
	display:none;
}
</style>

<?php } ?>



    </section>

    

    

    

    



    



    <section class="oe_container">

        <div class="oe_row oe_centeralign oe_more_spaced">

            <?php if(!empty($display_company_name)){ ?>
            <a id="app-bottom" href="#" class="ab_footer_freetrial oe_button oe_big"><?=$display_company_name?></a>
            <?php } ?>

        </div>

    </section>



</article>



        </div>

        



<?php if(!empty($support_phone) || !empty($support_email) || !empty($support_address)){ ?>
<div class="openerp_style oe_chat_button" style="background: transparent; padding: 0 20px 20px;">
    <div class="support-bar">
        <div class="support-bar-title">Have a Question? Contact Support</div>
        <div class="support-bar-items">
            <?php if(!empty($support_phone)){ ?>
            <span class="support-chip"><i class="fa fa-phone"></i> Call: <?=$support_phone?></span>
            <?php } ?>
            <?php if(!empty($support_email)){ ?>
            <span class="support-chip"><i class="fa fa-envelope"></i> <?=$support_email?></span>
            <?php } ?>
            <?php if(!empty($support_address)){ ?>
            <span class="support-chip"><i class="fa fa-map-marker"></i> <?=$support_address?></span>
            <?php } ?>
        </div>
    </div>
</div>
<?php } ?>
</body>

</html>
