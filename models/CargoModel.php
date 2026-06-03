<?php
require_once __DIR__ . '/../config/db.php';

class CargoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM cargo ORDER BY cargo_nombre");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($idcargo, $cargo_nombre, $cargo_descri, $cargo_anota) {
        $sql = "INSERT INTO cargo (idcargo, cargo_nombre, cargo_descri, cargo_anota) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$idcargo, $cargo_nombre, $cargo_descri, $cargo_anota]);
    }

    // Obtener el siguiente ID para un nuevo cargo (formato C000, C001, ...)
    public function getNextId() {
        $stmt = $this->pdo->query("SELECT idcargo FROM cargo ORDER BY idcargo DESC LIMIT 1");
        $last = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($last) {
            $num = (int) substr($last['idcargo'], 1);
            $next = $num + 1;
        } else {
            $next = 0;
        }
        return 'C' . str_pad($next, 3, '0', STR_PAD_LEFT);
    }
}
?>
