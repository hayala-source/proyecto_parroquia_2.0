<?php
require_once __DIR__ . '/../models/ConfirmacionModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

class ConfirmacionController {
    private $confirmacionModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->confirmacionModel = new ConfirmacionModel($pdo);
    }

    public function listar() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $confirmaciones = $this->confirmacionModel->getAll();
        $cargoNombre = $_SESSION['cargo_nombre'] ?? '';
        $esAdmin = preg_match('/admin|administrador/i', $cargoNombre);
        include __DIR__ . '/../views/confirmacion_listar.php';
    }

    public function crear() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $usuarioModel = new UsuarioModel($this->pdo);
        $parrocos = $usuarioModel->getByCargoNombre('Párroco');
        include __DIR__ . '/../views/confirmacion_crear.php';
    }

    public function store() {

        //agregado temporalmente
        //ini_set('display_errors', 1);
        //error_reporting(E_ALL);
        //termina lo agregado
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo "Acceso no autorizado";
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Método no permitido";
            return;
        }
        $idconfirmacion = 'CON' . date('YmdHis');
        $data = [
            ':idconfirmacion' => $idconfirmacion,
            ':confirmacion_parroco' => $_POST['confirmacion_parroco'] ?? null,
            ':confirmacion_parroquia' => $_POST['confirmacion_parroquia'] ?? null,
            ':confirmacion_libro' => $_POST['confirmacion_libro'] ?? null,
            ':confirmacion_fojas' => $_POST['confirmacion_fojas'] ?? null,
            ':confirmacion_numero' => $_POST['confirmacion_numero'] ?? null,
            ':confirmacion_nombres' => $_POST['confirmacion_nombres'] ?? null,
            ':confirmacion_apellidos' => $_POST['confirmacion_apellidos'] ?? null,
            ':confirmacion_padre_nombres' => $_POST['confirmacion_padre_nombres'] ?? null,
            ':confirmacion_padre_apellidos' => $_POST['confirmacion_padre_apellidos'] ?? null,
            ':confirmacion_madre_nombres' => $_POST['confirmacion_madre_nombres'] ?? null,
            ':confirmacion_madre_apellidos' => $_POST['confirmacion_madre_apellidos'] ?? null,
            ':confirmacion_lugar_nacimiento' => $_POST['confirmacion_lugar_nacimiento'] ?? null,
            ':confirmacion_fecha_nacimiento' => !empty($_POST['confirmacion_fecha_nacimiento']) ? $_POST['confirmacion_fecha_nacimiento'] : null,
            ':confirmacion_lugar_bautismo' => $_POST['confirmacion_lugar_bautismo'] ?? null,
            ':confirmacion_fecha_bautismo' => !empty($_POST['confirmacion_fecha_bautismo']) ? $_POST['confirmacion_fecha_bautismo'] : null,
            ':confirmacion_ministro_sacramento' => $_POST['confirmacion_ministro_sacramento'] ?? null,
            ':confirmacion_fecha' => !empty($_POST['confirmacion_fecha']) ? $_POST['confirmacion_fecha'] : null,
            ':confirmacion_lugar' => $_POST['confirmacion_lugar'] ?? null,
            ':confirmacion_padrino' => $_POST['confirmacion_padrino'] ?? null,
            ':confirmacion_madrina' => $_POST['confirmacion_madrina'] ?? null,
            ':confirmacion_notas' => $_POST['confirmacion_notas'] ?? null,
            ':idusuario_crea' => $_SESSION['user_id']
        ];
        if ($this->confirmacionModel->create($data)) {
            echo "Registro guardado exitosamente. ID: " . $idconfirmacion;
        } else {
            echo "Error al guardar el registro.";
        }
    }

    public function editar() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "ID no especificado";
            return;
        }
        $confirmacion = $this->confirmacionModel->getById($id);
        if (!$confirmacion) {
            echo "Registro no encontrado";
            return;
        }
        $usuarioModel = new UsuarioModel($this->pdo);
        $parrocos = $usuarioModel->getByCargoNombre('Párroco');
        include __DIR__ . '/../views/confirmacion_editar.php';
    }

    public function actualizar() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo "Acceso no autorizado";
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Método no permitido";
            return;
        }
        $id = $_POST['idconfirmacion'] ?? null;
        if (!$id) {
            echo "ID no especificado";
            return;
        }
        $data = [
            ':confirmacion_parroco' => $_POST['confirmacion_parroco'] ?? null,
            ':confirmacion_parroquia' => $_POST['confirmacion_parroquia'] ?? null,
            ':confirmacion_libro' => $_POST['confirmacion_libro'] ?? null,
            ':confirmacion_fojas' => $_POST['confirmacion_fojas'] ?? null,
            ':confirmacion_numero' => $_POST['confirmacion_numero'] ?? null,
            ':confirmacion_nombres' => $_POST['confirmacion_nombres'] ?? null,
            ':confirmacion_apellidos' => $_POST['confirmacion_apellidos'] ?? null,
            ':confirmacion_padre_nombres' => $_POST['confirmacion_padre_nombres'] ?? null,
            ':confirmacion_padre_apellidos' => $_POST['confirmacion_padre_apellidos'] ?? null,
            ':confirmacion_madre_nombres' => $_POST['confirmacion_madre_nombres'] ?? null,
            ':confirmacion_madre_apellidos' => $_POST['confirmacion_madre_apellidos'] ?? null,
            ':confirmacion_lugar_nacimiento' => $_POST['confirmacion_lugar_nacimiento'] ?? null,
            ':confirmacion_fecha_nacimiento' => !empty($_POST['confirmacion_fecha_nacimiento']) ? $_POST['confirmacion_fecha_nacimiento'] : null,
            ':confirmacion_lugar_bautismo' => $_POST['confirmacion_lugar_bautismo'] ?? null,
            ':confirmacion_fecha_bautismo' => !empty($_POST['confirmacion_fecha_bautismo']) ? $_POST['confirmacion_fecha_bautismo'] : null,
            ':confirmacion_ministro_sacramento' => $_POST['confirmacion_ministro_sacramento'] ?? null,
            ':confirmacion_fecha' => !empty($_POST['confirmacion_fecha']) ? $_POST['confirmacion_fecha'] : null,
            ':confirmacion_lugar' => $_POST['confirmacion_lugar'] ?? null,
            ':confirmacion_padrino' => $_POST['confirmacion_padrino'] ?? null,
            ':confirmacion_madrina' => $_POST['confirmacion_madrina'] ?? null,
            ':confirmacion_notas' => $_POST['confirmacion_notas'] ?? null,
        ];
        if ($this->confirmacionModel->update($id, $data)) {
            echo "Registro actualizado correctamente";
        } else {
            echo "Error al actualizar el registro";
        }
    }

    public function eliminar() {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo "Acceso no autorizado";
            return;
        }
        $cargoNombre = $_SESSION['cargo_nombre'] ?? '';
        if (!preg_match('/admin|administrador/i', $cargoNombre)) {
            http_response_code(403);
            echo "No tiene permisos para eliminar";
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id'])) {
            http_response_code(400);
            echo "Solicitud inválida";
            return;
        }
        $id = $_POST['id'];
        if ($this->confirmacionModel->delete($id)) {
            echo "Registro eliminado correctamente";
        } else {
            echo "Error al eliminar el registro";
        }
    }

    public function buscar() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $resultados = [];
        $termino = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['termino'])) {
            $termino = trim($_POST['termino']);
            $resultados = $this->confirmacionModel->buscar($termino);
        }
        $cargoNombre = $_SESSION['cargo_nombre'] ?? '';
        $esAdmin = preg_match('/admin|administrador/i', $cargoNombre);
        include __DIR__ . '/../views/confirmacion_buscar.php';
    }

    public function formato1() {
        $this->mostrarFormato(1);
    }

    public function formato2() {
        $this->mostrarFormato(2);
    }

    private function mostrarFormato($formato) {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo "ID no especificado";
            return;
        }
        $confirmacion = $this->confirmacionModel->getById($id);
        if (!$confirmacion) {
            echo "Registro no encontrado";
            return;
        }
        $usuarioModel = new UsuarioModel($this->pdo);
        $parrocos = $usuarioModel->getByCargoNombre('Párroco');
        include __DIR__ . '/../views/confirmacion_ver.php';
    }

    public function preimpresion() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $id = $_GET['id'] ?? null;
        $formato = $_GET['formato'] ?? 1;
        if (!$id) {
            echo "ID no especificado";
            return;
        }
        $confirmacion = $this->confirmacionModel->getById($id);
        if (!$confirmacion) {
            echo "Registro no encontrado";
            return;
        }
        require_once __DIR__ . '/../libs/fpdf/PDF_Confirmacion.php';
        $pdf = new PDF_Confirmacion('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Courier', '', 10);

        // Coordenadas según formato
        if ($formato == 1) {
            $x = 30; $y = 60;
            $pdf->SetXY($x, $y);
            $pdf->Cell(95,3.5,utf8_decode($confirmacion['confirmacion_parroco'] ?? ''),0,1,'R');
            $pdf->Cell(95,2.5,'',0,1,'R');
            $pdf->Cell(100,3.5,utf8_decode($confirmacion['confirmacion_parroquia'] ?? ''),0,1,'R');
            $pdf->Cell(95,2.5,'',0,1,'R');
            $pdf->Cell(150,3.5,utf8_decode('       '.$confirmacion['confirmacion_libro'].'   '.$confirmacion['confirmacion_fojas'].'   '.$confirmacion['confirmacion_numero']),0,1,'R');

            for($j=1;$j<=4;$j++){
                $pdf->Cell(95,3.5,'',0,1,'R');
            }

            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_nombres'].' '.$confirmacion['confirmacion_apellidos'].'    '),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,utf8_decode(' '.$confirmacion['confirmacion_padre_nombres'].' '.$confirmacion['confirmacion_padre_apellidos']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,utf8_decode(' '.$confirmacion['confirmacion_madre_nombres'].' '.$confirmacion['confirmacion_madre_apellidos']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_lugar_nacimiento'].'  '.$confirmacion['confirmacion_fecha_nacimiento']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_lugar_bautismo'].'  '.$confirmacion['confirmacion_fecha_bautismo']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_padrino'].'   '.$confirmacion['confirmacion_madrina']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_ministro_sacramento']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_lugar'].'    '.$confirmacion['confirmacion_fecha']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->MultiCell(130,3.5,utf8_decode($confirmacion['confirmacion_notas']),0,'J');
            #$pdf->Cell(95,37,'',0,1,'R');
            $longi = 12-intval(strlen($confirmacion['confirmacion_notas'])/90);
            for($k=1;$k<=$longi;$k++){
                $pdf->Cell(95,4,'',0,1,'R');
            }
            date_default_timezone_set('America/Lima');
            $dia = date("d");
            $intmes = intval(date("m"),10);
            if($intmes == 1){
                $mes="Enero";
            }elseif($intmes == 2){
                $mes="Febrero";
            }elseif($intmes == 3){
                $mes="Marzo";
            }elseif($intmes == 4){
                $mes="Abril";
            }elseif($intmes == 5){
                $mes="Mayo";
            }elseif($intmes == 6){
                $mes="Junio";
            }elseif($intmes == 7){
                $mes="Julio";
            }elseif($intmes == 8){
                $mes="Agosto";
            }elseif($intmes == 9){
                $mes="Septiembre";
            }elseif($intmes == 10){
                $mes="Octubre";
            }elseif($intmes == 11){
                $mes="Noviembre";
            }elseif($intmes == 12){
                $mes="Diciembre";
            }

            $year = date("Y");
            $pdf->Cell(85,3.5,utf8_decode($dia.'                    '.$mes.'             '.$year),0,1,'R');

        } else {
            $x = 30; $y = 60;
            $pdf->SetXY($x, $y);
            $pdf->Cell(95,3.5,utf8_decode($confirmacion['confirmacion_parroco'] ?? ''),0,1,'R');
            $pdf->Cell(95,2.5,'',0,1,'R');
            $pdf->Cell(100,3.5,utf8_decode($confirmacion['confirmacion_parroquia'] ?? ''),0,1,'R');
            $pdf->Cell(95,2.5,'',0,1,'R');
            $pdf->Cell(150,3.5,utf8_decode('       '.$confirmacion['confirmacion_libro'].'   '.$confirmacion['confirmacion_fojas'].'   '.$confirmacion['confirmacion_numero']),0,1,'R');

            for($j=1;$j<=4;$j++){
                $pdf->Cell(95,3.5,'',0,1,'R');
            }

            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_nombres'].' '.$confirmacion['confirmacion_apellidos'].'    '),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,utf8_decode(' '.$confirmacion['confirmacion_padre_nombres'].' '.$confirmacion['confirmacion_padre_apellidos']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,utf8_decode(' '.$confirmacion['confirmacion_madre_nombres'].' '.$confirmacion['confirmacion_madre_apellidos']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_lugar_nacimiento'].'  '.$confirmacion['confirmacion_fecha_nacimiento']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_lugar_bautismo'].'  '.$confirmacion['confirmacion_fecha_bautismo']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_padrino'].'   '.$confirmacion['confirmacion_madrina']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_ministro_sacramento']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(' '.$confirmacion['confirmacion_lugar'].'    '.$confirmacion['confirmacion_fecha']),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->MultiCell(130,3.5,utf8_decode($confirmacion['confirmacion_notas']),0,'J');
            #$pdf->Cell(95,37,'',0,1,'R');
            $longi = 12-intval(strlen($confirmacion['confirmacion_notas'])/90);
            for($k=1;$k<=$longi;$k++){
                $pdf->Cell(95,4,'',0,1,'R');
            }
            date_default_timezone_set('America/Lima');
            $dia = date("d");
            $intmes = intval(date("m"),10);
            if($intmes == 1){
                $mes="Enero";
            }elseif($intmes == 2){
                $mes="Febrero";
            }elseif($intmes == 3){
                $mes="Marzo";
            }elseif($intmes == 4){
                $mes="Abril";
            }elseif($intmes == 5){
                $mes="Mayo";
            }elseif($intmes == 6){
                $mes="Junio";
            }elseif($intmes == 7){
                $mes="Julio";
            }elseif($intmes == 8){
                $mes="Agosto";
            }elseif($intmes == 9){
                $mes="Septiembre";
            }elseif($intmes == 10){
                $mes="Octubre";
            }elseif($intmes == 11){
                $mes="Noviembre";
            }elseif($intmes == 12){
                $mes="Diciembre";
            }

            $year = date("Y");
            $pdf->Cell(85,3.5,utf8_decode($dia.'                    '.$mes.'             '.$year),0,1,'R');
        }
        $pdf->Output('Acta_Confirmacion_' . $confirmacion['idconfirmacion'] . '_Formato' . $formato . '.pdf', 'I');
        exit;
    }
}
?>
