<?php
session_start();

if (!isset($_SESSION['mhafuz'], $_SESSION['user']['id']) || $_SESSION['mhafuz'] !== 'Active') {
    header("Location:../home/index.php");
    exit;
}

$modId = isset($_GET['mod_id']) ? (int) $_GET['mod_id'] : 16;
$moduleLinks = array(
    array(
        'title' => 'Task Management',
        'href' => '../task_management/show_all_tasks.php?mod_id=' . $modId,
        'text' => 'Create tasks, track follow-up, and manage daily work items from one place.'
    ),
    array(
        'title' => 'Task Report',
        'href' => '../task_report/task_report.php?mod_id=' . $modId,
        'text' => 'Open reporting tools to review task progress, status, and summary insights.'
    ),
    array(
        'title' => 'Lead Management',
        'href' => '../lead_management/show_all_leads.php?mod_id=' . $modId,
        'text' => 'Browse leads, update pipeline records, and keep lead information organized.'
    ),
    array(
        'title' => 'Communication',
        'href' => '../communication/communication.php?mod_id=' . $modId,
        'text' => 'Access communication logs, customer interaction records, and follow-up actions.'
    ),
    array(
        'title' => 'Campaign Management',
        'href' => '../campaign_management/show_all_campaign.php?mod_id=' . $modId,
        'text' => 'Review campaigns, monitor activity, and maintain campaign-related updates.'
    ),
    array(
        'title' => 'Service',
        'href' => '../service/service.php?mod_id=' . $modId,
        'text' => 'Manage service entries and monitor service-related tasks for the CRM team.'
    ),
    array(
        'title' => 'Setup',
        'href' => '../setup/task_list.php?mod_id=' . $modId,
        'text' => 'Configure task settings, supporting lists, and other module prerequisites.'
    ),
    array(
        'title' => 'Employee List',
        'href' => '../employee_list/show_all_employees.php?mod_id=' . $modId,
        'text' => 'View assigned employees and check task-role related user information.'
    )
);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Module Dashboard</title>
    <style>
        :root {
            --bg-start: #eef5ff;
            --bg-end: #f8fbff;
            --panel: #ffffff;
            --panel-soft: rgba(255, 255, 255, 0.82);
            --ink: #18324d;
            --muted: #5b6f84;
            --line: #d6e3f0;
            --brand: #0f5db8;
            --brand-dark: #0a427f;
            --accent: #dcecff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(121, 168, 255, 0.22), transparent 32%),
                linear-gradient(180deg, var(--bg-start), var(--bg-end));
            min-height: 100vh;
        }
        .task-home-wrap { max-width: 1240px; margin: 0 auto; padding: 40px 20px 48px; }
        .task-home-head {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0e4f9b, #1e6fd0);
            border-radius: 26px;
            padding: 34px 36px;
            box-shadow: 0 24px 45px rgba(17, 73, 138, 0.18);
            margin-bottom: 26px;
            color: #fff;
        }
        .task-home-head:after {
            content: "";
            position: absolute;
            inset: auto -80px -90px auto;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
        }
        .task-home-kicker {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .task-home-title { margin: 0 0 10px; font-size: 38px; line-height: 1.1; font-weight: 700; }
        .task-home-text { margin: 0; max-width: 780px; color: rgba(255, 255, 255, 0.88); font-size: 16px; line-height: 1.7; }
        .task-home-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 18px; }
        .task-home-card {
            display: block;
            padding: 22px;
            border-radius: 20px;
            background: linear-gradient(180deg, var(--panel), var(--panel-soft));
            border: 1px solid var(--line);
            color: var(--ink);
            text-decoration: none;
            box-shadow: 0 16px 30px rgba(19, 49, 84, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .task-home-card:hover {
            transform: translateY(-4px);
            border-color: #aacdf4;
            box-shadow: 0 22px 36px rgba(19, 49, 84, 0.12);
        }
        .task-home-card strong {
            display: block;
            margin-bottom: 10px;
            font-size: 22px;
            line-height: 1.2;
            color: var(--brand-dark);
        }
        .task-home-card p {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            min-height: 72px;
        }
        .task-home-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 999px;
            background: var(--accent);
            color: var(--brand-dark);
            font-size: 13px;
            font-weight: 600;
            word-break: break-word;
        }
        @media (max-width: 768px) {
            .task-home-wrap { padding: 20px 14px 28px; }
            .task-home-head { padding: 24px 20px; border-radius: 20px; }
            .task-home-title { font-size: 30px; }
            .task-home-card p { min-height: 0; }
        }
    </style>
</head>
<body>
<div class="task-home-wrap">
    <div class="task-home-head">
        <span class="task-home-kicker">CRM Task Module</span>
        <h1 class="task-home-title">Task Module Dashboard</h1>
        <p class="task-home-text">Use this dashboard to jump directly into task operations, reports, lead work, setup, and supporting CRM tools without broken folder routes or directory listing pages.</p>
    </div>
    <div class="task-home-grid">
        <?php foreach ($moduleLinks as $moduleLink) { ?>
            <a class="task-home-card" href="<?=htmlspecialchars($moduleLink['href'])?>">
                <strong><?=htmlspecialchars($moduleLink['title'])?></strong>
                <p><?=htmlspecialchars($moduleLink['text'])?></p>
                <span class="task-home-link">Open Section</span>
            </a>
        <?php } ?>
    </div>
</div>
</body>
</html>
