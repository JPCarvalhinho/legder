<?php
/**
 * Ledger – PHP backend
 * Stores all data in data.json in the same directory.
 *
 * Endpoints:
 *   GET  api.php        → returns the full JSON data object
 *   POST api.php        → body must be valid JSON; overwrites data.json
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Pre-flight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

define('DATA_FILE', __DIR__ . '/data.json');

// ---- GET ----
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists(DATA_FILE)) {
        echo json_encode(null);
        exit;
    }
    $raw = file_get_contents(DATA_FILE);
    // Validate it's still proper JSON before sending
    $decoded = json_decode($raw, true);
    if ($decoded === null) {
        echo json_encode(null);
        exit;
    }
    echo $raw;
    exit;
}

// ---- POST ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = file_get_contents('php://input');
    if (!$body) {
        http_response_code(400);
        echo json_encode(['error' => 'Empty body']);
        exit;
    }

    // Validate JSON
    $decoded = json_decode($body, true);
    if ($decoded === null) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON']);
        exit;
    }

    // Basic structure check
    if (!isset($decoded['categories']) || !isset($decoded['entries']) || !isset($decoded['names'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields: categories, entries, names']);
        exit;
    }

    // Write atomically: write to temp file then rename
    $tmp = DATA_FILE . '.tmp';
    $written = file_put_contents($tmp, $body, LOCK_EX);
    if ($written === false) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to write data file. Check folder permissions.']);
        exit;
    }
    rename($tmp, DATA_FILE);

    echo json_encode(['ok' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
