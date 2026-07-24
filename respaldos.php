<?php
require_once 'includes/auth.php';
include "conexion.php";
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

        <div id="layoutSidenav_content">
            <main>
                <br>
                <div class="container-fluid px-4">
                    <h3>Respaldos</h3>
                    <div class="card"></div><br>

                    <div class="card">
                        <div class="container">
                            <div class="card-body">
                                <div class="container">
                                    <div class="row align-items-center">
                                        <div class="col-10">
                                            Obtenga un respado actualizado de la base de datos
                                        </div>
                                        <div class="col-2 d-grid gap-2 mx-auto">
                                            <a class="btn btn-outline-success btn-sm" href="respaldos/Grespaldo.php">
                                                <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>Descargar Respaldo
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>

                    <div class="card">
                        <div class="container">
                            <div class="card-body">
                                <div class="container">
                                    <div class="row align-items-center">
                                        <div class="col-10">
                                            Cargar un respado de la base de datos
                                        </div>
                                        <div class="col-2 d-grid gap-2 mx-auto">
                                        <button type="button" class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        <div class="sb-nav-link-icon"><i class="fa fa-book" aria-hidden="true"></i></div> Cargar Respaldo
                                        </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Cargar respaldo-->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Recuperar Datos</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                <form action="respaldos/Crespaldo.php" method="POST" class="needs-validation" novalidate>
                                    <?php echo csrfField(); ?>
                                    <div class="mb-3">
                                        <label for="formFile" class="form-label">Seleccione el archivo SQL para cargar los datos</label>
                                        <input class="form-control" type="file" name="archive" id="formFile">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">Cargar Archivo</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

            </main>
        </div>

<?php include 'includes/footer.php'; ?>
