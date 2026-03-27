<?php

if (!function_exists('resolve_module_visuals')) {
    function resolve_module_visuals($moduleId)
    {
        $moduleId = (int) $moduleId;
        $defaultVisuals = array(
            1 => array('file' => 'accounts.png', 'label' => 'accounts'),
            2 => array('file' => 'hrm.png', 'label' => 'hrm'),
            3 => array('file' => 'purchase.png', 'label' => 'purchase'),
            4 => array('file' => 'warehouse.png', 'label' => 'warehouse'),
            5 => array('file' => 'sales.png', 'label' => 'sales'),
            8 => array('file' => 'lc.png', 'label' => 'lc'),
            9 => array('file' => 'production.png', 'label' => 'production'),
            10 => array('file' => 'mis.png', 'label' => 'mis'),
            14 => array('file' => 'crm.png', 'label' => 'crm'),
            16 => array('file' => 'crm.png', 'label' => 'crm'),
            26 => array('file' => 'damage.png', 'label' => 'damage')
        );

        $moduleFileMap = array(
            'acc_mod' => array('file' => 'accounts.png', 'label' => 'accounts'),
            'hrm_mod' => array('file' => 'hrm.png', 'label' => 'hrm'),
            'purchase_mod' => array('file' => 'purchase.png', 'label' => 'purchase'),
            'warehouse_mod' => array('file' => 'warehouse.png', 'label' => 'warehouse'),
            'sales_mod' => array('file' => 'sales.png', 'label' => 'sales'),
            'lc_mod' => array('file' => 'lc.png', 'label' => 'lc'),
            'production_mod' => array('file' => 'production.png', 'label' => 'production'),
            'mis_mod' => array('file' => 'mis.png', 'label' => 'mis'),
            'crm_mod' => array('file' => 'crm.png', 'label' => 'crm'),
            'damage_mod' => array('file' => 'damage.png', 'label' => 'damage')
        );

        if ($moduleId > 0 && function_exists('mysql_query')) {
            $moduleQuery = @mysql_query("SELECT module_file FROM user_module_manage WHERE id=" . $moduleId . " LIMIT 1");
            if ($moduleQuery) {
                $moduleRow = @mysql_fetch_assoc($moduleQuery);
                $moduleFile = isset($moduleRow['module_file']) ? trim($moduleRow['module_file']) : '';
                if ($moduleFile !== '' && isset($moduleFileMap[$moduleFile])) {
                    return $moduleFileMap[$moduleFile];
                }
            }
        }

        if (isset($defaultVisuals[$moduleId])) {
            return $defaultVisuals[$moduleId];
        }

        return array('file' => 'New_ERP.png', 'label' => 'default');
    }
}

