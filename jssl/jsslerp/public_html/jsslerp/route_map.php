<?php
session_start();

$basePath = str_replace('\\', '/', __DIR__);
$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

$requestedPaths = array(
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/login/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/login/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/login/pages/main/home_2.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/UserApps/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/UserApps/chat.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/UserApps/message.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/asset_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/asset_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/bill_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/bill_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/bill_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/crm_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/crm_mod/pages/home/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/crm_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/customer_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/customer_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/damage_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/damage_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/damage_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/export_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/export_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/export_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/hrm_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/hrm_mod/pages/home/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/hrm_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/lc_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/lc_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/lc_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/licence_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/licence_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/loan_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/loan_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/mis_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/mis_mod/pages/home/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/mis_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/pharma_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/pharma_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/pos_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/pos_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/pos_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/production_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/production_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/production_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/purchase_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/purchase_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/purchase_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/sales_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/sales_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/sales_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/sec_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/task_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/task_mod/pages/home/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/task_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/transport_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/transport_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/transport_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/user_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/user_mod/pages/home/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/user_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/vehicle_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/vehicle_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/vehicle_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/vendor_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/vendor_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/warehouse_mod/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/warehouse_mod/pages/main/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/warehouse_mod/pages/main/home.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/EmployeePortal/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/apps/index.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/home.php?mod_id=1',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/warehouse_mod/pages/main/home.php?mod_id=4',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/sales_mod/pages/main/home.php?mod_id=5',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/purchase_mod/pages/main/home.php?mod_id=3',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/hrm_mod/pages/home/home.php?mod_id=7',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/mis_mod/pages/main/home.php?mod_id=8',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/crm_mod/pages/home/home.php?mod_id=9',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/bill_mod/pages/main/home.php?mod_id=10',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/customer_mod/pages/main/home.php?mod_id=11',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/vendor_mod/pages/main/home.php?mod_id=12',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/vehicle_mod/pages/main/home.php?mod_id=13',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/transport_mod/pages/main/home.php?mod_id=14',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/task_mod/pages/home/home.php?mod_id=15',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/pos_mod/pages/main/home.php?mod_id=16',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/damage_mod/pages/main/home.php?mod_id=17',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/licence_mod/pages/main/home.php?mod_id=28',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/project_info.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/user_manage.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/credit_note.php?mhafuz=2',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/debit_note.php?mhafuz=2',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/journal_note_new.php?mhafuz=2',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/coutra_note_new.php?mhafuz=2',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/select_unfinished_voucher.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/unchecked_voucher_view.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/voucher_view.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/debit_note_request.php?mhafuz=2',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/payment_request_pending_ca.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/payment_request_pending_fc.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/payment_request_pending_om.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/payment_request_pending_ceo.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/payment_request_status.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/payment_letter_status.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/receipt_voucher_dealer_selection.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/payment_voucher_vendor_selection.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/bill_create.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/select_bill.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/invoice_create.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/invoice_select.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/chart_of_accounts2.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/ledger_account1_report.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/transaction_listledger.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/sale_proceeds_received_and_deposited.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/receipt&paymant.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/receipt&paymant_ledger.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/cash_book.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/bank_book.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/trial_balance_detail_new.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/consolidated_trial_balance.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/financial_statement.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/financial_appropriation_accounts_new.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/financial_profit_loss.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/ch_received_amt.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/ch_received_list.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/sr_received_amt.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/purchased_verify_black_tea.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/purchased_verify_packing_materials.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/purchased_verify_local_purchase.php',
    '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/acc_mod/pages/files/logout.php'
);

function normalize_requested_path($path)
{
    $path = str_replace('\\', '/', trim($path));
    $query = '';

    if (strpos($path, '?') !== false) {
        list($path, $query) = explode('?', $path, 2);
        $query = '?' . $query;
    }

    $prefix = '/ERP-PHP-back-end/jssl/jsslerp/public_html/jsslerp/';
    $altPrefix = '/jssl/jsslerp/public_html/jsslerp/';

    if (strpos($path, $prefix) === 0) {
        $path = substr($path, strlen($prefix));
    } elseif (strpos($path, $altPrefix) === 0) {
        $path = substr($path, strlen($altPrefix));
    } else {
        $path = ltrim($path, '/');
    }

    return array(trim($path, '/'), $query);
}

function local_path_from_relative($basePath, $relativePath)
{
    return $basePath . '/' . trim(str_replace('\\', '/', $relativePath), '/');
}

function route_url($baseUrl, $relativePath, $query = '')
{
    return $baseUrl . '/' . trim(str_replace('\\', '/', $relativePath), '/') . $query;
}

function route_label($relativePath)
{
    $parts = explode('/', trim($relativePath, '/'));
    $count = count($parts);

    if ($count === 1) {
        return $parts[0];
    }

    return $parts[0] . ' / ' . $parts[$count - 1];
}

function route_sort_key($route)
{
    return $route['relative_path'] . $route['query'];
}

