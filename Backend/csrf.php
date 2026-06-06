<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Génère un jeton CSRF et le stocke en session s'il n'existe pas.
 * 
 * @return string Le jeton CSRF
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Valide le jeton CSRF fourni par rapport à celui de la session.
 * 
 * @param string|null $token Le jeton à valider
 * @return bool True si valide, False sinon
 */
function validateCsrfToken($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Si ce fichier est appelé directement via une requête HTTP GET, on retourne le token CSRF en JSON.
// Cela permet au frontend statique HTML de récupérer le token.
if (basename($_SERVER['PHP_SELF']) == 'csrf.php' && $_SERVER['REQUEST_METHOD'] == 'GET') {
    header('Content-Type: application/json');
    echo json_encode([
        'csrf_token' => generateCsrfToken()
    ]);
    exit();
}
?>
