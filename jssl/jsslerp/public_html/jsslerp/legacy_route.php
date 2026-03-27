<?php

function legacy_route($targetRelativePath)
{
    $rootPath = __DIR__;
    $targetRelativePath = ltrim(str_replace('\\', '/', $targetRelativePath), '/');
    $targetPath = realpath($rootPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetRelativePath));
    $normalizedRoot = str_replace('\\', '/', realpath($rootPath));
    $normalizedTarget = $targetPath ? str_replace('\\', '/', $targetPath) : '';

    if (!$targetPath || strpos($normalizedTarget, $normalizedRoot . '/') !== 0 || !is_file($targetPath)) {
        if (!headers_sent()) {
            header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
        }

        exit('Legacy route target not found.');
    }

    $wrapperFile = isset($_SERVER['SCRIPT_FILENAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']) : '';
    if ($wrapperFile === '') {
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
        $wrapperFile = isset($backtrace[1]['file']) ? str_replace('\\', '/', $backtrace[1]['file']) : '';
    }
    $wrapperRelativePath = '';
    if ($wrapperFile !== '' && strpos($wrapperFile, $normalizedRoot . '/') === 0) {
        $wrapperRelativePath = ltrim(substr($wrapperFile, strlen($normalizedRoot)), '/');
    }

    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
    $queryString = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '';
    $virtualScriptName = $scriptName;

    if ($wrapperRelativePath !== '' && $scriptName !== '' && substr($scriptName, -strlen($wrapperRelativePath)) === $wrapperRelativePath) {
        $scriptBase = substr($scriptName, 0, strlen($scriptName) - strlen($wrapperRelativePath));
        $virtualScriptName = rtrim($scriptBase, '/') . '/' . $targetRelativePath;
    }

    $virtualScriptDirectory = str_replace('\\', '/', dirname($virtualScriptName));
    if ($virtualScriptDirectory === '.' || $virtualScriptDirectory === '\\') {
        $virtualScriptDirectory = '/';
    }

    $virtualBaseHref = rtrim($virtualScriptDirectory, '/') . '/';
    $virtualRequestUri = $virtualScriptName . ($queryString !== '' ? '?' . $queryString : '');

    $GLOBALS['legacy_route_target_relative_path'] = $targetRelativePath;
    $GLOBALS['legacy_route_target_web_path'] = $virtualScriptName;
    $GLOBALS['legacy_route_base_href'] = $virtualBaseHref;

    $_SERVER['SCRIPT_NAME'] = $virtualScriptName;
    $_SERVER['PHP_SELF'] = $virtualScriptName;
    $_SERVER['REQUEST_URI'] = $virtualRequestUri;
    $_SERVER['DOCUMENT_URI'] = $virtualScriptName;

    chdir(dirname($targetPath));
    require basename($targetPath);
    exit;
}
