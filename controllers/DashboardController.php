<?php
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../config/db.php';

class DashboardController {
    private $usuarioModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->usuarioModel = new UsuarioModel($pdo);
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        $user = $this->usuarioModel->findByUsername($_SESSION['user_id']);
        if (!$user) {
            session_destroy();
            header("Location: index.php?action=login");
            exit;
        }

        $stmt = $this->pdo->prepare("SELECT cargo_nombre FROM cargo WHERE idcargo = ?");
        $stmt->execute([$user['cargo_idcargo']]);
        $cargo = $stmt->fetch(PDO::FETCH_ASSOC);
        $cargoNombre = $cargo ? $cargo['cargo_nombre'] : 'usuario';

        $menus = $this->getMenusByCargo($cargoNombre);

        include __DIR__ . '/../views/dashboard.php';
    }

    private function getMenusByCargo($cargoNombre) {
        // Menús base para sacramentos
        $menus = [
            'bautismo' => [
                'label' => 'Bautismo',
                'options' => [
                    ['label' => 'Listar todo', 'action' => 'listar'],
                    ['label' => 'Nueva partida', 'action' => 'crear'],
                    ['label' => 'Buscar partida', 'action' => 'buscar']
                ]
            ],
            'confirmacion' => [
                'label' => 'Confirmación',
                'options' => [
                    ['label' => 'Listar todo', 'action' => 'listar'],
                    ['label' => 'Nueva partida', 'action' => 'crear'],
                    ['label' => 'Buscar partida', 'action' => 'buscar']
                ]
            ],
            'matrimonio' => [
                'label' => 'Matrimonio',
                'options' => [
                    ['label' => 'Listar todo', 'action' => 'listar'],
                    ['label' => 'Nueva partida', 'action' => 'crear'],
                    ['label' => 'Buscar partida', 'action' => 'buscar']
                ]
            ]
        ];

        // Menús adicionales para administradores
        if (preg_match('/admin|administrador/i', $cargoNombre)) {
            $menus['cargo'] = [
                'label' => 'Cargo',
                'options' => [
                    ['label' => 'Listar cargos', 'action' => 'listar'],
                    ['label' => 'Nuevo cargo', 'action' => 'crear']
                ]
            ];
            $menus['usuario'] = [
                'label' => 'Usuario',
                'options' => [
                    ['label' => 'Listar usuarios', 'action' => 'listar'],
                    ['label' => 'Nuevo usuario', 'action' => 'crear']
                ]
            ];
        }

        // Menú de reportes para todos los usuarios
        $menus['reportes'] = [
            'label' => 'Reportes',
            'options' => [
                ['label' => 'Reporte general', 'action' => 'general'],
                ['label' => 'Reporte de Bautismo', 'action' => 'bautismo'],
                ['label' => 'Reporte de Confirmación', 'action' => 'confirmacion'],
                ['label' => 'Reporte de Matrimonio', 'action' => 'matrimonio']
            ]
        ];

        return $menus;
    }

    public function cerrarSesion() {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
?>
