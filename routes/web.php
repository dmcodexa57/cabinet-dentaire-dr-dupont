
<?php

$url = $_GET['url'] ?? '';

if ($url === '') {

    require_once __DIR__ . '/../app/Controllers/HomeController.php';

    $homeController = new HomeController();
    $homeController->index();

} elseif ($url === 'rendez-vous') {

    require_once __DIR__ . '/../app/Controllers/BookingController.php';

    $bookingController = new BookingController();
    $bookingController->index();

} elseif ($url === 'patients') {

    require_once __DIR__ . '/../app/Controllers/PatientController.php';

    $patientController = new PatientController();
    $patientController->index();

} else {

    http_response_code(404);
    echo "Page introuvable";

}
