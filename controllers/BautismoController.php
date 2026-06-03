<?php
require_once __DIR__ . '/../models/BautismoModel.php';

class BautismoController {
    private $bautismoModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->bautismoModel = new BautismoModel($pdo);
    }

    public function listar() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $bautismos = $this->bautismoModel->getAll();
        $cargoNombre = $_SESSION['cargo_nombre'] ?? '';
        $esAdmin = preg_match('/admin|administrador/i', $cargoNombre);
        include __DIR__ . '/../views/bautismo_listar.php';
    }

    public function crear() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        // Obtener lista de párrocos
        $usuarioModel = new UsuarioModel($this->pdo);
        $parrocos = $usuarioModel->getByCargoNombre('Párroco');
        include __DIR__ . '/../views/bautismo_crear.php';
    }

    public function store() {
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

        // Generar idbautismo: BAU + yyyyMMddHHmmss
        $idbautismo = 'BAU' . date('YmdHis');

        $data = [
            ':idbautismo' => $idbautismo,
            ':bautismo_parroco' => $_POST['bautismo_parroco'] ?? null,
            ':bautismo_parroquia' => $_POST['bautismo_parroquia'] ?? null,
            ':bautismo_libro' => $_POST['bautismo_libro'] ?? null,
            ':bautismo_fojas' => $_POST['bautismo_fojas'] ?? null,
            ':bautismo_numero' => $_POST['bautismo_numero'] ?? null,
            ':bautismo_nombres' => $_POST['bautismo_nombres'] ?? null,
            ':bautismo_apellidos' => $_POST['bautismo_apellidos'] ?? null,
            ':bautismo_padre_nombres' => $_POST['bautismo_padre_nombres'] ?? null,
            ':bautismo_padre_apellidos' => $_POST['bautismo_padre_apellidos'] ?? null,
            ':bautismo_madre_nombres' => $_POST['bautismo_madre_nombres'] ?? null,
            ':bautismo_madre_apellidos' => $_POST['bautismo_madre_apellidos'] ?? null,
            ':bautismo_lugar_nacimiento' => $_POST['bautismo_lugar_nacimiento'] ?? null,
            ':bautismo_fecha_nacimiento' => !empty($_POST['bautismo_fecha_nacimiento']) ? $_POST['bautismo_fecha_nacimiento'] : null,
            ':bautismo_ministro_sacramento' => $_POST['bautismo_ministro_sacramento'] ?? null,
            ':bautismo_fecha' => !empty($_POST['bautismo_fecha']) ? $_POST['bautismo_fecha'] : null,
            ':bautismo_lugar' => $_POST['bautismo_lugar'] ?? null,
            ':bautismo_padrino' => $_POST['bautismo_padrino'] ?? null,
            ':bautismo_madrina' => $_POST['bautismo_madrina'] ?? null,
            ':bautismo_notas' => $_POST['bautismo_notas'] ?? null,
            ':idusuario_crea' => $_SESSION['user_id']
        ];

        if ($this->bautismoModel->create($data)) {
            echo "Registro guardado exitosamente. ID: " . $idbautismo;
        } else {
            echo "Error al guardar el registro.";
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
        if ($this->bautismoModel->delete($id)) {
            echo "Registro eliminado correctamente";
        } else {
            echo "Error al eliminar el registro";
        }
    }

    public function editar() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $id = $_GET['id'] ?? '';
        if (empty($id)) {
            echo "ID no proporcionado";
            return;
        }
        $bautismo = $this->bautismoModel->getById($id);
        if (!$bautismo) {
            echo "Registro no encontrado";
            return;
        }
        // Obtener lista de párrocos para el combobox
        $usuarioModel = new UsuarioModel($this->pdo);
        $parrocos = $usuarioModel->getByCargoNombre('Párroco');
        include __DIR__ . '/../views/bautismo_editar.php';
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
        $id = $_POST['idbautismo'] ?? '';
        if (empty($id)) {
            echo "ID no válido";
            return;
        }
        $data = [
            ':bautismo_parroco' => $_POST['bautismo_parroco'] ?? null,
            ':bautismo_parroquia' => $_POST['bautismo_parroquia'] ?? null,
            ':bautismo_libro' => $_POST['bautismo_libro'] ?? null,
            ':bautismo_fojas' => $_POST['bautismo_fojas'] ?? null,
            ':bautismo_numero' => $_POST['bautismo_numero'] ?? null,
            ':bautismo_nombres' => $_POST['bautismo_nombres'] ?? null,
            ':bautismo_apellidos' => $_POST['bautismo_apellidos'] ?? null,
            ':bautismo_padre_nombres' => $_POST['bautismo_padre_nombres'] ?? null,
            ':bautismo_padre_apellidos' => $_POST['bautismo_padre_apellidos'] ?? null,
            ':bautismo_madre_nombres' => $_POST['bautismo_madre_nombres'] ?? null,
            ':bautismo_madre_apellidos' => $_POST['bautismo_madre_apellidos'] ?? null,
            ':bautismo_lugar_nacimiento' => $_POST['bautismo_lugar_nacimiento'] ?? null,
            ':bautismo_fecha_nacimiento' => !empty($_POST['bautismo_fecha_nacimiento']) ? $_POST['bautismo_fecha_nacimiento'] : null,
            ':bautismo_ministro_sacramento' => $_POST['bautismo_ministro_sacramento'] ?? null,
            ':bautismo_fecha' => !empty($_POST['bautismo_fecha']) ? $_POST['bautismo_fecha'] : null,
            ':bautismo_lugar' => $_POST['bautismo_lugar'] ?? null,
            ':bautismo_padrino' => $_POST['bautismo_padrino'] ?? null,
            ':bautismo_madrina' => $_POST['bautismo_madrina'] ?? null,
            ':bautismo_notas' => $_POST['bautismo_notas'] ?? null
        ];
        if ($this->bautismoModel->update($id, $data)) {
            echo "Registro actualizado correctamente";
        } else {
            echo "Error al actualizar el registro";
        }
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
        $bautismo = $this->bautismoModel->getById($id);
        if (!$bautismo) {
            echo "Registro no encontrado";
            return;
        }
        // Obtener lista de párrocos (aunque estará deshabilitado, se necesita para el select)
        $usuarioModel = new UsuarioModel($this->pdo);
        $parrocos = $usuarioModel->getByCargoNombre('Párroco');
        include __DIR__ . '/../views/bautismo_ver.php';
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
            $resultados = $this->bautismoModel->buscar($termino);
        }
        $cargoNombre = $_SESSION['cargo_nombre'] ?? '';
        $esAdmin = preg_match('/admin|administrador/i', $cargoNombre);
        include __DIR__ . '/../views/bautismo_buscar.php';
    }

    public function preimpresion() {
        if (!isset($_SESSION['user_id'])) {
            echo "Acceso no autorizado";
            return;
        }
        $id = $_GET['id'] ?? null;
        $formato = $_GET['formato'] ?? 1;  // 1 o 2
        if (!$id) {
            echo "ID no especificado";
            return;
        }
        $bautismo = $this->bautismoModel->getById($id);
        if (!$bautismo) {
            echo "Registro no encontrado";
            return;
        }
        require_once __DIR__ . '/../libs/fpdf/PDF_Bautismo.php';

        $pdf = new PDF_Bautismo('P', 'mm', 'A4');
        $pdf->SetMargins('30','10','10');
        $pdf->AddPage();
        $pdf->SetFont('Courier', '', 10);

        // Coordenadas ajustables
        if ($formato == 1) {
            // Diseño para Formato 1
            //$x = 30; $y = 60;
            // ... colocar campos
            //$pdf->SetXY($x, $y);
            for($i=1;$i<=10;$i++){
                $pdf->Cell(95,3.5,'',0,1,'R');
            }
            $pdf->Cell(95,3.5,utf8_decode($bautismo['bautismo_parroco'] ?? ''),0,1,'R');
            $pdf->Cell(95,2.5,'',0,1,'R');
            $pdf->Cell(120,3.5,utf8_decode($bautismo['bautismo_parroquia'] ?? ''),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(145,3.5,utf8_decode(($bautismo['bautismo_libro'] ?? '').'               '.($bautismo['bautismo_fojas'] ?? '').'              '.($bautismo['bautismo_numero'] ?? '').'   '),0,1,'R');

            for($j=1;$j<=4;$j++){
                $pdf->Cell(95,3.5,'',0,1,'R');
            }
            $pdf->Cell(95,1,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(($bautismo['bautismo_nombres'] ?? '').' '.($bautismo['bautismo_apellidos'] ?? '')),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(75,3.5,utf8_decode(($bautismo['bautismo_padre_nombres'] ?? '').' '.($bautismo['bautismo_padre_apellidos'] ?? '')),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(75,3.5,utf8_decode(($bautismo['bautismo_madre_nombres'] ?? '').' '.($bautismo['bautismo_madre_apellidos'] ?? '')),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode(($bautismo['bautismo_lugar_nacimiento'] ?? '').'  '.$bautismo['bautismo_fecha_nacimiento'] ?? ''),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode($bautismo['bautismo_ministro_sacramento'] ?? ''),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(70,3.5,utf8_decode($bautismo['bautismo_fecha'] ?? ''),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(115,3.5,utf8_decode($bautismo['bautismo_lugar'] ?? ''),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(100,3.5,utf8_decode($bautismo['bautismo_padrino'] ?? ''),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(100,3.5,utf8_decode($bautismo['bautismo_madrina'] ?? ''),0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->MultiCell(130,3.5,utf8_decode($bautismo['bautismo_notas']),0,'J');
            #$pdf->Cell(95,45,'',0,1,'R');
            $longi = 12-intval(strlen($bautismo['bautismo_notas'])/90);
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
            $pdf->Cell(79,3.5,utf8_decode($dia.'                    '.$mes.'             '.$year),0,1,'R');
        } else {
            for($i=1;$i<=10;$i++){
                $pdf->Cell(95,3.5,'',0,1,'R');
            }
            $pdf->Cell(95,0.8,'',0,1,'R');
            $pdf->Cell(95,3.5,utf8_decode($bautismo['bautismo_parroco'] ?? ''),0,1,'R');
            $pdf->Cell(95,2.5,'',0,1,'R');
            $pdf->Cell(100,3.5,utf8_decode($bautismo['bautismo_parroquia'] ?? ''),0,1,'R');
            $pdf->Cell(95,2.5,'',0,1,'R');
            $pdf->Cell(150,3.5,utf8_decode('                           '.($bautismo['bautismo_libro'] ?? ''.'   ')),0,1,'R');
            $pdf->Cell(95,2.7,'',0,1,'R');
            $pdf->Cell(38,3.5,utf8_decode('   '.($bautismo['bautismo_fojas'] ?? '').'           '.($bautismo['bautismo_numero'] ?? '')),0,1,'R');

            for($j=1;$j<=4;$j++){
                $pdf->Cell(95,3.5,'',0,1,'R');
            }

            $pdf->Cell(140,3.5,utf8_decode('     Nombres y Apellidos:  '.($bautismo['bautismo_nombres'] ?? '').' '.($bautismo['bautismo_apellidos'] ?? '')),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(140,3.5,utf8_decode('     Padre:  '.($bautismo['bautismo_padre_nombres'] ?? '').' '.($bautismo['bautismo_padre_apellidos'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(140,3.5,utf8_decode('     Madre:  '.($bautismo['bautismo_madre_nombres']).' '.($bautismo['bautismo_madre_apellidos'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(140,3.5,utf8_decode('     Lugar y Fecha de Nacimiento:  '.($bautismo['bautismo_lugar_nacimiento']).'  '.($bautismo['bautismo_fecha_nacimiento'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(140,3.5,utf8_decode('     Ministro del Sacramento:  '.($bautismo['bautismo_ministro_sacramento'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(140,3.5,utf8_decode('     Fecha del Bautismo:  '.($bautismo['bautismo_fecha'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(140,3.5,utf8_decode('     Lugar del Bautismo:  '.($bautismo['bautismo_lugar'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(140,3.5,utf8_decode('     Padrinos:  '.($bautismo['bautismo_padrino'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(100,3.5,utf8_decode('                     '.($bautismo['bautismo_madrina'])),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->Cell(150,3.5,utf8_decode('     NOTAS MARGINALES:'),0,1,'L');
            $pdf->Cell(95,3.5,'',0,1,'R');
            $pdf->MultiCell(150,3.5,utf8_decode($bautismo['bautismo_notas'] ?? ''),0,'J');
            $pdf->Cell(95,37,'',0,1,'R');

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

            $pdf->Output('Acta_Bautismo_' . $bautismo['idbautismo'] . '.pdf', 'I');
            exit;
    }

}
?>
