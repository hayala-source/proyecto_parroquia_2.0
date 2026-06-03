<?php
require_once __DIR__ . '/../models/CargoModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../config/db.php';

class DebugController {
    private $cargoModel;
    private $usuarioModel;

    public function __construct($pdo) {
        $this->cargoModel = new CargoModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    public function showDebug() {
        $cargos = $this->cargoModel->getAll();
        // Generar los siguientes IDs disponibles
        $nextCargoId = $this->cargoModel->getNextId();
        $nextUsuarioId = $this->usuarioModel->getNextId();
        include __DIR__ . '/../views/debug_login.php';
    }

    public function createCargo() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_cargo'])) {
            $idcargo = $_POST['idcargo'];
            $cargo_nombre = $_POST['cargo_nombre'];
            $cargo_descri = $_POST['cargo_descri'];
            $cargo_anota = $_POST['cargo_anota'];
            $this->cargoModel->create($idcargo, $cargo_nombre, $cargo_descri, $cargo_anota);
            header("Location: index.php?action=debug");
            exit;
        }
    }

    public function createUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_usuario'])) {
            $idusuario = $_POST['idusuario'];
            $cargo_idcargo = $_POST['cargo_idcargo'];
            $usuario_nombre = $_POST['usuario_nombre'];
            $usuario_apellido = $_POST['usuario_apellido'];
            $usuario_dni = $_POST['usuario_dni'];
            $usuario_anota = $_POST['usuario_anota'];
            $this->usuarioModel->create($idusuario, $cargo_idcargo, $usuario_nombre, $usuario_apellido, $usuario_dni, $usuario_anota);
            header("Location: index.php?action=debug");
            exit;
        }
    }
}
?>
