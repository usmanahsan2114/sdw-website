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

// If maintenance is enabled, show maintenance page
if ($maintenanceEnabled) {
    // Set 503 status code (Service Temporarily Unavailable)
    http_response_code(503);
    header('Retry-After: 3600'); // Tell search engines to retry after 1 hour
    
    // Include maintenance page
    include __DIR__ . '/maintenance.php';
    exit;
}

// If we reach here, site is normal - let the script continue


// End of check
?>

