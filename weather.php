<?php

use Sandeepbhattarai\WeatherApp\WeatherService;

require_once __DIR__ . '/vendor/autoload.php';

$weatherService = new WeatherService();

if ($argc < 2) {
    echo 'Correct Usage: php weather.php city';
    exit(1);
}

$city = $argv['1'];
echo "Getting weather for $city...\n";

try {
    $weather = $weatherService->getWeather($city);
} catch (Exception $e) {
    echo $e->getMessage() . "\n";
    exit(1);
}

if (!$weather) {
    echo "City not found.\n";
    exit(1);
}

echo "\n";

echo "City: " . $weather['city'] . "\n";
echo "Temperature: " . $weather['temperature'] . "°C\n";
echo "Description: " . $weather['description'] . "\n";
echo "Humidity: " . $weather['humidity'] . "\n";
var_dump($weather);
