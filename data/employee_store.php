<?php

// In-memory data store — no database setup required
// Data resets every time the server restarts

$employees = [
    [
        'id'         => 1,
        'name'       => 'Aisha Patel',
        'email'      => 'aisha.patel@example.com',
        'department' => 'Engineering',
        'salary'     => 45000,
    ],
    [
        'id'         => 2,
        'name'       => 'Rohan Mehta',
        'email'      => 'rohan.mehta@example.com',
        'department' => 'Marketing',
        'salary'     => 38000,
    ],
    [
        'id'         => 3,
        'name'       => 'Sneha Joshi',
        'email'      => 'sneha.joshi@example.com',
        'department' => 'Design',
        'salary'     => 42000,
    ],
];

$nextId = 4;


function &getStore(): array {
    global $employees;
    return $employees;
}

function getAll(): array {
    return getStore();
}

function getById(int $id): ?array {
    foreach (getStore() as $employee) {
        if ($employee['id'] === $id) {
            return $employee;
        }
    }
    return null;
}

function createRecord(array $data): array {
    global $nextId;
    $store       = &getStore();
    $newEmployee = array_merge(['id' => $nextId++], $data);
    $store[]     = $newEmployee;
    return $newEmployee;
}

function updateRecord(int $id, array $data): ?array {
    $store = &getStore();
    foreach ($store as $index => $employee) {
        if ($employee['id'] === $id) {
            $store[$index] = array_merge($employee, $data, ['id' => $id]);
            return $store[$index];
        }
    }
    return null;
}

function removeRecord(int $id): ?array {
    $store = &getStore();
    foreach ($store as $index => $employee) {
        if ($employee['id'] === $id) {
            $deleted = $store[$index];
            array_splice($store, $index, 1);
            return $deleted;
        }
    }
    return null;
}
