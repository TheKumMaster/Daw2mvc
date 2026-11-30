<?php
require_once 'config/dataBase.php';

class ProductoDAO {

    public static function getAll() {
        $con = DataBase::connect();
        $result = $con->query("SELECT * FROM productos ORDER BY id DESC");
        $con->close();
        return $result;
    }

    public static function getByCategoria($categoria_id) {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos WHERE categoria_id = ? AND activo = 1");
        $stmt->bind_param("i", $categoria_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $con->close();
        return $result;
    }

    public static function getById($id) {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_object();
        $con->close();
        return $result;
    }

    public static function getAllJson() {
        $con = DataBase::connect();
        $result = $con->query("SELECT * FROM productos ORDER BY id DESC");
        $con->close();
        
        $productos = [];

        while($producto = $result -> fetch_assoc()){
            $productos[] = $producto;
            echo json_encode($productos);
        }
        return $productos;
    }

    public static function create($categoria_id, $nombre, $descripcion, $precio, $imagen, $activo = 1) {
    $con = DataBase::connect();
    $stmt = $con->prepare("INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, activo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdsi", $categoria_id, $nombre, $descripcion, $precio, $imagen, $activo);
    $ok = $stmt->execute();
    $con->close();
    return $ok;
    }

    public static function update($id, $categoria_id, $nombre, $descripcion, $precio, $imagen, $activo = 1) {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, activo = ? WHERE id = ?");
        $stmt->bind_param("issdsii", $categoria_id, $nombre, $descripcion, $precio, $imagen, $activo, $id);
        $ok = $stmt->execute();
        $con->close();
        return $ok;
    }

    public static function delete($id) {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $con->close();
        return $ok;
    }
}
?>