<?php
/**
 * ÉTAPE 3 : API REST pour CRUD avec AJAX
 * 
 * Ce fichier expose une API REST JSON pour toutes les opérations CRUD
 * Les requêtes sont traitées via différentes méthodes HTTP :
 * - GET : Récupérer des données (list, view)
 * - POST : Créer une ressource (create)
 * - PUT : Modifier une ressource (update)
 * - DELETE : Supprimer une ressource (delete)
 * 
 * Format de réponse JSON :
 * {
 *     "success": true/false,
 *     "message": "Message descriptif",
 *     "data": { ... } // Données si succès
 * }
 */

// Démarrer le buffer de sortie pour capturer toute erreur
ob_start();

// Désactiver l'affichage des erreurs (on les retournera en JSON)
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once '../config.php';

// ============================================
// CONFIGURATION DE L'API
// ============================================

ob_clean();

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ============================================
// FONCTION DE RÉPONSE JSON
// ============================================

/**
 * Envoie une réponse JSON standardisée
 * 
 * @param bool $success Indique si l'opération a réussi
 * @param string $message Message descriptif
 * @param mixed $data Données à retourner (optionnel)
 * @param int $httpCode Code HTTP de la réponse
 */
function sendJsonResponse($success, $message, $data = null, $httpCode = 200) {
    ob_clean();
    
    http_response_code($httpCode);
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Connexion à la base de données
try {
    $pdo = getConnection();
} catch (PDOException $e) {
    sendJsonResponse(false, 'Erreur de connexion à la base de données : ' . $e->getMessage(), null, 500);
} catch (Exception $e) {
    sendJsonResponse(false, 'Erreur : ' . $e->getMessage(), null, 500);
}

switch ($action) {
    case 'list':
        if ($method !== 'GET') {
            sendJsonResponse(false, 'Méthode non autorisée. Utilisez GET.', null, 405);
        }
        handleList($pdo);
        break;
    case 'view':
        if ($method !== 'GET') {
            sendJsonResponse(false, 'Méthode non autorisée. Utilisez GET.', null, 405);
        }
        handleView($pdo, $id);
        break;
    case 'create':
        if ($method !== 'POST') {
            sendJsonResponse(false, 'Méthode non autorisée. Utilisez POST.', null, 405);
        }
        handleCreate($pdo);
        break;
    case 'update':
        if ($method !== 'PUT') {
            sendJsonResponse(false, 'Méthode non autorisée. Utilisez PUT.', null, 405);
        }
        handleUpdate($pdo, $id);
        break;
    case 'delete':
        if ($method !== 'DELETE') {
            sendJsonResponse(false, 'Méthode non autorisée. Utilisez DELETE.', null, 405);
        }
        handleDelete($pdo, $id);
        break;
    default:
        sendJsonResponse(false, 'Action inconnue', null, 400);
}

function handleList($pdo) {
    try {
        $sql = "SELECT id, email, role, created_at, updated_at 
                FROM users 
                ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);
        $users = $stmt->fetchAll();
        
        sendJsonResponse(true, 'Liste récupérée avec succès', $users);
        
    } catch (PDOException $e) {
        sendJsonResponse(false, 'Erreur lors de la récupération : ' . $e->getMessage(), null, 500);
    }
}

function handleView($pdo, $id) {
    if (!$id) {
        sendJsonResponse(false, 'ID utilisateur invalide', null, 400);
    }
    
    try {
        $sql = "SELECT id, email, role, created_at, updated_at 
                FROM users 
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            sendJsonResponse(false, 'Utilisateur non trouvé', null, 404);
        }
        
        sendJsonResponse(true, 'Utilisateur récupéré avec succès', $user);
        
    } catch (PDOException $e) {
        sendJsonResponse(false, 'Erreur lors de la récupération : ' . $e->getMessage(), null, 500);
    }
}

