<?php
require_once __DIR__ . '/fpdf.php';

class PDF_Confirmacion extends FPDF {
    function Header() {
        $this->SetY(25);
        $this->SetFont('Courier', 'B', 12);
        $this->Cell(0, 10, 'ENTIDAD PÚBLICA - CERTIFICADO DE CONFIRMACIÓN', 0, 1, 'C');
        $this->SetFont('Courier', '', 10);
        $this->Cell(0, 6, 'Dirección, teléfono, etc.', 0, 1, 'C');
        $this->Ln(10);
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Courier', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->PageNo(), 0, 0, 'C');
    }
}
?>
