<?php
require_once '../config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('index.php', 'ID utilisateur invalide.', 'error');
}

$errors = [];
$user = null;

try {
    $pdo = getConnection();
    $sql = "SELECT id, email, role FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
    // Si l'utilisateur n'existe pas
    if (!$user) {
        redirect('index.php', 'Utilisateur non trouvé.', 'error');
    }
    
} catch (PDOException $e) {
    redirect('index.php', 'Erreur lors de la récupération : ' . $e->getMessage(), 'error');
}

// Initialisation des variables du formulaire avec les valeurs actuelles
$email = $user['email'];
$role = $user['role'];
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = cleanInput($_POST['role'] ?? 'guest');
    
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
                redirect('index.php', "Utilisateur modifié avec succès !", 'success');
            }
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur lors de la modification : ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP CRUD PHP/MySQL - Étape 1 : Modifier un utilisateur</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-people-fill"></i> TP CRUD PHP
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active fw-bold" href="index.php">
                    <i class="bi bi-1-circle-fill"></i> Étape 1
                </a>
                <a class="nav-link" href="../etape2/index.php">
                    <i class="bi bi-2-circle"></i> Étape 2
                </a>
                <a class="nav-link" href="../etape3/index.php">
                    <i class="bi bi-3-circle"></i> Étape 3
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">
                <i class="bi bi-pencil"></i> Modifier l'utilisateur #<?php echo htmlspecialchars($id); ?>
            </h1>
            <a href="view.php?id=<?php echo $id; ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour aux détails
            </a>
        </div>

        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <?php echo htmlspecialchars($errors['general']); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Adresse email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                               id="email" 
                               name="email" 
                               value="<?php echo htmlspecialchars($email); ?>" 
                               required
                               placeholder="exemple@email.com">
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['email']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Nouveau mot de passe
                        </label>
                        <input type="password" 
                               class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                               id="password" 
                               name="password" 
                               minlength="6"
                               placeholder="Laisser vide pour ne pas modifier">
                        <?php if (isset($errors['password'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['password']); ?>
                            </div>
                        <?php endif; ?>
                        <small class="form-text text-muted">
                            Laisser ce champ vide si vous ne souhaitez pas modifier le mot de passe.
                            Si vous remplissez ce champ, le mot de passe doit contenir au moins 6 caractères.
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Rôle</label>
                        <select class="form-select <?php echo isset($errors['role']) ? 'is-invalid' : ''; ?>" 
                                id="role" 
                                name="role">
                            <option value="guest" <?php echo $role === 'guest' ? 'selected' : ''; ?>>Invité (Guest)</option>
                            <option value="author" <?php echo $role === 'author' ? 'selected' : ''; ?>>Auteur (Author)</option>
                            <option value="editor" <?php echo $role === 'editor' ? 'selected' : ''; ?>>Éditeur (Editor)</option>
                            <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Administrateur (Admin)</option>
                        </select>
                        <?php if (isset($errors['role'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['role']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Enregistrer les modifications
                        </button>
                        <a href="view.php?id=<?php echo $id; ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