function handleCreate($pdo) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        $input = $_POST;
    }
    $email = cleanInput($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $role = cleanInput($input['role'] ?? 'guest');
    
    $errors = [];
    
    if (empty($email)) {
        $errors[] = 'L\'adresse email est obligatoire.';
    } elseif (!validateEmail($email)) {
        $errors[] = 'L\'adresse email n\'est pas valide.';
    }
    
    if (empty($password)) {
        $errors[] = 'Le mot de passe est obligatoire.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }
    
    if (!validateRole($role)) {
        $errors[] = 'Le rôle sélectionné n\'est pas valide.';
    }
    
    if (!empty($errors)) {
        sendJsonResponse(false, implode(' ', $errors), null, 400);
    }
    
    try {
        $checkSql = "SELECT id FROM users WHERE email = ?";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$email]);
        
        if ($checkStmt->fetch()) {
            sendJsonResponse(false, 'Cette adresse email est déjà utilisée.', null, 409);
        }
        
        $hashedPassword = hashPassword($password);
        $sql = "INSERT INTO users (email, password, role) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $hashedPassword, $role]);
        
        $userId = $pdo->lastInsertId();
        
        $sql = "SELECT id, email, role, created_at, updated_at FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        sendJsonResponse(true, 'Utilisateur créé avec succès', $user, 201);
        
    } catch (PDOException $e) {
        sendJsonResponse(false, 'Erreur lors de la création : ' . $e->getMessage(), null, 500);
    }
}

function handleUpdate($pdo, $id) {
    if (!$id) {
        sendJsonResponse(false, 'ID utilisateur invalide', null, 400);
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        $input = $_POST;
    }
    
    $email = cleanInput($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $role = cleanInput($input['role'] ?? 'guest');
    
    $errors = [];
    
    if (empty($email)) {
        $errors[] = 'L\'adresse email est obligatoire.';
    } elseif (!validateEmail($email)) {
        $errors[] = 'L\'adresse email n\'est pas valide.';
    }
    
    if (!empty($password) && strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }
    
    if (!validateRole($role)) {
        $errors[] = 'Le rôle sélectionné n\'est pas valide.';
    }
    
    if (!empty($errors)) {
        sendJsonResponse(false, implode(' ', $errors), null, 400);
    }
    
    try {
        $checkSql = "SELECT id FROM users WHERE id = ?";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$id]);
        
        if (!$checkStmt->fetch()) {
            sendJsonResponse(false, 'Utilisateur non trouvé', null, 404);
        }
        
        $checkSql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$email, $id]);
        
        if ($checkStmt->fetch()) {
            sendJsonResponse(false, 'Cette adresse email est déjà utilisée par un autre utilisateur.', null, 409);
        }
        
        if (!empty($password)) {
            $hashedPassword = hashPassword($password);
            $sql = "UPDATE users SET email = ?, password = ?, role = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email, $hashedPassword, $role, $id]);
        } else {
            $sql = "UPDATE users SET email = ?, role = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email, $role, $id]);
        }
        
        $sql = "SELECT id, email, role, created_at, updated_at FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        sendJsonResponse(true, 'Utilisateur modifié avec succès', $user);
        
    } catch (PDOException $e) {
        sendJsonResponse(false, 'Erreur lors de la modification : ' . $e->getMessage(), null, 500);
    }
}

function handleDelete($pdo, $id) {
    if (!$id) {
        sendJsonResponse(false, 'ID utilisateur invalide', null, 400);
    }
    
    try {
        $checkSql = "SELECT id, email FROM users WHERE id = ?";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$id]);
        $user = $checkStmt->fetch();
        
        if (!$user) {
            sendJsonResponse(false, 'Utilisateur non trouvé', null, 404);
        }
        
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            sendJsonResponse(true, 'Utilisateur supprimé avec succès');
        } else {
            sendJsonResponse(false, 'Aucun utilisateur supprimé', null, 500);
        }
        
    } catch (PDOException $e) {
        sendJsonResponse(false, 'Erreur lors de la suppression : ' . $e->getMessage(), null, 500);
    }
}