function should_prefer_route_variant($candidate, $current)
{
    if ($current === null) {
        return true;
    }

    if ($current['query'] === '' && $candidate['query'] !== '') {
        return true;
    }

    if ($current['query'] !== '' && $candidate['query'] === '') {
        return false;
    }

    return strcmp(route_sort_key($candidate), route_sort_key($current)) < 0;
}

function build_requested_routes($requestedPaths, $basePath, $baseUrl)
{
    $routes = array();
    $seenVariants = array();

    foreach ($requestedPaths as $requestedPath) {
        list($relativePath, $query) = normalize_requested_path($requestedPath);
        $variantKey = $relativePath . $query;

        if ($relativePath === '' || isset($seenVariants[$variantKey])) {
            continue;
        }

        $seenVariants[$variantKey] = true;
        $localPath = local_path_from_relative($basePath, $relativePath);
        $localKey = str_replace('\\', '/', $localPath);
        $variant = array(
            'label' => route_label($relativePath),
            'relative_path' => $relativePath,
            'url' => route_url($baseUrl, $relativePath, $query),
            'query' => $query
        );

        if (!isset($routes[$localKey])) {
            $routes[$localKey] = array(
                'label' => $variant['label'],
                'relative_path' => $relativePath,
                'local_path' => $localPath,
                'url' => $variant['url'],
                'exists' => is_file($localPath),
                'query' => $query,
                'variants' => array($variant)
            );
            continue;
        }

        $routes[$localKey]['variants'][] = $variant;

        if (should_prefer_route_variant($variant, $routes[$localKey])) {
            $routes[$localKey]['label'] = $variant['label'];
            $routes[$localKey]['relative_path'] = $relativePath;
            $routes[$localKey]['url'] = $variant['url'];
            $routes[$localKey]['query'] = $query;
        }
    }

    $routes = array_values($routes);

    foreach ($routes as &$route) {
        usort($route['variants'], function ($a, $b) {
            return strcmp(route_sort_key($a), route_sort_key($b));
        });
    }
    unset($route);

    usort($routes, function ($a, $b) {
        return strcmp($a['relative_path'] . $a['query'], $b['relative_path'] . $b['query']);
    });

    return $routes;
}

function is_archived_name($name)
{
    $normalized = strtolower(trim($name));

    if ($normalized === '') {
        return false;
    }

    if (preg_match('/(?:^|[_\\-])(old|backup|copy|bck|demo|test|last)(?:$|[_\\-])/', $normalized)) {
        return true;
    }

    if (preg_match('/(?:19|20)\d{2}(?:[_\\-]?\d{2}){1,2}$/', $normalized)) {
        return true;
    }

    if (preg_match('/[_\\-]\d{6,8}$/', $normalized)) {
        return true;
    }

    return false;
}

function should_skip_dir($dirname)
{
    $skip = array(
        '.git', 'assets', 'template', 'templates', 'support', 'classes', 'config', 'inc',
        'vendor', 'tcpdf', 'TCPDF', 'examples', 'fonts', 'cache', 'storage', 'logs'
    );

    return in_array($dirname, $skip, true) || is_archived_name($dirname);
}

function should_skip_route_file($relativePath)
{
    $relativePath = str_replace('\\', '/', $relativePath);
    $parts = explode('/', $relativePath);

    foreach ($parts as $part) {
        if (is_archived_name(pathinfo($part, PATHINFO_FILENAME))) {
            return true;
        }
    }

    return false;
}

function is_useful_route($relativePath)
{
    $relativePath = str_replace('\\', '/', $relativePath);
    $basename = basename($relativePath);

    if ($basename === 'route_map.php' || should_skip_route_file($relativePath)) {
        return false;
    }

    return in_array($basename, array('index.php', 'home.php', 'home_2.php', 'logout.php'), true);
}

function discover_routes($basePath, $baseUrl, $requestedRoutes)
{
    $routes = array();
    $requestedLocalPaths = array();

    foreach ($requestedRoutes as $route) {
        $requestedLocalPaths[str_replace('\\', '/', $route['local_path'])] = true;
    }

    $directoryIterator = new RecursiveDirectoryIterator($basePath, FilesystemIterator::SKIP_DOTS);
    $filter = new RecursiveCallbackFilterIterator($directoryIterator, function ($current, $key, $iterator) {
        if ($current->isDir()) {
            return !should_skip_dir($current->getFilename());
        }

        return strtolower($current->getExtension()) === 'php';
    });

    $iterator = new RecursiveIteratorIterator($filter);

    foreach ($iterator as $fileInfo) {
        $fullPath = str_replace('\\', '/', $fileInfo->getPathname());
        $relativePath = ltrim(substr($fullPath, strlen($basePath)), '/');

        if (!is_useful_route($relativePath) || isset($requestedLocalPaths[$fullPath])) {
            continue;
        }

        $groupParts = explode('/', $relativePath);
        $group = $groupParts[0];

        if (!isset($routes[$group])) {
            $routes[$group] = array();
        }

        $routes[$group][$relativePath] = array(
            'label' => route_label($relativePath),
            'relative_path' => $relativePath,
            'local_path' => $fullPath,
            'url' => route_url($baseUrl, $relativePath),
            'exists' => true,
            'query' => ''
        );
    }

    ksort($routes);
    foreach ($routes as $group => $items) {
        ksort($items);
        $routes[$group] = array_values($items);
    }

    return $routes;
}

