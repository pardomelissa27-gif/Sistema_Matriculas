<?php
require_once __DIR__ . "/../config.php";

// LISTAR MATRÍCULAS (Con búsqueda opcional)
function obtenerMatriculas($busqueda = "") {
    global $conexion;
    $where = "";
    if (!empty($busqueda)) {
        $b = mysqli_real_escape_string($conexion, $busqueda);
        $where = " WHERE e.nombres LIKE '%$b%' 
                   OR e.apellidos LIKE '%$b%' 
                   OR e.numero_documento LIKE '%$b%' 
                   OR c.nombre LIKE '%$b%'";
    }

    $sql = "SELECT m.id_matricula, 
                   CONCAT(e.nombres, ' ', e.apellidos) AS nombre_estudiante, 
                   c.nombre AS nombre_curso, 
                   g.periodo, 
                   CONCAT(o.nombres, ' ', o.apellidos) AS nombre_operario,
                   m.fecha_matricula, 
                   m.estado_matricula
            FROM matriculas m
            JOIN estudiantes e ON m.ESTUDIANTES_id_estudiante = e.id_estudiante
            JOIN gestion_matriculas g ON m.GESTION_MATRICULAS_id_gestion_matriculas = g.id_gestion_matriculas
            JOIN cursos c ON m.CURSOS_id_curso = c.id_curso
            JOIN operario_academico o ON m.OPERARIO_ACADEMICO_id_operario_academico = o.id_operario_academico
            $where";
    return mysqli_query($conexion, $sql);
}

// INSERTAR MATRÍCULA
function insertarMatricula($periodo, $estudiante, $curso, $operario, $fecha, $estado) {
    global $conexion;
    $sql = "INSERT INTO matriculas (GESTION_MATRICULAS_id_gestion_matriculas, ESTUDIANTES_id_estudiante, CURSOS_id_curso, OPERARIO_ACADEMICO_id_operario_academico, fecha_matricula, estado_matricula) 
            VALUES ('$periodo', '$estudiante', '$curso', '$operario', '$fecha', '$estado')";
    return mysqli_query($conexion, $sql);
}

// OBTENER MATRÍCULA POR ID

function obtenerMatriculaPorId($id) {
    global $conexion;
    $id = mysqli_real_escape_string($conexion, $id);
    $sql = "SELECT * FROM matriculas WHERE id_matricula = '$id'";
    $resultado = mysqli_query($conexion, $sql);
    return mysqli_fetch_assoc($resultado);
}

// ACTUALIZAR MATRÍCULA
function actualizarMatricula($id, $periodo, $estudiante, $curso, $operario, $fecha, $estado) {
    global $conexion;
    $id = mysqli_real_escape_string($conexion, $id);
    $sql = "UPDATE matriculas SET 
            GESTION_MATRICULAS_id_gestion_matriculas = '$periodo',
            ESTUDIANTES_id_estudiante = '$estudiante',
            CURSOS_id_curso = '$curso',
            OPERARIO_ACADEMICO_id_operario_academico = '$operario',
            fecha_matricula = '$fecha',
            estado_matricula = '$estado'
            WHERE id_matricula = '$id'";
    return mysqli_query($conexion, $sql);
}

// ELIMINAR MATRÍCULA
function eliminarMatricula($id) {
    global $conexion;
    $sql = "DELETE FROM matriculas WHERE id_matricula = $id";
    return mysqli_query($conexion, $sql);
}

// FUNCIONES AUXILIARES PARA LOS SELECTS DEL FORMULARIO
function obtenerEstudiantes() { global $conexion; return mysqli_query($conexion, "SELECT id_estudiante, nombres, apellidos, numero_documento FROM estudiantes"); }
function obtenerCursos() { global $conexion; return mysqli_query($conexion, "SELECT id_curso, nombre FROM cursos"); }
function obtenerPeriodos() { global $conexion; return mysqli_query($conexion, "SELECT id_gestion_matriculas, periodo FROM gestion_matriculas"); }
function obtenerOperarios() { global $conexion; return mysqli_query($conexion, "SELECT id_operario_academico, nombres, apellidos FROM operario_academico"); }


?>