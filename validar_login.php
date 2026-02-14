<?php
session_start();
require_once(__DIR__ . "/backend/conexion.php");

// Verificar que los datos existan
if (!isset($_POST['correo'], $_POST['password'], $_POST['rol'])) {
    header("Location: login.php?error=1");
    exit();
}

$correo = $_POST['correo'];
$password = $_POST['password'];
$rol = $_POST['rol'];

// 🔒 Consulta segura con prepared statement
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE Correo = ? AND Password = ? AND rol = ?");
$stmt->bind_param("sss", $correo, $password, $rol);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $usuario = $resultado->fetch_assoc();

    // Guardar datos en sesión
    $_SESSION['id_usuario'] = $usuario['Id_usuario'];
    $_SESSION['correo'] = $usuario['Correo'];
    $_SESSION['rol'] = $usuario['rol'];
    $_SESSION['nombre'] = $usuario['Nombre'];

    // Redirección según rol
    if ($usuario['rol'] == 'Administrador') {
        header("Location: dashboard_admin.php");
        exit();
    } 
    elseif ($usuario['rol'] == 'Asesor') {
        header("Location: dashboard_asesor.php");
        exit();
    } 
    elseif ($usuario['rol'] == 'Alumno') {
        header("Location: dashboard_alumno.php");
        exit();
    }

} else {
    header("Location: login.php?error=1");
    exit();
}

$stmt->close();
$conexion->close();
?>
