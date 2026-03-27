<?php
require_once "../../../assets/template/layout.top.php";

$title = "MIS Dashboard";

$startDate = date('Y-m-d', strtotime('-6 days'));
$endDate = date('Y-m-d');

$labels = array();
$dailyTotals = array();
$userSeries = array();
$allUsers = array();

$userSql = "select user_id, fname, username from user_activity_management where user_id is not null order by fname asc";
$userQuery = mysql_query($userSql);
if ($userQuery) {
    while ($userRow = mysql_fetch_assoc($userQuery)) {
        $displayName = $userRow['fname'] ? $userRow['fname'] : $userRow['username'];
        $allUsers[$userRow['user_id']] = $displayName;
    }
}

$currentTs = strtotime($startDate);
$endTs = strtotime($endDate);
while ($currentTs <= $endTs) {
    $dateKey = date('Y-m-d', $currentTs);
    $labels[] = date('D', $currentTs);
    $dailyTotals[$dateKey] = 0;
    $currentTs = strtotime('+1 day', $currentTs);
}

$logData = array();
$logSql = "
    select user_id, access_date, count(id) as total_action
    from user_action_log
    where access_date between '$startDate' and '$endDate'
    group by user_id, access_date
";
$logQuery = mysql_query($logSql);
if ($logQuery) {
    while ($logRow = mysql_fetch_assoc($logQuery)) {
        $userId = $logRow['user_id'];
        $dateKey = $logRow['access_date'];
        $totalAction = (int)$logRow['total_action'];

        if (!isset($logData[$userId])) {
            $logData[$userId] = array();
        }

        $logData[$userId][$dateKey] = $totalAction;

        if (isset($dailyTotals[$dateKey])) {
            $dailyTotals[$dateKey] += $totalAction;
        }
    }
}

$totalActions7Days = array_sum($dailyTotals);
$todayActions = isset($dailyTotals[$endDate]) ? $dailyTotals[$endDate] : 0;
$activeUsers7Days = count($logData);
$registeredUsers = count($allUsers);

$topUserId = '';
$topUserActionCount = 0;
foreach ($logData as $userId => $dateWiseData) {
    $userTotal = array_sum($dateWiseData);
    if ($userTotal > $topUserActionCount) {
        $topUserActionCount = $userTotal;
        $topUserId = $userId;
    }
}
$topUserName = $topUserId && isset($allUsers[$topUserId]) ? $allUsers[$topUserId] : 'N/A';

$palette = array('#2196f3', '#4caf50', '#ff9800', '#e91e63', '#9c27b0');
$userTotals = array();

foreach ($logData as $userId => $dateWiseData) {
    $userTotals[$userId] = array_sum($dateWiseData);
}
arsort($userTotals);

$topUsers = array_slice(array_keys($userTotals), 0, 5);
$colorIndex = 0;
foreach ($topUsers as $userId) {
    $seriesData = array();
    foreach (array_keys($dailyTotals) as $dateKey) {
        $seriesData[] = isset($logData[$userId][$dateKey]) ? (int)$logData[$userId][$dateKey] : 0;
    }

    $userSeries[] = array(
        'label' => isset($allUsers[$userId]) ? $allUsers[$userId] : ('User ' . $userId),
        'data' => $seriesData,
        'borderColor' => $palette[$colorIndex % count($palette)],
        'backgroundColor' => $palette[$colorIndex % count($palette)]
    );
    $colorIndex++;
}

$chartDatasets = array(
    array(
        'label' => 'All Action Log',
        'data' => array_values($dailyTotals),
        'fill' => false,
        'borderColor' => '#1a73e8',
        'backgroundColor' => '#1a73e8',
        'borderWidth' => 3,
        'tension' => 0.35
    )
);

foreach ($userSeries as $series) {
    $chartDatasets[] = array(
        'label' => $series['label'],
        'data' => $series['data'],
        'fill' => false,
        'borderColor' => $series['borderColor'],
        'backgroundColor' => $series['backgroundColor'],
        'borderWidth' => 2,
        'tension' => 0.35
    );
}
?>

<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="../../../dashboard_assets/morris/morris.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="../../../dashboard_assets/morris/morris.css"/>
<link href="../../../dashboard_assets/css/material-dashboard.css?v=2.1.2" rel="stylesheet" />

<style>
  .mis-stat-card .card-body {
    padding: 18px 20px;
  }

  .mis-stat-label {
    color: #6c757d;
    font-size: 13px;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: .04em;
  }

  .mis-stat-value {
    color: #1f2d3d;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.1;
  }

  .mis-stat-note {
    color: #6c757d;
    font-size: 12px;
    margin-top: 6px;
  }

  #onemounth {
    height: 400px !important;
  }

  @media(max-width: 991px) {
    #onemounth {
      height: 300px !important;
    }
  }
</style>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card mis-stat-card">
                    <div class="card-body">
                        <div class="mis-stat-label">Last 7 Days Actions</div>
                        <div class="mis-stat-value"><?=number_format($totalActions7Days)?></div>
                        <div class="mis-stat-note">Database driven from `user_action_log`</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card mis-stat-card">
                    <div class="card-body">
                        <div class="mis-stat-label">Today's Actions</div>
                        <div class="mis-stat-value"><?=number_format($todayActions)?></div>
                        <div class="mis-stat-note"><?=htmlspecialchars($endDate)?></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card mis-stat-card">
                    <div class="card-body">
                        <div class="mis-stat-label">Active Users</div>
                        <div class="mis-stat-value"><?=number_format($activeUsers7Days)?></div>
                        <div class="mis-stat-note">Out of <?=number_format($registeredUsers)?> registered users</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card mis-stat-card">
                    <div class="card-body">
                        <div class="mis-stat-label">Top User</div>
                        <div class="mis-stat-value" style="font-size:20px;"><?=$topUserName?></div>
                        <div class="mis-stat-note"><?=number_format($topUserActionCount)?> actions in last 7 days</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card card-chart">
                    <div class="card-body">
                        <h4 class="card-title">Last 7 Days Action Chart</h4>
                        <p class="card-category">Overall action trend with top active users</p>
                    </div>
                    <div class="card-header">
                        <div id="reportPage">
                            <canvas id="onemounth"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
function oneYearChart() {
    var ctx = document.getElementById("onemounth").getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?=json_encode($labels)?>,
            datasets: <?=json_encode($chartDatasets)?>
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            tooltips: {
                mode: 'index',
                intersect: false
            },
            hover: {
                mode: 'nearest',
                intersect: true
            },
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        precision: 0
                    }
                }]
            }
        }
    });
}

window.onload = function () {
    oneYearChart();
};
</script>

<?php
require_once "../../../assets/template/layout.bottom.php";
?>
