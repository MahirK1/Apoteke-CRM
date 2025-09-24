<?php
// api/posjete.php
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
        if (isset($_GET['calendar'])) {
            // Get calendar events format
            handleCalendarEvents($db);
            return;
        }
        
        if (isset($_GET['id'])) {
            // Get single posjeta
            $stmt = $db->prepare("
                SELECT p.*, 
                       u.ime as komercijalista_ime, u.prezime as komercijalista_prezime,
                       a.ime_prezime as apoteka_ime, a.adresa_apoteke, a.grad
                FROM posjete p
                JOIN users u ON p.komercijalista_id = u.id
                JOIN apoteke a ON p.apoteka_id = a.id
                WHERE p.id = ?
            ");
            $stmt->execute([$_GET['id']]);
            $posjeta = $stmt->fetch();
            
            if ($posjeta) {
                echo json_encode(['success' => true, 'data' => $posjeta]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Posjeta not found']);
            }
        } else {
            // Get all posjete with filters
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $offset = ($page - 1) * $limit;
            
            $whereConditions = [];
            $params = [];
            
            // Filter by komercijalista
            if (isset($_GET['komercijalista_id'])) {
                $whereConditions[] = "p.komercijalista_id = ?";
                $params[] = $_GET['komercijalista_id'];
            }
            
            // Filter by status
            if (isset($_GET['status'])) {
                $whereConditions[] = "p.status = ?";
                $params[] = $_GET['status'];
            }
            
            // Filter by date range
            if (isset($_GET['start_date'])) {
                $whereConditions[] = "p.datum_posjete >= ?";
                $params[] = $_GET['start_date'];
            }
            
            if (isset($_GET['end_date'])) {
                $whereConditions[] = "p.datum_posjete <= ?";
                $params[] = $_GET['end_date'];
            }
            
            // If user is not admin, only show their visits
            if ($_SESSION['user_type'] !== 'admin') {
                $whereConditions[] = "p.komercijalista_id = ?";
                $params[] = $_SESSION['user_id'];
            }
            
            $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
            
            // Get total count
            $countSql = "SELECT COUNT(*) as total FROM posjete p $whereClause";
            $countStmt = $db->prepare($countSql);
            $countStmt->execute($params);
            $totalCount = $countStmt->fetch()['total'];
            
            // Get posjete
            $sql = "
                SELECT p.*, 
                       u.ime as komercijalista_ime, u.prezime as komercijalista_prezime,
                       a.ime_prezime as apoteka_ime, a.adresa_apoteke, a.grad
                FROM posjete p
                JOIN users u ON p.komercijalista_id = u.id
                JOIN apoteke a ON p.apoteka_id = a.id
                $whereClause
                ORDER BY p.datum_posjete DESC 
                LIMIT ? OFFSET ?
            ";
            
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $posjete = $stmt->fetchAll();
            
            echo json_encode([
                'success' => true,
                'data' => $posjete,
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

function handleCalendarEvents($db) {
    try {
        $start_date = $_GET['start'] ?? date('Y-m-01');
        $end_date = $_GET['end'] ?? date('Y-m-t');
        
        $whereConditions = ["p.datum_posjete BETWEEN ? AND ?"];
        $params = [$start_date, $end_date];
        
        // If user is not admin, only show their visits
        if ($_SESSION['user_type'] !== 'admin') {
            $whereConditions[] = "p.komercijalista_id = ?";
            $params[] = $_SESSION['user_id'];
        }
        
        $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        
        $stmt = $db->prepare("
            SELECT p.*, 
                   u.ime as komercijalista_ime, u.prezime as komercijalista_prezime,
                   a.ime_prezime as apoteka_ime, a.grad
            FROM posjete p
            JOIN users u ON p.komercijalista_id = u.id
            JOIN apoteke a ON p.apoteka_id = a.id
            $whereClause
            ORDER BY p.datum_posjete ASC
        ");
        $stmt->execute($params);
        $posjete = $stmt->fetchAll();
        
        // Format for FullCalendar
        $events = [];
        foreach ($posjete as $posjeta) {
            $color = '';
            switch ($posjeta['status']) {
                case 'zakazana':
                    $color = '#ffc107'; // warning yellow
                    break;
                case 'zavrsena':
                    $color = '#28a745'; // success green
                    break;
                case 'otkazana':
                    $color = '#dc3545'; // danger red
                    break;
            }
            
            $events[] = [
                'id' => $posjeta['id'],
                'title' => $posjeta['apoteka_ime'],
                'start' => $posjeta['datum_posjete'],
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'komercijalista' => $posjeta['komercijalista_ime'] . ' ' . $posjeta['komercijalista_prezime'],
                    'status' => $posjeta['status'],
                    'napomene' => $posjeta['napomene'],
                    'grad' => $posjeta['grad']
                ]
            ];
        }
        
        echo json_encode($events);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function handlePost($db) {
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $required = ['komercijalista_id', 'apoteka_id', 'datum_posjete'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                echo json_encode(['success' => false, 'message' => "Field $field is required"]);
                return;
            }
        }
        
        // Validate that komercijalista exists
        $stmt = $db->prepare("SELECT id FROM users WHERE id = ? AND tip_korisnika = 'komercijalista' AND aktivan = 1");
        $stmt->execute([$input['komercijalista_id']]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Invalid komercijalista']);
            return;
        }
        
        // Validate that apoteka exists
        $stmt = $db->prepare("SELECT id FROM apoteke WHERE id = ? AND aktivan = 1");
        $stmt->execute([$input['apoteka_id']]);
        if (!$stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Invalid apoteka']);
            return;
        }
        
        $stmt = $db->prepare("INSERT INTO posjete (komercijalista_id, apoteka_id, datum_posjete, napomene, status, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([
            $input['komercijalista_id'],
            $input['apoteka_id'],
            $input['datum_posjete'],
            $input['napomene'] ?? null,
            $input['status'] ?? 'zakazana',
            $_SESSION['user_id']
        ]);
        
        if ($result) {
            $newId = $db->lastInsertId();
            echo json_encode(['success' => true, 'message' => 'Posjeta successfully created', 'id' => $newId]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create posjeta']);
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
        
        $allowedFields = ['komercijalista_id', 'apoteka_id', 'datum_posjete', 'status', 'napomene', 'rezultat_posjete'];
        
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
        
        $sql = "UPDATE posjete SET " . implode(', ', $updateFields) . " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $db->prepare($sql);
        $result = $stmt->execute($params);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Posjeta successfully updated']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update posjeta']);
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
        
        // Only admin or creator can delete
        $whereClause = "id = ?";
        $params = [$id];
        
        if ($_SESSION['user_type'] !== 'admin') {
            $whereClause .= " AND (created_by = ? OR komercijalista_id = ?)";
            $params[] = $_SESSION['user_id'];
            $params[] = $_SESSION['user_id'];
        }
        
        $stmt = $db->prepare("DELETE FROM posjete WHERE $whereClause");
        $result = $stmt->execute($params);
        
        if ($result && $stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Posjeta successfully deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete posjeta or unauthorized']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>