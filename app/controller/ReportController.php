<?php

include_once "app/models/ReportModel.php";
include_once "config/db_connection.php";
include_once "public/libraries/fpdf/fpdf.php";
include_once "public/libraries/phplot/phplot.php";

class ReportController {

    private $model;
    private $connection;

    public function __construct($connection){
        $this->connection = $connection;
        $this->model = new ReportModel($connection);
    }

    /** ==============================
     *  TOP 3 ACTIVIDADES PDF
     * ============================== */
    public function topActividadesPDF() {
    $actividades = $this->model->topActividades();

    // Crear PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,'Top 3 Actividades',0,1,'C');
    $pdf->Ln(10);

    // Encabezados de tabla
    $pdf->SetFont('Arial','B',12);
    $pdf->SetFillColor(0,0,0);
    $pdf->SetTextColor(255,255,255);
    $pdf->Cell(80,10,utf8_decode('Actividad'),1,0,'C',true);
    $pdf->Cell(40,10,utf8_decode('Promedio'),1,0,'C',true);
    $pdf->Cell(40,10,utf8_decode('Total Alumnos'),1,0,'C',true);
    $pdf->Ln();

    // Datos de la tabla
    $pdf->SetFont('Arial','',12);
    $pdf->SetTextColor(0,0,0);
    foreach($actividades as $a){
        $pdf->Cell(80,10,utf8_decode($a['nombre_actividad']),1,0,'C');
        $pdf->Cell(40,10,number_format($a['promedio'],2),1,0,'C');
        $pdf->Cell(40,10,$a['total_alumnos'],1,0,'C');
        $pdf->Ln();
    }

    $pdf->Ln(10); // Espacio antes del gráfico

    // -----------------------
    // Crear gráfico de barras
    // -----------------------
    $data = [];
    foreach($actividades as $a){
        $data[] = [utf8_decode($a['nombre_actividad']), (float)$a['total_alumnos']];
    }

    $plot = new PHPlot(800, 400);
    $plot->SetImageBorderType('plain');
    $plot->SetPlotType('bars');
    $plot->SetDataType('text-data');
    $plot->SetDataValues($data);
    $plot->SetTitle(utf8_decode('Total de Alumnos por Actividad'));
    $plot->SetXTitle(utf8_decode('Actividad'));
    $plot->SetYTitle(utf8_decode('Total Alumnos'));
    $plot->SetShading(5);
    $plot->SetDataColors(['purple']);

    // Guardar la imagen
    $filename = 'public/media/graphs/top_actividades_barras.png';
    $plot->SetOutputFile($filename);
    $plot->SetIsInline(true);
    $plot->DrawGraph();

    // Insertar gráfico debajo de la tabla
    $pdf->Image($filename,30,$pdf->GetY(),150,80); // $pdf->GetY() coloca la imagen justo debajo de la tabla

    $pdf->Output();
}


    /** ==============================
     *  GRAFICO DE GENERO PDF
     * ============================== */
    public function generoActividadesPDF() {
        $data = $this->model->generoActividades();

        // Crear gráfico de pastel
        $plot = new PHPlot(600,400);
        $plot->SetDataValues($data);
        $plot->SetPlotType('pie');
        $plot->SetDataType('text-data-single');
        $plot->SetTitle(utf8_decode('Distribución de Géneros en Actividades'));
        $plot->SetLegend(array_column($data,0));

        $filename = 'public/media/graphs/genero_actividades.png';
        $plot->SetOutputFile($filename);
        $plot->SetIsInline(true);
        $plot->DrawGraph();

        // Crear PDF
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,utf8_decode('Género que más participa'),0,1,'C');
        $pdf->Ln(20);
        $pdf->Image($filename,30,50,150,100);
        $pdf->Output();
    }
}
