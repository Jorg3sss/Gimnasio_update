<?php
session_start();
require_once("../model/index.php");
header("Content-type: application/json");

$model = new Modelo();
$usuario = $model->getModel("usuarios");

$response = ["success" => false, "message" => ""];

try{
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id = $_SESSION["user_id"];

        if(!$id){
            throw new Exception("No hay una sesión activa");
        }

        if($usuario->eliminarUsuario($id)){
            session_unset();
            session_destroy();

            $response["success"] = true;
            $response["message"] = "Usuario eliminado con éxito";
        }
        else{
            $response["message"] = "No se puede completar el proceso";
        }
    }


    

}
catch(Exception $e){
    $response["message"] = $e->getMessage();
}

echo json_encode($response);
?>