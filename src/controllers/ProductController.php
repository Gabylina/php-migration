<?php
namespace App\Controllers;

class ProductController {
    public function index() {
        return "Listado de productos";
    }

    public function detail($id) {
        return "Detalles del producto con ID: " . $id;
    }
}
