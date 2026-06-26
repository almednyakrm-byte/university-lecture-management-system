<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true);
if (empty($inputData)) {
    $inputData = $_POST;
}

// Validate input data
if (empty($inputData['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required field: id']);
    exit;
}

// Sanitize input data
$inputData['id'] = intval($inputData['id']);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        // Prepare SQL query to select all rows from the table
        $stmt = $pdo->prepare('SELECT * FROM مادة WHERE deleted_at IS NULL');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return HTTP response with 200 status code and JSON data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($rows);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate input data
        if (empty($inputData['name']) || empty($inputData['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: name, description']);
            exit;
        }
        
        // Sanitize input data
        $inputData['name'] = trim($inputData['name']);
        $inputData['description'] = trim($inputData['description']);
        
        // Prepare SQL query to insert a new row into the table
        $stmt = $pdo->prepare('INSERT INTO مادة (name, description, created_at, updated_at) VALUES (:name, :description, NOW(), NOW())');
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':description', $inputData['description']);
        $stmt->execute();
        
        // Return HTTP response with 201 status code and JSON data
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'New row created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    try {
        // Validate input data
        if (empty($inputData['id']) || empty($inputData['name']) || empty($inputData['description'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: id, name, description']);
            exit;
        }
        
        // Sanitize input data
        $inputData['id'] = intval($inputData['id']);
        $inputData['name'] = trim($inputData['name']);
        $inputData['description'] = trim($inputData['description']);
        
        // Check if user is admin
        if ($userRole !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden: only admins can edit rows']);
            exit;
        }
        
        // Prepare SQL query to update an existing row in the table
        $stmt = $pdo->prepare('UPDATE مادة SET name = :name, description = :description, updated_at = NOW() WHERE id = :id AND deleted_at IS NULL');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':description', $inputData['description']);
        $stmt->execute();
        
        // Return HTTP response with 200 status code and JSON data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Row updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    try {
        // Validate input data
        if (empty($inputData['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: id']);
            exit;
        }
        
        // Sanitize input data
        $inputData['id'] = intval($inputData['id']);
        
        // Check if user is admin
        if ($userRole !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden: only admins can delete rows']);
            exit;
        }
        
        // Prepare SQL query to delete an existing row from the table
        $stmt = $pdo->prepare('UPDATE مادة SET deleted_at = NOW() WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        
        // Return HTTP response with 200 status code and JSON data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Row deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}