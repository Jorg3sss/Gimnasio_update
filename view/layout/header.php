<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="titulo">
        <h1>Holaaa</h1>
    </div>
    <?php if(!isset($_SESSION["online"])): ?>
        <div class="botones">
            <button onclick="window.location.href='view/iniciarView.php';">Iniciar sesión</button>
            <button onclick="window.location.href='view/registrarView.php';">registrarse</button>
        </div>
    <?php endif; ?>
    