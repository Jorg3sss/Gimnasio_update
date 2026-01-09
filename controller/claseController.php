<?php
session_start();
require_once(__DIR__ . "/../model/index.php");


$model = new Modelo();
$clase = $model->getModel("clases");

$response = ["success" => false, "message" => ""];

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        header("Content-type: application/json");
        $id = $_POST["id"] ?? null;
        $nombre = $clase->mostrarClases($id);
        

        if($nombre){
            $response["success"] = true;
            
        }
        else{
            $response["message"] = "Clase no encontrada";
        }

        echo json_encode($response);
        exit();
    }

    if(isset($_GET["id"])){
        $id = $_GET["id"];
        $nombre = $clase->mostrarClases($id);
        $ruta = $clase->mostrarBanner($id);

        if($nombre){
            $title = $nombre["nombre"];
            $body = $nombre["descripción"];
            $img = $ruta["nombre_archivo"];

            require_once(__DIR__ . "/../view/claseView.php");
        }

        else{
            header("Location: index.php");
            exit();
        }

    }
//TODO: crear base de datos de coachs, buscar sus imagenes, imprimir la info en claseView
?>