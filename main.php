<?php
$requested_uri = $_SERVER['REQUEST_URI'];

// Take the first part of the URI
$uri_parts = explode('/', trim($requested_uri, '/'));
$first_part = $uri_parts[0];

// Rename the data.zip file to the first part of the URI
$zip_file = 'data.zip';
$new_zip_file = $first_part . '.zip';
copy($zip_file, $new_zip_file);

header($_SERVER['SERVER_PROTOCOL'] . ' 200 OK');
header("Content-Type: application/zip");
header("Content-Transfer-Encoding: Binary");
header("Content-Length: " . filesize($new_zip_file));
header("Content-Disposition: attachment; filename=" . $new_zip_file);
readfile($new_zip_file);
unlink($new_zip_file);
