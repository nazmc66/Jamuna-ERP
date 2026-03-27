<?php

error_reporting(E_ALL);
date_default_timezone_set('Asia/Dhaka');
set_time_limit(0);

$projectRoot = realpath(__DIR__ . '/../..');
if ($projectRoot === false) {
    fwrite(STDERR, "Unable to resolve project root.\n");
    exit(1);
}

$reportDir = $projectRoot;
if (!is_dir($reportDir)) {
    fwrite(STDERR, "Unable to create report directory.\n");
    exit(1);
}

$markdownOnly = false;
$jsonOnly = false;
if (PHP_SAPI === 'cli' && isset($argv) && is_array($argv)) {
    foreach ($argv as $argument) {
        if ($argument === '--markdown-only') {
            $markdownOnly = true;
        } elseif ($argument === '--json-only') {
            $jsonOnly = true;
        }
    }
}

function audit_db_connect()
{
    $tries = array(
        array('label' => 'session-db', 'host' => 'localhost', 'user' => isset($_SESSION['db_user']) ? $_SESSION['db_user'] : '', 'pass' => isset($_SESSION['db_pass']) ? $_SESSION['db_pass'] : '', 'db' => isset($_SESSION['db_name']) ? $_SESSION['db_name'] : ''),
        array('label' => 'local-root-jsslerp', 'host' => 'localhost', 'user' => 'root', 'pass' => '', 'db' => 'jsslerp'),
        array('label' => 'default-values-db', 'host' => 'localhost', 'user' => 'erpengine_masteruser', 'pass' => 'clouderppassword224424', 'db' => 'erpengine_clouderpdb'),
        array('label' => 'legacy-cloud-db', 'host' => 'localhost', 'user' => 'clouderp_clouduser23', 'pass' => 'cloudpass224423', 'db' => 'clouderp_master_robidb'),
    );

    foreach ($tries as $try) {
        if ($try['user'] === '' || $try['db'] === '') {
            continue;
        }

        $link = @mysql_connect($try['host'], $try['user'], $try['pass']);
        if (!$link) {
            continue;
        }

        if (!@mysql_select_db($try['db'], $link)) {
            continue;
        }

        if (function_exists('mysql_set_charset')) {
            @mysql_set_charset('utf8', $link);
        }

        return array('link' => $link, 'meta' => $try);
    }

    return false;
}

function audit_query_all($sql)
{
    $rows = array();
    $query = mysql_query($sql);

    if (!$query) {
        return $rows;
    }

    while ($row = mysql_fetch_assoc($query)) {
        $rows[] = $row;
    }

    return $rows;
}

function audit_query_one($sql)
{
    $query = mysql_query($sql);

    if (!$query) {
        return false;
    }

    return mysql_fetch_assoc($query);
}

function normalize_relative_php_path($relativePath)
{
    $relativePath = trim(str_replace('\\', '/', (string) $relativePath));
    $relativePath = preg_replace('/\?.*/', '', $relativePath);
    $relativePath = preg_replace('#/+#', '/', $relativePath);
    $relativePath = trim($relativePath, '/');

    return $relativePath;
}

function build_mis_page_relative_path($folderName, $pageLink)
{
    $folderName = trim(str_replace('\\', '/', (string) $folderName), '/');
    $pageLink = normalize_relative_php_path($pageLink);

    if ($folderName === '') {
        return $pageLink;
    }

    return trim($folderName . '/' . $pageLink, '/');
}

function is_archive_like_path($relativePath)
{
    $path = strtolower(str_replace('\\', '/', $relativePath));
    $parts = explode('/', $path);

    foreach ($parts as $part) {
        if ($part === '') {
            continue;
        }

        $base = pathinfo($part, PATHINFO_FILENAME);
        if (
            strpos($base, 'copy') !== false ||
            strpos($base, 'backup') !== false ||
            preg_match('/(^|[_\\-\\s])old($|[_\\-\\s\\d])/', $base) ||
            preg_match('/\\b\\d{2}[-_]\\d{2}[-_]\\d{4}\\b/', $base) ||
            preg_match('/\\b\\d{8}\\b/', $base)
        ) {
            return true;
        }
    }

    return false;
}

function markdown_escape($value)
{
    $value = str_replace(array("\r", "\n"), ' ', (string) $value);
    return str_replace('|', '\\|', $value);
}

