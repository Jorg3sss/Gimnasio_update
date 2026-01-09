<?php
session_start();
require_once(__DIR__ . "/../model/index.php");

$userId = $_SESSION["user_id"] ?? null;

if(!$userId) {
    header("Location: ../view/loginView.php");
    exit();
}

$accion = $_GET['accion'] ?? null;
$acciones = ['editar', 'ver'];

if(!in_array($accion, $acciones)) {
    header("Location: ../view/usuarioView.php");
    exit();
}


$model = new Modelo();
$usuario = $model->getModel("usuarios");

$userData = $usuario->obtenerUsuario($_SESSION["user_id"] ?? null);

if($accion === "editar"){
    require_once(__DIR__ . "/../view/editarView.php");
}

if($accion === "ver"){
    require_once(__DIR__ . "/../view/usuarioView.php");
}

?>