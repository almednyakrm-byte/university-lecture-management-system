<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define table name
$tableName = 'طلاب';

// Define allowed fields for CRUD operations
$allowedFields = array('id', 'name', 'email', 'phone', 'address');

// Define validation rules
$validationRules = array(
    'name' => array('required' => true, 'min' => 3, 'max' => 50),
    'email' => array('required' => true, 'email' => true),
    'phone' => array('required' => true, 'min' => 10, 'max' => 15),
    'address' => array('required' => true, 'min' => 10, 'max' => 200),
);

// Validate input data
if (!validateInput($input, $validationRules)) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid input'));
    exit;
}

// Sanitize input data
$sanitizedInput = sanitizeInput($input, $allowedFields);

// Check user role for edits/deletions
if (isset($sanitizedInput['id']) && $_SESSION['user_role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Handle CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Get all records
        $stmt = $pdo->prepare("SELECT * FROM $tableName");
        $stmt->execute();
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($records);
        break;
    case 'POST':
        // Insert new record
        $stmt = $pdo->prepare("INSERT INTO $tableName (name, email, phone, address) VALUES (:name, :email, :phone, :address)");
        $stmt->execute($sanitizedInput);
        http_response_code(201);
        echo json_encode(array('message' => 'Record created successfully'));
        break;
    case 'PUT':
        // Update existing record
        $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id");
        $stmt->execute($sanitizedInput);
        http_response_code(200);
        echo json_encode(array('message' => 'Record updated successfully'));
        break;
    case 'DELETE':
        // Delete existing record
        $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
        $stmt->execute(array('id' => $sanitizedInput['id']));
        http_response_code(200);
        echo json_encode(array('message' => 'Record deleted successfully'));
        break;
    default:
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
        break;
}

function validateInput($input, $validationRules) {
    foreach ($validationRules as $field => $rules) {
        if (!isset($input[$field])) {
            return false;
        }
        if (isset($rules['required']) && empty($input[$field])) {
            return false;
        }
        if (isset($rules['min']) && strlen($input[$field]) < $rules['min']) {
            return false;
        }
        if (isset($rules['max']) && strlen($input[$field]) > $rules['max']) {
            return false;
        }
        if (isset($rules['email']) && !filter_var($input[$field], FILTER_VALIDATE_EMAIL)) {
            return false;
        }
    }
    return true;
}

function sanitizeInput($input, $allowedFields) {
    $sanitizedInput = array();
    foreach ($allowedFields as $field) {
        if (isset($input[$field])) {
            $sanitizedInput[$field] = filter_var($input[$field], FILTER_SANITIZE_STRING);
        }
    }
    return $sanitizedInput;
}

?>