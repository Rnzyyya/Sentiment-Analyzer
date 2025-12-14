<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sentiment Analyzer - Analyze text sentiment using machine learning">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Sentiment Analyzer</title>
    <?php
    // Calculate the correct base path for assets
    // Assets are in public/assets, so we need to adjust based on script location
    if (!defined('ASSETS_BASE')) {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $scriptDir = dirname($scriptName);
        // Normalize the path
        $scriptDir = str_replace('\\', '/', $scriptDir);
        
        // Check if script is in public folder
        $isInPublic = strpos($scriptName, '/public/') !== false || strpos($scriptName, '\\public\\') !== false;
        
        if ($isInPublic) {
            // Script is in public folder, assets are in the same folder
            $basePath = ($scriptDir === '/' || $scriptDir === '.') ? '' : $scriptDir;
        } else {
            // Script is in root, assets are in public folder
            $basePath = ($scriptDir === '/' || $scriptDir === '.') ? 'public' : $scriptDir . '/public';
        }
        
        // Ensure it starts with / if not empty
        if ($basePath !== '' && $basePath[0] !== '/') {
            $basePath = '/' . $basePath;
        }
        define('ASSETS_BASE', $basePath);
    }
    $cssPath = ASSETS_BASE . (ASSETS_BASE === '' ? '' : '/') . 'assets/css/style.css';
    // Remove double slashes
    $cssPath = str_replace('//', '/', $cssPath);
    
    // Calculate navigation paths based on script location
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $isInPublic = strpos($scriptName, '/public/') !== false || strpos($scriptName, '\\public\\') !== false;
    
    if ($isInPublic) {
        // Script is in public folder, so index.php is one level up
        $indexPath = '../index.php';
        $adminPath = 'admin.php';
    } else {
        // Script is in root, so index.php is here and admin.php is in public
        $indexPath = 'index.php';
        $adminPath = 'public/admin.php';
    }
    ?>
    <link rel="stylesheet" href="<?php echo $cssPath; ?>">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="nav-brand">
                    <h2>🔍 Sentiment Analyzer</h2>
                </div>
                <ul class="nav-menu">
                    <li><a href="<?php echo $indexPath; ?>">Home</a></li>
                    <li><a href="<?php echo $adminPath; ?>">Admin</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
