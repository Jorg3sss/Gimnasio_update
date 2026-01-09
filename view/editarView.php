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
                <div class="error" id="error"></div>
                <form id="formulario">
                    <input type="text" value="<?php echo ($userData['nombre']); ?>" name="nombre" id="nombre"/>
                    <input type="text" value="<?php echo ($userData['apellido_p']); ?>" name="apellido_p" id="apellido_p" />
                    <input type="text" value="<?php echo ($userData['apellido_m']); ?>" name="apellido_m" id="apellido_m"/>
                    <input type="text" value="<?php echo ($userData['tel']); ?>" name="tel" id="tel" />
                    <input type="email" value="<?php echo ($userData['correo']); ?>" name="correo" id="correo" />
                    <input type="submit" value="Enviar">
                </form>
                
                
                <?php else: ?> 
                    <h2>No se encontraron datos del usuario</h2>
            </div>
        <?php endif; ?> 
    </div>
    <script src="../assets/Js/modificar.js"></script>
</body>
</html>