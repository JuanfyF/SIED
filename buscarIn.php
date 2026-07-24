<?php
require_once 'includes/auth.php';
include "conexion.php";

$busqueda = strtolower($_REQUEST['busqueda']);
if (empty($busqueda)) {
    header("location: reportes.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

        <div id="layoutSidenav_content">
            <main>
                <br>
                <div class="container-fluid px-4">
                    <h3>Consultas y Reportes</h3>
                    <div class="card"></div><br> 

                    <div class="card">
                        <div class="container">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-4">
                                        <form action="buscarIn.php" method="get">
                                            <input type="text" name="busqueda" id="busqueda" placeholder="buscar" value="<?php echo htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="submit" value="buscar" class="btn btn-primary btn-sm">    
                                        </form>
                                    </div>
                                    <div class="col-2">
                                        <form action="buscarIn.php" method="POST">
                                            <input type="submit" value="Reporte General" class="btn btn-info btn-sm">
                                        </form>
                                    </div>
                                    <div class="col-6">
                                        <form action="impri.php" method="POST" target="_blank">
                                            <input type="hidden" name="variable1" value="<?php echo htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8'); ?>" />
                                            <label>Obtener reporte actual</label>
                                            <select name="tipo_reporteC" required>
                                                <option selected disabled value="">-- Selecione un formato--</option>
                                                <option>EXCEL</option>
                                                <option>PDF</option>
                                            </select>
                                            <input type="submit" name="reporteE" value="Exportar" class="btn btn-secondary btn-sm">
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>

                    <table class="table table-striped table-hover table-bordered">
                        <tr>
                            <th>Encargado</th>
                            <th>COD. OLY</th>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>N°</th>
                            <th>Detalle</th>
                            <th>Observación</th>
                            <th>Direccion</th>
                            <th>Departamento</th>
                            <th>Oficina</th>
                        </tr>

                        <?php
                        $busquedaParam = '%' . $busqueda . '%';
                        $stmt = $conn->prepare("SELECT `id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`, `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha` FROM `insumo` WHERE (id LIKE ? OR cod LIKE ? OR nombre_insu LIKE ? OR marca LIKE ? OR modelo LIKE ? OR cantidad LIKE ? OR encargado LIKE ? OR nombre_direc LIKE ? OR nombre_depar LIKE ? OR nombre_ofic LIKE ? OR observacion LIKE ?)");
                        $stmt->bind_param("sssssssssss", $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam, $busquedaParam);
                        $stmt->execute();
                        $query = $stmt->get_result();

                        $resul = mysqli_num_rows($query);

                        if ($resul > 0) {
                            while ($data = mysqli_fetch_array($query)) {
                        ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($data['encargado'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['cod'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['nombre_insu'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['marca'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['modelo'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['cantidad'], ENT_QUOTES, 'UTF-8'); ?></td>                                    
                                    <td><?php echo htmlspecialchars($data['detalle'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['observacion'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['nombre_direc'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['nombre_depar'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($data['nombre_ofic'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </table>

                </div>
            </main>
        </div>

<?php include 'includes/footer.php'; ?>
