<?php
require_once __DIR__ . '/fpdf.php';

class PDF_Bautismo extends FPDF {
    function Header() {
        // Imagen de membrete (opcional) - ajusta la ruta y coordenadas
        // $this->Image('assets/images/membrete.png', 10, 10, 190);
        //$this->SetY(25);
        //$this->SetFont('Helvetica', 'B', 12);
        //$this->Cell(0, 10, 'ENTIDAD PÚBLICA - NOMBRE DE LA INSTITUCIÓN', 0, 1, 'C');
        //$this->SetFont('Helvetica', '', 10);
        //$this->Cell(0, 6, 'Dirección, teléfono, etc.', 0, 1, 'C');
        //$this->Ln(10);
    }
    function Footer() {
        //$this->SetY(-15);
        //$this->SetFont('Helvetica', 'I', 8);
        //$this->Cell(0, 10, 'Página ' . $this->PageNo(), 0, 0, 'C');
    }
}
?>
