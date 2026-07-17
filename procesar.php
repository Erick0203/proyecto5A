<?php
require_once 'conexion.php';

$verificar_paralelo = mysql_query("SHOW COLUMNS FROM estudiantes LIKE 'paralelo'", $conexion);
if (!$verificar_paralelo || mysql_num_rows($verificar_paralelo) == 0) {
    mysql_query("ALTER TABLE estudiantes ADD COLUMN paralelo VARCHAR(10) NULL", $conexion);
}

function limpiar($valor) {
    return trim(htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'));
}

$accion = isset($_POST['accion']) ? $_POST['accion'] : '';

if ($accion == 'guardar_estudiante') {
    $cedula = limpiar($_POST['cedula']);
    $nombre = limpiar($_POST['nombre']);
    $apellido = limpiar($_POST['apellido']);
    $fecha_nacimiento = limpiar($_POST['fecha_nacimiento']);
    $curso = limpiar($_POST['curso']);
    $paralelo = limpiar($_POST['paralelo']);
    $telefono = limpiar($_POST['telefono']);
    $email = limpiar($_POST['email']);
    $direccion = limpiar($_POST['direccion']);
    $representante = limpiar($_POST['representante']);

    if ($cedula == '' || $nombre == '' || $apellido == '' || $curso == '') {
        header('Location: formulario.php?mensaje=error&texto=Complete los datos obligatorios');
        exit;
    }

    $sql = "INSERT INTO estudiantes (cedula, nombre, apellido, fecha_nacimiento, curso, paralelo, telefono, email, direccion, representante)
            VALUES ('$cedula', '$nombre', '$apellido', '$fecha_nacimiento', '$curso', '$paralelo', '$telefono', '$email', '$direccion', '$representante')";
    mysql_query($sql, $conexion) or die(mysql_error($conexion));

    header('Location: formulario.php?mensaje=exito&texto=Estudiante registrado correctamente');
    exit;
}

if ($accion == 'actualizar_estudiante') {
    $id = intval($_POST['id']);
    $cedula = limpiar($_POST['cedula']);
    $nombre = limpiar($_POST['nombre']);
    $apellido = limpiar($_POST['apellido']);
    $fecha_nacimiento = limpiar($_POST['fecha_nacimiento']);
    $curso = limpiar($_POST['curso']);
    $paralelo = limpiar($_POST['paralelo']);
    $telefono = limpiar($_POST['telefono']);
    $email = limpiar($_POST['email']);
    $direccion = limpiar($_POST['direccion']);
    $representante = limpiar($_POST['representante']);

    $sql = "UPDATE estudiantes SET cedula='$cedula', nombre='$nombre', apellido='$apellido', fecha_nacimiento='$fecha_nacimiento', curso='$curso', paralelo='$paralelo', telefono='$telefono', email='$email', direccion='$direccion', representante='$representante' WHERE id=$id";
    mysql_query($sql, $conexion) or die(mysql_error($conexion));

    header('Location: formulario.php?mensaje=exito&texto=Estudiante actualizado correctamente');
    exit;
}

if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    mysql_query("DELETE FROM estudiantes WHERE id=$id", $conexion) or die(mysql_error($conexion));
    header('Location: formulario.php?mensaje=exito&texto=Estudiante eliminado correctamente');
    exit;
}

if (isset($_GET['guardar_nota'])) {
    $estudiante_id = intval($_GET['estudiante_id']);
    $editar_nota_id = isset($_GET['editar_nota_id']) ? intval($_GET['editar_nota_id']) : 0;
    $materia = mysql_real_escape_string(limpiar($_GET['materia']));
    $parcial1 = floatval($_GET['parcial1']);
    $parcial2 = floatval($_GET['parcial2']);
    $final = floatval($_GET['final']);
    $promedio = round(($parcial1 + $parcial2 + $final) / 3, 2);

    if ($editar_nota_id > 0) {
        mysql_query("UPDATE calificaciones SET materia='$materia', parcial1=$parcial1, parcial2=$parcial2, final=$final, promedio=$promedio WHERE id=$editar_nota_id AND estudiante_id=$estudiante_id", $conexion) or die(mysql_error($conexion));
        header('Location: formulario.php?mensaje=exito&texto=Nota actualizada correctamente&notas=' . $estudiante_id);
    } else {
        mysql_query("INSERT INTO calificaciones (estudiante_id, materia, parcial1, parcial2, final, promedio) VALUES ($estudiante_id, '$materia', $parcial1, $parcial2, $final, $promedio)", $conexion) or die(mysql_error($conexion));
        header('Location: formulario.php?mensaje=exito&texto=Nota registrada correctamente&notas=' . $estudiante_id);
    }
    exit;
}

if (isset($_GET['eliminar_nota'])) {
    $id = intval($_GET['eliminar_nota']);
    $estudiante_id = intval($_GET['estudiante_id']);
    mysql_query("DELETE FROM calificaciones WHERE id=$id", $conexion) or die(mysql_error($conexion));
    header('Location: formulario.php?mensaje=exito&texto=Nota eliminada correctamente&notas=' . $estudiante_id);
    exit;
}

header('Location: formulario.php');
?>
