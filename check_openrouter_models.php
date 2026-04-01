<?php

echo "Checking OpenRouter Free Vision Models..." . PHP_EOL;

$ch = curl_init('https://openrouter.ai/api/v1/models');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

if (!$response) {
    die("Failed to fetch models." . PHP_EOL);
}

$data = json_decode($response, true);
$models = $data['data'] ?? [];
$found = false;

foreach ($models as $model) {
    $isFree = (isset($model['pricing']) && $model['pricing']['prompt'] == 0);
    $description = strtolower($model['description'] ?? '');
    $id = strtolower($model['id']);
    
    // Check for vision capability in ID or description
    $hasVision = str_contains($description, 'vision') || str_contains($id, 'vision');
    
    if ($isFree && $hasVision) {
        echo " - [FREE VISION] " . $model['id'] . " (Name: " . $model['name'] . ")" . PHP_EOL;
        $found = true;
    }
}

if (!$found) {
    echo "No free vision models found. Listing all models containing 'vision':" . PHP_EOL;
    foreach ($models as $model) {
        if (str_contains(strtolower($model['id']), 'vision')) {
            echo " - " . $model['id'] . " (Free: " . ($model['pricing']['prompt'] == 0 ? 'YES' : 'NO') . ")" . PHP_EOL;
        }
    }
}
