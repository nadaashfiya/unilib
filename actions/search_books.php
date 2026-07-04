<?php
// UniLib AJAX Book Search Suggestions Endpoint
// Returns JSON array of matching books (max 5 suggestions)

header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$query = trim($_GET['q'] ?? '');

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

try {
    $searchPattern = '%' . $query . '%';
    
    $stmt = $pdo->prepare("
        SELECT b.id, b.title, b.author, b.cover_image, b.available_copies, c.name as category_name
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.title LIKE :pattern1 
           OR b.author LIKE :pattern2 
        LIMIT 5
    ");
    $stmt->execute([
        'pattern1' => $searchPattern,
        'pattern2' => $searchPattern
    ]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($results);
} catch (PDOException $e) {
    error_log("AJAX Search suggestions query failure: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database failure']);
}
exit;
