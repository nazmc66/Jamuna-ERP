<?php

session_start();
ob_start();

require_once "../../../assets/template/layout.top.php";

$title = "User Management";
$table = 'user_activity_management';

$user_name = find_a_field('user_activity_management', 'username', 'user_id="' . $_SESSION['user']['id'] . '"');
$_SESSION['employee_selected'] = find_a_field('user_activity_management', 'PBI_ID', 'user_id="' . $_SESSION['user']['id'] . '"');
?>

<script type="text/javascript" src="../../../assets/js/bootstrap.min.js"></script>

<div class="row">
    <div class="col-md-12 text-right mt-2 mb-3">
        <a href="home.php" class="btn btn-md btn-success text-light">+ Add New</a>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <strong><?=$title?></strong>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="example">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Full Name</th>
                                <th>Mobile</th>
                                <th>Designation</th>
                                <th>User Type</th>
                                <th>Username</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sn = 1;
                            $query = mysql_query("SELECT * FROM $table ORDER BY user_id DESC");
                            while ($row = mysql_fetch_object($query)) {
                                $userTypeName = find_a_field('user_type', 'user_type_name_show', 'user_level="' . $row->level . '"');
                            ?>
                            <tr>
                                <td><?=$sn?></td>
                                <td><?=$row->fname?></td>
                                <td><?=$row->mobile?></td>
                                <td><?=$row->designation?></td>
                                <td><?=$userTypeName?></td>
                                <td><?=$row->username?></td>
                                <td>
                                    <a class="btn btn-warning btn-sm" href="home.php?user_id=<?=$row->user_id?>">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php $sn++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once "../../../assets/template/layout.bottom.php";
?>
