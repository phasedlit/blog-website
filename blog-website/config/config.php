<?php

define('SITE_NAME', 'My Blog');

define(
    'BASE_URL',
    'http://localhost/blog-website'
);


// Set timezone
date_default_timezone_set('Asia/Kolkata');


// Error reporting
error_reporting(E_ALL);


// Show errors during local development
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

?>
