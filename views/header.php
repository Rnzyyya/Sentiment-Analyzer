<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sentiment Analyzer - Analyze text sentiment using machine learning">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Sentiment Analyzer</title>
    <?php
    // Calculate the correct base path for assets
    // This works whether the document root is set to /public or to the project root
    if (!defined('ASSETS_BASE')) {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $scriptDir = dirname($scriptName);
        // Normalize the path
        $scriptDir = str_replace('\\', '/', $scriptDir);
        // If script is in root, use empty string, otherwise use the directory
        $basePath = ($scriptDir === '/' || $scriptDir === '.') ? '' : $scriptDir;
        // Ensure it starts with / if not empty
        if ($basePath !== '' && $basePath[0] !== '/') {
            $basePath = '/' . $basePath;
        }
        define('ASSETS_BASE', $basePath);
    }
    $cssPath = ASSETS_BASE . (ASSETS_BASE === '' ? '' : '/') . 'assets/css/style.css';
    // Remove double slashes
    $cssPath = str_replace('//', '/', $cssPath);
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="admin.php">Admin</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
