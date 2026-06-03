<?php
require_once __DIR__ . '/../config/db.php';

class ConfirmacionModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM confirmacion ORDER BY confirmacion_fecha DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($idconfirmacion) {
        $sql = "SELECT * FROM confirmacion WHERE idconfirmacion = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idconfirmacion]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO confirmacion (
                    idconfirmacion, confirmacion_parroco, confirmacion_parroquia,
                    confirmacion_libro, confirmacion_fojas, confirmacion_numero,
                    confirmacion_nombres, confirmacion_apellidos,
                    confirmacion_padre_nombres, confirmacion_padre_apellidos,
                    confirmacion_madre_nombres, confirmacion_madre_apellidos,
                    confirmacion_lugar_nacimiento, confirmacion_fecha_nacimiento,
                    confirmacion_lugar_bautismo, confirmacion_fecha_bautismo,
                    confirmacion_ministro_sacramento, confirmacion_fecha,
                    confirmacion_lugar, confirmacion_padrino, confirmacion_madrina,
                    confirmacion_notas, idusuario_crea
                ) VALUES (
                    :idconfirmacion, :confirmacion_parroco, :confirmacion_parroquia,
                    :confirmacion_libro, :confirmacion_fojas, :confirmacion_numero,
                    :confirmacion_nombres, :confirmacion_apellidos,
                    :confirmacion_padre_nombres, :confirmacion_padre_apellidos,
                    :confirmacion_madre_nombres, :confirmacion_madre_apellidos,
                    :confirmacion_lugar_nacimiento, :confirmacion_fecha_nacimiento,
                    :confirmacion_lugar_bautismo, :confirmacion_fecha_bautismo,
                    :confirmacion_ministro_sacramento, :confirmacion_fecha,
                    :confirmacion_lugar, :confirmacion_padrino, :confirmacion_madrina,
                    :confirmacion_notas, :idusuario_crea
                )";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($idconfirmacion, $data) {
        $data[':idconfirmacion'] = $idconfirmacion;
        $sql = "UPDATE confirmacion SET
                    confirmacion_parroco = :confirmacion_parroco,
                    confirmacion_parroquia = :confirmacion_parroquia,
                    confirmacion_libro = :confirmacion_libro,
                    confirmacion_fojas = :confirmacion_fojas,
                    confirmacion_numero = :confirmacion_numero,
                    confirmacion_nombres = :confirmacion_nombres,
                    confirmacion_apellidos = :confirmacion_apellidos,
                    confirmacion_padre_nombres = :confirmacion_padre_nombres,
                    confirmacion_padre_apellidos = :confirmacion_padre_apellidos,
                    confirmacion_madre_nombres = :confirmacion_madre_nombres,
                    confirmacion_madre_apellidos = :confirmacion_madre_apellidos,
                    confirmacion_lugar_nacimiento = :confirmacion_lugar_nacimiento,
                    confirmacion_fecha_nacimiento = :confirmacion_fecha_nacimiento,
                    confirmacion_lugar_bautismo = :confirmacion_lugar_bautismo,
                    confirmacion_fecha_bautismo = :confirmacion_fecha_bautismo,
                    confirmacion_ministro_sacramento = :confirmacion_ministro_sacramento,
                    confirmacion_fecha = :confirmacion_fecha,
                    confirmacion_lugar = :confirmacion_lugar,
                    confirmacion_padrino = :confirmacion_padrino,
                    confirmacion_madrina = :confirmacion_madrina,
                    confirmacion_notas = :confirmacion_notas
                WHERE idconfirmacion = :idconfirmacion";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($idconfirmacion) {
        $sql = "DELETE FROM confirmacion WHERE idconfirmacion = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $idconfirmacion]);
    }

    public function buscar($termino) {
        $sql = "SELECT * FROM confirmacion
                WHERE confirmacion_nombres LIKE :termino
                   OR confirmacion_apellidos LIKE :termino
                ORDER BY confirmacion_fecha DESC";
        $stmt = $this->pdo->prepare($sql);
        $termino = "%$termino%";
        $stmt->execute([':termino' => $termino]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
