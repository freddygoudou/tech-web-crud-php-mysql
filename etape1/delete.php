<?php
require_once '../config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('index.php', 'ID utilisateur invalide.', 'error');
}

try {
    $pdo = getConnection();
    
    $checkSql = "SELECT id, email FROM users WHERE id = ?";
    $checkStmt = $pdo->prepare($checkSql);
    $checkStmt->execute([$id]);
    $user = $checkStmt->fetch();
    
    if (!$user) {
        redirect('index.php', 'Utilisateur non trouvé.', 'error');
    }
    
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        redirect('index.php', "Utilisateur supprimé avec succès !", 'success');
    } else {
        redirect('index.php', 'Aucun utilisateur supprimé.', 'error');
    }
    
} catch (PDOException $e) {
    redirect('index.php', 'Erreur lors de la suppression : ' . $e->getMessage(), 'error');
}

