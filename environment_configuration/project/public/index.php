<?php
require_once '../repository/ConfigRepository.php';

$configRepo = new ConfigRepository();

// Get DB Config
$dbConfig = $configRepo->getDatabaseConfig();
echo "Database host: " . $dbConfig['host'] . "<br>";
echo "Database name: " . $dbConfig['name'] . "<br>";

// Get App Config
$appConfig = $configRepo->getAppConfig();
echo "App Name: " . $appConfig['name'] . "<br>";
echo "Environment: " . $appConfig['env'] . "<br>";
echo "Debug mode: " . ($appConfig['debug'] ? 'ON' : 'OFF') . "<br>";

// Get API Key
$apiKey = $configRepo->getApiKey();
echo "API Key: " . substr($apiKey, 0, 5) . "*****"; // don't print full key