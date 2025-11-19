<?php 

class productModel {
    private $db;

    function __construct(){
        $this->db = new PDO('mysql:host=localhost;'.'dbname=db_tiendadegorras;charset=utf8', 'root', '');
    }

    function getAll(){
        $query = $this->db->prepare('SELECT * FROM productos');
        $query->execute();
        $productos = $query->fetchAll(PDO::FETCH_OBJ);
        return $productos;
    }

    function sortByOrder($sortby = null, $order = null){
        $query = $this->db->prepare("SELECT * FROM productos ORDER BY $sortby $order");
        $query->execute();
        $productos = $query->fetchAll(PDO::FETCH_OBJ);
        return $productos;
    }

    function productoById($id_producto){
        $query = $this->db->prepare('SELECT * FROM productos WHERE id_productos = ?');
        $query->execute([$id_producto]);
        $producto = $query->fetch(PDO::FETCH_OBJ);
        return $producto;
    }

    function agregarProducto($nombre,$precio,$talle,$color,$categoria){
        $query = $this->db->prepare("INSERT INTO productos (nombre_producto,precio,talle,color,id_categorias) VALUES (?,?,?,?,?)");
        $query->execute([$nombre,$precio,$talle,$color,$categoria]);
        return $this->db->lastInsertId();
    }

    function editarProducto($nombre,$precio,$talle,$color,$categoria,$idProducto){
        $query = $this->db->prepare("UPDATE `productos` SET `productos`.`nombre_producto`=?,`productos`.`precio`=?,`productos`.`talle`=?,`productos`.`color`=?,`productos`.`id_categorias`=? WHERE `productos`.`id_productos`=?");
        $query->execute([$nombre,$precio,$talle,$color,$categoria,$idProducto]);
    }

}