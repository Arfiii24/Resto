<?php
require_once __DIR__ . '../koneksi/config.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

header('Content-Type: application/json');


$json = file_get_contents('php://input');
$data = json_decode($json, true);


if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON format']);
    exit();
}

// Validasi field yang diperlukan
$required_fields = ['full_name', 'username', 'email', 'password', 'confirm_password'];
foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Field $field is required"]);
        exit();
    }
}

// Validasi kesamaan password
if ($data['password'] !== $data['confirm_password']) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Password and confirmation do not match']);
    exit();
}

// Sanitasi input
$full_name = sanitize_input($data['full_name']);
$username = sanitize_input($data['username']);
$email = sanitize_input($data['email']);
$phone = isset($data['phone_number']) ? sanitize_input($data['phone_number']) : null;
$address = isset($data['address']) ? sanitize_input($data['address']) : null;

// Validasi format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit();
}

// Validasi kekuatan password
if (strlen($data['password']) < 8) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit();
}

try {
    // Cek apakah username atau email sudah terdaftar
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    
    if ($stmt->rowCount() > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Username or email already exists']);
        exit();
    }

    // Hash password
    $password_hash = password_hash($data['password'], PASSWORD_BCRYPT);

    //create random id
    $id = bin2hex(random_bytes(10));
    // Insert user baru ke database
    $stmt = $pdo->prepare("
        INSERT INTO users (
            user_id,
            username, 
            password, 
            email, 
            full_name, 
            phone_number, 
            address, 
            role, 
            created_at
        ) VALUES (?,?, ?, ?, ?, ?, ?, 'customer', NOW())
    ");

    $stmt->execute([
        $id,
        $username,
        $password_hash,
        $email,
        $full_name,
        $phone,
        $address
    ]);

    // Response sukses
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful',
        'user' => [
            'username' => $username,
            'email' => $email,
            'full_name' => $full_name
        ]
    ]);

} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'error' => ($_SERVER['SERVER_NAME'] === 'localhost') ? $e->getMessage() : null
    ]);
}