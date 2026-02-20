<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($action === 'login' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        echo json_encode(['success' => true, 'role' => $user['role'], 'username' => $user['username']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    }
    exit;
}

if ($action === 'register' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    $full_name = $data['full_name'] ?? '';

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, full_name) VALUES (?, ?, 'user', ?)");
        $stmt->execute([$username, $password, $full_name]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'check_auth') {
    echo json_encode([
        'logged_in' => isset($_SESSION['user_id']),
        'role' => $_SESSION['role'] ?? null,
        'username' => $_SESSION['username'] ?? null
    ]);
    exit;
}

if ($action === 'quotations') {
    if ($method === 'GET') {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        if ($_SESSION['role'] === 'admin') {
            $stmt = $pdo->query("SELECT * FROM quotations ORDER BY created_at DESC");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM quotations WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$_SESSION['user_id']]);
        }
        echo json_encode($stmt->fetchAll());
    } elseif ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $user_id = $_SESSION['user_id'] ?? null;
        
        $stmt = $pdo->prepare("INSERT INTO quotations (user_id, customer_name, contact_number, property_type, bhk, carpet_area, budget_type, total_cost) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $success = $stmt->execute([
            $user_id,
            $data['customer_name'],
            $data['contact_number'] ?? '',
            $data['property_type'],
            $data['bhk'],
            $data['carpet_area'],
            $data['budget_type'],
            $data['total_cost']
        ]);
        
        echo json_encode(['success' => $success]);
    }
    exit;
}

if ($action === 'delete_quotation' && $method === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(403);
        exit;
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'];
    
    // Admin can delete any, user can only delete their own
    if ($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("DELETE FROM quotations WHERE id = ?");
        $success = $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM quotations WHERE id = ? AND user_id = ?");
        $success = $stmt->execute([$id, $_SESSION['user_id']]);
    }
    echo json_encode(['success' => $success]);
    exit;
}


if ($action === 'admin_stats') {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Total Quotations
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM quotations");
    $total_count = $stmt->fetch()['count'];

    // Total Revenue (Estimate)
    $stmt = $pdo->query("SELECT SUM(total_cost) as total FROM quotations");
    $total_revenue = $stmt->fetch()['total'] ?? 0;

    // Popular Plan
    $stmt = $pdo->query("SELECT budget_type, COUNT(*) as count FROM quotations GROUP BY budget_type ORDER BY count DESC LIMIT 1");
    $popular = $stmt->fetch();
    $popular_plan = $popular ? $popular['budget_type'] : 'N/A';

    // Recent Activity (Last 5)
    $stmt = $pdo->query("SELECT customer_name, total_cost, created_at FROM quotations ORDER BY created_at DESC LIMIT 5");
    $recent = $stmt->fetchAll();

    echo json_encode([
        'total_requests' => $total_count,
        'total_revenue' => $total_revenue,
        'popular_plan' => $popular_plan,
        'recent_activity' => $recent
    ]);
    exit;
}
?>
