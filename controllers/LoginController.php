<?php
// No session_start() aquí porque ya está en index.php
require_once __DIR__ . '/../models/UsuarioModel.php';

class LoginController {
    private $usuarioModel;
    private $pdo;  // ← Agregar propiedad pdo

    // Constructor recibe la conexión PDO y la guarda
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    public function showLogin() {
        include __DIR__ . '/../views/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dni = trim($_POST['dni'] ?? '');

            if ($dni === '') {
                $_SESSION['error'] = "Debe ingresar su DNI";
                header("Location: index.php?action=login");
                exit;
            }

            $user = $this->usuarioModel->findByDni($dni);

            if ($user && password_verify($dni, $user['password'])) {
                $_SESSION['user_id'] = $user['idusuario'];
                $_SESSION['user_nombre'] = $user['usuario_nombre'];
                $_SESSION['user_dni'] = $user['usuario_dni'];
                $_SESSION['cargo'] = $user['cargo_idcargo'];

                // Obtener el nombre del cargo y guardarlo en sesión
                $stmtCargo = $this->pdo->prepare("SELECT cargo_nombre FROM cargo WHERE idcargo = ?");
                $stmtCargo->execute([$user['cargo_idcargo']]);
                $cargoData = $stmtCargo->fetch(PDO::FETCH_ASSOC);
                $_SESSION['cargo_nombre'] = $cargoData['cargo_nombre'] ?? '';

                $this->usuarioModel->updateLastLogin($user['idusuario']);
                header("Location: index.php?action=dashboard");
                exit;
            } else {
                $_SESSION['error'] = "DNI incorrecto o usuario no existe";
                header("Location: index.php?action=login");
                exit;
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
?>
