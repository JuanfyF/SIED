<?php
require_once 'includes/auth.php';
include "conexion.php";

if ($tipo_usuario == 1) {
    $where = "";
} else if ($tipo_usuario == 2) {
    $where = "WHERE id=?";
}

$sql = "SELECT * FROM usuarios $where";
$resultado = $conn->query($sql);
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

        <div id="layoutSidenav_content">
            <main>
                <br>
                <div class="container-fluid px-4">
                    <h3>Administración de Usuarios</h3>

                    <div class="card"></div><br>

                    <div class="card">
                        <div class="card-body">
                          <div class="row align-items-center">
                              <div class="col-10">
                                Agregue usuarios, actualice sus datos o eliminelos del sistema
                              </div>
                              <div class="col-2 d-grid gap-2 mx-auto">
                              <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#users">
                                 <div class="sb-nav-link-icon"><i class="fas fa-user-plus"></i></div> Añadir Usuario
                              </button>
                              </div>
                          </div>
                        </div>
                    </div>
                    <br>

                    <!-- Modal agregar-->
                    <div class="modal fade" id="users" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Añadir de Usuario</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="register.php" method="POST" class="needs-validation" novalidate>
                                    <?php echo csrfField(); ?>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Usuario</label>
                                            <input name="usuario" type="text" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Contraseña</label>
                                            <input name="password" type="password" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nombre</label>
                                            <input name="nombre" type="text" class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Tipo de Usuario <div class="form-text">1 para Administrador, 2 para usuario</div></label>
                                            <select name="tipo_usuario" class="form-select" required>
                                                <option selected disabled value="">-- Selecione el nivel--</option>
                                                <option>1</option>
                                                <option>2</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" name="insertUser" class="btn btn-primary">Guardar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla usuarios -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Usuarios Registrados
                        </div>
                        <div class="card-body">
                            <table class="table table-striped table-hover table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Nombre</th>
                                        <th>Tipo de usuario</th>
                                        <th>Editar</th>
                                        <th>Eliminar</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Usuario</th>
                                        <th>Nombre</th>
                                        <th>Tipo de usuario</th>
                                        <th>Editar</th>
                                        <th>Eliminar</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    <?php while ($row = $resultado->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($row['usuario'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo htmlspecialchars($row['tipo_usuario'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><button type="button" class="btn btn-primary editbtn">Editar</button></td>
                                            <td><button type="button" class="btn btn-danger deletebtn"> Borrar </button></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </div>

        <!-- Modal editar-->
        <div class="modal fade" id="editmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Actualizar Datos del Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="update.php" method="POST" class="needs-validation" novalidate>
                        <?php echo csrfField(); ?>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="hidden" name="update_id" id="update_id">
                                <input name="usuarioU" type="text" class="form-control" id="usuarioU" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input name="passwordU" type="password" class="form-control" id="passwordU" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input name="nombreU" type="text" class="form-control" id="nombreU" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipo de Usuario</label>
                                <input name="tipo_usuarioU" type="text" class="form-control" id="tipo_usuarioU" required>
                                <div class="form-text">1 para Administrador, 2 para usuario</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" name="updateUser" class="btn btn-primary">Guardar</button>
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
                           Se eliminara al usuario seleccionado, desea continuar? 
                           <input type="hidden" name="delete_id" id="delete_id">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" name="deleteidU" class="btn btn-primary">Eliminar</button>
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
                $('#update_id').val(data[0]);
                $('#usuarioU').val(data[1]);
                $('#nombreU').val(data[2]);
                $('#tipo_usuarioU').val(data[3]);
            });

            $('.deletebtn').on('click', function() {
                $('#deletemodal').modal('show');
                $tr = $(this).closest('tr');
                var data = $tr.children("td").map(function() {
                    return $(this).text();
                }).get();
                $('#delete_id').val(data[0]);
            });
        });
    </script>

<?php include 'includes/footer.php'; ?>
