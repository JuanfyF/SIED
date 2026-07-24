<?php
require_once 'includes/auth.php';
include "conexion.php";

// Get counts for metrics
$totalInsumos = 0;
$totalDirecciones = 0;
$totalDepartamentos = 0;
$ultimoInsumo = null;

$result = $conn->query("SELECT COUNT(*) as total FROM insumo");
if ($result) $totalInsumos = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM direccion");
if ($result) $totalDirecciones = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM departamento");
if ($result) $totalDepartamentos = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT nombre_insu, fecha FROM insumo ORDER BY id DESC LIMIT 1");
if ($result && $result->num_rows > 0) $ultimoInsumo = $result->fetch_assoc();
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

        <div id="layoutSidenav_content">
            <main>

                <!-- Welcome Section -->
                <div class="welcome-section">
                    <h2>Bienvenido al Sistema de Inventario</h2>
                    <p>Gestión de insumos del GAD Cantonal Guaranda. Administre, consulte y controle el inventario de materiales de oficina.</p>
                </div>

                <!-- Metrics Grid -->
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="metric-card">
                            <div class="metric-value"><?php echo $totalInsumos; ?></div>
                            <div class="metric-label">Insumos Registrados</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="metric-card success">
                            <div class="metric-value"><?php echo $totalDirecciones; ?></div>
                            <div class="metric-label">Direcciones</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="metric-card info">
                            <div class="metric-value"><?php echo $totalDepartamentos; ?></div>
                            <div class="metric-label">Departamentos</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="metric-card warning">
                            <div class="metric-value"><?php echo htmlspecialchars($_SESSION['tipo_usuario'] == 1 ? 'Admin' : 'Operador', ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="metric-label">Su Rol</div>
                        </div>
                    </div>
                </div>

                <!-- Mountain Divider -->
                <svg class="mountain-divider" viewBox="0 0 1200 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                    <path d="M0 60 L100 25 L150 35 L250 10 L350 30 L450 5 L550 25 L650 15 L750 28 L850 8 L950 22 L1050 12 L1150 30 L1200 60 Z" fill="#1E3A5F"/>
                </svg>

                <!-- Quick Actions -->
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-clock me-2"></i>Actividad Reciente
                            </div>
                            <div class="card-body">
                                <?php if ($ultimoInsumo): ?>
                                    <div class="d-flex align-items-center p-3" style="background: var(--sied-gris-piedra); border-radius: 8px;">
                                        <div class="me-3">
                                            <i class="fas fa-box-open fa-2x" style="color: var(--sied-terracota);"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold" style="color: var(--sied-indigo);">Último insumo registrado</div>
                                            <div class="text-mono"><?php echo htmlspecialchars($ultimoInsumo['nombre_insu'], ENT_QUOTES, 'UTF-8'); ?></div>
                                            <div class="small" style="color: var(--sied-carbon); opacity: 0.6;">
                                                <?php echo date('d/m/Y H:i', strtotime($ultimoInsumo['fecha'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4" style="color: var(--sied-carbon); opacity: 0.5;">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <div>No hay insumos registrados aún</div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-bolt me-2"></i>Accesos Rápidos
                            </div>
                            <div class="card-body d-grid gap-2">
                                <a href="insumos.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>Registrar Insumo
                                </a>
                                <a href="reportes.php" class="btn btn-secondary">
                                    <i class="fas fa-chart-bar"></i>Ver Reportes
                                </a>
                                <a href="buscarIn.php" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>Buscar Insumo
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calendar Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-calendar-alt me-2"></i>Calendario
                    </div>
                    <div class="card-body">
                        <?php
                        include 'calendar.php';
                        $calendar = new Calendar();
                        echo $calendar->show();
                        ?>
                    </div>
                </div>

            </main>
        </div>

<?php include 'includes/footer.php'; ?>
