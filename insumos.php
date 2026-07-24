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
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.css">
<?php include 'includes/sidebar.php'; ?>

        <div id="layoutSidenav_content">
            <main>
                <br>
                <div class="container-fluid px-4">
                    <h3>Insumos</h3>

                    <div class="card"></div>
                    <br>
                    <div class="card">
                        <div class="card-body">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-10">
                                        Agregue insumos, actualice sus datos o eliminelos del registro general
                                    </div>
                                    <div class="col-2 d-grid gap-2 mx-auto">
                                        <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                            <div class="sb-nav-link-icon"><i class="fas fa-inbox"></i></div>Agregar Insumo
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>

                <!-- Modal Agregar -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Agregar Insumo</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="register.php" method="POST" class="needs-validation" novalidate>
                                <?php echo csrfField(); ?>
                                <div class="modal-body">
                                    <div class="sb-sidenav-menu-heading mb-2 text-muted">Asignación</div>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label">COD. OLY / SERIAL</label>
                                                    <input name="cod" type="text" class="form-control" required>
                                                    <div class="invalid-feedback">Se requiere un código u serial valido.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Encargado</label>
                                                    <input name="encar" type="text" class="form-control" required>
                                                    <div class="invalid-feedback">Por favor ingrese un encargado valido.</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sb-sidenav-menu-heading mb-2 text-muted">Ubicación</div>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col">
                                                <div class="mb-3">
                                                    <label class="form-label">Dirección</label>
                                                    <input name="direc" type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mb-3">
                                                    <label class="form-label">Departamento</label>
                                                    <input name="depart" type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mb-3">
                                                    <label class="form-label">Oficina</label>
                                                    <input name="offi" type="text" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sb-sidenav-menu-heading mb-2 text-muted">Información del Insumo</div>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Nombre</label>
                                                    <input name="nombreI" type="text" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Marca</label>
                                                    <input name="marca" type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Modelo</label>
                                                    <input name="modelo" type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Cantidad</label>
                                                    <input name="cantidad" type="text" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Detalle</label>
                                                    <input name="detalle" type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Observación</label>
                                                    <input name="obser" type="text" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" name="insertInsu" class="btn btn-primary">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tabla insumos -->
                <div class="container-fluid px-4 fs-6">
                    <table class="table table-bordered fs-6">
                        <thead class="table-dark">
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
                                <th>Editar</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>

                        <?php
                        $sql = "SELECT `id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`,
                         `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha` FROM `insumo` ORDER BY id DESC";
                        $Insu = mysqli_query($conn, $sql);
                        if (!$Insu) {
                            error_log("Error en insumos.php: " . mysqli_error($conn));
                            die("Error al consultar los datos.");
                        }
                        ?>

                        <?php
                        if ($Insu) {
                        ?>
                        <tbody>
                        <?php
                            foreach ($Insu as $row) {
                        ?>
                                    <tr>
                                        <td style="Display:none;"> <?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['encargado'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['cod'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['nombre_insu'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['marca'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['modelo'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['cantidad'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['detalle'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['observacion'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['nombre_direc'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['nombre_depar'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td> <?php echo htmlspecialchars($row['nombre_ofic'], ENT_QUOTES, 'UTF-8'); ?> </td>
                                        <td><button type="button" class="btn btn-success editbtn"> Editar </button></td>
                                        <td><button type="button" class="btn btn-danger deletebtn"> Borrar </button></td>
                                    </tr>
                        <?php
                            }
                        ?>
                        </tbody>
                        <?php
                        } else {
                            echo "No Record Found";
                        }
                        ?>

                        <tfoot>
                            <tr>
                                <th>Encargado</th>
                                <th>COD. OLY</th>
                                <th>Nombre</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>N°</th>
                                <th>Detalle</th>
                                <th>Observacion</th>
                                <th>Dirección</th>
                                <th>Departamento</th>
                                <th>Oficina</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        </div>

        <!-- Modal update-->
        <div class="modal fade" id="editmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Actualizar insumo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="update.php" method="POST" class="needs-validation" novalidate>
                        <?php echo csrfField(); ?>
                        <div class="modal-body">
                            <div class="sb-sidenav-menu-heading mb-2 text-muted">Asignación</div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="mb-3">
                                            <label class="form-label">COD. OLY/SERIAL</label>
                                            <input name="update_id" id="update_id" class="form-control" type="text" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Encargado</label>
                                            <input name="encar" type="text" class="form-control" id="encar" required>
                                        </div>
                                        <input type="hidden" name="up_id" id="up_id">
                                    </div>
                                </div>
                            </div>

                            <div class="sb-sidenav-menu-heading mb-2 text-muted">Ubicación</div>
                            <div class="container">
                                <div class="row">
                                    <div class="col">
                                        <div class="mb-3">
                                            <label class="form-label">Direccion</label>
                                            <input name="direc" type="text" class="form-control" id="direc" required>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label class="form-label">Departamento</label>
                                            <input name="depart" type="text" class="form-control" id="depart" required>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="mb-3">
                                            <label class="form-label">Oficina</label>
                                            <input name="offi" type="text" class="form-control" id="offi" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="sb-sidenav-menu-heading mb-2 text-muted">Informacion del Insumo</div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Nombre</label>
                                            <input name="nombreI" type="text" class="form-control" id="nombreI" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Marca</label>
                                            <input name="marca" type="text" class="form-control" id="marca" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Modelo</label>
                                            <input name="model" type="text" class="form-control" id="model" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Cantidad</label>
                                            <input name="cantidad" type="text" class="form-control" id="cantidad" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Detalle</label>
                                            <input name="detalle" type="text" class="form-control" id="detalle">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Observacion</label>
                                            <input name="observacion" type="text" class="form-control" id="observacion">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" name="updatedata" class="btn btn-primary">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal borrar-->
        <div class="modal fade" id="deletemodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Advertencia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="delete.php" method="post">
                        <?php echo csrfField(); ?>
                        <div class="modal-body">
                            Se borrara el contenido seleccionado, desea continuar?
                            <input type="hidden" name="delete_id" id="delete_id">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" name="deleteid" class="btn btn-primary">Eliminar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.js"></script>

    <script>
        $(document).ready(function() {
            $('.editbtn').on('click', function() {
                $('#editmodal').modal('show');
                $tr = $(this).closest('tr');
                var data = $tr.children("td").map(function() {
                    return $(this).text();
                }).get();
                $('#up_id').val(data[0]);
                $('#encar').val(data[1]);
                $('#update_id').val(data[2]);
                $('#nombreI').val(data[3]);
                $('#marca').val(data[4]);
                $('#model').val(data[5]);
                $('#cantidad').val(data[6]);
                $('#detalle').val(data[7]);
                $('#observacion').val(data[8]);
                $('#direc').val(data[9]);
                $('#depart').val(data[10]);
                $('#offi').val(data[11]);
            });

            $('.deletebtn').on('click', function() {
                $('#deletemodal').modal('show');
                $tr = $(this).closest('tr');
                var data = $tr.children("td").map(function() {
                    return $(this).text();
                }).get();
                $('#delete_id').val(data[0]);
            });

            $('#datatableid').DataTable()
        });
    </script>

<?php include 'includes/footer.php'; ?>
