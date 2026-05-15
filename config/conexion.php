<?php
//definir clase para la conexion a la base de datos
 class Conexion{
    //definir propiedades para la conexion a la base de datos
    protected $dbh;
   public function Conexion(){
        try {
           $conectar = $this->dbh = new PDO("mysql:host=localhost;dbname=technologicaldevice", "root", "1234");
            return $conectar; // si la conexion es exitosa  

        } catch (Exception $e) {
            print "Error de conexion: " . $e->getMessage() . "<br/>"; // si sale error
            die(); // cierre la conexion
        }
    }

      public function set_names(){
        return $this->dbh->query("SET NAMES 'utf8'");
    }
}

  

?>