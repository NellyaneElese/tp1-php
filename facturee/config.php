<?php
// Configuration de l'application
session_start();

// Chemins
define('APP_ROOT', __DIR__);
define('DATA_DIR', APP_ROOT . '/data');
define('SESSIONS_TIMEOUT', 3600); // 1 heure

// Créer le dossier data s'il n'existe pas
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}

// Fichiers JSON
define('USERS_FILE', DATA_DIR . '/users.json');
define('PRODUCTS_FILE', DATA_DIR . '/products.json');
define('INVOICES_FILE', DATA_DIR . '/invoices.json');

// Initialiser les fichiers JSON s'ils n'existent pas
if (!file_exists(USERS_FILE)) {
    $default_users = [
        [
            'id' => 1,
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_BCRYPT),
            'role' => 'admin',
            'active' => true
        ],
        [
            'id' => 2,
            'username' => 'manager',
            'password' => password_hash('manager123', PASSWORD_BCRYPT),
            'role' => 'manager',
            'active' => true
        ],
        [
            'id' => 3,
            'username' => 'cashier',
            'password' => password_hash('cashier123', PASSWORD_BCRYPT),
            'role' => 'cashier',
            'active' => true
        ]
    ];
    file_put_contents(USERS_FILE, json_encode($default_users, JSON_PRETTY_PRINT));
}

if (!file_exists(PRODUCTS_FILE)) {
    file_put_contents(PRODUCTS_FILE, json_encode([], JSON_PRETTY_PRINT));
}

if (!file_exists(INVOICES_FILE)) {
    file_put_contents(INVOICES_FILE, json_encode([], JSON_PRETTY_PRINT));
}

// Fonction pour obtenir les données JSON
function get_json_data($file) {
    if (!file_exists($file)) {
        return [];
    }
    $data = file_get_contents($file);
    return json_decode($data, true) ?: [];
}

// Fonction pour sauvegarder les données JSON
function save_json_data($file, $data) {
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

// Fonction pour vérifier la session
function check_session() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
    
    // Vérifier le timeout
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSIONS_TIMEOUT) {
            session_destroy();
            header('Location: index.php?msg=timeout');
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}

// Fonction pour vérifier le rôle
function check_role($required_role) {
    if ($_SESSION['role'] !== $required_role && $_SESSION['role'] !== 'admin') {
        header('Location: dashboard.php?error=unauthorized');
        exit;
    }
}

// Fonction pour échapper les caractères spéciaux
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>