function add_markdown_table(&$lines, $headers, $rows)
{
    if (empty($rows)) {
        $lines[] = '_None_';
        $lines[] = '';
        return;
    }

    $lines[] = '| ' . implode(' | ', $headers) . ' |';
    $lines[] = '| ' . implode(' | ', array_fill(0, count($headers), '---')) . ' |';

    foreach ($rows as $row) {
        $cells = array();
        foreach ($row as $cell) {
            $cells[] = markdown_escape($cell);
        }
        $lines[] = '| ' . implode(' | ', $cells) . ' |';
    }

    $lines[] = '';
}

$_SESSION = isset($_SESSION) && is_array($_SESSION) ? $_SESSION : array();
$dbState = audit_db_connect();

if ($dbState === false) {
    fwrite(STDERR, "Unable to connect to a database for MIS audit.\n");
    exit(1);
}

$dbMeta = $dbState['meta'];
$misModule = audit_query_one(
    "SELECT * FROM user_module_manage WHERE module_file='mis_mod' OR module_link LIKE 'mis_mod/%' " .
    "ORDER BY CASE WHEN module_file='mis_mod' THEN 0 ELSE 1 END, id LIMIT 1"
);

if (!$misModule) {
    fwrite(STDERR, "MIS module metadata was not found in user_module_manage.\n");
    exit(1);
}

$misModuleId = (int) $misModule['id'];
$misModuleLink = normalize_relative_php_path($misModule['module_link']);
$misModuleLinkExists = $misModuleLink !== '' && is_file($projectRoot . '/' . $misModuleLink);

$features = audit_query_all(
    "SELECT f.*, COUNT(p.id) AS page_count " .
    "FROM user_feature_manage f " .
    "LEFT JOIN user_page_manage p ON p.feature_id=f.id " .
    "WHERE f.module_id=" . $misModuleId . " " .
    "GROUP BY f.id ORDER BY f.ordering, f.id"
);

$featureIds = array();
$featureMap = array();
foreach ($features as $feature) {
    $featureIds[] = (int) $feature['id'];
    $featureMap[(int) $feature['id']] = $feature;
}

$pages = array();
if (!empty($featureIds)) {
    $pages = audit_query_all(
        "SELECT p.*, f.feature_name, f.module_id AS feature_module_id, f.status AS feature_status " .
        "FROM user_page_manage p " .
        "INNER JOIN user_feature_manage f ON f.id=p.feature_id " .
        "WHERE p.feature_id IN (" . implode(',', $featureIds) . ") " .
        "ORDER BY f.ordering, p.ordering, p.id"
    );
}

$pageIds = array();
$dbRoutes = array();
$duplicateDbRoutes = array();
$featureSummary = array();

foreach ($pages as &$page) {
    $pageId = (int) $page['id'];
    $pageIds[] = $pageId;
    $routeKey = strtolower(build_mis_page_relative_path($page['folder_name'], $page['page_link']));
    $page['normalized_route'] = $routeKey;
    $page['filesystem_relative'] = 'mis_mod/pages/' . $routeKey;
    $page['filesystem_exists'] = is_file($projectRoot . '/' . $page['filesystem_relative']);
    $dbRoutes[$routeKey][] = &$page;

    if (!isset($featureSummary[$page['feature_name']])) {
        $featureSummary[$page['feature_name']] = array(
            'feature_id' => $page['feature_id'],
            'page_count' => 0,
            'missing_files' => 0,
            'no_permissions' => 0
        );
    }

    $featureSummary[$page['feature_name']]['page_count']++;
    if (!$page['filesystem_exists']) {
        $featureSummary[$page['feature_name']]['missing_files']++;
    }
}
unset($page);

foreach ($dbRoutes as $routeKey => $routePages) {
    if (count($routePages) > 1) {
        $duplicateDbRoutes[$routeKey] = $routePages;
    }
}

$permissionMap = array();
if (!empty($pageIds)) {
    $permissionRows = audit_query_all(
        "SELECT page_id, COUNT(*) AS assignment_count, " .
        "SUM(CASE WHEN access>0 THEN 1 ELSE 0 END) AS access_users, " .
        "SUM(CASE WHEN `add`>0 THEN 1 ELSE 0 END) AS add_users, " .
        "SUM(CASE WHEN edit>0 THEN 1 ELSE 0 END) AS edit_users, " .
        "SUM(CASE WHEN `delete`>0 THEN 1 ELSE 0 END) AS delete_users " .
        "FROM user_roll_activity WHERE page_id IN (" . implode(',', $pageIds) . ") GROUP BY page_id"
    );

    foreach ($permissionRows as $permissionRow) {
        $permissionMap[(int) $permissionRow['page_id']] = $permissionRow;
    }
}

