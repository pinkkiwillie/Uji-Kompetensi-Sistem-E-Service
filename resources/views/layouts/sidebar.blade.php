<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Logo -->
    <a href="/" class="brand-link">
        <img src="{{ asset('adminlte3/dist/img/AdminLTELogo.png') }}"
             alt="Logo"
             class="brand-image img-circle elevation-3">

        <span class="brand-text font-weight-light">
            E-Service
        </span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="/" class="nav-link @yield('menuDashboard')">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MASTER DATA</li>

                <!-- Pelanggan -->
                <li class="nav-item">
                    <a href="/pelanggan" class="nav-link @yield('menuPelanggan')">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Pelanggan</p>
                    </a>
                </li>

                <!-- Teknisi -->
                <li class="nav-item">
                    <a href="/teknisi" class="nav-link @yield('menuTeknisi')">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>Teknisi</p>
                    </a>
                </li>

                <!-- Perangkat -->
                <li class="nav-item">
                    <a href="/perangkat" class="nav-link @yield('menuPerangkat')">
                        <i class="nav-icon fas fa-laptop"></i>
                        <p>Perangkat</p>
                    </a>
                </li>

                <li class="nav-header">TRANSAKSI</li>

                <!-- Servis -->
                <li class="nav-item">
                    <a href="/servis" class="nav-link @yield('menuServis')">
                        <i class="nav-icon fas fa-tools"></i>
                        <p>Servis</p>
                    </a>
                </li>

                <li class="nav-header">LAPORAN</li>

                <!-- Laporan -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file-pdf"></i>
                        <p>Laporan PDF</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file-excel"></i>
                        <p>Export Excel</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>