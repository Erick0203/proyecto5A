<?php
session_start();
require_once 'conexion.php';

function limpiar($valor) {
    return trim(htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'));
}

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

if ($accion == 'registro') {
    $nombre = limpiar($_POST['nombre']);
    $correo = strtolower(limpiar($_POST['correo']));
    $rol = limpiar($_POST['rol']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($nombre == '' || $correo == '' || $rol == '' || $password == '' || $confirm_password == '') {
        header('Location: crear_cuenta.php?mensaje=error&texto=Complete todos los campos');
        exit;
    }

    if (strlen($nombre) < 3 || strlen($nombre) > 100) {
        header('Location: crear_cuenta.php?mensaje=error&texto=El nombre debe tener entre 3 y 100 caracteres');
        exit;
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header('Location: crear_cuenta.php?mensaje=error&texto=Ingrese un correo electrónico válido');
        exit;
    }

    if ($rol != 'Docente' && $rol != 'Estudiante' && $rol != 'Administrador') {
        header('Location: crear_cuenta.php?mensaje=error&texto=Seleccione un rol válido');
        exit;
    }

    if (strlen($password) < 6) {
        header('Location: crear_cuenta.php?mensaje=error&texto=La contraseña debe tener al menos 6 caracteres');
        exit;
    }

    if ($password !== $confirm_password) {
        header('Location: crear_cuenta.php?mensaje=error&texto=Las contraseñas no coinciden');
        exit;
    }

    $verificar = mysql_query("SELECT id FROM usuarios WHERE correo='$correo'", $conexion);
    if ($verificar && mysql_num_rows($verificar) > 0) {
        header('Location: crear_cuenta.php?mensaje=error&texto=Este correo ya está registrado');
        exit;
    }

    $password_hash = md5($password);
    $sql = "INSERT INTO usuarios (nombre, correo, rol, password) VALUES ('$nombre', '$correo', '$rol', '$password_hash')";
    mysql_query($sql, $conexion) or die(mysql_error($conexion));

    header('Location: auth.php?mensaje=exito&texto=Cuenta creada correctamente. Ya puede iniciar sesión');
    exit;
}

if ($accion == 'login') {
    $correo = strtolower(limpiar($_POST['correo']));
    $password = md5($_POST['password']);

    $resultado = mysql_query("SELECT * FROM usuarios WHERE correo='$correo'", $conexion);
    if ($resultado && $fila = mysql_fetch_assoc($resultado)) {
        if ($fila['password'] === $password) {
            $_SESSION['usuario_id'] = $fila['id'];
            $_SESSION['usuario_nombre'] = $fila['nombre'];
            $_SESSION['usuario_rol'] = $fila['rol'];
            header('Location: formulario.php');
            exit;
        }
    }

    header('Location: auth.php?mensaje=error&texto=Correo o contraseña incorrectos');
    exit;
}

if (isset($_GET['salir'])) {
    session_destroy();
    header('Location: principal.php');
    exit;
}

header('Location: principal.php');
?>