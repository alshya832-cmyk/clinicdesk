<?php

require_once __DIR__ . '/./core/Auth.php';
require_once __DIR__ . '/./controllers/AuthController.php';
require_once __DIR__ . '/./controllers/SpecializationController.php';
require_once __DIR__ . '/./controllers/AppointmentController.php';

Auth::init();

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

if ($page === 'login') {
    require_once __DIR__ . '/./views/login.php';
} 
elseif ($page === 'dashboard') {
    Auth::requireRole('admin');
    require_once __DIR__ . '/./views/dashboard.php';
} 
elseif ($page === 'specializations') {
    $controller = new SpecializationController();
    $controller->index();
} 
elseif ($page === 'add-specialization') {
    $controller = new SpecializationController();
    $controller->store();
} 
elseif ($page === 'delete-specialization') {
    $controller = new SpecializationController();
    $controller->delete();
} 
elseif ($page === 'appointments') {
    $controller = new AppointmentController();
    $controller->index();
} 
elseif ($page === 'update-appointment') {
    $controller = new AppointmentController();
    $controller->update();
} 
elseif ($page === 'logout') {
    $controller = new AuthController();
    $controller->logout();
} 
else {
    echo "الصفحة غير موجودة 404";
}