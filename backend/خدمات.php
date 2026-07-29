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

// Define routes
$routes = array(
    '/services' => array('GET', 'POST'),
    '/services/:id' => array('GET', 'PUT', 'DELETE')
);

// Get route and method
$route = explode('/', $_SERVER['REQUEST_URI']);
$route = $route[count($route) - 1];
$method = $_SERVER['REQUEST_METHOD'];

// Check if route and method are valid
if (!isset($routes[$route]) || !in_array($method, $routes[$route])) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Validate and sanitize input data
if ($method === 'POST' || $method === 'PUT') {
    // Validate input data
    $requiredFields = array('name', 'description');
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
    }

    // Sanitize input data
    $input['name'] = htmlspecialchars($input['name']);
    $input['description'] = htmlspecialchars($input['description']);
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($method === 'GET') {
    if ($route === 'services') {
        // Get all services
        $stmt = $db->prepare('SELECT * FROM services');
        $stmt->execute();
        $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($services);
    } elseif ($route === 'services/:id') {
        // Get service by ID
        $id = (int) explode('/', $_SERVER['REQUEST_URI'])[count(explode('/', $_SERVER['REQUEST_URI'])) - 2];
        $stmt = $db->prepare('SELECT * FROM services WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $service = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($service) {
            echo json_encode($service);
        } else {
            http_response_code(404);
            echo json_encode(array('error' => 'Not Found'));
        }
    }
}

// Handle POST request
if ($method === 'POST') {
    // Insert new service
    $stmt = $db->prepare('INSERT INTO services (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();
    http_response_code(201);
    echo json_encode(array('message' => 'Service created successfully'));
}

// Handle PUT request
if ($method === 'PUT') {
    // Update service
    $id = (int) explode('/', $_SERVER['REQUEST_URI'])[count(explode('/', $_SERVER['REQUEST_URI'])) - 2];
    $stmt = $db->prepare('UPDATE services SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':description', $input['description']);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Service updated successfully'));
}

// Handle DELETE request
if ($method === 'DELETE') {
    // Delete service
    $id = (int) explode('/', $_SERVER['REQUEST_URI'])[count(explode('/', $_SERVER['REQUEST_URI'])) - 2];
    $stmt = $db->prepare('DELETE FROM services WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(204);
    echo json_encode(array('message' => 'Service deleted successfully'));
}

// Close database connection
$db = null;