<?php
// Configuration de la base de données
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'tp_crud_php');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Connexion à la base de données
function getConnection() {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die('Erreur de connexion : ' . $e->getMessage());
    }
}

// Fonctions de sécurité
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Fonctions de validation
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validateRole($role) {
    $validRoles = ['guest', 'admin', 'author', 'editor'];
    return in_array($role, $validRoles);
}

// Fonctions utilitaires
function redirect($url, $message = null, $type = 'success') {
    if ($message !== null) {
        $message = urlencode($message);
        $url .= (strpos($url, '?') !== false ? '&' : '?') . "message=$message&type=$type";
    }
    if (!headers_sent()) {
        header("Location: $url");
        exit;
    } else {
        echo '<script>window.location.href = "' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '";</script>';
        exit;
    }
}

function getFlashMessage() {
    if (isset($_GET['message'])) {
        $message = urldecode($_GET['message']);
        $type = isset($_GET['type']) ? $_GET['type'] : 'success';
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

function formatDate($date) {
    if (empty($date)) {
        return '-';
    }
    return date('d/m/Y à H:i', strtotime($date));
}
