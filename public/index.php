
<?php

// Sécurité des sessions
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Démarrage de la session
session_start();

// Chargement du routage
require_once __DIR__ . '/../routes/web.php';
