<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configuration base de données
$host = 'localhost';
$dbname = 'umbrella_badgeage';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'ERREUR CONNEXION BASE UMBRELLA: ' . $e->getMessage(),
        'facility' => 'RACCOON_CITY_LAB'
    ]);
    exit;
}

$action = $_REQUEST['action'] ?? '';

switch($action) {
    case 'badge':
        handleBadgeage($pdo);
        break;
    
    case 'employees':
        getEmployees($pdo);
        break;
    
    case 'badgeages':
        getBadgeages($pdo);
        break;
    
    case 'stats':
        getStats($pdo);
        break;
    
    default:
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'ACTION NON AUTORISÉE',
            'security_level' => 'VIOLATION DETECTED'
        ]);
}

function handleBadgeage($pdo) {
    $uid = $_POST['uid'] ?? '';
    
    if (empty($uid)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'BADGE RFID REQUIS',
            'alert_level' => 'YELLOW'
        ]);
        return;
    }
    
    // Rechercher l'employé
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE rfid_uid = ?");
    $stmt->execute([$uid]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$employee) {
        echo json_encode([
            'status' => 'error',
            'message' => 'PERSONNEL NON AUTORISÉ',
            'alert_level' => 'RED',
            'action' => 'SECURITY_BREACH_LOGGED'
        ]);
        return;
    }
    
    // Déterminer le type de badgeage
    $stmt = $pdo->prepare("SELECT type FROM badgeages WHERE employee_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$employee['id']]);
    $lastBadge = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $currentType = (!$lastBadge || $lastBadge['type'] === 'sortie') ? 'entree' : 'sortie';
    
    // Enregistrer le badgeage
    $stmt = $pdo->prepare("INSERT INTO badgeages (employee_id, type, heure_reelle) VALUES (?, ?, NOW())");
    $stmt->execute([$employee['id'], $currentType]);
    
    echo json_encode([
        'status' => 'success',
        'type' => $currentType,
        'employee' => $employee['prenom'] . ' ' . $employee['nom'],
        'employee_id' => $employee['id'],
        'clearance_level' => 'AUTHORIZED',
        'facility' => 'UMBRELLA_FACILITY_A',
        'correction' => false,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}

function getEmployees($pdo) {
    $stmt = $pdo->query("
        SELECT e.*, 
               COALESCE(b.heure_reelle, 'Jamais') as derniere_activite,
               CASE 
                   WHEN b.type = 'entree' THEN 'PRÉSENT'
                   ELSE 'ABSENT'
               END as statut
        FROM employees e
        LEFT JOIN badgeages b ON e.id = b.employee_id 
        AND b.created_at = (SELECT MAX(created_at) FROM badgeages WHERE employee_id = e.id)
        ORDER BY e.nom
    ");
    
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'data' => $employees,
        'facility' => 'UMBRELLA_PERSONNEL_DB',
        'security_clearance' => 'LEVEL_5'
    ]);
}

function getBadgeages($pdo) {
    $date = $_GET['date'] ?? date('Y-m-d');
    $employee_id = $_GET['employee_id'] ?? null;
    
    $sql = "
        SELECT b.*, e.nom, e.prenom, 
               DATE_FORMAT(b.heure_reelle, '%H:%i:%s') as heure_format
        FROM badgeages b
        JOIN employees e ON b.employee_id = e.id
        WHERE DATE(b.heure_reelle) = ?
    ";
    
    $params = [$date];
    
    if ($employee_id) {
        $sql .= " AND b.employee_id = ?";
        $params[] = $employee_id;
    }
    
    $sql .= " ORDER BY b.heure_reelle DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $badgeages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'data' => $badgeages,
        'date' => $date,
        'facility' => 'UMBRELLA_ACCESS_LOG'
    ]);
}

function getStats($pdo) {
    // Personnel présent
    $stmt = $pdo->query("
        SELECT COUNT(DISTINCT e.id) as present_count
        FROM employees e
        JOIN badgeages b ON e.id = b.employee_id
        WHERE b.type = 'entree'
        AND b.created_at = (SELECT MAX(created_at) FROM badgeages WHERE employee_id = e.id)
    ");
    $presentCount = $stmt->fetch(PDO::FETCH_ASSOC)['present_count'];
    
    // Badgeages aujourd'hui
    $stmt = $pdo->query("SELECT COUNT(*) as today_count FROM badgeages WHERE DATE(created_at) = CURDATE()");
    $todayCount = $stmt->fetch(PDO::FETCH_ASSOC)['today_count'];
    
    // Alertes (tentatives non autorisées simulées)
    $alertsCount = rand(0, 3);
    
    echo json_encode([
        'status' => 'success',
        'stats' => [
            'present_count' => $presentCount,
            'today_badges' => $todayCount,
            'alerts_count' => $alertsCount,
            'system_status' => 'OPERATIONAL'
        ],
        'facility' => 'UMBRELLA_STATISTICS',
        'last_update' => date('Y-m-d H:i:s')
    ]);
}
?>