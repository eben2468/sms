<?php
// Start output buffering
ob_start();

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Class Add Test</h1>";

// Test data
$class_data = [
    'action' => 'add',
    'class_name' => 'Test Class',
    'section' => 'X',
    'teacher_id' => 1, // Assuming teacher ID 1 exists
    'academic_session' => '2023-2024',
    'stream' => 'Science'
];

echo "<h2>Test Data:</h2>";
echo "<pre>";
print_r($class_data);
echo "</pre>";

// Simulate a POST request to class_actions.php
echo "<h2>Making Request:</h2>";

// Create cURL request
$ch = curl_init('http://localhost/sms/pages/academic/class_actions.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $class_data);

// Execute request
$response = curl_exec($ch);
$info = curl_getinfo($ch);
$error = curl_error($ch);
curl_close($ch);

// Output results
echo "<h2>Response Info:</h2>";
echo "<pre>";
print_r($info);
echo "</pre>";

if ($error) {
    echo "<h2>cURL Error:</h2>";
    echo $error;
}

echo "<h2>Raw Response:</h2>";
echo "<pre>";
echo htmlspecialchars($response);
echo "</pre>";

echo "<h2>Parsed Response:</h2>";
try {
    $json = json_decode($response, true);
    echo "<pre>";
    print_r($json);
    echo "</pre>";
} catch (Exception $e) {
    echo "Error parsing JSON: " . $e->getMessage();
}

// End output buffering and flush
ob_end_flush();
?> 