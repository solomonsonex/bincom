<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../core/conn.php';
require_once __DIR__ . '/../modules/Lists.php';

$response = [
    'status' => false,
    'data' => [],
    'message' => ''
];

$data = json_decode(file_get_contents('php://input'), true) ?? [];

$records = $data['data'] ?? [];
$pu = isset($data['pu']) ? (int) $data['pu'] : 0;

if ($pu <= 0 || empty($records)) {
    $response['message'] = 'Missing Polling unit or Election results data';
    echo json_encode($response);
    exit;
}

try {
    $Elections = new Elections($conn);
    $res = $Elections->uploadResults($pu, $records);

    $response['status'] = $res['status'];
    $response['message'] = $res['message'];
} catch (Exception $e) {
    http_response_code(500);
    $response['message'] = 'Server error: ' . $e->getMessage();
}

echo json_encode($response);
exit;
