<?php
session_start();
ob_start();
require_once(__DIR__ ."/../model/index.php");
header("Content-type: application/json");

$response = ["success" => false, "message" => ""];

try {
    // Intentamos conectar. Si falla (por contraseña), saltará al catch.
    $model = new Modelo();
    $usuarios = $model->getModel("usuarios");

    if($_SERVER["REQUEST_METHOD"] === "POST") {
        $correo = $_POST["correo"] ?? "";
        $tel = $_POST["telefono"] ?? "";

    $correoError = $usuarios->correoExiste($correo);

    if ($correoError) {
        $response["message"] = $correoError;
        ob_clean();
        echo json_encode($response);
        exit();
    }

    $telefonoError = $usuarios->telefonoExiste($tel);
        
    if ($telefonoError) {
            $response["message"] = $telefonoError;
            ob_clean();
            echo json_encode($response);
            exit();
        }
    
    $nombre = $_POST["nombre"] ?? "";
    $apellidoP = $_POST["apellidoP"] ?? "";
    $apellidoM = $_POST["apellidoM"] ?? "";
    $contra = $_POST["contra"] ?? "";

    $contra = password_hash($contra, PASSWORD_DEFAULT);

    $insertarUsuario = $usuarios->crearUsuario($nombre, $apellidoP, $apellidoM, $tel, $correo, $contra);

    if ($insertarUsuario) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $insertarUsuario;
        $_SESSION["online"] = true;

        $response["success"] = true;
        $response["message"] = "Usuario registrado exitosamente";
    }
    }

} catch (Exception $e) {
    // Aquí capturamos el error de conexión o cualquier otro y lo enviamos como JSON
    $response["message"] = "Error del servidor: " . $e->getMessage();
}
ob_clean();
echo json_encode($response);
?>


    