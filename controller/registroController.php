<?php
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
        echo json_encode($response);
        exit();
    }

    $telefonoError = $usuarios->telefonoExiste($tel);
        
    if ($telefonoError) {
            $response["message"] = $telefonoError;
            echo json_encode($response);
            exit();
        }
    
    $nombre = $_POST["nombre"] ?? "";
    $apellidoP = $_POST["apellidoP"] ?? "";
    $apellidoM = $_POST["apellidoM"] ?? "";
    $contra = $_POST["contra"] ?? "";

    $insertarUsuario = $usuarios->crearUsuario($nombre, $apellidoP, $apellidoM, $tel, $correo, $contra);

    if ($insertarUsuario) {
        $response["success"] = true;
        $response["message"] = $insertarUsuario;
    }
    }

} catch (Exception $e) {
    // Aquí capturamos el error de conexión o cualquier otro y lo enviamos como JSON
    $response["message"] = "Error del servidor: " . $e->getMessage();
}

echo json_encode($response);
?>


    