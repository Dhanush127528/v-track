<?php
session_start();
require 'db_connect.php';

header('Content-Type: application/json');

// Check if logged in for any action
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'add_visitor':
        addVisitor($pdo);
        break;
    case 'mark_exit':
        if (!in_array($_SESSION['role'], ['receptionist', 'admin'])) {
             echo json_encode(['status' => 'error', 'message' => 'Permission denied: Security cannot mark exit']);
             return;
        }
        markExit($pdo);
        break;
    case 'check_overstays':
        checkOverstays($pdo);
        break; 
    case 'get_dashboard_data':
        getDashboardData($pdo);
        break;
    case 'get_alerts':
        getAlerts($pdo);
        break;
    case 'get_history':
        getHistory($pdo);
        break;
    case 'get_risky_visitors':
        getRiskyVisitors($pdo);
        break;
    case 'get_frequent_visitors':
        getFrequentVisitors($pdo);
        break;
    case 'clear_history':
        if ($_SESSION['role'] !== 'admin') {
            echo json_encode(['status' => 'error', 'message' => 'Permission denied']);
            return;
        }
        clearHistory($pdo);
        break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}



function addVisitor($pdo) {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $host = $_POST['host'] ?? '';
    $purpose = $_POST['purpose'] ?? '';
    $duration = $_POST['duration'] ?? 0;

    if (empty($name) || empty($phone) || empty($host) || empty($duration)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        return;
    }

    try {
        $pdo->beginTransaction();

        // Check if visitor exists, else create
        $stmt = $pdo->prepare("SELECT visitor_id FROM visitors WHERE phone = ?");
        $stmt->execute([$phone]);
        $visitor = $stmt->fetch();

        if ($visitor) {
            $visitor_id = $visitor['visitor_id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO visitors (name, phone) VALUES (?, ?)");
            $stmt->execute([$name, $phone]);
            $visitor_id = $pdo->lastInsertId();
        }

        // Log visit
        $stmt = $pdo->prepare("INSERT INTO visit_logs (visitor_id, host_employee, purpose, expected_duration_minutes) VALUES (?, ?, ?, ?)");
        $stmt->execute([$visitor_id, $host, $purpose, $duration]);

        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'Visitor logged successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

function markExit($pdo) {
    $visit_id = $_POST['visit_id'] ?? 0;

    if (!$visit_id) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid visit ID']);
        return;
    }

    try {
        $stmt = $pdo->prepare("UPDATE visit_logs SET exit_time = NOW(), status = 'exited' WHERE visit_id = ?");
        $stmt->execute([$visit_id]);
        echo json_encode(['status' => 'success', 'message' => 'Visitor exited successfully']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

function checkOverstays($pdo) {
    try {
        // Find active visits that have exceeded duration
        // logic: entry_time + duration < NOW()
        
        $sql = "
            SELECT v.visit_id 
            FROM visit_logs v
            WHERE v.status = 'active' 
            AND DATE_ADD(v.entry_time, INTERVAL v.expected_duration_minutes MINUTE) < NOW()
        ";
        $stmt = $pdo->query($sql);
        $overstayed_visits = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if ($overstayed_visits) {
            // Update status to overstayed
            $placeholders = implode(',', array_fill(0, count($overstayed_visits), '?'));
            $update_sql = "UPDATE visit_logs SET status = 'overstayed' WHERE visit_id IN ($placeholders)";
            $stmt = $pdo->prepare($update_sql);
            $stmt->execute($overstayed_visits);

            // Create security alerts
            $alert_sql = "INSERT INTO security_alerts (visit_id, alert_type) VALUES (?, 'overstay')";
            $alert_stmt = $pdo->prepare($alert_sql);
            
            foreach ($overstayed_visits as $visit_id) {
                // Check if alert already exists to avoid duplicates
                $check = $pdo->prepare("SELECT alert_id FROM security_alerts WHERE visit_id = ? AND alert_type = 'overstay'");
                $check->execute([$visit_id]);
                if (!$check->fetch()) {
                    $alert_stmt->execute([$visit_id]);
                }
            }
        }
        
        echo json_encode(['status' => 'success', 'count' => count($overstayed_visits)]);

    } catch (Exception $e) {
         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

function getDashboardData($pdo) {
    // Returns active visits with risk indicator (overstay count >= 2)
    // Updated to use security_alerts for permanent history check
    $sql = "
        SELECT 
            l.visit_id, v.name, v.phone, l.host_employee, l.entry_time, l.expected_duration_minutes, l.status,
            (SELECT COUNT(*) FROM security_alerts sa 
             JOIN visit_logs vl ON sa.visit_id = vl.visit_id 
             WHERE vl.visitor_id = v.visitor_id AND sa.alert_type = 'overstay') as overstay_history
        FROM visit_logs l
        JOIN visitors v ON l.visitor_id = v.visitor_id
        WHERE l.status IN ('active', 'overstayed')
        ORDER BY l.entry_time DESC
    ";
    $stmt = $pdo->query($sql);
    echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
}



function getAlerts($pdo) {
    $stmt = $pdo->query("
        SELECT a.alert_id, v.name, l.host_employee, a.created_at, l.visit_id
        FROM security_alerts a
        JOIN visit_logs l ON a.visit_id = l.visit_id
        JOIN visitors v ON l.visitor_id = v.visitor_id
        WHERE a.is_resolved = 0
        ORDER BY a.created_at DESC
    ");
    echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
}

function getHistory($pdo) {
    $search = $_GET['search'] ?? '';
    $startDate = $_GET['start_date'] ?? '';
    $endDate = $_GET['end_date'] ?? '';

    $params = ["%$search%", "%$search%"];
    $whereClause = "WHERE (v.name LIKE ? OR v.phone LIKE ?)";

    if (!empty($startDate)) {
        $whereClause .= " AND DATE(l.entry_time) >= ?";
        $params[] = $startDate;
    }

    if (!empty($endDate)) {
        $whereClause .= " AND DATE(l.entry_time) <= ?";
        $params[] = $endDate;
    }

    $sql = "
        SELECT l.visit_id, v.name, v.phone, l.host_employee, l.entry_time, l.exit_time, l.status
        FROM visit_logs l
        JOIN visitors v ON l.visitor_id = v.visitor_id
        $whereClause
        ORDER BY l.entry_time DESC
        LIMIT 50
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
}

function clearHistory($pdo) {
    try {
        $pdo->beginTransaction();
        // Delete child records first to avoid foreign key constraints
        $pdo->exec("DELETE FROM security_alerts");
        $pdo->exec("DELETE FROM visit_logs");
        // Optional: Keep visitors if you want to remember returning visitors, 
        // but "Clear History" usually implies a full wipe.
        $pdo->exec("DELETE FROM visitors");
        
        $pdo->commit();
        echo json_encode(['status' => 'success', 'message' => 'History cleared']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

function getRiskyVisitors($pdo) {
    // Risky = Overstayed >= 2 times (Counting permenant alerts, not current status)
    $sql = "
        SELECT v.visitor_id, v.name, v.phone, 
               COUNT(DISTINCT l.visit_id) as total_visits,
               COUNT(DISTINCT sa.alert_id) as overstay_count,
               MAX(l.entry_time) as last_visit
        FROM visitors v
        JOIN visit_logs l ON v.visitor_id = l.visitor_id
        LEFT JOIN security_alerts sa ON l.visit_id = sa.visit_id AND sa.alert_type = 'overstay'
        GROUP BY v.visitor_id
        HAVING overstay_count >= 2
        ORDER BY overstay_count DESC
    ";
    $stmt = $pdo->query($sql);
    echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
}

function getFrequentVisitors($pdo) {
    // Frequent = >= 3 visits in last 30 days
    $sql = "
        SELECT v.visitor_id, v.name, v.phone,
               COUNT(l.visit_id) as recent_visits,
               MIN(l.entry_time) as first_recent_visit,
               MAX(l.entry_time) as last_recent_visit
        FROM visitors v
        JOIN visit_logs l ON v.visitor_id = l.visitor_id
        WHERE l.entry_time >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY v.visitor_id
        HAVING recent_visits >= 3
        ORDER BY recent_visits DESC
    ";
    $stmt = $pdo->query($sql);
    echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
}
