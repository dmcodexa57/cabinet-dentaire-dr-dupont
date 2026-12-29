
<?php

$url = $_GET['url'] ?? '';


// ACCUEIL
if ($url === '') {

    require_once __DIR__ . '/../app/Controllers/HomeController.php';

    $homeController = new HomeController();
    $homeController->index();


// RENDEZ-VOUS
} elseif ($url === 'rendez-vous') {

    require_once __DIR__ . '/../app/Controllers/BookingController.php';

    $bookingController = new BookingController();
    $bookingController->index();


// PATIENTS
} elseif ($url === 'patients') {

    require_once __DIR__ . '/../app/Controllers/PatientController.php';

    $patientController = new PatientController();
    $patientController->index();


// CONNEXION
} elseif ($url === 'connexion') {

    require_once __DIR__ . '/../app/Controllers/AuthController.php';

    $authController = new AuthController();
    $authController->connexion();


// ADMINISTRATION
} elseif ($url === 'administration') {

    require_once __DIR__ . '/../app/Controllers/AdministrationController.php';

    $administrationController = new AdministrationController();
    $administrationController->index();


// DECONNEXION
} elseif ($url === 'deconnexion') {

    require_once __DIR__ . '/../app/Controllers/AuthController.php';

    $authController = new AuthController();
    $authController->deconnexion();


// PAGE INTROUVABLE
} else {

    http_response_code(404);

    echo "Page introuvable";

}
