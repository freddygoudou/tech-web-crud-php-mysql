<?php
require_once '../config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('index.php', 'ID utilisateur invalide.', 'error');
}

try {
    $pdo = getConnection();
    $sql = "SELECT id, email, role, created_at, updated_at 
            FROM users 
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        redirect('index.php', 'Utilisateur non trouvé.', 'error');
    }
    
} catch (PDOException $e) {
    redirect('index.php', 'Erreur lors de la récupération : ' . $e->getMessage(), 'error');
}

// Définition des couleurs pour les rôles
$roleColors = [
    'admin' => 'danger',
    'editor' => 'warning',
    'author' => 'info',
    'guest' => 'secondary'
];
$roleColor = $roleColors[$user['role']] ?? 'secondary';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP CRUD PHP/MySQL - Étape 1 : Détails utilisateur</title>
    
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
                <i class="bi bi-person"></i> Détails de l'utilisateur
            </h1>
            <div class="btn-group">
                <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle"></i> Informations de l'utilisateur
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="200">
                                <i class="bi bi-hash"></i> Identifiant
                            </th>
                            <td>
                                <strong><?php echo htmlspecialchars($user['id']); ?></strong>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <i class="bi bi-envelope"></i> Adresse email
                            </th>
                            <td>
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <i class="bi bi-shield-check"></i> Rôle
                            </th>
                            <td>
                                <span class="badge bg-<?php echo $roleColor; ?> fs-6">
                                    <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <i class="bi bi-calendar-plus"></i> Date de création
                            </th>
                            <td>
                                <?php echo formatDate($user['created_at']); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <i class="bi bi-calendar-check"></i> Dernière modification
                            </th>
                            <td>
                                <?php echo formatDate($user['updated_at']); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-end gap-2">
                    <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <a href="delete.php?id=<?php echo $user['id']; ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');">
                        <i class="bi bi-trash"></i> Supprimer
                    </a>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