foreach ($pages as &$page) {
    $pageId = (int) $page['id'];
    $permission = isset($permissionMap[$pageId]) ? $permissionMap[$pageId] : array(
        'assignment_count' => 0,
        'access_users' => 0,
        'add_users' => 0,
        'edit_users' => 0,
        'delete_users' => 0
    );
    $page['permission'] = $permission;

    if ((int) $permission['assignment_count'] === 0 || (int) $permission['access_users'] === 0) {
        $featureSummary[$page['feature_name']]['no_permissions']++;
    }
}
unset($page);

$misPagesRoot = $projectRoot . '/mis_mod/pages';
$allPhpFiles = array();
$ignoredPhpFiles = array();

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($misPagesRoot, FilesystemIterator::SKIP_DOTS)
);

foreach ($iterator as $fileInfo) {
    if (!$fileInfo->isFile() || strtolower($fileInfo->getExtension()) !== 'php') {
        continue;
    }

    $fullPath = str_replace('\\', '/', $fileInfo->getPathname());
    $relative = ltrim(substr($fullPath, strlen(str_replace('\\', '/', $misPagesRoot))), '/');
    $relative = normalize_relative_php_path($relative);

    if ($relative === '') {
        continue;
    }

    if (is_archive_like_path($relative)) {
        $ignoredPhpFiles[] = $relative;
        continue;
    }

    $allPhpFiles[$relative] = array(
        'relative' => $relative,
        'full_path' => $fullPath,
        'in_db' => isset($dbRoutes[strtolower($relative)])
    );
}

ksort($allPhpFiles);
sort($ignoredPhpFiles);

$missingDbFiles = array();
$missingPermissions = array();
$orphanFiles = array();

foreach ($pages as $page) {
    if (!$page['filesystem_exists']) {
        $missingDbFiles[] = array(
            $page['id'],
            $page['feature_name'],
            $page['page_name'],
            $page['filesystem_relative']
        );
    }

    if ((int) $page['permission']['assignment_count'] === 0 || (int) $page['permission']['access_users'] === 0) {
        $missingPermissions[] = array(
            $page['id'],
            $page['feature_name'],
            $page['page_name'],
            $page['filesystem_relative'],
            $page['permission']['assignment_count'],
            $page['permission']['access_users']
        );
    }
}

foreach ($allPhpFiles as $file) {
    if (!$file['in_db']) {
        $orphanFiles[] = array($file['relative']);
    }
}

$duplicateRows = array();
foreach ($duplicateDbRoutes as $routeKey => $routePages) {
    foreach ($routePages as $routePage) {
        $duplicateRows[] = array(
            $routePage['id'],
            $routePage['feature_name'],
            $routePage['page_name'],
            'mis_mod/pages/' . $routeKey
        );
    }
}

$featureRows = array();
foreach ($featureSummary as $featureName => $stats) {
    $featureRows[] = array(
        $stats['feature_id'],
        $featureName,
        $stats['page_count'],
        $stats['missing_files'],
        $stats['no_permissions']
    );
}

usort($featureRows, function ($a, $b) {
    return strcmp($a[1], $b[1]);
});

$summary = array(
    'db_pages' => count($pages),
    'db_features' => count($features),
    'matched_pages' => count($pages) - count($missingDbFiles),
    'missing_db_files' => count($missingDbFiles),
    'orphan_files' => count($orphanFiles),
    'ignored_files' => count($ignoredPhpFiles),
    'duplicate_db_routes' => count($duplicateDbRoutes),
    'permission_gaps' => count($missingPermissions),
    'filesystem_pages' => count($allPhpFiles)
);

$generatedAt = date('Y-m-d H:i:s');
$reportFile = $reportDir . '/mis_alignment_audit_report.md';
$jsonFile = $reportDir . '/mis_alignment_audit_report.json';

