<?php
require_once(__DIR__ . "/../conexion/conexion.php");
require_once(__DIR__ . "/clases.php");
require_once(__DIR__ . "/coachs.php");
require_once(__DIR__ . "/usuarios.php");
class Modelo{
    public function getModel($nombre){
        switch ($nombre) {
            case "clases":
                return new Clases();
            case "coachs":
                return new Coachs();
            case "usuarios":
                return new Usuarios();
            default:
                throw new Exception("Modelo no encontrado");
        }
    }
}


?>