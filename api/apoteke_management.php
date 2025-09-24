<?php
// api/apoteke.php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/auth.php';

// Ensure user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

switch($method) {
    case 'GET':
        handleGet($db);
        break;
    case 'POST':
        handlePost($db);
        break;
    case 'PUT':
        handlePut($db);
        break;
    case 'DELETE':
        handleDelete($db);
        break;
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

function handleGet($db) {
    try {
        if (isset($_GET['id'])) {
            // Get single apoteka
            $stmt = $db->prepare("SELECT * FROM apoteke WHERE id = ? AND aktivan = 1");
            $stmt->execute([$_GET['id']]);
            $apoteka = $stmt->fetch();
            
            if ($apoteka) {
                echo json_encode(['success' => true, 'data' => $apoteka]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Apoteka not found']);
            }
        } else {
            // Get all apoteke
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $offset = ($page - 1) * $limit;
            
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            
            $whereClause = "WHERE aktivan = 1";
            $params = [];
            
            if ($search) {
                $whereClause .= " AND (ime_prezime LIKE ? OR grad LIKE ? OR adresa_apoteke LIKE ?)";
                $searchTerm = "%$search%";
                $params = [$searchTerm, $searchTerm, $searchTerm];
            }
            
            // Get total count
            $countStmt = $db->prepare("SELECT COUNT(*) as total FROM apoteke $whereClause");
            $countStmt->execute($params);
            $totalCount = $countStmt->fetch()['total'];
            
            // Get apoteke with pagination
            $sql = "SELECT * FROM apoteke $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $apoteke = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => $apoteke,
                'pagination' => [
                    'page' => $page,
                    'limit' => $limit,
                    'total' => $totalCount,
                    'totalPages' => ceil($totalCount / $limit)
                ]
            ]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handlePost($db) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['ime_prezime', 'adresa_apoteke', 'grad', 'postanski_broj', 'kontakt_telefon', 'odgovorna_osoba'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                echo json_encode(['success' => false, 'message' => "Field $field is required"]);
                return;
            }
        }
        
        $stmt = $db->prepare("INSERT INTO apoteke (ime_prezime, adresa_apoteke, grad, postanski_broj, kontakt_telefon, odgovorna_osoba, email, napomene, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([
            $input['ime_prezime'],
            $input['adresa_apoteke'],
            $input['grad'],
            $input['postanski_broj'],
            $input['kontakt_telefon'],
            $input['odgovorna_osoba'],
            $input['email'] ?? null,
            $input['napomene'] ?? null,
            $_SESSION['user_id']
        ]);
        
        if ($result) {
            $newId = $db->lastInsertId();
            echo json_encode(['success' => true, 'message' => 'Apoteka successfully created', 'id' => $newId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create apoteka']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handlePut($db) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($_GET['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID is required']);
            return;
        }
        
        $id = $_GET['id'];
        
        // Build update query dynamically
        $updateFields = [];
        $params = [];
        
        $allowedFields = ['ime_prezime', 'adresa_apoteke', 'grad', 'postanski_broj', 'kontakt_telefon', 'odgovorna_osoba', 'email', 'napomene'];
        
        foreach ($allowedFields as $field) {
            if (isset($input[$field])) {
                $updateFields[] = "$field = ?";
                $params[] = $input[$field];
            }
        }
        
        if (empty($updateFields)) {
            echo json_encode(['success' => false, 'message' => 'No fields to update']);
            return;
        }
        
        $sql = "UPDATE apoteke SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $db->prepare($sql);
        $result = $stmt->execute($params);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Apoteka successfully updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update apoteka']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handleDelete($db) {
    try {
        if (!isset($_GET['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID is required']);
            return;
        }
        
        $id = $_GET['id'];
        
        // Soft delete - set aktivan to 0
        $stmt = $db->prepare("UPDATE apoteke SET aktivan = 0 WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Apoteka successfully deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete apoteka']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>