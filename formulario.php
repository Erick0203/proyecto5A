<?php
session_start();
require_once 'conexion.php';

$verificar_paralelo = mysql_query("SHOW COLUMNS FROM estudiantes LIKE 'paralelo'", $conexion);
if (!$verificar_paralelo || mysql_num_rows($verificar_paralelo) == 0) {
    mysql_query("ALTER TABLE estudiantes ADD COLUMN paralelo VARCHAR(10) NULL", $conexion);
}

if (empty($_SESSION['usuario_id'])) {
    header('Location: auth.php?mensaje=error&texto=Debe iniciar sesión para acceder al sistema');
    exit;
}

$mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
$texto = isset($_GET['texto']) ? $_GET['texto'] : '';
$busqueda = isset($_GET['busqueda']) ? mysql_real_escape_string($_GET['busqueda']) : '';
$editar_id = isset($_GET['editar']) ? intval($_GET['editar']) : 0;
$nota_estudiante = isset($_GET['notas']) ? intval($_GET['notas']) : 0;
$editar_nota_id = isset($_GET['editar_nota']) ? intval($_GET['editar_nota']) : 0;

function obtener_estado_estudiante($estudiante_id, $conexion) {
    $notas = mysql_query("SELECT AVG(promedio) as promedio_general FROM calificaciones WHERE estudiante_id=$estudiante_id", $conexion);
    if ($notas && $resultado = mysql_fetch_assoc($notas)) {
        $promedio = floatval($resultado['promedio_general']);
        return ($promedio >= 7) ? 'Aprobado' : 'Reprobado';
    }
    return 'Sin calificaciones';
}

$datos = array(
    'id' => '',
    'cedula' => '',
    'nombre' => '',
    'apellido' => '',
    'fecha_nacimiento' => '',
    'curso' => '',
    'paralelo' => '',
    'telefono' => '',
    'email' => '',
    'direccion' => '',
    'representante' => '',
    'estado' => 'Activo'
);

$form_titulo = 'Registrar nuevo estudiante';
$btn_text = 'Guardar estudiante';

if ($editar_id > 0) {
    $resultado_editar = mysql_query("SELECT * FROM estudiantes WHERE id=$editar_id", $conexion);
    if ($fila_editar = mysql_fetch_assoc($resultado_editar)) {
        $datos = $fila_editar;
        $form_titulo = 'Editar estudiante';
        $btn_text = 'Actualizar estudiante';
    }
}

$sql = "SELECT * FROM estudiantes";
if ($busqueda != '') {
    $sql .= " WHERE id = '$busqueda' OR cedula LIKE '%$busqueda%' OR nombre LIKE '%$busqueda%' OR apellido LIKE '%$busqueda%' OR curso LIKE '%$busqueda%' OR paralelo LIKE '%$busqueda%'";
}
$sql .= " ORDER BY nombre ASC";
$resultado = mysql_query($sql, $conexion);
if (!$resultado) {
    $resultado = false;
}

