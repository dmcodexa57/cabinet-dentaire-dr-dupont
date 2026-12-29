
<?php

require_once __DIR__ . '/../Models/UtilisateursManager.php';

class AuthController
{
    public function connexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            $utilisateursManager = new UtilisateursManager();

            $utilisateur = $utilisateursManager->findByEmail($email);

            if (
                $utilisateur !== null &&
                password_verify(
                    $motDePasse,
                    $utilisateur->getMotDePasseHash()
                )
            ) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                session_regenerate_id(true);

                $_SESSION['utilisateur_id'] = $utilisateur->getId();
                $_SESSION['utilisateur_nom'] = $utilisateur->getNom();
                $_SESSION['utilisateur_role'] = $utilisateur->getRole();

                header('Location: ?url=administration');
                exit;
            }

            $erreur = "Email ou mot de passe incorrect.";
        }

        require_once __DIR__ . '/../Views/auth/connexion.php';
    }

    public function deconnexion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vider les données de session
        $_SESSION = [];

        // Supprimer le cookie de session
        if (ini_get('session.use_cookies')) {

            $parametres = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $parametres['path'],
                    'domain' => $parametres['domain'],
                    'secure' => $parametres['secure'],
                    'httponly' => $parametres['httponly'],
                    'samesite' => $parametres['samesite'] ?? 'Lax'
                ]
            );
        }

        // Détruire la session
        session_destroy();

        // Redirection vers la connexion
        header('Location: ?url=connexion');
        exit;
    }
}
