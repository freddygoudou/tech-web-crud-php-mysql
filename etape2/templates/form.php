<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP CRUD PHP/MySQL - Étape 2 : <?php echo isset($isEdit) ? 'Modifier' : 'Créer'; ?> un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-people-fill"></i> TP CRUD PHP</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../etape1/index.php">
                    <i class="bi bi-1-circle"></i> Étape 1
                </a>
                <a class="nav-link active fw-bold" href="index.php">
                    <i class="bi bi-2-circle-fill"></i> Étape 2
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
                <i class="bi bi-<?php echo isset($isEdit) ? 'pencil' : 'person-plus'; ?>"></i> 
                <?php echo isset($isEdit) ? 'Modifier' : 'Créer'; ?> un utilisateur
            </h1>
            <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>

        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($errors['general']); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="index.php?action=<?php echo isset($isEdit) ? 'update&id=' . $id : 'store'; ?>">
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                               id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['email']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <?php echo isset($isEdit) ? 'Nouveau mot de passe' : 'Mot de passe'; ?> 
                            <?php if (!isset($isEdit)): ?><span class="text-danger">*</span><?php endif; ?>
                        </label>
                        <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                               id="password" name="password" <?php echo !isset($isEdit) ? 'required' : ''; ?> minlength="6">
                        <?php if (isset($errors['password'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['password']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($isEdit)): ?>
                            <small class="form-text text-muted">Laisser vide pour ne pas modifier le mot de passe.</small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Rôle</label>
                        <select class="form-select <?php echo isset($errors['role']) ? 'is-invalid' : ''; ?>" id="role" name="role">
                            <option value="guest" <?php echo $role === 'guest' ? 'selected' : ''; ?>>Invité (Guest)</option>
                            <option value="author" <?php echo $role === 'author' ? 'selected' : ''; ?>>Auteur (Author)</option>
                            <option value="editor" <?php echo $role === 'editor' ? 'selected' : ''; ?>>Éditeur (Editor)</option>
                            <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Administrateur (Admin)</option>
                        </select>
                        <?php if (isset($errors['role'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['role']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> <?php echo isset($isEdit) ? 'Enregistrer' : 'Créer'; ?>
                        </button>
                        <a href="index.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

