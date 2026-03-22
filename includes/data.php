<?php
$siteDataPath = __DIR__ . '/../data/site.json';
$siteDataRaw = file_get_contents($siteDataPath);
$siteData = json_decode($siteDataRaw, true);

if (!is_array($siteData)) {
    $siteData = [];
}

$company = $siteData['company'] ?? [];
$services = $siteData['services'] ?? [];
$products = $siteData['products'] ?? [];
$capacities = $siteData['capacities'] ?? [];
