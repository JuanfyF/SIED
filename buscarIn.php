<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
}
$nombre = $_SESSION['nombre'];
$tipo_usuario = $_SESSION['tipo_usuario'];


include "conexion.php";

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
}
$id = $_SESSION['id'];



if ($tipo_usuario == 1) {

    $where = "";
} else if ($tipo_usuraio == 2) {
    $where = "WHERE id=$id";
}



?>

 <?php
                    $busqueda = strtolower($_REQUEST['busqueda']);

                    if (empty($busqueda)) {
                        header("location: reportes.php");
                    }
                    ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>SIED</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link href="calendar/calendar.css" type="text/css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="#">Sistema de inventario</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto me-0 me-md-3 my-2 my-md-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> <?php echo $nombre . " "; ?><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="logout.php">Cerrar sesion</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">

                    <div class="nav">


                        <div class="sb-sidenav-menu-heading">Inicio</div>
                        <a class="nav-link" href="principal.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <div class="sb-sidenav-menu-heading">Inventario</div>
                        

                        <a class="nav-link" href="insumos.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-archive"></i></div>
                            Insumos
                        </a>

                        <a class="nav-link" href="reportes.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-search"></i></div>
                            Consultas/Reportes
                        </a>

                        <a class="nav-link" href="respaldos.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                            Respaldos
                        </a>

                        <?php if ($tipo_usuario == 1) { ?>
                            <div class="sb-sidenav-menu-heading">Administración</div>

                            <a class="nav-link" href="users.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Usuarios
                            </a>
                        <?php } ?>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Conectado:</div>
                    <?php echo $nombre; ?>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <br>
                <div class="container-fluid px-4">
                    <h3>Consultas y Reportes</h3>
                    <div class="card"></div><br> 

                    <?php
                    $busqueda = strtolower($_REQUEST['busqueda']);

                    if (empty($busqueda)) {
                        header("location: reportes.php");
                    }
                    ?>

                    <div class="card">
                        <div class="container">
                            <div class="card-body ">
                                <div class="row align-items-center">
                                    <div class="col-4">

                                        <form action="buscarIn.php" method="get">
                                           
                                            <input type="text" name="busqueda" id="busqueda" placeholder="buscar" value="<?php echo $busqueda; ?>">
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
                                            <input type="hidden" name="variable1" value="<?php echo $busqueda ?>" />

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
                        $query = mysqli_query($conn, "SELECT `id`, `cod`, `nombre_insu`, `marca`, `modelo`, `cantidad`, `encargado`,
                         `detalle`, `nombre_direc`, `nombre_depar`, `nombre_ofic`, `observacion`, `fecha` FROM `insumo` WHERE 
                                             (
                                                id LIKE '%$busqueda%' OR
                                                cod LIKE '%$busqueda%' OR
                                                nombre_insu LIKE '%$busqueda%' OR
                                                marca LIKE '%$busqueda%' OR
                                                modelo LIKE '%$busqueda%' OR
                                                cantidad LIKE '%$busqueda%' OR
                                                encargado LIKE '%$busqueda%' OR
                                                /*detalle LIKE '%$busqueda%' OR*/
                                                nombre_direc LIKE '%$busqueda%' OR
                                                nombre_depar LIKE '%$busqueda%' OR
                                                nombre_ofic LIKE '%$busqueda%' OR
                                                observacion LIKE '%$busqueda%'  
                                             )
                                              ");

                        $resul = mysqli_num_rows($query);

                        if ($resul > 0) {
                            while ($data = mysqli_fetch_array($query)) {

                        ?>
                                <tr>
                                    <td><?php echo $data['encargado']; ?></td>
                                    <td><?php echo $data['cod']; ?></td>
                                    <td><?php echo $data['nombre_insu']; ?></td>
                                    <td><?php echo $data['marca']; ?></td>
                                    <td><?php echo $data['modelo']; ?></td>
                                    <td><?php echo $data['cantidad']; ?></td>                                    
                                    <td><?php echo $data['detalle']; ?></td>
                                    <td><?php echo $data['observacion']; ?></td>
                                    <td><?php echo $data['nombre_direc']; ?></td>
                                    <td><?php echo $data['nombre_depar']; ?></td>
                                    <td><?php echo $data['nombre_ofic']; ?></td>

                                </tr>
                        <?php
                            }
                        }

                        ?>

                    </table>

                </div>
            </main>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="assets/demo/chart-pie-demo.js"></script>

    <!-- Validacion -->

    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function() {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }

                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
</body>

</html>