<?php
session_start();
if (!empty($_SESSION['usuario_id'])) {
    header('Location: formulario.php');
    exit;
}
$mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';
$texto = isset($_GET['texto']) ? $_GET['texto'] : '';
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema</title>
    <style>
        body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; background: linear-gradient(135deg, #eef6fb 0%, #d9ebf5 45%, #f7f3e8 100%); color: #233; }
        .contenedor { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 30px; }
        .card { background: white; border-radius: 18px; width: 100%; max-width: 450px; padding: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.16); animation: subir 0.6s ease; }
        @keyframes subir { from { transform: translateY(16px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        h2 { margin-top: 0; color: #145a8a; }
        .campo { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input { width: 100%; padding: 11px 12px; border-radius: 8px; border: 1px solid #d3e0ea; box-sizing: border-box; }
        .btn { display: inline-block; width: 100%; margin-top: 10px; padding: 12px; border: none; border-radius: 8px; background: linear-gradient(135deg, #1d6fa5 0%, #145a8a 100%); color: white; font-weight: 700; cursor: pointer; text-decoration: none; text-align: center; }
        .link { display: block; margin-top: 12px; text-align: center; color: #1d6fa5; text-decoration: none; }
        .volver { margin-top: 18px; text-align: center; }
        .volver a { color: #486172; text-decoration: none; }
        .alerta { padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; font-size: 0.95em; }
        .alerta-error { background: #fdeaea; color: #a12d2d; border: 1px solid #f2b4b4; }
        .alerta-exito { background: #eaf8ee; color: #24763f; border: 1px solid #bfe2c4; }
    </style>
</head>
<body>
    <div class="contenedor">
        <div class="card">
            <h2>Acceso al sistema</h2>
            <?php if ($mensaje != ''): ?>
                <div class="alerta alerta-<?php echo ($mensaje == 'exito') ? 'exito' : 'error'; ?>"><?php echo htmlspecialchars($texto); ?></div>
            <?php endif; ?>
            <form action="procesar_auth.php" method="post">
                <input type="hidden" name="accion" value="login">
                <div class="campo">
                    <label for="correo">Correo institucional</label>
                    <input type="email" id="correo" name="correo" placeholder="usuario@colegio.edu.ec" required>
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="********" required>
                </div>
                <button class="btn" type="submit">Iniciar sesión</button>
                <a class="link" href="crear_cuenta.php">Crear una cuenta</a>
            </form>
            <div class="volver"><a href="principal.php">← Volver a la portada</a></div>
        </div>
    </div>
</body>
</html>
