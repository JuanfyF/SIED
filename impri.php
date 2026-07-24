<?php 
include 'conexion.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

$export = null;

require('fpdf/fpdf.php');

class ReportPDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',10);
        $this->Cell(80);
        $this->Cell(100,10,'Reportes de Insumos',0,0,'C');
        $this->Ln(10);
        $this->Cell(55, 5,'Bolivar, Guaranda , '. date('d') . ' / '. date('m'). ' / '. date('Y'), 0,1,'C');
        $this->Ln(5);

        $this->Cell(30, 10, 'Encargado', 1, 0, 'C', 0);
        $this->Cell(15, 10, 'COD', 1, 0, 'C', 0);
        $this->Cell(50, 10, 'Nombre', 1, 0, 'C', 0);
        $this->Cell(20, 10, 'Marca', 1, 0, 'C', 0);
        $this->Cell(35, 10, 'Modelo', 1, 0, 'C', 0);
        $this->Cell(10, 10, 'Cant', 1, 0, 'C', 0);    
        $this->Cell(25, 10, 'Observacion', 1, 0, 'C', 0);
        $this->Cell(30, 10, 'Direccion', 1, 0, 'C', 0);
        $this->Cell(30, 10, 'Departamento', 1, 0, 'C', 0);
        $this->Cell(30, 10, 'Oficina', 1, 1, 'C', 0);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,mb_convert_encoding('Pagina ', 'ISO-8859-1', 'UTF-8').$this->PageNo().'/{nb}',0,0,'C');
    }
}

function buildSearchQuery($conn, $busqueda) {
    $busquedaParam = '%' . $busqueda . '%';
    $stmt = $conn->prepare("SELECT `id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`, `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha` FROM `insumo` WHERE (id LIKE ? OR cod LIKE ? OR nombre_insu LIKE ? OR marca LIKE ? OR modelo LIKE ? OR cantidad LIKE ? OR encargado LIKE ? OR nombre_direc LIKE ? OR nombre_depar LIKE ? OR nombre_ofic LIKE ? OR observacion LIKE ?)");
    $stmt->bind_param("sssssssssss", $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam);
    $stmt->execute();
    return $stmt->get_result();
}

