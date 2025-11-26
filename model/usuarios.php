<?php
class Usuarios extends Conexion {
    public function __construct() {
        parent::__construct();
    }

    public function crearUsuario($nombre, $apellidoP, $apellidoM, $tel, $correo, $contra) {
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, apellido_p,apellido_m, tel, correo, contra) 
        VALUES (?, ?, ?, ?, ?, ?)");
       if($stmt->execute([$nombre, $apellidoP, $apellidoM, $tel, $correo, $contra])){
        return "El usuario se creó correctamente";
       }

    }

    public function correoExiste($correo) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        if($stmt->fetchColumn() > 0) {
            return "El correo ya está ocupado";
        }
    }

    public function telefonoExiste($tel) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE tel = ?");
        $stmt->execute([$tel]);
        if($stmt->fetchColumn() > 0) {
            return "El número de télefono está en uso";
        }
    }

}
?>