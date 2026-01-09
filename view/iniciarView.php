<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
</head>
<body>
    <div class="subtitulo">
        <h2>Iniciar sesión</h2>
    </div> 
    <div class="instruccion">
        <label>Introduce tus credenciales para continuar</label>
    </div>
    <div class="error" id="error"></div>
    <div class="formulario">
        <form id="Inicio">
            <div class="Correo">
                <label>Correo</label>
                <input type="email" name="correo" id="correo" required>
            </div>
            <div class="Contraseña">
                <label>Contraseña</label>
                <input type="text" name="contra" id="contra" required>
            </div>
            <div class="subir">
                <input type="submit">
            </div>
        </form>
    </div>

    <script src="../assets/Js/login.js"></script>
</body>
</html>