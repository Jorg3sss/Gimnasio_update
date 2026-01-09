<?php
//clase heredade de Conexion para manejar usuarios
class Usuarios extends Conexion {
    public function __construct() {
        parent::__construct();
    }

    //funcion para crear un nuevo usuario y retorna el id o false si falla
    public function crearUsuario($nombre, $apellidoP, $apellidoM, $tel, $correo, $contra) {
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, apellido_p,apellido_m, tel, correo, contra) 
        VALUES (?, ?, ?, ?, ?, ?)");
       if($stmt->execute([$nombre, $apellidoP, $apellidoM, $tel, $correo, $contra])){
        return $this->db->lastInsertId();
       }
         return false;
    }

    //funcion para verificar si el correo ya existe en la base de datos
    public function correoExiste($correo, $id = null) {
        // Si se proporciona un ID, lo excluimos de la búsqueda
        if ($id) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = ? AND id != ?");
            $stmt->execute([$correo, $id]);
        } else {
            // Búsqueda normal (para registros nuevos)
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = ?");
            $stmt->execute([$correo]);
            }

        return $stmt->fetchColumn() > 0;
    }

    //funcion para verificar si el telefono ya existe en la base de datos
    // model/usuarios.php
    public function telefonoExiste($tel, $id = null) {
        if ($id) {
            // Al editar: busca si OTRO usuario tiene ese teléfono
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE tel = ? AND id != ?");
            $stmt->execute([$tel, $id]);
        }
        else {
            // Al registrar: busca si el teléfono existe en cualquier registro
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE tel = ?");
            $stmt->execute([$tel]);
        }

    return $stmt->fetchColumn() > 0;
}

    //funcion para iniciar sesion y retorna los datos del usuario o false si no existe
    public function login($correo) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerUsuario($id){
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarUsuario($nombre, $apellidoP, $apellidoM, $tel, $correo, $id){
        $stmt = $this->db->prepare("UPDATE usuarios SET nombre = ?, apellido_p = ?, apellido_m = ?, tel = ?, correo = ? WHERE id = ?");
        return $stmt->execute([$nombre, $apellidoP, $apellidoM, $tel, $correo, $id]);
    }

    public function eliminarUsuario($id){
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }


}
?>