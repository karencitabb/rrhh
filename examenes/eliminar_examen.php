    <?php
    require_once("../conexion.php");
    /** @var mysqli $conexion */

    // validar id
    $examen_id = $_GET['id'] ?? 0;

    if (!$examen_id) {
        die("ID no válido");
    }

    // 🔹 (opcional) obtener trabajador para redirección
    $res = mysqli_query($conexion, "SELECT trabajador_id FROM examenes_medicos WHERE id = $examen_id");
    $data = mysqli_fetch_assoc($res);
    $trabajador_id = $data['trabajador_id'] ?? 0;


    // 🔥 ELIMINAR EN ORDEN (por claves foráneas)

    // primero hijos
    mysqli_query($conexion, "DELETE FROM examen_pruebas WHERE examen_id = $examen_id");
    mysqli_query($conexion, "DELETE FROM recomendaciones WHERE examen_id = $examen_id");
    mysqli_query($conexion, "DELETE FROM seguimientos WHERE examen_id = $examen_id");

    // luego examen
    mysqli_query($conexion, "DELETE FROM examenes_medicos WHERE id = $examen_id");


    // 🔁 REDIRIGIR
    header("Location: ver_examenes.php?id=" . $trabajador_id);
    exit;
