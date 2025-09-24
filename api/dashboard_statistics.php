<?php
// api/dashboard.php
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

if ($method !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$db = getDB();

try {
    $stats = [];
    
    // Date range filter
    $start_date = $_GET['start_date'] ?? date('Y-m-01'); // Start of current month
    $end_date = $_GET['end_date'] ?? date('Y-m-t'); // End of current month
    
    // Total statistics
    $stats['totals'] = getTotalStats($db);
    
    // Period statistics (based on date range)
    $stats['period'] = getPeriodStats($db, $start_date, $end_date);
    
    // Komercijalista performance
    $stats['komercijalista_performance'] = getKomercijalistaPerformance($db, $start_date, $end_date);
    
    // Recent activities
    $stats['recent_activities'] = getRecentActivities($db);
    
    // Visit status distribution
    $stats['visit_status'] = getVisitStatusDistribution($db, $start_date, $end_date);
    
    // Top cities by visits
    $stats['top_cities'] = getTopCitiesByVisits($db, $start_date, $end_date);
    
    echo json_encode(['success' => true, 'data' => $stats]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function getTotalStats($db) {
    $stats = [];
    
    // Total apoteke
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM apoteke WHERE aktivan = 1");
    $stmt->execute();
    $stats['total_apoteke'] = $stmt->fetch()['total'];
    
    // Total komercijalisti
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM users WHERE tip_korisnika = 'komercijalista' AND aktivan = 1");
    $stmt->execute();
    $stats['total_komercijalisti'] = $stmt->fetch()['total'];
    
    // Total posjete
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM posjete");
    $stmt->execute();
    $stats['total_posjete'] = $stmt->fetch()['total'];
    
    // Completed visits
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM posjete WHERE status = 'zavrsena'");
    $stmt->execute();
    $stats['completed_visits'] = $stmt->fetch()['total'];
    
    return $stats;
}

function getPeriodStats($db, $start_date, $end_date) {
    $stats = [];
    
    // Visits in period
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM posjete WHERE DATE(datum_posjete) BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    $stats['period_visits'] = $stmt->fetch()['total'];
    
    // Completed visits in period
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM posjete WHERE status = 'zavrsena' AND DATE(datum_posjete) BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    $stats['period_completed'] = $stmt->fetch()['total'];
    
    // Scheduled visits in period
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM posjete WHERE status = 'zakazana' AND DATE(datum_posjete) BETWEEN ? AND ?");
    $stmt->execute([$start_date, $end_date]);
    $stats['period_scheduled'] = $stmt->fetch()['total'];
    
    // New apoteke in period
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM apoteke WHERE DATE(created_at) BETWEEN ? AND ? AND aktivan = 1");
    $stmt->execute([$start_date, $end_date]);
    $stats['new_apoteke'] = $stmt->fetch()['total'];
    
    // Daily visit trend
    $stmt = $db->prepare("
        SELECT DATE(datum_posjete) as visit_date, 
               COUNT(*) as total_visits,
               SUM(CASE WHEN status = 'zavrsena' THEN 1 ELSE 0 END) as completed_visits
        FROM posjete 
        WHERE DATE(datum_posjete) BETWEEN ? AND ?
        GROUP BY DATE(datum_posjete)
        ORDER BY visit_date ASC
    ");
    $stmt->execute([$start_date, $end_date]);
    $stats['daily_trend'] = $stmt->fetchAll();
    
    return $stats;
}

function getKomercijalistaPerformance($db, $start_date, $end_date) {
    $whereClause = "";
    $params = [];
    
    // If user is not admin, only show their own performance
    if ($_SESSION['user_type'] !== 'admin') {
        $whereClause = "AND p.komercijalista_id = ?";
        $params[] = $_SESSION['user_id'];
    }
    
    $stmt = $db->prepare("
        SELECT u.id, u.ime, u.prezime,
               COUNT(p.id) as total_visits,
               SUM(CASE WHEN p.status = 'zavrsena' THEN 1 ELSE 0 END) as completed_visits,
               SUM(CASE WHEN p.status = 'zakazana' THEN 1 ELSE 0 END) as scheduled_visits,
               SUM(CASE WHEN p.status = 'otkazana' THEN 1 ELSE 0 END) as cancelled_visits,
               ROUND(
                   (SUM(CASE WHEN p.status = 'zavrsena' THEN 1 ELSE 0 END) * 100.0 / 
                    NULLIF(COUNT(p.id), 0)), 2
               ) as completion_rate
        FROM users u
        LEFT JOIN posjete p ON u.id = p.komercijalista_id 
                              AND DATE(p.datum_posjete) BETWEEN ? AND ?
                              $whereClause
        WHERE u.tip_korisnika = 'komercijalista' AND u.aktivan = 1
        GROUP BY u.id, u.ime, u.prezime
        ORDER BY total_visits DESC
    ");
    
    array_unshift($params, $start_date, $end_date);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getRecentActivities($db) {
    $limit = 10;
    
    $whereClause = "";
    $params = [$limit];
    
    // If user is not admin, only show their activities
    if ($_SESSION['user_type'] !== 'admin') {
        $whereClause = "WHERE p.komercijalista_id = ? OR p.created_by = ?";
        array_unshift($params, $_SESSION['user_id'], $_SESSION['user_id']);
    }
    
    $stmt = $db->prepare("
        SELECT p.id, p.datum_posjete, p.status, p.created_at,
               u.ime as komercijalista_ime, u.prezime as komercijalista_prezime,
               a.ime_prezime as apoteka_ime, a.grad,
               'visit' as activity_type
        FROM posjete p
        JOIN users u ON p.komercijalista_id = u.id
        JOIN apoteke a ON p.apoteka_id = a.id
        $whereClause
        ORDER BY p.created_at DESC
        LIMIT ?
    ");
    $stmt->execute($params);
    
    return $stmt->fetchAll();
}

function getVisitStatusDistribution($db, $start_date, $end_date) {
    $whereClause = "WHERE DATE(datum_posjete) BETWEEN ? AND ?";
    $params = [$start_date, $end_date];
    
    // If user is not admin, only show their visits
    if ($_SESSION['user_type'] !== 'admin') {
        $whereClause .= " AND komercijalista_id = ?";
        $params[] = $_SESSION['user_id'];
    }
    
    $stmt = $db->prepare("
        SELECT status, COUNT(*) as count,
               ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM posjete p2 $whereClause)), 2) as percentage
        FROM posjete p
        $whereClause
        GROUP BY status
        ORDER BY count DESC
    ");
    
    // Execute with doubled params for subquery
    $allParams = array_merge($params, $params);
    $stmt->execute($allParams);
    
    return $stmt->fetchAll();
}

function getTopCitiesByVisits($db, $start_date, $end_date) {
    $whereClause = "WHERE DATE(p.datum_posjete) BETWEEN ? AND ?";
    $params = [$start_date, $end_date];
    
    // If user is not admin, only show their visits
    if ($_SESSION['user_type'] !== 'admin') {
        $whereClause .= " AND p.komercijalista_id = ?";
        $params[] = $_SESSION['user_id'];
    }
    
    $stmt = $db->prepare("
        SELECT a.grad, COUNT(p.id) as visit_count,
               SUM(CASE WHEN p.status = 'zavrsena' THEN 1 ELSE 0 END) as completed_count
        FROM posjete p
        JOIN apoteke a ON p.apoteka_id = a.id
        $whereClause
        GROUP BY a.grad
        ORDER BY visit_count DESC
        LIMIT 10
    ");
    $stmt->execute($params);
    
    return $stmt->fetchAll();
}
?>