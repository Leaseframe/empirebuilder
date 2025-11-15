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
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer le CEO
    $ceoQuery = "SELECT * FROM tbl_team WHERE niveau = 'ceo' AND statut = 'actif' LIMIT 1";
    $ceoStmt = $pdo->query($ceoQuery);
    $ceo = $ceoStmt->fetch(PDO::FETCH_ASSOC);

    // Récupérer les directeurs
    $directorsQuery = "SELECT * FROM tbl_team WHERE niveau = 'directeur' AND statut = 'actif' ORDER BY team_name";
    $directorsStmt = $pdo->query($directorsQuery);
    $directors = $directorsStmt->fetchAll(PDO::FETCH_ASSOC);

    // Pour chaque directeur, récupérer ses subordonnés
    $directorsWithSubordinates = [];

    foreach ($directors as $director) {

        $subordinatesQuery = "SELECT * FROM tbl_subordone WHERE id_team = :director_id AND statut = 'actif' ORDER BY team_name";
        $subordinatesStmt = $pdo->prepare($subordinatesQuery);
        $subordinatesStmt->execute(['director_id' => $director['id']]);
        $subordinates = $subordinatesStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $director['subordinates'] = $subordinates;
        $directorsWithSubordinates[] = $director;
    }

    // Récupérer les équipes tbl_equipes
    $teamsQuery = "SELECT * FROM tbl_equipes WHERE statut = 'actif' ORDER BY nom";
    $teamsStmt = $pdo->query($teamsQuery);
    $teams = $teamsStmt->fetchAll(PDO::FETCH_ASSOC);

    // Pour chaque équipe, récupérer ses membres
    $teamsWithMembers = [];

    foreach ($teams as $team) {

        $membersQuery = "
            SELECT e.* 
            FROM tbl_team e 
            INNER JOIN equipe_membres em ON e.id = em.employe_id 
            WHERE em.equipe_id = :team_id AND e.statut = 'actif' 
            ORDER BY e.team_name
        ";
        $membersStmt = $pdo->prepare($membersQuery);
        $membersStmt->execute(['team_id' => $team['id']]);
        $members = $membersStmt->fetchAll(PDO::FETCH_ASSOC);
        
        $team['members'] = $members;
        $teamsWithMembers[] = $team;
    }

    // Structurer les données pour l'organigramme
    $organigramme = [
        'success' => true,
        'organigramme' => [
            'ceo' => [
                'name' => $ceo['team_name'],
                'position' => $ceo['team_post'],
                'image' => $ceo['team_photo'] ?: 'https://randomuser.me/api/portraits/men/75.jpg'
            ],
            'directors' => array_map(function($director) {
                return [
                    'id' => $director['id'],
                    'name' => $director['team_name'],
                    'position' => $director['team_post'],
                    'image' => $director['team_photo'] ?: 'https://randomuser.me/api/portraits/men/46.jpg',
                    'subordinates' => array_map(function($subordinate) {
                        return [
                            'name' => $subordinate['team_name'],
                            'position' => $subordinate['team_post'],
                            'image' => $subordinate['team_photo'] ?: 'https://randomuser.me/api/portraits/men/22.jpg'
                        ];
                    }, $director['subordinates'])
                ];
            }, $directorsWithSubordinates),
            'teams' => array_map(function($team) {
                return [
                    'name' => $team['nom'],
                    'members' => array_map(function($member) {
                        return [
                            'name' => $member['team_name'],
                            'position' => $member['team_post'],
                            'image' => $member['team_photo'] ?: 'https://randomuser.me/api/portraits/men/33.jpg'
                        ];
                    }, $team['members'])
                ];
            }, $teamsWithMembers)
        ]
    ];

    echo json_encode($organigramme);

} catch (PDOException $e) {
    // En cas d'erreur
    $organigramme = [
        'success' => false,
        'message' => 'Erreur de connexion à la base de données: ' . $e->getMessage(),
        'organigramme' => null
    ];
    
    echo json_encode($organigramme);
}
?>