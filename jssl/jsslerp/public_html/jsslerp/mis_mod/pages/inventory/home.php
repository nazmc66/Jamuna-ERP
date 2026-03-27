<?php
require_once "../../../assets/template/layout.top.php";

$title = "Mis Management Dashboard";

if (!function_exists('mis_dashboard_safe_count')) {
    function mis_dashboard_safe_count($sql)
    {
        $defaultValue = 0;
        if (!function_exists('mysql_query')) {
            return $defaultValue;
        }

        $query = @mysql_query($sql);
        if (!$query) {
            return $defaultValue;
        }

        $row = @mysql_fetch_row($query);
        if (!$row || !isset($row[0])) {
            return $defaultValue;
        }

        return (int)$row[0];
    }
}

$totalUsers = mis_dashboard_safe_count("SELECT COUNT(*) FROM user_activity_management");

$dashboardCards = array(
    array(
        'label' => 'Total User',
        'period' => 'LifeTime',
        'value' => $totalUsers,
        'icon' => 'fas fa-users',
        'accent' => '#ff9f31',
        'icon_bg' => 'linear-gradient(135deg, #ffbb5c, #ff8a1f)'
    ),
    array(
        'label' => 'Active User',
        'period' => 'LifeTime',
        'value' => 0,
        'icon' => 'fas fa-user-check',
        'accent' => '#30b566',
        'icon_bg' => 'linear-gradient(135deg, #5ad98a, #25a957)'
    ),
    array(
        'label' => 'Challan Delete',
        'period' => 'Last 7 Days',
        'value' => 0,
        'icon' => 'fas fa-file-invoice-dollar',
        'accent' => '#ff5b57',
        'icon_bg' => 'linear-gradient(135deg, #ff7f7b, #ff4742)'
    ),
    array(
        'label' => 'Delete Voucher',
        'period' => 'Last 7 Days',
        'value' => 0,
        'icon' => 'fas fa-chart-pie',
        'accent' => '#19bdd1',
        'icon_bg' => 'linear-gradient(135deg, #47d9eb, #13a8bc)'
    ),
    array(
        'label' => 'SR Delete',
        'period' => 'LifeTime',
        'value' => 0,
        'icon' => 'fas fa-hand-holding-usd',
        'accent' => '#33bb6b',
        'icon_bg' => 'linear-gradient(135deg, #5cd98f, #28a75d)'
    ),
    array(
        'label' => 'MRR Delete',
        'period' => 'Last 7 Days',
        'value' => 0,
        'icon' => 'fas fa-shipping-fast',
        'accent' => '#ff5a54',
        'icon_bg' => 'linear-gradient(135deg, #ff817b, #ff4a43)'
    ),
);
?>

<style>
    .mis-dashboard-shell {
        padding: 6px 8px 20px;
        background: #f4f4f6;
        min-height: calc(100vh - 180px);
    }

    .mis-dashboard-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        color: #4d4b63;
        font-weight: 600;
        font-size: 24px;
    }

    .mis-dashboard-heading i {
        color: #5c5a72;
        font-size: 18px;
    }

    .mis-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 18px 22px;
        align-items: start;
    }

    .mis-stat-card {
        position: relative;
        background: #ffffff;
        border: 1px solid #e6e6ed;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(27, 39, 58, 0.10);
        min-height: 126px;
        overflow: visible;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .mis-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(27, 39, 58, 0.14);
    }

    .mis-stat-icon {
        position: absolute;
        top: -16px;
        left: 14px;
        width: 40px;
        height: 40px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 18px;
        box-shadow: 0 7px 16px rgba(0, 0, 0, 0.16);
    }

    .mis-stat-body {
        padding: 14px 16px 0;
    }

    .mis-stat-top {
        display: flex;
        align-items: flex-start;
        justify-content: flex-end;
        min-height: 54px;
        text-align: right;
    }

    .mis-stat-period {
        display: block;
        font-size: 12px;
        color: #9a97ab;
        margin-bottom: 4px;
        letter-spacing: .02em;
    }

    .mis-stat-value {
        display: block;
        font-size: 24px;
        line-height: 1;
        color: #2f2b47;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .mis-stat-footer {
        margin: 12px 14px 0;
        padding: 12px 0 10px;
        border-top: 2px solid;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        color: #89869a;
        letter-spacing: .03em;
    }

    @media (max-width: 991px) {
        .mis-dashboard-shell {
            padding: 2px 0 18px;
            min-height: auto;
        }

        .mis-dashboard-heading {
            font-size: 20px;
        }
    }
</style>

<div class="mis-dashboard-shell">
    <div class="mis-dashboard-heading">
        <i class="fas fa-database"></i>
        <span><?=$title?></span>
    </div>

    <div class="mis-dashboard-grid">
        <?php foreach ($dashboardCards as $card) { ?>
            <div class="mis-stat-card">
                <div class="mis-stat-icon" style="background: <?=$card['icon_bg']?>">
                    <i class="<?=$card['icon']?>"></i>
                </div>

                <div class="mis-stat-body">
                    <div class="mis-stat-top">
                        <div>
                            <span class="mis-stat-period"><?=$card['period']?></span>
                            <span class="mis-stat-value"><?=str_pad((string)$card['value'], 2, '0', STR_PAD_LEFT)?></span>
                        </div>
                    </div>
                </div>

                <div class="mis-stat-footer" style="border-top-color: <?=$card['accent']?>">
                    <?=$card['label']?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php
require_once "../../../assets/template/layout.bottom.php";
?>
