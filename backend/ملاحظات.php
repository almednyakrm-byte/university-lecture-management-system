<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/notes' => array(
        'GET' => 'getNotes',
        'POST' => 'createNote'
    ),
    '/notes/:id' => array(
        'GET' => 'getNote',
        'PUT' => 'updateNote',
        'DELETE' => 'deleteNote'
    )
);

// Get route and method
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Parse route parameters
$matches = array();
if (preg_match('/\/notes\/(\d+)/', $uri, $matches)) {
    $noteId = (int) $matches[1];
} else {
    $noteId = null;
}

// Get route and method
$route = $uri;
foreach ($routes as $r => $methods) {
    if (strpos($r, $uri) === 0) {
        $route = $r;
        break;
    }
}

// Get method
$method = $method;
if (isset($routes[$route][$method])) {
    $method = $routes[$route][$method];
}

// Call method
$method($noteId);

// Helper functions
function getNotes() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM notes');
    $stmt->execute();
    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($notes);
}

function createNote() {
    global $db;
    // Validate input
    if (!isset($input['title']) || !isset($input['content'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    // Sanitize input
    $title = $db->quote($input['title']);
    $content = $db->quote($input['content']);
    // Insert note
    $stmt = $db->prepare('INSERT INTO notes (title, content, user_id) VALUES (:title, :content, :user_id)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Note created successfully'));
}

function getNote($noteId) {
    global $db;
    if (!isset($noteId)) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Note not found'));
        exit;
    }
    $stmt = $db->prepare('SELECT * FROM notes WHERE id = :id');
    $stmt->bindParam(':id', $noteId);
    $stmt->execute();
    $note = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$note) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Note not found'));
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($note);
}

function updateNote($noteId) {
    global $db;
    if (!isset($noteId)) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Note not found'));
        exit;
    }
    // Validate input
    if (!isset($input['title']) || !isset($input['content'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    // Sanitize input
    $title = $db->quote($input['title']);
    $content = $db->quote($input['content']);
    // Update note
    $stmt = $db->prepare('UPDATE notes SET title = :title, content = :content WHERE id = :id');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':content', $content);
    $stmt->bindParam(':id', $noteId);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Note updated successfully'));
}

function deleteNote($noteId) {
    global $db;
    if (!isset($noteId)) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Note not found'));
        exit;
    }
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    // Delete note
    $stmt = $db->prepare('DELETE FROM notes WHERE id = :id');
    $stmt->bindParam(':id', $noteId);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Note deleted successfully'));
}