$lines = array();
$lines[] = '# MIS Alignment Audit Report';
$lines[] = '';
$lines[] = '- Generated at: ' . $generatedAt;
$lines[] = '- Database connection: ' . $dbMeta['label'] . ' (`' . $dbMeta['db'] . '`)';
$lines[] = '- MIS module id: `' . $misModuleId . '`';
$lines[] = '- MIS module link: `' . $misModuleLink . '`';
$lines[] = '- MIS module link file exists: `' . ($misModuleLinkExists ? 'yes' : 'no') . '`';
$lines[] = '';
$lines[] = '## Summary';
$lines[] = '';
$lines[] = '- DB features: `' . $summary['db_features'] . '`';
$lines[] = '- DB pages: `' . $summary['db_pages'] . '`';
$lines[] = '- Filesystem PHP pages: `' . $summary['filesystem_pages'] . '`';
$lines[] = '- Matched DB routes: `' . $summary['matched_pages'] . '`';
$lines[] = '- DB pages missing files: `' . $summary['missing_db_files'] . '`';
$lines[] = '- Files without DB rows: `' . $summary['orphan_files'] . '`';
$lines[] = '- Ignored archive/backup files: `' . $summary['ignored_files'] . '`';
$lines[] = '- Duplicate DB routes: `' . $summary['duplicate_db_routes'] . '`';
$lines[] = '- Permission gaps: `' . $summary['permission_gaps'] . '`';
$lines[] = '';
$lines[] = '## Feature Summary';
$lines[] = '';
add_markdown_table($lines, array('Feature ID', 'Feature', 'Pages', 'Missing Files', 'No Access Rows'), $featureRows);

$lines[] = '## DB Pages Missing Physical Files';
$lines[] = '';
add_markdown_table($lines, array('Page ID', 'Feature', 'Page Name', 'Expected File'), $missingDbFiles);

$lines[] = '## Physical MIS Pages Without user_page_manage Rows';
$lines[] = '';
add_markdown_table($lines, array('Relative File'), $orphanFiles);

$lines[] = '## Pages With Permission Gaps';
$lines[] = '';
add_markdown_table($lines, array('Page ID', 'Feature', 'Page Name', 'Expected File', 'Assignments', 'Users With Access'), $missingPermissions);

$lines[] = '## Duplicate DB Routes';
$lines[] = '';
add_markdown_table($lines, array('Page ID', 'Feature', 'Page Name', 'Duplicate Route'), $duplicateRows);

$ignoredRows = array();
foreach ($ignoredPhpFiles as $ignoredFile) {
    $ignoredRows[] = array($ignoredFile);
}

$lines[] = '## Ignored Archive Or Backup PHP Files';
$lines[] = '';
add_markdown_table($lines, array('Relative File'), $ignoredRows);

$lines[] = '## Key Interpretation';
$lines[] = '';
$lines[] = '- `DB pages missing files` means `user_page_manage` points to a route that does not exist under `mis_mod/pages`.';
$lines[] = '- `Physical MIS pages without user_page_manage rows` means a PHP page exists but will not appear in DB-driven MIS menu/permission flow.';
$lines[] = '- `Permission gaps` means a page exists in DB but has no usable `user_roll_activity` access mapping.';
$lines[] = '- `Ignored archive or backup files` were excluded from orphan checks to keep the report focused on active routes.';
$lines[] = '';

$markdownReport = implode(PHP_EOL, $lines) . PHP_EOL;

$jsonPayload = array(
    'generated_at' => $generatedAt,
    'database' => $dbMeta,
    'mis_module' => array(
        'id' => $misModuleId,
        'module_file' => $misModule['module_file'],
        'module_link' => $misModuleLink,
        'module_link_exists' => $misModuleLinkExists
    ),
    'summary' => $summary,
    'feature_rows' => $featureRows,
    'missing_db_files' => $missingDbFiles,
    'orphan_files' => $orphanFiles,
    'permission_gaps' => $missingPermissions,
    'duplicate_db_routes' => $duplicateRows,
    'ignored_files' => $ignoredRows
);
$jsonReport = json_encode($jsonPayload, JSON_PRETTY_PRINT);

if ($markdownOnly) {
    echo $markdownReport;
    exit(0);
}

if ($jsonOnly) {
    echo $jsonReport;
    exit(0);
}

if (@file_put_contents($reportFile, $markdownReport) === false) {
    fwrite(STDERR, "Unable to write markdown report to " . $reportFile . PHP_EOL);
}

if (@file_put_contents($jsonFile, $jsonReport) === false) {
    fwrite(STDERR, "Unable to write JSON report to " . $jsonFile . PHP_EOL);
}

echo "MIS alignment audit completed." . PHP_EOL;
echo "Report: " . $reportFile . PHP_EOL;
echo "JSON: " . $jsonFile . PHP_EOL;
echo "Summary: DB pages=" . $summary['db_pages'] .
    ", missing_files=" . $summary['missing_db_files'] .
    ", orphan_files=" . $summary['orphan_files'] .
    ", permission_gaps=" . $summary['permission_gaps'] . PHP_EOL;
