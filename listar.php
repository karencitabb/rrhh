    <?php
    require_once("conexion.php");
    session_start();

    if (!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }

    $total_activos_query = mysqli_query($conexion, "
    SELECT COUNT(*) as total 
    FROM trabajadores t
    INNER JOIN datos_laborales dl 
        ON t.id_trabajador = dl.id_trabajador
    WHERE dl.id_estado_trabajador = 1
");

    $total_activos = mysqli_fetch_assoc($total_activos_query)['total'];

    $buscar = $_GET['buscar'] ?? '';

    // consulta
    $sql = "SELECT 
        t.id_trabajador,
        t.documento,
        t.nombre,
        t.apellido,

        dl.cargo,
        tu.que_turno AS turno,
        ss.eps_nombre,
        ss.afp_nombre,
        et.id_estado_trabajador,
        et.que_estado AS estado

    FROM TRABAJADORES t

    LEFT JOIN DATOS_LABORALES dl ON t.id_trabajador = dl.id_trabajador
    LEFT JOIN TURNO tu ON dl.id_turno = tu.id_turno
    LEFT JOIN SEGURIDAD_SOCIAL ss ON t.id_trabajador = ss.id_trabajador
    LEFT JOIN ESTADO_TRABAJADOR et ON dl.id_estado_trabajador = et.id_estado_trabajador

    WHERE (
        t.documento LIKE '%$buscar%' OR
        t.nombre LIKE '%$buscar%' OR
        t.apellido LIKE '%$buscar%' OR
        dl.cargo LIKE '%$buscar%' OR
        tu.que_turno LIKE '%$buscar%' OR
        ss.eps_nombre LIKE '%$buscar%' OR
        ss.afp_nombre LIKE '%$buscar%' OR
        et.que_estado LIKE '%$buscar%'
        )
    
        
    ORDER BY 
    SUBSTRING_INDEX(TRIM(t.apellido), ' ', 1) ASC,
    SUBSTRING_INDEX(TRIM(t.apellido), ' ', -1) ASC,
    TRIM(t.nombre) ASC";

    $resultado = mysqli_query($conexion, $sql);
    ?>

    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Lista de Trabajadores</title>
        <link rel="stylesheet" href="CSS/style.css">
    </head>

    <body>
        <?php include("nav/form.php"); ?>

        <div class="header">
            <div class="header-inner">
                <div>
                    <div class="header-title">Trabajadores (SST)</div>
                    <?php if (!empty($_SESSION['mostrar_bienvenida'])): ?>
                        <div id="alerta-bienvenida" class="alerta-toast">
                            👋 Bienvenido/a <?php echo $_SESSION['nombre']; ?>
                        </div>
                        <?php unset($_SESSION['mostrar_bienvenida']); ?>
                    <?php endif; ?>
                    <div class="header-subtitle">Listado de trabajadores</div>
                </div>

                <a href="formulario.php" class="btn primary">
                    + Nuevo trabajador
                </a>
            </div>
        </div>

        <div class="container">

            <!-- 🔹 CARD 1 -->
            <div class="card form-card">

                <div class="top-row">
                    <h1>Trabajadores registrados</h1>
                </div>

                <div class="badge-total">
                    <span class="total">
                        Total: <?php echo $total_activos; ?> trabajadores
                    </span>
                </div>

                <div class="bottom-row">
                    <form method="GET">
                        <input type="text" name="buscar" placeholder="Buscar trabajador..."
                            value="<?php echo $_GET['buscar'] ?? ''; ?>">
                        <a href="exportar_excel.php?buscar=<?php echo $buscar; ?>" class="btn primary">
                            📊 Exportar Excel
                        </a>
                    </form>
                </div>

            </div>


            <!-- 🔹 CARD 2 -->
            <div class="card form-card table-card">

                <table>
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Apellidos</th>
                            <th>Nombres</th>
                            <th>Cargo</th>
                            <th>Turno</th>
                            <th>EPS / AFP</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td><?php echo $row['documento']; ?></td>
                                <td><?php echo $row['apellido']; ?></td>
                                <td><?php echo $row['nombre']; ?></td>
                                <td><?php echo $row['cargo'] ?? '-'; ?></td>
                                <td><?php echo $row['turno'] ?? '-'; ?></td>

                                <td>
                                    <?php
                                    echo ($row['eps_nombre'] ?? '-') . " / " . ($row['afp_nombre'] ?? '-');
                                    ?>
                                </td>

                                <td>
                                    <span class="estado <?php echo ($row['id_estado_trabajador'] == 1) ? 'activo' : 'retirado'; ?>">
                                        <?php echo ($row['id_estado_trabajador'] == 1) ? 'ACTIVO' : 'RETIRADO'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="acciones">

                                        <a href="ver.php?id=<?php echo $row['id_trabajador']; ?>" class="btn-accion ver">
                                            Ver
                                        </a>

                                        <a href="editar.php?id=<?php echo $row['id_trabajador']; ?>" class="btn-accion editar">
                                            Editar
                                        </a>

                                        <?php if ($row['id_estado_trabajador'] == 1): ?>

                                            <a href="eliminar.php?id=<?php echo $row['id_trabajador']; ?>"
                                                class="btn-accion eliminar">
                                                Retirar
                                            </a>

                                        <?php else: ?>

                                            <a href="activar.php?id=<?php echo $row['id_trabajador']; ?>"
                                                class="btn-accion ver">
                                                Activar
                                            </a>

                                        <?php endif; ?>

                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            </div>

        </div>
        <script>
            const menuBtn = document.getElementById("menuBtn");
            const navLinks = document.getElementById("navLinks");

            menuBtn.addEventListener("click", () => {
                navLinks.classList.toggle("active");
            });

            // cerrar al hacer click en un link
            document.querySelectorAll(".nav-links a").forEach(link => {
                link.addEventListener("click", () => {
                    navLinks.classList.remove("active");
                });
            });
        </script>
        <script>
            setTimeout(() => {
                const alerta = document.getElementById("alerta-bienvenida");
                if (alerta) {
                    alerta.style.transition = "all 0.5s ease";
                    alerta.style.opacity = "0";
                    alerta.style.transform = "translateX(-50%) translateY(-20px)";
                    setTimeout(() => alerta.remove(), 500);
                }
            }, 3000);
        </script>

    </body>

    </html>