$requestedRoutes = build_requested_routes($requestedPaths, $basePath, $baseUrl);
$discoveredRoutes = discover_routes($basePath, $baseUrl, $requestedRoutes);
$missingRoutes = array_values(array_filter($requestedRoutes, function ($route) {
    return !$route['exists'];
}));
$discoveredCount = 0;

foreach ($discoveredRoutes as $groupRoutes) {
    $discoveredCount += count($groupRoutes);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Route Map</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f3f6fb; color: #1d2a3a; }
        .wrap { max-width: 1360px; margin: 0 auto; padding: 24px; }
        .card { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba(12, 35, 64, 0.08); padding: 20px; margin-bottom: 20px; }
        h1, h2, h3 { margin: 0 0 14px; }
        h1 { font-size: 28px; }
        h2 { font-size: 20px; }
        h3 { font-size: 17px; padding-top: 12px; border-top: 1px solid #e2eaf2; }
        p { margin: 0 0 12px; color: #556274; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 14px; }
        .item { border: 1px solid #dbe4ef; border-radius: 10px; padding: 12px; background: #fbfdff; }
        .item strong { display: block; margin-bottom: 6px; }
        a { color: #0d5cab; text-decoration: none; word-break: break-all; }
        a:hover { text-decoration: underline; }
        .mono { font-family: Consolas, monospace; font-size: 13px; color: #4f6075; word-break: break-all; }
        .meta { font-size: 13px; color: #667789; margin-top: 8px; }
        .ok { color: #147a45; font-weight: 700; }
        .bad { color: #b42318; font-weight: 700; }
        .note { background: #eef6ff; border-left: 4px solid #0d5cab; }
        .warning { background: #fff4e5; border-left: 4px solid #f79009; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card note">
            <h1>Project Route Map</h1>
            <p>This page now builds links from the current site path, so the generated URLs follow <span class="mono"><?=htmlspecialchars($baseUrl)?></span> instead of the old hardcoded <span class="mono">/jsslerp/...</span> path.</p>
            <p>Requested unique files: <strong><?=count($requestedRoutes)?></strong> | Missing files: <strong><?=count($missingRoutes)?></strong> | Extra discovered route files: <strong><?=$discoveredCount?></strong></p>
        </div>

        <?php if (!empty($missingRoutes)) { ?>
        <div class="card warning">
            <h2>Missing Or Wrong Paths</h2>
            <p>These requested URLs point to files that do not exist in this project tree. Keeping them visible here helps catch 404 links quickly.</p>
            <div class="grid">
                <?php foreach ($missingRoutes as $route) { ?>
                    <div class="item">
                        <strong><?=htmlspecialchars($route['label'])?></strong>
                        <div class="bad">Missing file</div>
                        <div class="meta"><?=htmlspecialchars($route['relative_path'] . $route['query'])?></div>
                        <div class="mono"><?=htmlspecialchars($route['local_path'])?></div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>

        <div class="card">
            <h2>Requested Route Links</h2>
            <div class="grid">
                <?php foreach ($requestedRoutes as $route) { ?>
                    <div class="item">
                        <strong><?=htmlspecialchars($route['label'])?></strong>
                        <div class="<?=$route['exists'] ? 'ok' : 'bad'?>"><?=$route['exists'] ? 'Ready' : 'Missing file'?></div>
                        <?php if ($route['exists']) { ?>
                            <a href="<?=htmlspecialchars($route['url'])?>" target="_blank"><?=htmlspecialchars($route['url'])?></a>
                        <?php } else { ?>
                            <div class="mono"><?=htmlspecialchars($route['url'])?></div>
                        <?php } ?>
                        <div class="meta"><?=htmlspecialchars($route['relative_path'] . $route['query'])?></div>
                        <?php if (count($route['variants']) > 1) { ?>
                            <div class="meta">Variants: <?=count($route['variants'])?></div>
                            <?php foreach ($route['variants'] as $variant) { ?>
                                <div class="mono">
                                    <a href="<?=htmlspecialchars($variant['url'])?>" target="_blank"><?=htmlspecialchars($variant['relative_path'] . $variant['query'])?></a>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="card">
            <h2>Extra PHP Route Links</h2>
            <p>Useful entry-type PHP files were auto-discovered from the active project folders. Backup, old, copy, dated, and already-requested files are hidden to keep this shorter.</p>
            <?php foreach ($discoveredRoutes as $group => $groupRoutes) { ?>
                <h3><?=htmlspecialchars($group)?></h3>
                <div class="grid">
                    <?php foreach ($groupRoutes as $route) { ?>
                        <div class="item">
                            <strong><?=htmlspecialchars($route['label'])?></strong>
                            <a href="<?=htmlspecialchars($route['url'])?>" target="_blank"><?=htmlspecialchars($route['url'])?></a>
                            <div class="meta"><?=htmlspecialchars($route['relative_path'])?></div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
