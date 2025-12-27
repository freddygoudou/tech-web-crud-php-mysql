<?php
require_once '../config.php';

$action = $_GET['action'] ?? 'list';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$flash = getFlashMessage();
$pdo = getConnection();

switch ($action) {
    case 'list':
        handleList($pdo, $flash);
        break;
    case 'create':
        handleCreateForm();
        break;
    case 'store':
        handleStore($pdo);
        break;
    case 'view':
        handleView($pdo, $id);
        break;
    case 'edit':
        handleEditForm($pdo, $id);
        break;
    case 'update':
        handleUpdate($pdo, $id);
        break;
    case 'delete':
        handleDelete($pdo, $id);
        break;
    default:
        redirect('index.php', 'Action inconnue.', 'error');
}

function handleList($pdo, $flash) {
    $sql = "SELECT id, email, role, created_at, updated_at 
            FROM users 
            ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $users = $stmt->fetchAll();
    include 'templates/list.php';
}

function handleCreateForm() {
    $email = '';
    $password = '';
    $role = 'guest';
    $errors = [];
    include 'templates/form.php';
}

function handleStore($pdo) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('index.php', 'Méthode non autorisée.', 'error');
    }
    
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = cleanInput($_POST['role'] ?? 'guest');
    $errors = [];
    if (empty($email)) {
        $errors['email'] = 'L\'adresse email est obligatoire.';
    } elseif (!validateEmail($email)) {
        $errors['email'] = 'L\'adresse email n\'est pas valide.';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Le mot de passe est obligatoire.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }
    
    if (!validateRole($role)) {
        $errors['role'] = 'Le rôle sélectionné n\'est pas valide.';
    }
    
    if (empty($errors)) {
        try {
            $checkSql = "SELECT id FROM users WHERE email = ?";
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$email]);
            
            if ($checkStmt->fetch()) {
                $errors['email'] = 'Cette adresse email est déjà utilisée.';
            } else {
                $hashedPassword = hashPassword($password);
                $sql = "INSERT INTO users (email, password, role) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$email, $hashedPassword, $role]);
                redirect('index.php', 'Utilisateur créé avec succès !', 'success');
            }
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur lors de la création : ' . $e->getMessage();
        }
    }
    
    include 'templates/form.php';
}

function handleView($pdo, $id) {
    if (!$id) {
        redirect('index.php', 'ID utilisateur invalide.', 'error');
    }
    
    try {
        $sql = "SELECT id, email, role, created_at, updated_at 
                FROM users 
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            redirect('index.php', 'Utilisateur non trouvé.', 'error');
        }
        
        include 'templates/view.php';
        
    } catch (PDOException $e) {
        redirect('index.php', 'Erreur lors de la récupération : ' . $e->getMessage(), 'error');
    }
}

function handleEditForm($pdo, $id) {
    if (!$id) {
        redirect('index.php', 'ID utilisateur invalide.', 'error');
    }
    
    try {
        $sql = "SELECT id, email, role FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        if (!$user) {
            redirect('index.php', 'Utilisateur non trouvé.', 'error');
        }
        
        $email = $user['email'];
        $role = $user['role'];
        $password = '';
        $errors = [];
        $isEdit = true;
        
        include 'templates/form.php';
        
    } catch (PDOException $e) {
        redirect('index.php', 'Erreur lors de la récupération : ' . $e->getMessage(), 'error');
    }
}

function handleUpdate($pdo, $id) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('index.php', 'Méthode non autorisée.', 'error');
    }
    
    if (!$id) {
        redirect('index.php', 'ID utilisateur invalide.', 'error');
    }
    
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = cleanInput($_POST['role'] ?? 'guest');
    $errors = [];
    if (empty($email)) {
        $errors['email'] = 'L\'adresse email est obligatoire.';
    } elseif (!validateEmail($email)) {
        $errors['email'] = 'L\'adresse email n\'est pas valide.';
    }
    
    if (!empty($password) && strlen($password) < 6) {
        $errors['password'] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }
    
    if (!validateRole($role)) {
        $errors['role'] = 'Le rôle sélectionné n\'est pas valide.';
    }
    
    if (empty($errors)) {
        try {
            $checkSql = "SELECT id FROM users WHERE email = ? AND id != ?";
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$email, $id]);
            
            if ($checkStmt->fetch()) {
                $errors['email'] = 'Cette adresse email est déjà utilisée par un autre utilisateur.';
            } else {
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
                redirect('index.php', 'Utilisateur modifié avec succès !', 'success');
            }
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur lors de la modification : ' . $e->getMessage();
        }
    }
    
    $isEdit = true;
    include 'templates/form.php';
}

function handleDelete($pdo, $id) {
    if (!$id) {
        redirect('index.php', 'ID utilisateur invalide.', 'error');
    }
    
    try {
        // Vérifier si l'utilisateur existe
        $checkSql = "SELECT id FROM users WHERE id = ?";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$id]);
        
        if (!$checkStmt->fetch()) {
            redirect('index.php', 'Utilisateur non trouvé.', 'error');
        }
        
        // Suppression
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        
        if ($stmt->rowCount() > 0) {
            redirect('index.php', 'Utilisateur supprimé avec succès !', 'success');
        } else {
            redirect('index.php', 'Aucun utilisateur supprimé.', 'error');
        }
        
    } catch (PDOException $e) {
        redirect('index.php', 'Erreur lors de la suppression : ' . $e->getMessage(), 'error');
    }
}

