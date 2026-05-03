<?php
include("../config.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // Basado en tu DB, la columna es id_matricula
    $sql = "DELETE FROM matriculas WHERE id_matricula = $id";

    if($conexion->query($sql)){
        header("Location: matriculas.php?msg=eliminado");
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }
}
?>