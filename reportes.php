<?php
require_once 'includes/auth.php';
include "conexion.php";

if ($tipo_usuario == 1) {
    $where = "";
} else if ($tipo_usuario == 2) {
    $where = "WHERE id=?";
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
                                <div class="row">
                                    <div class="col">
                                        <form action="buscarIn.php" method="get">
                                            <input type="text" name="busqueda" id="busqueda" placeholder="buscar">
                                            <input type="submit" value="buscar" class="btn btn-primary btn-sm">
                                        </form>
                                    </div>

                                    <div class="col">
                                        <form action="impri.php" method="post" target="_blank">
                                            <label>Obtener reporte Completo</label>
                                            <select name="tipo_reporte" required>
                                            <option selected disabled value="">-- Selecione un formato--</option>
                                                <option>EXCEL</option>
                                                <option>PDF</option>
                                            </select>
                                            <input type="submit" value="Exportar" name="reporte_completo" class="btn btn-secondary btn-sm">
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
                            <th>Dirección</th>
                            <th>Departamento</th>
                            <th>Oficina</th>
                        </tr>

                        <?php
                        $query = mysqli_query($conn, "SELECT `id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`, `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha` FROM `insumo` ");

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
                <br>
            </main>
        </div>

<?php include 'includes/footer.php'; ?>
