    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <!-- Logo & Mountain Silhouette -->
                    <div class="sied-mountain-logo">
                        <div class="logo-text">SIED</div>
                        <div class="logo-subtitle">GAD Cantonal Guaranda</div>
                        <svg class="sied-mountain-svg" viewBox="0 0 200 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 40 L25 15 L40 25 L60 8 L80 20 L100 5 L120 18 L140 10 L160 22 L180 12 L200 40 Z" fill="white" opacity="0.4"/>
                            <path d="M0 40 L30 20 L50 28 L70 12 L90 22 L110 8 L130 20 L150 14 L170 25 L200 40 Z" fill="white" opacity="0.2"/>
                        </svg>
                    </div>

                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Inicio</div>
                        <a class="nav-link" href="principal.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <div class="sb-sidenav-menu-heading">Inventario</div>
                        <a class="nav-link" href="insumos.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-boxes-stacked"></i></div>
                            Insumos
                        </a>
                        <a class="nav-link" href="reportes.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-bar"></i></div>
                            Reportes
                        </a>
                        <a class="nav-link" href="buscarIn.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-magnifying-glass"></i></div>
                            Buscar
                        </a>
                        <div class="sb-sidenav-menu-heading">Sistema</div>
                        <a class="nav-link" href="respaldos.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-database"></i></div>
                            Respaldos
                        </a>
                        <?php if ($tipo_usuario == 1) { ?>
                            <a class="nav-link" href="users.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-users-gear"></i></div>
                                Usuarios
                            </a>
                        <?php } ?>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Conectado como</div>
                    <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            </nav>
        </div>
