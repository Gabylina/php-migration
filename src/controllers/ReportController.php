<?php
namespace App\Controllers;

class ReportController {
    public function generate() {
        return "Generando reporte";
    }

    public function download($id) {
        return "Descargando reporte con ID: " . $id;
    }
}
