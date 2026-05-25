<?php

require_once __DIR__ . '/../models/SpecializationModel.php';
require_once __DIR__ . '/../core/Auth.php';
class SpecializationController {

    public function index() {
        Auth::requireRole('admin');
        $model = new SpecializationModel();
        $specializations = $model->getAll();
        require_once __DIR__ . '/../views/specializations.php';
    }

    public function store() {
        Auth::requireRole('admin');
        if (isset($_POST['name']) && !empty($_POST['name'])) {
            $model = new SpecializationModel();
            $model->create($_POST['name']);
        }
        header("Location: index.php?page=specializations");
        exit();
    }

    public function delete() {
        Auth::requireRole('admin');
        if (isset($_GET['id'])) {
            $model = new SpecializationModel();
            $model->delete($_GET['id']);
        }
        header("Location: index.php?page=specializations");
        exit();
    }
}