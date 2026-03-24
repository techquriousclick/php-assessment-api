<?php

require_once __DIR__ . '/../data/employee_store.php';
require_once __DIR__ . '/../controllers/employee_controller.php';

// -------------------------------------------------------
// Basic Router
// -------------------------------------------------------

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');

// Strip base path if running in a subdirectory
$basePath = '/api/employees';
$path = str_replace($basePath, '', $uri);

// Route: GET /api/employees
if ($method === 'GET' && $path === '') {
    getAllEmployees();

    // Route: GET /api/employees/{id}
} elseif ($method === 'GET' && preg_match('#^/(\d+)$#', $path, $matches)) {
    getEmployeeById((int) $matches[1]);

    // Route: POST /api/employees
} elseif ($method === 'POST' && $path === '') {
    createEmployee();

    // Route: PUT /api/employees/{id}
} elseif ($method === 'PUT' && preg_match('#^/(\d+)$#', $path, $matches)) {
    updateEmployee((int) $matches[1]);

    // Route: DELETE /api/employees/{id}
} elseif ($method === 'DELETE' && preg_match('#^/(\d+)$#', $path, $matches)) {
    deleteEmployee((int) $matches[1]);

    // -------------------------------------------------------
// TODO: Assessment Tasks — Add your new routes below
// -------------------------------------------------------

    // Part 2: POST /api/employees/{id}/credit
// } elseif ($method === 'POST' && preg_match('#^/(\d+)/credit$#', $path, $matches)) {
//     creditWallet((int)$matches[1]);

    // Part 2: POST /api/employees/{id}/debit
// } elseif ($method === 'POST' && preg_match('#^/(\d+)/debit$#', $path, $matches)) {
//     debitWallet((int)$matches[1]);

    // Part 4: GET /api/employees/{id}/transactions
// } elseif ($method === 'GET' && preg_match('#^/(\d+)/transactions$#', $path, $matches)) {
//     getTransactions((int)$matches[1]);

    // Part 5: PUT /api/employees/bulk-update
// } elseif ($method === 'PUT' && $path === '/bulk-update') {
//     bulkUpdateEmployees();

} else {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Route not found.']);
}
