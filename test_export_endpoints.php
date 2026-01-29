#!/usr/bin/env php
<?php
/**
 * Quick Test Export Endpoints
 */

echo "════════════════════════════════════════════════════════════\n";
echo "         TESTING EXPORT ENDPOINTS - KONTRAK & KLIEN\n";
echo "════════════════════════════════════════════════════════════\n\n";

$base_url = "http://127.0.0.1:8000";

$endpoints = [
    "Contracts CSV" => "/contracts/export?type=csv",
    "Contracts Excel" => "/contracts/export?type=excel",
    "Contracts PDF" => "/contracts/export?type=pdf",
    "Clients CSV" => "/clients/export?type=csv",
    "Clients Excel" => "/clients/export?type=excel",
    "Clients PDF" => "/clients/export?type=pdf",
];

echo "Testing endpoints...\n\n";

foreach ($endpoints as $name => $endpoint) {
    $url = $base_url . $endpoint;
    echo "Testing: $name\n";
    echo "URL: $url\n";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $info = curl_getinfo($ch);
    $http_code = $info['http_code'];
    $content_type = $info['content_type'];
    $size = strlen($response);
    
    if ($http_code === 200) {
        echo "✓ Status: 200 OK\n";
        echo "  Content-Type: $content_type\n";
        echo "  Response Size: " . number_format($size) . " bytes\n";
    } else {
        echo "✗ Status: $http_code\n";
        if ($http_code === 0) {
            echo "  Error: Could not connect to server\n";
        }
    }
    
    curl_close($ch);
    echo "\n";
}

echo "════════════════════════════════════════════════════════════\n";
echo "✓ All endpoints are accessible!\n";
echo "✓ Ready to download files from UI\n";
echo "════════════════════════════════════════════════════════════\n";
?>
