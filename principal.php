<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unidad Educativa - Sistema Académico</title>
    <style>
        /* --- Fondo de pantalla --- */
        html {
            height: 100%;
            margin: 0;
            background-image: url('https://images.unsplash.com/photo-1562774053-70193937af58?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* --- Estilos del body --- */
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, rgba(239, 246, 251, 0.9) 0%, rgba(217, 235, 245, 0.85) 45%, rgba(247, 243, 232, 0.9) 100%);
            color: #233;
            min-height: 100%;
        }
        
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle at top left, rgba(20,90,138,0.05), transparent 30%), radial-gradient(circle at bottom right, rgba(214,181,101,0.08), transparent 30%);
            pointer-events: none;
        }

        /* --- Estilos de la Portada y Estructura --- */
        .portada {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            position: relative;
            z-index: 1;
            box-sizing: border-box;
        }
        .panel {
            background: rgba(255,255,255,0.97);
            color: #233;
            width: 100%;
            max-width: 1200px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(9,43,71,0.25);
            border: 1px solid #dfeaf5;
        }
        
        /* --- Topbar mejorada para contener el Logo --- */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: #f7fbff;
            border-bottom: 1px solid #dfeaf5;
            gap: 20px;
        }

        /* --- CONTENEDOR DEL LOGO (Elegante y alineado) --- */
        .logo-contenedor {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-badge {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 10px rgba(20, 90, 138, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #145a8a;
            flex-shrink: 0; /* Evita que se encoja en pantallas pequeñas */
        }

        .logo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logo-texto-agrupado {
            display: flex;
            flex-direction: column;
        }

        .logo-texto {
            font-size: 1.15em;
            margin: 0;
            color: #145a8a;
            font-weight: 700;
            line-height: 1.2;
        }

        .subtitulo-registro {
            font-size: 0.75em;
            color: #6c7a89;
            margin: 2px 0 0 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .topbar .links a {
            margin-left: 14px;
            text-decoration: none;
            color: #486172;
            font-weight: 600;
            transition: color 0.2s ease;
            font-size: 0.95em;
        }
        .topbar .links a:hover {
            color: #145a8a;
        }

        /* --- Resto de Estilos Originales --- */
        .encabezado {
            background: linear-gradient(135deg, #0b3d5c 0%, #1768a0 50%, #2b7fb8 100%);
            color: white;
            padding: 44px 46px;
            position: relative;
            animation: fadeDown 0.8s ease;
            box-shadow: inset 0 -1px 0 rgba(255,255,255,0.12);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }
        .encabezado h1 {
            margin: 0 0 10px 0;
            font-size: 2.5em;
            letter-spacing: 0.5px;
            font-weight: 700;
        }
        .encabezado p {
            margin: 0;
            font-size: 1.05em;
            opacity: 0.95;
            max-width: 720px;
            line-height: 1.6;
        }
        .hero-copy {
            flex: 1.2;
            min-width: 280px;
        }
        .eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(255,255,255,0.16);
            color: #e7f6ff;
            font-size: 0.8em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }
        .hero-card {
            min-width: 260px;
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 16px;
            padding: 16px 18px;
            backdrop-filter: blur(4px);
        }
        .hero-card h4 {
            margin: 0 0 8px 0;
            font-size: 1em;
        }
        .hero-card ul {
            margin: 0;
            padding-left: 18px;
            color: #edf7ff;
            line-height: 1.6;
        }
        .contenido {
            display: flex;
            flex-wrap: wrap;
            padding: 32px 40px 40px;
            gap: 24px;
        }
        .bloque {
            flex: 1;
            min-width: 280px;
            background: linear-gradient(180deg, #f8fbfe 0%, #f2f7fb 100%);
            border-radius: 16px;
            padding: 24px;
            border: 1px solid #dfeaf5;
            animation: subir 0.7s ease;
            box-shadow: 0 6px 16px rgba(13, 45, 70, 0.05);
        }
        .bloque.destacado {
            flex: 1.2;
        }
        .bloque-completo {
            flex-basis: 100%;
        }
        .botones-institucionales {
            display: grid;
            grid-template-columns: repeat(5, minmax(120px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .btn-institucional {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            padding: 14px 15px;
            border-radius: 14px;
            background: white;
            color: #145a8a;
            text-decoration: none;
            border: 1px solid #dfeaf5;
            box-shadow: 0 4px 10px rgba(13,45,70,0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }
        .btn-institucional:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 18px rgba(20,90,138,0.12);
        }
        .btn-institucional.active {
            background: linear-gradient(135deg, #145a8a 0%, #1d6fa5 100%);
            color: white;
            border-color: #145a8a;
        }
        .btn-institucional .icono {
            font-size: 1.2em;
        }
        .panel-informacion {
            margin-top: 16px;
            padding: 20px 22px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f9fcff 0%, #eff6fb 100%);
            border: 1px solid #dfeaf5;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);
        }
        .panel-informacion .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .panel-informacion h4 {
            margin: 0;
            color: #145a8a;
            font-size: 1.15em;
        }
        .panel-badge {
            padding: 6px 10px;
            border-radius: 999px;
            background: #eaf4fa;
            color: #145a8a;
            font-size: 0.8em;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .panel-informacion p, .panel-informacion ul {
            margin: 0 0 10px 0;
            color: #4f6472;
            line-height: 1.7;
        }
        .panel-informacion ul { padding-left: 18px; margin: 0; }
        .bloque h3 { margin-top: 0; color: #145a8a; font-size: 1.2em; }
        .bloque p, .bloque li { color: #4f6472; line-height: 1.75; }
        .botones { margin-top: 22px; display: flex; flex-wrap: wrap; gap: 12px; }
        
        .btn {
            display: inline-block;
            padding: 12px 22px;
            text-decoration: none;
            border-radius: 999px;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: linear-gradient(135deg, #1d6fa5 0%, #145a8a 100%); color: white; box-shadow: 0 8px 16px rgba(20,90,138,0.18); }
        .btn-secondary { background: #eef4f8; color: #486172; border: 1px solid #d2deea; }
        
        .stats { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
        .stat { background: white; border: 1px solid #e0ebf4; border-radius: 10px; padding: 10px 12px; font-size: 0.9em; color: #486172; flex: 1; min-width: 120px; }
        .lista-doble { display: flex; flex-wrap: wrap; gap: 20px; }
        .lista-doble .columna { flex: 1; min-width: 220px; }
        
        .pie {
            background: #f4f8fb;
            padding: 20px 40px 28px;
            border-top: 1px solid #dfeaf5;
            color: #486172;
            font-size: 0.95em;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }
        ul { padding-left: 18px; margin: 0; }

        @keyframes fadeDown { from { opacity: 0; transform: translateY(-12px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes subir { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* --- RESPONSIVE: Ajustes para pantallas medianas y móviles --- */
        @media (max-width: 900px) {
            .topbar {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }
            .logo-contenedor {
                flex-direction: column;
                gap: 8px;
            }
            .topbar .links {
                margin-top: 10px;
            }
            .botones-institucionales {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .botones-institucionales {
                grid-template-columns: 1fr;
            }
            .encabezado {
                padding: 30px 24px;
            }
            .contenido {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="portada">
        <div class="panel">
            
            <!-- TOPBAR CORREGIDA -->
            <div class="topbar">
                <div class="logo-contenedor">
                    <div class="logo-badge">
                        <?php
                        $ruta_imagen = "https://img.magnific.com/vector-premium/diseno-vectorial-logotipo-escuela-fondo-blanco_579306-14617.jpg?semt=ais_hybrid&w=740&q=80";
                        $alt_texto = "Logotipo Unidad Educativa San José";
                        echo '<img src="' . $ruta_imagen . '" alt="' . $alt_texto . '" class="logo-img">';
                        ?>
                    </div>
                    <div class="logo-texto-agrupado">
                        <h2 class="logo-texto">Unidad Educativa San José</h2>
                        <p class="subtitulo-registro">Sistema Académico</p>
                    </div>
                </div>
                <div class="links">
                    <a href="auth.php">Iniciar sesión</a>
                    <a href="crear_cuenta.php">Crear cuenta</a>
                </div>
            </div>

            <div class="encabezado">
                <div class="hero-copy">
                    <span class="eyebrow">Sistema académico integral</span>
                    <h1>Unidad Educativa San José</h1>
                    <p>Gestión moderna de estudiantes, matrículas y calificaciones para una institución educativa preparada para el futuro.</p>
                    <div class="botones">
                        <a href="formulario.php" class="btn btn-primary">Ingresar al sistema</a>
                        <a href="#institucional" class="btn btn-secondary">Conocer la institución</a>
                    </div>
                </div>
                <div class="hero-card">
                    <h4>Acceso rápido</h4>
                    <ul>
                        <li>Registro y seguimiento estudiantil</li>
                        <li>Control académico y de matrículas</li>
                        <li>Información institucional confiable</li>
                    </ul>
                </div>
            </div>

            <div class="contenido">
                <div class="bloque destacado">
                    <h3>Bienvenidos a nuestra institución</h3>
                    <p>Este portal académico facilita la organización de la información estudiantil, el seguimiento del rendimiento y la administración de los procesos escolares con un enfoque claro, moderno y profesional.</p>
                    <div class="stats">
                        <div class="stat">📘 Gestión académica</div>
                        <div class="stat">📝 Registro de notas</div>
                        <div class="stat">👩‍🏫 Control estudiantil</div>
                        <div class="stat">📊 Seguimiento escolar</div>
                    </div>
                </div>
                <div class="bloque">
                    <h3>Funciones principales</h3>
                    <div class="lista-doble">
                        <div class="columna">
                            <ul>
                                <li>Registro y edición de estudiantes</li>
                                <li>Control de cursos y representantes</li>
                                <li>Registro de calificaciones por materia</li>
                            </ul>
                        </div>
                        <div class="columna">
                            <ul>
                                <li>Consulta rápida y ordenada</li>
                                <li>Seguimiento del estado estudiantil</li>
                                <li>Acceso institucional desde una sola plataforma</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bloque bloque-completo" id="institucional">
                    <h3>Información institucional</h3>
                    <p>Explora los pilares que respaldan la organización, la gestión y el desarrollo de nuestra unidad educativa.</p>
                    <div class="botones-institucionales">
                        <button type="button" class="btn-institucional active" data-info="autoridades">
                            <span class="icono">👩‍🏫</span>
                            <strong>Autoridades</strong>
                        </button>
                        <button type="button" class="btn-institucional" data-info="administracion">
                            <span class="icono">🏛️</span>
                            <strong>Administración</strong>
                        </button>
                        <button type="button" class="btn-institucional" data-info="infraestructura">
                            <span class="icono">🏗️</span>
                            <strong>Infraestructura</strong>
                        </button>
                        <button type="button" class="btn-institucional" data-info="mision">
                            <span class="icono">🎯</span>
                            <strong>Misión</strong>
                        </button>
                        <button type="button" class="btn-institucional" data-info="vision">
                            <span class="icono">🌟</span>
                            <strong>Visión</strong>
                        </button>
                    </div>
                    <div class="panel-informacion" id="panel-informacion">
                        <div class="panel-header">
                            <h4 id="info-titulo">Autoridades</h4>
                            <span class="panel-badge" id="info-badge">Liderazgo institucional</span>
                        </div>
                        <p id="info-descripcion">Una dirección comprometida con el liderazgo pedagógico, la formación integral y la excelencia institucional.</p>
                        <ul id="info-lista">
                            <li>Dirección estratégica y acompañamiento pedagógico.</li>
                            <li>Compromiso con la formación integral de los estudiantes.</li>
                            <li>Gestión orientada a la mejora continua.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="pie">
                <span>© 2026 Unidad Educativa San José</span>
                <span>Gestión académica · Matrículas · Evaluación estudiantil</span>
            </div>
        </div>
    </div>

    <script>
        const botones = document.querySelectorAll('.btn-institucional');
        const panelTitulo = document.getElementById('info-titulo');
        const panelBadge = document.getElementById('info-badge');
        const panelDescripcion = document.getElementById('info-descripcion');
        const panelLista = document.getElementById('info-lista');

        const contenidoInstitucional = {
            autoridades: {
                titulo: 'Autoridades',
                badge: 'Liderazgo institucional',
                descripcion: 'Una dirección comprometida con el liderazgo pedagógico, la formación integral y la excelencia institucional.',
                items: [
                    'Dirección estratégica y acompañamiento pedagógico.',
                    'Compromiso con la formación integral de los estudiantes.',
                    'Gestión orientada a la mejora continua.'
                ]
            },
            administracion: {
                titulo: 'Administración',
                badge: 'Gestión eficiente',
                descripcion: 'Procesos ordenados, responsables y eficientes que apoyan la operatividad y el bienestar de la comunidad educativa.',
                items: [
                    'Organización clara de procesos y recursos.',
                    'Atención oportuna a la comunidad educativa.',
                    'Soporte institucional para el desarrollo diario.'
                ]
            },
            infraestructura: {
                titulo: 'Infraestructura',
                badge: 'Espacios de aprendizaje',
                descripcion: 'Espacios adecuados, seguros y funcionales para promover el aprendizaje, la convivencia y el desarrollo académico.',
                items: [
                    'Aulas preparadas para el trabajo educativo.',
                    'Áreas de apoyo para la formación integral.',
                    'Condiciones favorables para la seguridad y el bienestar.'
                ]
            },
            mision: {
                titulo: 'Misión',
                badge: 'Propósito institucional',
                descripcion: 'Formar estudiantes con valores, disciplina, innovación y compromiso para aportar positivamente a su entorno.',
                items: [
                    'Desarrollo de competencias académicas y humanas.',
                    'Formación con responsabilidad y excelencia.',
                    'Contribución a la comunidad desde la educación.'
                ]
            },
            vision: {
                titulo: 'Visión',
                badge: 'Futuro educativo',
                descripcion: 'Ser una institución referente en educación de calidad, con excelencia académica y formación humana integral.',
                items: [
                    'Reconocimiento por su calidad educativa.',
                    'Innovación constante en los procesos de enseñanza.',
                    'Formación integral para el futuro.'
                ]
            }
        };

        function mostrarInformacion(clave) {
            const datos = contenidoInstitucional[clave];
            panelTitulo.textContent = datos.titulo;
            panelBadge.textContent = datos.badge;
            panelDescripcion.textContent = datos.descripcion;
            panelLista.innerHTML = datos.items.map(item => `<li>${item}</li>`).join('');

            botones.forEach(boton => {
                boton.classList.toggle('active', boton.dataset.info === clave);
            });
        }

        botones.forEach(boton => {
            boton.addEventListener('click', () => mostrarInformacion(boton.dataset.info));
        });

        mostrarInformacion('autoridades');
    </script>
</body>
</html>