<?php

class Controller {
    public function view($view, $data = []) {
        $viewFile = APP_ROOT . '/app/views/' . $view . '.php';
        if (file_exists($viewFile)) {
            extract($data);
            require_once $viewFile;
        } else {
            http_response_code(404);
            die("Halaman tidak ditemukan.");
        }
    }

    public function model($model) {
        $modelFile = APP_ROOT . '/app/models/' . $model . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model;
        } else {
            http_response_code(500);
            die("Komponen sistem tidak ditemukan.");
        }
    }

    public function redirect($url) {
        header('Location: ' . BASEURL . '/' . ltrim($url, '/'));
        exit;
    }
}
