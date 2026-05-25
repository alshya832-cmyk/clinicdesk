<?php

require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../core/Auth.php';

class AppointmentController {

    public function index() {
        Auth::requireRole('admin');
        $model = new AppointmentModel();
        $appointments = $model->getAll();
        require_once __DIR__ . '/../views/appointments.php';
    }

    public function update() {
        Auth::requireRole('admin');
        if (isset($_GET['id']) && isset($_GET['status'])) {
            $model = new AppointmentModel();
            $model->updateStatus($_GET['id'], $_GET['status']);
        }
        header("Location: index.php?page=appointments");
        exit();
    }
}