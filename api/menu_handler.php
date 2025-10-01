<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


header('Content-Type: application/json');
require 'koneksi/config.php';

$action = $_GET['action'] ?? '';

try {
    if ($action === 'get_categories') {
        $stmt = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
        $categories = $stmt->fetchAll();
        echo json_encode($categories);
    } 
    elseif ($action === 'get_menus') {
        $category_id = $_GET['category_id'] ?? 'all';

        $sql = "SELECT item_id, item_name, description, price, image_url FROM menu_items WHERE is_available = 1";
        $params = [];

        if ($category_id !== 'all' && !empty($category_id)) {
            $sql .= " AND category_id = ?";
            $params[] = $category_id;
        }
        
        $sql .= " ORDER BY item_name ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $menus = $stmt->fetchAll();
        echo json_encode($menus);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}