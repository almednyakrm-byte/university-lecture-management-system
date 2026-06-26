<?php
require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get the user role
$user_role = $_SESSION['user_role'];

// Handle GET requests
if ($method === 'GET') {
    // Get the course ID from the URL parameter
    $course_id = $_GET['id'] ?? null;

    // Check if the user is an admin to allow edits/deletions
    if ($course_id && ($user_role !== 'admin')) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Select all courses or a specific course
    if ($course_id) {
        $stmt = $pdo->prepare('SELECT * FROM محاضرات WHERE id = :id');
        $stmt->bindParam(':id', $course_id);
        $stmt->execute();
        $course = $stmt->fetch();
        if (!$course) {
            http_response_code(404);
            echo json_encode(array('error' => 'Not Found'));
            exit;
        }
        echo json_encode($course);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM محاضرات');
        $stmt->execute();
        $courses = $stmt->fetchAll();
        echo json_encode($courses);
    }
}

// Handle POST requests
if ($method === 'POST') {
    // Get the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the request body
    if (!isset($data['title']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }

    // Sanitize the request body
    $title = filter_var($data['title'], FILTER_SANITIZE_STRING);
    $description = filter_var($data['description'], FILTER_SANITIZE_STRING);

    // Insert the new course
    $stmt = $pdo->prepare('INSERT INTO محاضرات (title, description) VALUES (:title, :description)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return the newly created course
    $course_id = $pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT * FROM محاضرات WHERE id = :id');
    $stmt->bindParam(':id', $course_id);
    $stmt->execute();
    $course = $stmt->fetch();
    echo json_encode($course);
}

// Handle PUT requests
if ($method === 'PUT') {
    // Get the request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the request body
    if (!isset($data['id']) || !isset($data['title']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Bad Request'));
        exit;
    }

    // Sanitize the request body
    $id = filter_var($data['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($data['title'], FILTER_SANITIZE_STRING);
    $description = filter_var($data['description'], FILTER_SANITIZE_STRING);

    // Check if the user is an admin to allow edits
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update the course
    $stmt = $pdo->prepare('UPDATE محاضرات SET title = :title, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return the updated course
    $stmt = $pdo->prepare('SELECT * FROM محاضرات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $course = $stmt->fetch();
    echo json_encode($course);
}

// Handle DELETE requests
if ($method === 'DELETE') {
    // Get the course ID from the URL parameter
    $course_id = $_GET['id'] ?? null;

    // Check if the user is an admin to allow deletions
    if ($course_id && ($user_role !== 'admin')) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete the course
    if ($course_id) {
        $stmt = $pdo->prepare('DELETE FROM محاضرات WHERE id = :id');
        $stmt->bindParam(':id', $course_id);
        $stmt->execute();

        // Return a success message
        echo json_encode(array('message' => 'Course deleted successfully'));
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not Found'));
    }
}

// Set the Content-Type header
header('Content-Type: application/json');