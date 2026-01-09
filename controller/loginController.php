<?php
session_start();
ob_start();
require_once(__DIR__ . "/../model/index.php");
header("Content-type: application/json");

$response = ["success" => false, "message" => ""];

try{
    $model = new Modelo();
    $usuarios = $model->getModel("usuarios");

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $correo = $_POST["correo"] ?? "";
        $contra = $_POST["contra"] ?? "";

        $user = $usuarios->login($correo);

        if($user){
            
            if(password_verify($contra, $user["contra"])){
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["online"] = true;

                $response["success"] = true;
                $response["message"] = "Inicio de sesión exitoso";
            } else {
                
                $response["message"] = "Contraseña incorrecta";
                ob_clean();
                echo json_encode($response);
                exit();
            }
            $response["success"] = true;
            $response["message"] = "Inicio de sesión exitoso";

        } else {
            $response["message"] = "Correo o contraseña incorrectos";
        }
    }
}
catch(Exception $e){
    $response["message"] = "Error del servidor: " . $e->getMessage();
}
ob_clean();
echo json_encode($response);
?>