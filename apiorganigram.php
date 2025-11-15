<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Configuration de la base de données
$host = 'localhost';
$dbname = 'c2684227c_empirebuilder';
$username = 'c2684227c_ahmed';
$password = 'Admin@93';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['error' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

// Récupérer l'action demandée
$action = $_GET['action'] ?? '';

switch($action) {
    case 'get_team':
        getTeamMembers($pdo);
        break;
    case 'get_subordinates':
        $teamId = $_GET['team_id'] ?? 0;
        getSubordinates($pdo, $teamId);
        break;
    case 'get_manager_with_subordinates':
        $managerId = $_GET['manager_id'] ?? 0;
        getManagerWithSubordinates($pdo, $managerId);
        break;
    default:
        echo json_encode(['error' => 'Action non spécifiée']);
        break;
}

function getTeamMembers($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM tbl_team ORDER BY id");
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater les données pour l'organigramme
        $formattedMembers = array_map(function($member) {
            return [
                'id' => $member['id'],
                'name' => $member['team_name'],
                'title' => $member['team_post'],
                'position' => $member['team_about'],
                'image' => $member['team_photo'],
                'hasSubordinates' => true // On suppose que tous peuvent avoir des subordonnés
            ];
        }, $members);
        
        echo json_encode([
            'success' => true,
            'data' => $formattedMembers
        ]);
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

function getSubordinates($pdo, $teamId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM tbl_subordone WHERE id_team = ?");
        $stmt->execute([$teamId]);
        $subordinates = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater les données pour l'organigramme
        $formattedSubordinates = array_map(function($sub) {
            return [
                'id' => $sub['id'],
                'name' => $sub['team_name'],
                'title' => $sub['team_post'],
                'position' => $sub['team_about'],
                'image' => $sub['team_photo'],
                'managerId' => $sub['id_team'],
                'hasSubordinates' => false // Les subordonnés n'ont pas de subordonnés
            ];
        }, $subordinates);
        
        echo json_encode([
            'success' => true,
            'data' => $formattedSubordinates
        ]);
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

function getManagerWithSubordinates($pdo, $managerId) {
    try {
        // Récupérer le manager
        $stmt = $pdo->prepare("SELECT * FROM tbl_team WHERE id = ?");
        $stmt->execute([$managerId]);
        $manager = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$manager) {
            echo json_encode([
                'success' => false,
                'error' => 'Manager non trouvé'
            ]);
            return;
        }
        
        // Récupérer les subordonnés
        $stmt = $pdo->prepare("SELECT * FROM tbl_subordone WHERE id_team = ?");
        $stmt->execute([$managerId]);
        $subordinates = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Formater les données
        $formattedManager = [
            'id' => $manager['id'],
            'name' => $manager['team_name'],
            'title' => $manager['team_post'],
            'position' => $manager['team_about'],
            'image' => $manager['team_photo'],
            'hasSubordinates' => true
        ];
        
        $formattedSubordinates = array_map(function($sub) {
            return [
                'id' => $sub['id'],
                'name' => $sub['team_name'],
                'title' => $sub['team_post'],
                'position' => $sub['team_about'],
                'image' => $sub['team_photo'],
                'managerId' => $sub['id_team'],
                'hasSubordinates' => false
            ];
        }, $subordinates);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'manager' => $formattedManager,
                'subordinates' => $formattedSubordinates
            ]
        ]);
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
?>