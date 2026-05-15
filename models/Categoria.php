<?php   
class Categoria extends Conexion{
   
    public function get_categoria(){
        try {
            $conectar = $this->Conexion();
            $sql = "SELECT * FROM usuarios";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (Exception $e) {
            print "Error: " . $e->getMessage() . "<br/>";
            die();
        }
    }

    
    public function get_categoria_x_id($id) {
        try {
            $conectar = parent::Conexion();
            $sql = "SELECT * FROM usuarios WHERE id = ?";
            $query = $this->dbh->prepare($sql);
            $query->bindParam(1, $id);
            $query->execute();
            
             return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function insert_usuario($nombre, $apellido, $cedula, $contacto, $correo_electronico, $password, $rol){        
        try {
            $conectar = parent::Conexion();
            $sql = "INSERT INTO usuarios (nombre, apellido, cedula, contacto, correo_electronico, password, rol) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$nombre, $apellido, $cedula, $contacto, $correo_electronico, $password, $rol]);
            return "Usuario insertado correctamente";
        } catch (Exception $e) {
            print "Error: " . $e->getMessage() . "<br/>";
            die();
        }
    }

      public function update_usuario($id, $nombre, $apellido, $cedula, $contacto, $correo_electronico, $password, $rol) {
        try {
            $conectar = parent::Conexion();
            $sql = "UPDATE usuarios SET nombre = ?, apellido = ?, cedula = ?, contacto = ?, correo_electronico = ?, password = ?, rol = ? WHERE id = ?";
            $query = $this->dbh->prepare($sql);
            $query->bindParam(1, $nombre);
            $query->bindParam(2, $apellido);
            $query->bindParam(3, $cedula);
            $query->bindParam(4, $contacto);
            $query->bindParam(5, $correo_electronico);
            $query->bindParam(6, $password);
            $query->bindParam(7, $rol);
            $query->bindParam(8, $id);
            $query->execute();
        } catch (Exception $e) {
            die($e->getMessage());
        }
    
    }
      public function delete_usuario($id) {
        try {
            $conectar = parent::Conexion();
            $sql = "DELETE FROM usuarios WHERE id = ?";
            $query = $this->dbh->prepare($sql);
            $query->bindParam(1, $id);
            $query->execute();
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

}

?>