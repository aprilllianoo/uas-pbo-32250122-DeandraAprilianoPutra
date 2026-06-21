<?php 
    $protocol = isset($_SERVER['HTTPS']) ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $url = $protocol."://".$host."/SI%20Laundry";

    echo '      
        <style>
            :root {
                --primary: #1D4ED8;
                --sidebar-text: #E0E7FF;
            }

            .sidebar {
                position: fixed;
                top: 0; bottom: 0; left: 0;
                z-index: 100;
                width: 260px;
                background-color: var(--primary);
                box-shadow: 4px 0 10px rgba(0,0,0,0.1);
                display: flex;
                flex-direction: column; /* Membuat isi sidebar tersusun vertikal */
            }

            .sidebar-brand {
                font-weight: 700;
                color: #ffffff !important;
                font-size: 20px;
                padding: 25px;
                text-decoration: none;
                border-bottom: 1px solid rgba(255,255,255,0.1);
                margin-bottom: 20px;
            }

            .nav-container { flex: 1; } /* Mendorong logout ke bawah */

            .sidebar .nav-link {
                font-weight: 500;
                color: var(--sidebar-text) !important;
                padding: 12px 25px !important;
                margin: 4px 15px;
                border-radius: 8px;
                transition: 0.3s;
                display: flex;
                align-items: center;
                gap: 12px;
                text-decoration: none;
            }

            .sidebar .nav-link:hover {
                background-color: rgba(255, 255, 255, 0.2);
                color: #ffffff !important;
                transform: translateX(5px);
            }

            .sidebar .nav-link.active {
                background-color: #ffffff !important;
                color: var(--primary) !important;
                font-weight: 700;
            }

            .sidebar-logout {
                padding: 20px;
                border-top: 1px solid rgba(255,255,255,0.1);
            }

            .btn-sidebar-logout {
                background-color: rgba(255,255,255,0.1);
                color: #ffffff !important;
                padding: 12px;
                border-radius: 8px;
                text-decoration: none;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                transition: 0.3s;
            }

            .btn-sidebar-logout:hover {
                background-color: #ef4444;
                color: #ffffff !important;
            }
        </style>

        <div class="sidebar">
            <a class="sidebar-brand" href="'.$url.'/index.php">
                <i class="bi bi-water"></i> Laundry Admin
            </a>
            
            <div class="nav-container">
                <div class="nav flex-column">
                    <a class="nav-link" href="'.$url.'/index.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>
                    <a class="nav-link" href="'.$url.'/orders"><i class="bi bi-cart-fill"></i> Data laundry</a>
                    <a class="nav-link" href="'.$url.'/pengeluaran"><i class="bi bi-cash-stack"></i> Data pengeluaran</a>
                    <a class="nav-link" href="'.$url.'/laporan"><i class="bi bi-graph-up-arrow"></i> Laporan Keuangan</a>
                    <a class="nav-link" href="'.$url.'/admin/index.php"><i class="bi bi-people"></i> Managemen admin</a>
                </div>
            </div>

            <div class="sidebar-logout">
                <a class="btn-sidebar-logout" href="'.$url.'/logout.php" onclick="return confirm(\'Apakah anda yakin ingin logout?\')">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>';
?>