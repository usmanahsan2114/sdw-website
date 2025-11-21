<?php
/**
 * Maintenance Mode Check Script
 * 
 * This script can be used as an alternative to .htaccess if mod_rewrite is not available.
 * To use this, rename index.html to index.html.bak and create a new index.php that includes this.
 * 
 * Or use this as a standalone check before including your main index.html
 */

// Check if maintenance mode is enabled via flag file
$maintenanceFlag = __DIR__ . '/.maintenance';
$maintenanceEnabled = file_exists($maintenanceFlag);

// Check if index.html exists
$indexHtml = __DIR__ . '/index.html';
$indexExists = file_exists($indexHtml);

// If maintenance is enabled OR index.html doesn't exist, show maintenance page
if ($maintenanceEnabled || !$indexExists) {
    // Set 503 status code (Service Temporarily Unavailable)
    http_response_code(503);
    header('Retry-After: 3600'); // Tell search engines to retry after 1 hour
    
    // Include maintenance page
    include __DIR__ . '/maintenance.html';
    exit;
}

// If we reach here, site is normal - redirect to index.html or include it
if ($indexExists) {
    // Option 1: Redirect to index.html
    header('Location: /index.html');
    exit;
    
    // Option 2: Include index.html content (uncomment if preferred)
    // readfile($indexHtml);
    // exit;
}

// Fallback: Show maintenance if something goes wrong
http_response_code(503);
include __DIR__ . '/maintenance.html';
exit;
?>

