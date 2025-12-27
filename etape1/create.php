<?php
require_once '../config.php';

$email = '';
$password = '';
$role = 'guest';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = cleanInput($_POST['role'] ?? 'guest');
    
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
    if (empty($errors)) {
        try {
            $pdo = getConnection();
            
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
                $userId = $pdo->lastInsertId();
                redirect('index.php', "Utilisateur créé avec succès ! (ID: $userId)", 'success');
            }
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur lors de la création : ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP CRUD PHP/MySQL - Étape 1 : Créer un utilisateur</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bootstrap -->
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
                <i class="bi bi-person-plus"></i> Créer un nouvel utilisateur
            </h1>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour à la liste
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
                        <small class="form-text text-muted">
                            L'email doit être unique et valide.
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Mot de passe <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                               id="password" 
                               name="password" 
                               required
                               minlength="6"
                               placeholder="Minimum 6 caractères">
                        <?php if (isset($errors['password'])): ?>
                            <div class="invalid-feedback">
                                <?php echo htmlspecialchars($errors['password']); ?>
                            </div>
                        <?php endif; ?>
                        <small class="form-text text-muted">
                            Le mot de passe doit contenir au moins 6 caractères.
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
                        <small class="form-text text-muted">
                            Le rôle détermine les permissions de l'utilisateur.
                        </small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Créer l'utilisateur
                        </button>
                        <a href="index.php" class="btn btn-secondary">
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

