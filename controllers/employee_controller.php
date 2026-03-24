<?php

// -------------------------------------------------------
// Helper: Send a JSON response
// -------------------------------------------------------

function sendResponse(int $statusCode, array $body): void {
    http_response_code($statusCode);
    echo json_encode($body);
    exit;
}

// -------------------------------------------------------
// Helper: Read and parse JSON request body
// -------------------------------------------------------

function getRequestBody(): ?array {
    $raw = file_get_contents('php://input');
    if (empty($raw)) return null;
    return json_decode($raw, true);
}


// -------------------------------------------------------
// GET /api/employees
// -------------------------------------------------------

function getAllEmployees(): void {
    $employees = getAll();
    sendResponse(200, [
        'success' => true,
        'count'   => count($employees),
        'data'    => $employees,
    ]);
}


// -------------------------------------------------------
// GET /api/employees/{id}
// -------------------------------------------------------

function getEmployeeById(int $id): void {
    $employee = getById($id);
    if (!$employee) {
        sendResponse(404, ['success' => false, 'message' => 'Employee not found.']);
    }
    sendResponse(200, ['success' => true, 'data' => $employee]);
}


// -------------------------------------------------------
// POST /api/employees
// -------------------------------------------------------

function createEmployee(): void {
    $body = getRequestBody();

    if (!$body) {
        sendResponse(400, ['success' => false, 'message' => 'Request body is required.']);
    }

    $name       = $body['name'] ?? null;
    $email      = $body['email'] ?? null;
    $department = $body['department'] ?? null;
    $salary     = $body['salary'] ?? null;

    if (!$name || !$email || !$department || $salary === null) {
        sendResponse(400, [
            'success' => false,
            'message' => 'name, email, department, and salary are required.',
        ]);
    }

    if (!is_numeric($salary) || $salary < 0) {
        sendResponse(400, [
            'success' => false,
            'message' => 'salary must be a non-negative number.',
        ]);
    }

    $newEmployee = createRecord([
        'name'       => $name,
        'email'      => $email,
        'department' => $department,
        'salary'     => (float)$salary,
    ]);

    sendResponse(201, [
        'success' => true,
        'message' => 'Employee created successfully.',
        'data'    => $newEmployee,
    ]);
}


// -------------------------------------------------------
// PUT /api/employees/{id}
// -------------------------------------------------------

function updateEmployee(int $id): void {
    $existing = getById($id);
    if (!$existing) {
        sendResponse(404, ['success' => false, 'message' => 'Employee not found.']);
    }

    $body = getRequestBody();
    if (!$body) {
        sendResponse(400, ['success' => false, 'message' => 'Request body is required.']);
    }

    if (isset($body['salary']) && (!is_numeric($body['salary']) || $body['salary'] < 0)) {
        sendResponse(400, [
            'success' => false,
            'message' => 'salary must be a non-negative number.',
        ]);
    }

    $allowedFields = ['name', 'email', 'department', 'salary'];
    $updateData    = array_intersect_key($body, array_flip($allowedFields));

    $updated = updateRecord($id, $updateData);

    sendResponse(200, [
        'success' => true,
        'message' => 'Employee updated successfully.',
        'data'    => $updated,
    ]);
}


// -------------------------------------------------------
// DELETE /api/employees/{id}
// -------------------------------------------------------

function deleteEmployee(int $id): void {
    $existing = getById($id);
    if (!$existing) {
        sendResponse(404, ['success' => false, 'message' => 'Employee not found.']);
    }

    removeRecord($id);

    sendResponse(200, [
        'success' => true,
        'message' => 'Employee deleted successfully.',
    ]);
}
