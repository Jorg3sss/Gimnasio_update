<?php

class Clases extends Conexion{

    public function __construct(){
        parent::__construct();
    }


    public function mostrarClases($id){
        $stmt = $this->db->prepare("SELECT * FROM Clases WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    public function nombreClases(){
        $stmt = $this->db->prepare("SELECT * FROM Clases");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function mostrarCirculo(){
        $stmt = $this->db->prepare("SELECT c.id_clase, u.url, cl.nombre FROM circulos c JOIN url u ON c.id_url = u.id
        JOIN Clases cl ON c.id_clase = cl.id;");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function mostrarBanner($id){
        $stmt = $this->db->prepare("SELECT Clases.nombre AS nombre_clase, url.url AS nombre_archivo 
                FROM Clases
                INNER JOIN circulos ON Clases.id = circulos.id_clase
                INNER JOIN url ON circulos.id_url = url.id
                WHERE Clases.id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    public function mostrarEjemplos($id){
        $stmt = $this->db->prepare("SELECT url FROM ejemplos WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }
}
?>