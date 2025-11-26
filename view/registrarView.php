<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse</title>
</head>
<body>
    <div class="subtitulo">
        <h2>Registrase</h2>
    </div>
    <div class="instruccion">
        <label>Comencemos ingresando los datos</label>
    </div>

    <div class="error" id="error"></div>

    <div class="formulario">
        <form id="Registro">
            <div class="nombre">
                <label>Nombre</label>
                <input type="text" name="nombre" id="nombre">
            </div>
            <div class="apellido">
                <label>Apellido paterno</label>
                <input type="text" name="apellidoP" id="apellidoP">
                <label>Apellido Materno</label>
                <input type="text" name="apellidoM" id="apellidoM">
            </div>
            <div class="telefono">
                <label>Télefono</label>
                <input type="text" name="tel" id="tel">
            </div>
            <div class="correo">
                <label>Correo</label>
                <input type="text" name="correo" id="correo">
            </div>
            <div class="contraseña">
                <label>Contraseña</label>
                <input type="text" name="contra1" id="contra1">
                <label>Confirmar contraseña</label>
                <input type="text" name="contra2" id="contra2">
            </div>
            <input type="submit" src="" alt="">
        </form>
    </div>
    <script src="../assets/Js/registrar.js"></script> 
</body>
</html>