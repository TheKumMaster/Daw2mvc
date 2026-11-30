<?php
require_once 'models/ProductoDAO.php';
require_once 'models/IngredienteDAO.php';

class productoController {

    public function index() {
        $productos = ProductoDAO::getAll();
        $vista = 'views/productos/listado.php';
        require_once 'views/main.php';
    }

    public function show() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $producto = ProductoDAO::getById($id);
            $ingredientesIncluidos = IngredienteDAO::getIncluidosByProducto($id);
            $ingredientesExtras = IngredienteDAO::getExtrasByProducto($id);
            $vista = 'views/productos/show.php';
            require_once 'views/main.php';
        } else {
            header("Location: " . url . "?controller=producto&action=index");
            exit;
        }
    }


public function api() {
    header('Content-Type: application/json; charset=utf-8');
    $funcion = $_GET['funcion'] ?? '';

    if ($funcion === 'todos') {
        $result = ProductoDAO::getAll();
        $productos = [];
        while ($row = $result->fetch_assoc()) {
            $productos[] = $row;
        }
        echo json_encode($productos);
        exit();
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if ($funcion === 'crear') {
        $ok = ProductoDAO::create(
            (int)$data['categoria_id'],
            $data['nombre'],
            $data['descripcion'],
            (float)$data['precio'],
            $data['imagen'],
            isset($data['activo']) ? (int)$data['activo'] : 1
        );
        echo json_encode(['ok' => $ok]);
        exit();
    }

    if ($funcion === 'editar') {
        $ok = ProductoDAO::update(
            (int)$data['id'],
            (int)$data['categoria_id'],
            $data['nombre'],
            $data['descripcion'],
            (float)$data['precio'],
            $data['imagen'],
            isset($data['activo']) ? (int)$data['activo'] : 1
        );
        echo json_encode(['ok' => $ok]);
        exit();
    }

    if ($funcion === 'eliminar') {
        $ok = ProductoDAO::delete((int)$data['id']);
        echo json_encode(['ok' => $ok]);
        exit();
    }

    echo json_encode(['error' => 'Función no válida']);
    exit();
}
}
?>