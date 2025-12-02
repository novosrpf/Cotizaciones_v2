        <!-- Main Sidebar Container -->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="/CotizacionesMVC/Dashboard/index" class="brand-link">
                    <span class="brand-text fw-light">Cotizaciones</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="/CotizacionesMVC/Dashboard/index" class="nav-link">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/CotizacionesMVC/Cotizaciones/index" class="nav-link">
                                <i class="nav-icon bi bi-file-earmark-text"></i>
                                <p>Cotizaciones</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/CotizacionesMVC/Proveedores/index" class="nav-link">
                                <i class="nav-icon bi bi-truck"></i>
                                <p>Proveedores</p>
                            </a>
                        </li>
                        
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'Administrador'): ?>
                        <li class="nav-header">ADMINISTRACIÓN</li>
                        <li class="nav-item">
                            <a href="/CotizacionesMVC/Usuarios/index" class="nav-link">
                                <i class="nav-icon bi bi-person-gear"></i>
                                <p>Usuarios</p>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <li class="nav-header">CUENTA</li>
                        <li class="nav-item">
                            <a href="/CotizacionesMVC/Auth/logout" class="nav-link">
                                <i class="nav-icon bi bi-box-arrow-right"></i>
                                <p>Cerrar Sesión</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- /.sidebar -->
        
        <!-- Main Content Wrapper -->
        <main class="app-main">
