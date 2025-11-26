<?php
require_once(__DIR__ ."/../model/index.php");
class Controller{
    private $model;

    public function __construct(){
        $this->model = new Modelo();
    }

    public function index(){
        try{
            $clasesModel = $this->model->getModel("clases");
            $data = $clasesModel->mostrarCirculo();
            require_once(__DIR__ ."/../view/view.php");
        }
        catch(Exception $e){
            echo "<h1>Error en la aplicación</h1>";
            echo "<p>Se ha producido un error al intentar cargar los datos:</p>";
            echo "<pre style='background: #f0f0f0; padding: 10px; border: 1px solid #ccc;'>";
            echo $e->getMessage();
            echo "</pre>";
        }
        
    }
    //TODO: Hacer el llamado a las funciones del modelo
}
?>