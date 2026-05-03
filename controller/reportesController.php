<?php
require_once '../model/reportesModel.php';

class ReportesController {
    private $model;

    public function __construct() {
        $this->model = new ReportesModel();
    }

    public function generar() {
        if (isset($_GET['accion'])) {
            $filtros = [
                'curso' => $_GET['curso'],
                'desde' => $_GET['desde'],
                'hasta' => $_GET['hasta']
            ];

            $resultados = $this->model->obtenerDatosReporte($filtros);

            if ($_GET['accion'] == 'pdf') {
                // Aquí llamarías a una librería como FPDF o DomPDF
                echo "Generando PDF..."; 
            } elseif ($_GET['accion'] == 'excel') {
                echo "Generando Excel...";
            } else {
                // Retornar a la vista con los datos
                return $resultados;
            }
        }
    }
}
?>