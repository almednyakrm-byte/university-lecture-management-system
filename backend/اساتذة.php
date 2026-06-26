<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = [
    '/get' => 'get',
    '/create' => 'create',
    '/update/:id' => 'update',
    '/delete/:id' => 'delete',
];

// Get route
$route = $_SERVER['REQUEST_URI'];
foreach ($routes as $pattern => $method) {
    if (preg_match('/^' . preg_quote($pattern, '/') . '$/', $route, $matches)) {
        $route = $matches;
        break;
    }
}

// Handle route
if ($route[0] == 'get') {
    // Get all teachers
    $stmt = $pdo->prepare('SELECT * FROM asatidha');
    $stmt->execute();
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($teachers);
    http_response_code(200);
} elseif ($route[0] == 'create') {
    // Validate input
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);

    // Insert teacher
    $stmt = $pdo->prepare('INSERT INTO asatidha (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();

    http_response_code(201);
    echo json_encode(['message' => 'Teacher created successfully']);
} elseif ($route[0] == 'update') {
    // Validate input
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone']) || !isset($route[1])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // Sanitize input
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);

    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Update teacher
    $stmt = $pdo->prepare('UPDATE asatidha SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':id', $route[1]);
    $stmt->execute();

    http_response_code(200);
    echo json_encode(['message' => 'Teacher updated successfully']);
} elseif ($route[0] == 'delete') {
    // Check if user is admin
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input
    if (!isset($route[1])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // Delete teacher
    $stmt = $pdo->prepare('DELETE FROM asatidha WHERE id = :id');
    $stmt->bindParam(':id', $route[1]);
    $stmt->execute();

    http_response_code(200);
    echo json_encode(['message' => 'Teacher deleted successfully']);
}



// db.php
<?php
$pdo = new PDO('mysql:host=localhost;dbname=database_name', 'username', 'password');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);



// login.php
<?php
// Login logic here
$_SESSION['logged_in'] = true;
$_SESSION['role'] = 'admin'; // or 'user'