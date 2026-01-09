<?php
session_start();
ob_start();
require_once(__DIR__ . "/../model/index.php");
header("Content-type: application/json");

$response = ["success" => false, "message" => ""];

try{
    $modelo = new Modelo();
    $usuario = $modelo->getModel("usuarios");

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $correo = $_POST["correo"];
        $tel = $_POST["tel"];


        if($usuario->correoExiste($correo, $_SESSION["user_id"])){
            $response["message"] = "El correo ya está en uso";
            ob_clean();
            echo json_encode($response);
            exit();
        }

        if($usuario->telefonoExiste($tel, $_SESSION["user_id"])){
            $response["message"] = "El número de teléfono ya está en uso";
            ob_clean();
            echo json_encode($response);
            exit();
        }

        $nombre = $_POST["nombre"];
        $apellidoP = $_POST["apellidoP"];
        $apellidoM = $_POST["apellidoM"];

        $datos = $usuario->obtenerUsuario($_SESSION["user_id"]);
        
        $datos = $usuario->obtenerUsuario($_SESSION["user_id"]);
        
        if(
            $nombre === $datos['nombre'] && 
            $apellidoP === $datos['apellido_p'] && 
            $apellidoM === $datos['apellido_m'] && 
            $tel === $datos['tel'] && 
            $correo === $datos['correo']
        ) {
            $response["success"] = true;
            $response["message"] = "No se realizaron cambios porque la información es la misma.";
            ob_clean();
            echo json_encode($response);
            exit();
        }

        if($usuario->actualizarUsuario($nombre, $apellidoP, $apellidoM, $tel, $correo, $_SESSION["user_id"])){
            $response["success"] = true;
            $response["message"] = "Los datos se actualizaron correctamente";
        }
        else{
            $response["message"] = "Error al insertar el usuario";
        }

    }
}
catch(Exception $e){
    $response["message"] = "Error del servidor" . $e->getMessage();
}

ob_clean();
echo json_encode($response);
?>