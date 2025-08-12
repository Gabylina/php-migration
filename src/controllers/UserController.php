<?php
namespace App\Controllers;

class UserController {
    public function index() {
        return "Listado de usuarios";
    }

    public function show($id) {
        return "Mostrando usuario con ID: " . $id;
    }
}
