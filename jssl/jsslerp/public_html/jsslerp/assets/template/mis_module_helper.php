<?php

if (!function_exists('resolve_mis_module_id')) {
    function resolve_mis_module_id()
    {
        $defaultId = 10;

        if (!function_exists('mysql_query')) {
            return $defaultId;
        }

        $query = @mysql_query(
            "SELECT id FROM user_module_manage " .
            "WHERE module_file='mis_mod' OR module_link LIKE 'mis_mod/%' " .
            "ORDER BY CASE WHEN module_file='mis_mod' THEN 0 ELSE 1 END, id LIMIT 1"
        );

        if ($query) {
            $row = @mysql_fetch_assoc($query);
            if ($row && isset($row['id']) && (int)$row['id'] > 0) {
                return (int)$row['id'];
            }
        }

        return $defaultId;
    }
}

if (!function_exists('resolve_mis_dashboard_href')) {
    function resolve_mis_dashboard_href($dashboardPage)
    {
        $dashboardPage = trim((string)$dashboardPage, '/');
        if ($dashboardPage === '') {
            $dashboardPage = 'inventory/home.php';
        }

        return '/mis_mod/pages/' . $dashboardPage . '?mod_id=' . resolve_mis_module_id();
    }
}
