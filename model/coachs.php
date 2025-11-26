<?php
class Coachs extends Conexion{
    public function __construct() {
        parent::__construct();
    }

    public function mostrarCoach($id){
        $stmt = $this->db->prepare("SELECT * FROM coachs WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

}

?>