<?php
class Conexion{
    protected $db;

    public function __construct(){
        try{
            $this->db = new PDO("mysql:host=localhost; dbname=gimnasio", "root", "Sis!Bonit@123");
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e){
            die("Error en la base de datos" . $e->getMessage());
        }
    }
}
?>