if (isset($_POST['reporteE'])) {
    $busqueda = $_POST['variable1'];
    $tipoC = $_POST['tipo_reporteC'];

    if ($tipoC=="EXCEL") {
        $res = buildSearchQuery($conn, $busqueda);
        if(mysqli_num_rows($res) > 0) {
            $export .= '<table border=1><tr><th>Encargado</th><th>COD.OLY</th><th>Nombre</th><th>Marca</th><th>Modelo</th><th>Cantidad</th><th>Detalle</th><th>Observacion</th><th>Direccion</th><th>Departamento</th><th>Oficina</th><th>Fecha de Ingreso</th></tr>';
            while($row = mysqli_fetch_array($res)) {
                $export .= '<tr><td>'.$row["encargado"].'</td><td>'.$row["cod"].'</td><td>'.$row["nombre_insu"].'</td><td>'.$row["marca"].'</td><td>'.$row["modelo"].'</td><td>'.$row["cantidad"].'</td><td>'.$row["detalle"].'</td><td>'.$row["observacion"].'</td><td>'.$row["nombre_direc"].'</td><td>'.$row["nombre_depar"].'</td><td>'.$row["nombre_ofic"].'</td><td>'.$row["fecha"].'</td></tr>';
            }
            $export .= '</table>';
            header('Content-Type: application/xls');
            header('Content-Disposition: attachment; filename=Reporte_de_insumos_conultados.xls');
            echo $export;
        }

    } elseif ($tipoC=="PDF") {
        $resultado = buildSearchQuery($conn, $busqueda);
        $pdf = new ReportPDF();
        $pdf->AliasNbPages();
        $pdf->AddPage('L');
        $pdf->SetFont('Arial','',10);

        while ($row = $resultado->fetch_assoc()) {
            $pdf->Cell(30, 10, $row['encargado'], 1, 0, 'C', 0);
            $pdf->Cell(15, 10, $row['cod'], 1, 0, 'C', 0);
            $pdf->Cell(50, 10, $row['nombre_insu'], 1, 0, 'C', 0);
            $pdf->Cell(20, 10, $row['marca'], 1, 0, 'C', 0);
            $pdf->Cell(35, 10, $row['modelo'], 1, 0, 'C', 0);    
            $pdf->Cell(10, 10, $row['cantidad'], 1, 0, 'C', 0);
            $pdf->Cell(25, 10, $row['observacion'], 1, 0, 'C', 0);
            $pdf->Cell(30, 10, $row['nombre_direc'], 1, 0, 'C', 0);
            $pdf->Cell(30, 10, $row['nombre_depar'], 1, 0, 'C', 0);
            $pdf->Cell(30, 10, $row['nombre_ofic'], 1, 1, 'C', 0);
        }
        $pdf->Output();
    }

} elseif (isset($_POST['reporte_completo'])) {
    $tipo = $_POST['tipo_reporte'];
    if ($tipo=="EXCEL") {
        $query = "SELECT `id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`, `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha` FROM `insumo`";
        $res = mysqli_query($conn, $query);
        if(mysqli_num_rows($res) > 0) {
            $export .= '<table border=1><tr><th>Encargado</th><th>COD.OLY</th><th>Nombre</th><th>Marca</th><th>Modelo</th><th>Cantidad</th><th>Detalle</th><th>Observacion</th><th>Direccion</th><th>Departamento</th><th>Oficina</th><th>Fecha de Ingreso</th></tr>';
            while($row = mysqli_fetch_array($res)) {
                $export .= '<tr><td>'.$row["encargado"].'</td><td>'.$row["cod"].'</td><td>'.$row["nombre_insu"].'</td><td>'.$row["marca"].'</td><td>'.$row["modelo"].'</td><td>'.$row["cantidad"].'</td><td>'.$row["detalle"].'</td><td>'.$row["observacion"].'</td><td>'.$row["nombre_direc"].'</td><td>'.$row["nombre_depar"].'</td><td>'.$row["nombre_ofic"].'</td><td>'.$row["fecha"].'</td></tr>';
            }
            $export .= '</table>';
            header('Content-Type: application/xls');
            header('Content-Disposition: attachment; filename=Reporte_de_insumos.xls');
            echo $export;
        }

    } else if($tipo=="PDF") {
        $consulta = "SELECT `id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`, `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha` FROM `insumo`";
        $resultado = $conn->query($consulta);
        $pdf = new ReportPDF();
        $pdf->AliasNbPages();
        $pdf->AddPage('L');
        $pdf->SetFont('Arial','',8);

        while ($row = $resultado->fetch_assoc()) {
            $pdf->Cell(30, 10, $row['encargado'], 1, 0, 'C', 0);
            $pdf->Cell(15, 10, $row['cod'], 1, 0, 'C', 0);
            $pdf->Cell(50, 10, $row['nombre_insu'], 1, 0, 'C', 0);
            $pdf->Cell(20, 10, $row['marca'], 1, 0, 'C', 0);
            $pdf->Cell(35, 10, $row['modelo'], 1, 0, 'C', 0);
            $pdf->Cell(10, 10, $row['cantidad'], 1, 0, 'C', 0);    
            $pdf->Cell(25, 10, $row['observacion'], 1, 0, 'C', 0);
            $pdf->Cell(30, 10, $row['nombre_direc'], 1, 0, 'C', 0);
            $pdf->Cell(30, 10, $row['nombre_depar'], 1, 0, 'C', 0);
            $pdf->Cell(30, 10, $row['nombre_ofic'], 1, 1, 'C', 0);
        }
        $pdf->Output();
    }
}
?>
