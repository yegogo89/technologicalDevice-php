<?php
    header("Content-Type: application/json");
    header("Access-Control-Allow-Origin: *");
    require_once("../config/conexion.php"); 
    require_once("../models/Categoria.php");
    
    $categoria = new Categoria();
    $body = json_decode(file_get_contents("php://input"), true);
    switch($_GET["op"]) {
        case "GetAll":
            $datos = $categoria->get_categoria();
            echo json_encode($datos);
            break;
        case "Insert":
            $datos = $categoria->insert_usuario($body["nombre"], $body["apellido"], $body["cedula"], 
                     $body["contacto"], $body["correo_electronico"], $body["password"], $body["rol"]);
            echo json_encode("Usuario insertado correctamente");
            break;        
        case "GetId":
            $datos = $categoria->get_categoria_x_id($body["id"]);
            echo json_encode($datos);
            break;
        case "update":
            $categoria->update_usuario($body["id"], $body["nombre"], $body["apellido"], $body["cedula"], $body["contacto"], 
                                       $body["correo_electronico"], $body["password"], $body["rol"]);
            echo json_encode("Usuario actualizado correctamente"); 
            break;
        case "Delete":
            $categoria->delete_usuario($body["id"]);
            echo json_encode("Usuario eliminado correctamente");
            break;
    }

