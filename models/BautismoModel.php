<?php
require_once __DIR__ . '/../config/db.php';

class BautismoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM bautismo ORDER BY bautismo_fecha DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO bautismo (
            idbautismo, bautismo_parroco, bautismo_parroquia, bautismo_libro,
            bautismo_fojas, bautismo_numero, bautismo_nombres, bautismo_apellidos,
            bautismo_padre_nombres, bautismo_padre_apellidos, bautismo_madre_nombres,
            bautismo_madre_apellidos, bautismo_lugar_nacimiento, bautismo_fecha_nacimiento,
            bautismo_ministro_sacramento, bautismo_fecha, bautismo_lugar,
            bautismo_padrino, bautismo_madrina, bautismo_notas, idusuario_crea
            ) VALUES (
                :idbautismo, :bautismo_parroco, :bautismo_parroquia, :bautismo_libro,
                :bautismo_fojas, :bautismo_numero, :bautismo_nombres, :bautismo_apellidos,
                :bautismo_padre_nombres, :bautismo_padre_apellidos, :bautismo_madre_nombres,
                :bautismo_madre_apellidos, :bautismo_lugar_nacimiento, :bautismo_fecha_nacimiento,
                :bautismo_ministro_sacramento, :bautismo_fecha, :bautismo_lugar,
                :bautismo_padrino, :bautismo_madrina, :bautismo_notas, :idusuario_crea
                )";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($idbautismo) {
        $sql = "DELETE FROM bautismo WHERE idbautismo = :idbautismo";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':idbautismo' => $idbautismo]);
    }

    public function getById($idbautismo) {
        $sql = "SELECT * FROM bautismo WHERE idbautismo = :idbautismo";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':idbautismo' => $idbautismo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($idbautismo, $data) {
        $sql = "UPDATE bautismo SET
        bautismo_parroco = :bautismo_parroco,
        bautismo_parroquia = :bautismo_parroquia,
        bautismo_libro = :bautismo_libro,
        bautismo_fojas = :bautismo_fojas,
        bautismo_numero = :bautismo_numero,
        bautismo_nombres = :bautismo_nombres,
        bautismo_apellidos = :bautismo_apellidos,
        bautismo_padre_nombres = :bautismo_padre_nombres,
        bautismo_padre_apellidos = :bautismo_padre_apellidos,
        bautismo_madre_nombres = :bautismo_madre_nombres,
        bautismo_madre_apellidos = :bautismo_madre_apellidos,
        bautismo_lugar_nacimiento = :bautismo_lugar_nacimiento,
        bautismo_fecha_nacimiento = :bautismo_fecha_nacimiento,
        bautismo_ministro_sacramento = :bautismo_ministro_sacramento,
        bautismo_fecha = :bautismo_fecha,
        bautismo_lugar = :bautismo_lugar,
        bautismo_padrino = :bautismo_padrino,
        bautismo_madrina = :bautismo_madrina,
        bautismo_notas = :bautismo_notas
        WHERE idbautismo = :idbautismo";
        $stmt = $this->pdo->prepare($sql);
        $data[':idbautismo'] = $idbautismo;
        return $stmt->execute($data);
    }

    public function buscar($termino) {
        $sql = "SELECT * FROM bautismo
        WHERE bautismo_nombres LIKE :termino
        OR bautismo_apellidos LIKE :termino
        ORDER BY bautismo_fecha DESC";
        $stmt = $this->pdo->prepare($sql);
        $termino = "%$termino%";
        $stmt->execute([':termino' => $termino]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>
