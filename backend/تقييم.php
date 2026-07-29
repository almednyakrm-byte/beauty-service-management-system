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

// Define API endpoints
$endpoints = [
    '/tqym' => [
        'GET' => function() use ($db) {
            // Select all evaluations
            $stmt = $db->prepare('SELECT * FROM تقييم');
            $stmt->execute();
            $evaluations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return json_encode($evaluations);
        },
        'POST' => function() use ($db, $inputData) {
            // Validate input data
            if (!isset($inputData['rating']) || !isset($inputData['comment'])) {
                http_response_code(400);
                return json_encode(['error' => 'Invalid input data']);
            }

            // Sanitize input data
            $rating = (int) $inputData['rating'];
            $comment = trim($inputData['comment']);

            // Insert new evaluation
            $stmt = $db->prepare('INSERT INTO تقييم (rating, comment, user_id) VALUES (:rating, :comment, :user_id)');
            $stmt->bindParam(':rating', $rating);
            $stmt->bindParam(':comment', $comment);
            $stmt->bindParam(':user_id', $userID);
            $stmt->execute();

            // Return success response
            http_response_code(201);
            return json_encode(['message' => 'Evaluation created successfully']);
        }
    ],
    '/tqym/{id}' => [
        'GET' => function($id) use ($db) {
            // Select evaluation by ID
            $stmt = $db->prepare('SELECT * FROM تقييم WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $evaluation = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$evaluation) {
                http_response_code(404);
                return json_encode(['error' => 'Evaluation not found']);
            }
            return json_encode($evaluation);
        },
        'PUT' => function($id) use ($db, $inputData, $userRole, $userID) {
            // Validate input data
            if (!isset($inputData['rating']) || !isset($inputData['comment'])) {
                http_response_code(400);
                return json_encode(['error' => 'Invalid input data']);
            }

            // Sanitize input data
            $rating = (int) $inputData['rating'];
            $comment = trim($inputData['comment']);

            // Check if user is admin or owner
            if ($userRole !== 'admin' && $userID !== (int) $id) {
                http_response_code(403);
                return json_encode(['error' => 'Forbidden']);
            }

            // Update evaluation
            $stmt = $db->prepare('UPDATE تقييم SET rating = :rating, comment = :comment WHERE id = :id');
            $stmt->bindParam(':rating', $rating);
            $stmt->bindParam(':comment', $comment);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Return success response
            http_response_code(200);
            return json_encode(['message' => 'Evaluation updated successfully']);
        },
        'DELETE' => function($id) use ($db, $userRole, $userID) {
            // Check if user is admin or owner
            if ($userRole !== 'admin' && $userID !== (int) $id) {
                http_response_code(403);
                return json_encode(['error' => 'Forbidden']);
            }

            // Delete evaluation
            $stmt = $db->prepare('DELETE FROM تقييم WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Return success response
            http_response_code(200);
            return json_encode(['message' => 'Evaluation deleted successfully']);
        }
    ]
];

// Get requested endpoint and method
$endpoint = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Check if endpoint is valid
if (!isset($endpoints[$endpoint])) {
    http_response_code(404);
    return json_encode(['error' => 'Endpoint not found']);
}

// Get endpoint methods
$endpointMethods = $endpoints[$endpoint];

// Check if method is valid
if (!isset($endpointMethods[$method])) {
    http_response_code(405);
    return json_encode(['error' => 'Method not allowed']);
}

// Call endpoint method
$response = $endpointMethods[$method]($endpoint);

// Set response headers
header('Content-Type: application/json');

// Output response
echo $response;