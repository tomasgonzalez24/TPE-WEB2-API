<?php 

require 'apps/model/task.model.php';
require 'apps/view/api-view.php';

class productController {
    private $productModel;
    private $viewApi;
    private $data;

    function __construct(){
        $this->productModel = new productModel();
        $this->viewApi = new apiView();

        // lee el body del request
        $this->data = file_get_contents("php://input");
    }

    function getData(){
        return json_decode($this->data);
    }

    function mostrarTodos($params = null){
        if(isset($_GET['sortby']) && isset($_GET['order'])){
            if(($_GET['sortby'] == 'id_productos' || $_GET['sortby'] == 'nombre_producto' || $_GET['sortby'] == 'precio' || $_GET['sortby'] == 'talle' || $_GET['sortby'] == 'color') && ($_GET['order'] == 'ASC' || $_GET['order'] == 'DESC')){
                $productos = $this->productModel->sortByOrder($_GET['sortby'], $_GET['order']);
                return $this->viewApi->response($productos, 200);
            } else {
                return $this->viewApi->response("Los campos son invalidos", 400);
            }
        } else {
            $productos = $this->productModel->getAll();
            return $this->viewApi->response($productos, 200);
        }
    }

    function productoById($params = null){
        $id_producto = $params[':id'];
        $producto = $this->productModel->productoById($id_producto);
        if($producto){
            $this->viewApi->response($producto, 200);
        } else {
            $this->viewApi->response("El producto con el id " . $id_producto . " no existe", 404);
        }
    }

    function agregarProducto(){
        $productoById = $this->getData();
        if(empty($productoById->id_categorias) || empty($productoById->nombre_producto) || empty($productoById->precio) || empty($productoById->talle) || empty($productoById->color)){
            $this->viewApi->response("complete todos los datos necesarios: id-categoria, tipo, talle, precio");
        } else {
            $id_producto = $this->productModel->agregarProducto($productoById->id_categoria, $productoById->nombre_producto, $productoById->precio, $productoById->talle, $productoById->color);
            $productoById = $this->productModel->productoById($id_producto);
            $this->viewApi->response("el producto se agrego correctamente", 201);
        }
    }
    function editarProducto($params = null){
        $id_producto = $params[':id'];
        $producto = $this->productModel->productoById($id_producto);
        if($producto){
            $producto = $this->getData();
            $this->productModel->editarProducto($producto->id_categoria,$producto->tipo,$producto->talle,$producto->precio, $id_producto);
            $this->viewApi->response("se edito el producto " . $id_producto . " correctamente", 200);
        } else {
            $this->viewApi->response("el producto no existe", 404);
        }
    }

}