<?php
require_once 'vendor/autoload.php'; // Requerir FPDF o TCPDF

class PdfController {
    public function generar() {
        $id = $_GET['id'];
        // Lógica para generar PDF (similar a tu código anterior)
       // $pdf = new FPDF();
       // $pdf->AddPage();
        //$pdf->Output('F', 'assets/pdfs/hoja_vida.pdf');
        header("Location: /assets/pdfs/hoja_vida.pdf");
    }
}
?>