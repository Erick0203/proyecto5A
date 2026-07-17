<?php
session_start();
require_once 'conexion.php';

$estudiante_id = isset($_GET['estudiante_id']) ? intval($_GET['estudiante_id']) : 0;
if ($estudiante_id <= 0) {
    exit('Estudiante no encontrado');
}

$estudiante = mysql_fetch_assoc(mysql_query("SELECT * FROM estudiantes WHERE id=$estudiante_id", $conexion));
if (!$estudiante) {
    exit('Estudiante no encontrado');
}

$notas = mysql_query("SELECT * FROM calificaciones WHERE estudiante_id=$estudiante_id ORDER BY fecha_registro DESC", $conexion);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de notas - <?php echo htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellido']); ?></title>
    <style>
        @media print {
            body { margin: 0; padding: 0; }
            .no-print { display: none; }
            .page { page-break-after: always; }
        }
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 40px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #0f4c75; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; color: #0f4c75; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        .info-section { margin-bottom: 25px; }
        .info-section p { margin: 8px 0; }
        .info-label { font-weight: bold; color: #0f4c75; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #0f4c75; color: white; padding: 12px; text-align: left; font-weight: bold; }
        td { border-bottom: 1px solid #ddd; padding: 10px; }
        tr:hover { background: #f9f9f9; }
        .footer { margin-top: 40px; border-top: 1px solid #ddd; padding-top: 15px; font-size: 12px; color: #666; }
        .botones { margin-bottom: 20px; text-align: right; }
        .botones a, .botones button { padding: 10px 20px; margin: 0 5px; background: #0f4c75; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .botones a:hover, .botones button:hover { background: #0a2540; }
    </style>
</head>
<body>
    <div class="botones no-print">
        <button onclick="window.print()">Imprimir / Guardar como PDF</button>
        <a href="formulario.php">Volver</a>
    </div>
    <div class="container">
        <div class="header">
            <h1>REPORTE DE NOTAS DEL ESTUDIANTE</h1>
            <p>Unidad Educativa - Sistema de gestión académica</p>
        </div>
        
        <div class="info-section">
            <p><span class="info-label">Estudiante:</span> <?php echo htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellido']); ?></p>
            <p><span class="info-label">Cédula:</span> <?php echo htmlspecialchars($estudiante['cedula']); ?></p>
            <p><span class="info-label">Curso:</span> <?php echo htmlspecialchars($estudiante['curso']); ?></p>
            <p><span class="info-label">Paralelo:</span> <?php echo htmlspecialchars(isset($estudiante['paralelo']) ? $estudiante['paralelo'] : 'N/A'); ?></p>
            <p><span class="info-label">Fecha del reporte:</span> <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Materia</th>
                    <th>Parcial 1</th>
                    <th>Parcial 2</th>
                    <th>Final</th>
                    <th>Promedio</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($nota = mysql_fetch_assoc($notas)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($nota['materia']); ?></td>
                        <td><?php echo htmlspecialchars($nota['parcial1']); ?></td>
                        <td><?php echo htmlspecialchars($nota['parcial2']); ?></td>
                        <td><?php echo htmlspecialchars($nota['final']); ?></td>
                        <td><strong><?php echo htmlspecialchars($nota['promedio']); ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="footer">
            <p>Generado por el Sistema de Gestión Académica | Página 1 de 1</p>
        </div>
    </div>
</body>
</html>