$estudiante_nota = array();
$nota_editar = array(
    'id' => '',
    'materia' => '',
    'parcial1' => '',
    'parcial2' => '',
    'final' => '',
    'promedio' => ''
);
if ($nota_estudiante > 0) {
    $resultado_nota = mysql_query("SELECT * FROM estudiantes WHERE id=$nota_estudiante", $conexion);
    if ($fila_nota = mysql_fetch_assoc($resultado_nota)) {
        $estudiante_nota = $fila_nota;
    }
}
if ($nota_estudiante > 0 && $editar_nota_id > 0) {
    $resultado_nota_editar = mysql_query("SELECT * FROM calificaciones WHERE id=$editar_nota_id AND estudiante_id=$nota_estudiante", $conexion);
    if ($fila_nota_editar = mysql_fetch_assoc($resultado_nota_editar)) {
        $nota_editar = $fila_nota_editar;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Educativo Integral</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-principal">
        <header class="header">
            <h1>Sistema Integral de Registro Académico</h1>
            <p>Gestión de matrículas, estudiantes y calificaciones para una unidad educativa moderna.</p>
            <p style="margin-top: 8px; font-weight: 600;">Bienvenido, <?php echo htmlspecialchars(isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'Usuario'); ?> · <?php echo htmlspecialchars(isset($_SESSION['usuario_rol']) ? $_SESSION['usuario_rol'] : 'Docente'); ?></p>
            <p style="margin-top: 10px;"><a href="procesar_auth.php?salir=1" style="color: white; text-decoration: none; font-weight: 600;">Cerrar sesión</a></p>
        </header>

        <?php if ($mensaje != ''): ?>
            <div class="alerta alerta-<?php echo ($mensaje == 'exito') ? 'exito' : 'error'; ?>">
                <?php echo htmlspecialchars($texto); ?>
            </div>
        <?php endif; ?>

        <div class="contenedor-flex">
            <section class="seccion formulario-seccion">
                <h2><?php echo $form_titulo; ?></h2>
                <form action="procesar.php" method="post" class="formulario">
                    <input type="hidden" name="accion" value="<?php echo ($editar_id > 0) ? 'actualizar_estudiante' : 'guardar_estudiante'; ?>">
                    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">

                    <div class="grupo-campos">
                        <div class="campo">
                            <label for="cedula">Cédula *</label>
                            <input type="text" id="cedula" name="cedula" value="<?php echo htmlspecialchars($datos['cedula']); ?>" required>
                        </div>
                        <div class="campo">
                            <label for="curso">Curso *</label>
                            <input type="text" id="curso" name="curso" value="<?php echo htmlspecialchars($datos['curso']); ?>" required>
                        </div>
                    </div>

                    <div class="grupo-campos">
                        <div class="campo">
                            <label for="paralelo">Paralelo</label>
                            <input type="text" id="paralelo" name="paralelo" value="<?php echo htmlspecialchars(isset($datos['paralelo']) ? $datos['paralelo'] : ''); ?>">
                        </div>
                        <div class="campo">
                            <label for="nombre">Nombres *</label>
                            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($datos['nombre']); ?>" required>
                        </div>
                    </div>

                    <div class="grupo-campos">
                        <div class="campo">
                            <label for="apellido">Apellidos *</label>
                            <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($datos['apellido']); ?>" required>
                        </div>
                        <div class="campo">
                            <label for="fecha_nacimiento">Fecha de nacimiento</label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($datos['fecha_nacimiento']); ?>">
                        </div>
                    </div>

                    <div class="grupo-campos">
                        <div class="campo">
                            <label for="fecha_nacimiento">Fecha de nacimiento</label>
                            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($datos['fecha_nacimiento']); ?>">
                        </div>
                        <div class="campo">
                            <label for="telefono">Teléfono</label>
                            <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($datos['telefono']); ?>">
                        </div>
                    </div>

                    <div class="grupo-campos">
                        <div class="campo">
                            <label for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($datos['email']); ?>">
                        </div>
                        <div class="campo">
                            <label for="representante">Representante</label>
                            <input type="text" id="representante" name="representante" value="<?php echo htmlspecialchars($datos['representante']); ?>">
                        </div>
                    </div>

                    <div class="campo campo-completo">
                        <label for="direccion">Dirección</label>
                        <textarea id="direccion" name="direccion" placeholder="Dirección domiciliaria del estudiante"><?php echo htmlspecialchars($datos['direccion']); ?></textarea>
                    </div>

                    <div class="grupo-campos">
                        <div class="campo">
                            <label for="estado">Estado académico</label>
                            <input type="text" id="estado" name="estado" readonly value="<?php echo htmlspecialchars($datos['id'] ? obtener_estado_estudiante($datos['id'], $conexion) : 'Sin calificaciones'); ?>">
                        </div>
                    </div>

                    <div class="grupo-botones">
                        <button type="submit" class="btn btn-guardar"><?php echo $btn_text; ?></button>
                        <a href="formulario.php" class="btn btn-cancelar">Cancelar</a>
                    </div>
                </form>
            </section>

            <section class="seccion listado-seccion">
                <h2>Listado de estudiantes</h2>
                <form method="get" class="formulario-busqueda">
                    <div class="campo-busqueda">
                        <input type="text" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por ID, cédula, nombre, curso o paralelo">
                        <button type="submit" class="btn-buscar">Buscar</button>
                        <a href="formulario.php" class="btn-limpiar">Limpiar</a>
                    </div>
                </form>

                <div class="tabla-contenedor">
                    <table class="tabla-pacientes">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cédula</th>
                                <th>Estudiante</th>
                                <th>Curso</th>
                                <th>Paralelo</th>
                                <th>Contacto</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultado !== false && mysql_num_rows($resultado) > 0): ?>
                                <?php while ($fila = mysql_fetch_assoc($resultado)): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($fila['id']); ?></strong></td>
                                        <td><strong><?php echo htmlspecialchars($fila['cedula']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($fila['nombre'] . ' ' . $fila['apellido']); ?></td>
                                        <td><?php echo htmlspecialchars($fila['curso']); ?></td>
                                                        <td><?php echo htmlspecialchars(isset($fila['paralelo']) ? $fila['paralelo'] : ''); ?></td>
                                        <td><?php echo htmlspecialchars($fila['telefono']); ?><br><?php echo htmlspecialchars($fila['email']); ?></td>
                                        <td><?php echo htmlspecialchars(obtener_estado_estudiante($fila['id'], $conexion)); ?></td>
                                        <td>
                                            <div class="acciones">
                                                <a href="formulario.php?editar=<?php echo $fila['id']; ?>&busqueda=<?php echo urlencode($busqueda); ?>" class="btn-accion btn-editar" title="Editar">✎</a>
                                                <a href="procesar.php?eliminar=<?php echo $fila['id']; ?>" class="btn-accion btn-eliminar" title="Eliminar" onclick="return confirm('¿Desea eliminar este estudiante?');">✕</a>
                                                <a href="formulario.php?notas=<?php echo $fila['id']; ?>" class="btn-accion btn-editar" title="Notas">📘</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php elseif ($resultado === false): ?>
                                <tr>
                                    <td colspan="6" class="sin-datos">No se pudo cargar la tabla de estudiantes. Revise la base de datos o ejecute la instalación.</td>
                                </tr>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="sin-datos">No hay estudiantes registrados todavía.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <section class="seccion">
            <h2>Gestión de notas</h2>
            <?php if (!empty($estudiante_nota)): ?>
                <p><strong>Estudiante seleccionado:</strong> <?php echo htmlspecialchars($estudiante_nota['nombre'] . ' ' . $estudiante_nota['apellido']); ?> - Curso: <?php echo htmlspecialchars($estudiante_nota['curso']); ?></p>
                <div class="grupo-botones" style="margin-bottom: 10px;">
                    <a href="reporte_pdf.php?estudiante_id=<?php echo $estudiante_nota['id']; ?>" target="_blank" class="btn btn-reporte">Generar PDF</a>
                </div>
                <form method="get" action="procesar.php" class="formulario" style="margin-top: 15px;">
                    <input type="hidden" name="guardar_nota" value="1">
                    <input type="hidden" name="estudiante_id" value="<?php echo $estudiante_nota['id']; ?>">
                    <input type="hidden" name="editar_nota_id" value="<?php echo $nota_editar['id']; ?>">
                    <div class="grupo-campos">
                        <div class="campo">
                            <label for="materia">Materia</label>
                            <input type="text" id="materia" name="materia" value="<?php echo htmlspecialchars($nota_editar['materia']); ?>" required>
                        </div>
                        <div class="campo">
                            <label for="parcial1">Parcial 1</label>
                            <input type="text" id="parcial1" name="parcial1" value="<?php echo htmlspecialchars($nota_editar['parcial1']); ?>" required>
                        </div>
                        <div class="campo">
                            <label for="parcial2">Parcial 2</label>
                            <input type="text" id="parcial2" name="parcial2" value="<?php echo htmlspecialchars($nota_editar['parcial2']); ?>" required>
                        </div>
                        <div class="campo">
                            <label for="final">Examen final</label>
                            <input type="text" id="final" name="final" value="<?php echo htmlspecialchars($nota_editar['final']); ?>" required>
                        </div>
                    </div>
                    <div class="grupo-botones">
                        <button type="submit" class="btn btn-guardar"><?php echo ($nota_editar['id'] != '') ? 'Actualizar nota' : 'Guardar nota'; ?></button>
                        <?php if ($nota_editar['id'] != ''): ?>
                            <a href="formulario.php?notas=<?php echo $estudiante_nota['id']; ?>" class="btn btn-cancelar">Cancelar edición</a>
                        <?php endif; ?>
                    </div>
                </form>

                <?php
                $notas_resultado = mysql_query("SELECT * FROM calificaciones WHERE estudiante_id=$nota_estudiante ORDER BY fecha_registro DESC", $conexion);
                if ($notas_resultado !== false && mysql_num_rows($notas_resultado) > 0):
                ?>
                    <div class="tabla-contenedor" style="margin-top: 20px;">
                        <table class="tabla-pacientes">
                            <thead>
                                <tr>
                                    <th>Materia</th>
                                    <th>Parcial 1</th>
                                    <th>Parcial 2</th>
                                    <th>Final</th>
                                    <th>Promedio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($nota = mysql_fetch_assoc($notas_resultado)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($nota['materia']); ?></td>
                                        <td><?php echo htmlspecialchars($nota['parcial1']); ?></td>
                                        <td><?php echo htmlspecialchars($nota['parcial2']); ?></td>
                                        <td><?php echo htmlspecialchars($nota['final']); ?></td>
                                        <td><?php echo htmlspecialchars($nota['promedio']); ?></td>
                                        <td>
                                            <div class="acciones">
                                                <a href="formulario.php?notas=<?php echo $nota_estudiante; ?>&editar_nota=<?php echo $nota['id']; ?>" class="btn-accion btn-editar" title="Editar nota">✎</a>
                                                <a href="procesar.php?eliminar_nota=<?php echo $nota['id']; ?>&estudiante_id=<?php echo $nota_estudiante; ?>" class="btn-accion btn-eliminar" title="Eliminar nota" onclick="return confirm('¿Desea eliminar esta nota?');">✕</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php elseif ($notas_resultado === false): ?>
                    <p class="sin-datos">No se pudieron cargar las notas. Revise la base de datos o ejecute la instalación.</p>
                <?php else: ?>
                    <p class="sin-datos">Este estudiante aún no tiene notas registradas.</p>
                <?php endif; ?>
            <?php else: ?>
                <p>Seleccione un estudiante desde la tabla para registrar o revisar sus notas.</p>
            <?php endif; ?>
        </section>

        <footer class="footer">Sistema educativo integral &copy; <?php echo date('Y'); ?></footer>
    </div>
</body>
</html>
