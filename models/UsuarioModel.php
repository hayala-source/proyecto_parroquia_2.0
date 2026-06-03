<?php
require_once __DIR__ . '/../config/db.php';

class UsuarioModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByUsername($idusuario) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuario WHERE idusuario = ?");
        $stmt->execute([$idusuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByDni($dni) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuario WHERE usuario_dni = ?");
        $stmt->execute([$dni]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($idusuario, $cargo_idcargo, $usuario_nombre, $usuario_apellido, $usuario_dni, $usuario_anota) {
        $password_hash = password_hash($usuario_dni, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuario (idusuario, cargo_idcargo, usuario_nombre, usuario_apellido, usuario_dni, usuario_anota, password)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$idusuario, $cargo_idcargo, $usuario_nombre, $usuario_apellido, $usuario_dni, $usuario_anota, $password_hash]);
    }

    public function updateLastLogin($idusuario) {
        $sql = "UPDATE usuario SET ultimo_login = NOW() WHERE idusuario = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$idusuario]);
    }

    // Obtener el siguiente ID para un nuevo usuario (formato U000, U001, ...)
    public function getNextId() {
        $stmt = $this->pdo->query("SELECT idusuario FROM usuario ORDER BY idusuario DESC LIMIT 1");
        $last = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($last) {
            $num = (int) substr($last['idusuario'], 1);
            $next = $num + 1;
        } else {
            $next = 0;
        }
        return 'U' . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    public function getByCargoNombre($cargoNombre) {
        $sql = "SELECT u.* FROM usuario u
        INNER JOIN cargo c ON u.cargo_idcargo = c.idcargo
        WHERE LOWER(c.cargo_nombre) = LOWER(:cargoNombre)
        ORDER BY u.usuario_nombre, u.usuario_apellido";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cargoNombre' => $cargoNombre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
