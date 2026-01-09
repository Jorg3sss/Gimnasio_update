<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del usuario</title>
</head>
<body>

    <div class="container">
        <?php if($userData): ?> 
            <div class="user-info">
                <h2>Datos del Usuario</h2>
                <button id="Eliminar">Eliminar usuario</button>
                <p><span>Nombre:</span> <?php echo ($userData['nombre']); ?></p>
                <p><span>Apellido paterno:</span> <?php echo ($userData['apellido_p']); ?></p>
                <p><span>Apellido Materno:</span> <?php echo ($userData['apellido_m']); ?></p>
                <p><span>Teléfono</span> <?php echo ($userData['tel']); ?></p>
                <p><span>Correo</span> <?php echo ($userData['correo']); ?></p>
                <button onclick="window.location.href='../controller/usuarioController.php?accion=editar'">Editar datos</button>
                <button onclick="window.location.href='../controller/logout.php'">Cerrar sesión</button>
                <?php else: ?> 
                    <h2>No se encontraron datos del usuario</h2>
            </div>
        <?php endif; ?> 
    </div>
    <script src="../assets/Js/eliminar.js"></script>
</body>
</html>