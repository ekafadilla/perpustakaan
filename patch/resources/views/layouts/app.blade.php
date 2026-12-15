<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | E-PERPUS</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>

        :root {
            --pink: #e84393;
            --pink-dark: #c72c78;
            --pink-light: #fff0f7;
            --purple: #8b5cf6;
            --text: #343047;
            --muted: #9692a5;
            --surface: #ffffff;
            --background: #faf8fc;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: var(--background);
            font-size: 13px;
        }

        .content-wrapper {
            background: var(--background);
        }

        .main-sidebar {
            background: #fff !important;
            box-shadow: 4px 0 20px rgba(70, 35, 75, .04);
        }

        .brand-text {
            font-weight: 600 !important;
            letter-spacing: 1px;
        }

        .user-panel .info a,
        .user-panel .info span {
            color: var(--text) !important;
        }

        .nav-sidebar .nav-header {
            color: #b4a9ba;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 18px 15px 8px;
        }

        .nav-sidebar .nav-link:hover {
            color: var(--pink) !important;
            background: var(--pink-light) !important;
        }

        .nav-sidebar .nav-link.active {
            color: #fff !important;
            background: linear-gradient(110deg, #e84393, #bd5de5) !important;
            box-shadow: 0 5px 12px rgba(232, 67, 147, .2);
        }

        .content-header {
            padding: 22px 20px 15px;
        }

        .content-header h1 {
            font-size: 21px;
            font-weight: 600;
            color: var(--text);
        }

        .breadcrumb {
            background: transparent;
            font-size: 12px;
        }

        .breadcrumb a {
            color: var(--pink);
        }

        .content {
            padding: 0 10px 20px;
        }

        .welcome-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(110deg, #e84393, #b45be5);
            border-radius: 16px;
            color: white;
            padding: 27px 30px;
            min-height: 145px;
            box-shadow: 0 8px 22px rgba(201, 75, 153, .16);
        }

        .welcome-banner h2 {
            font-size: 21px;
            font-weight: 600;
            margin: 9px 0;
        }

        .welcome-banner p {
            opacity: .88;
            margin-bottom: 0;
        }

        .welcome-label {
            font-size: 10px;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .welcome-icon {
            position: absolute;
            right: 55px;
            top: 20px;
            font-size: 95px;
            opacity: .15;
        }

        .stat-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 135px;
            padding: 22px;
            border-radius: 14px;
            color: #fff;
            margin-bottom: 20px;
            box-shadow: 0 7px 17px rgba(40, 30, 70, .08);
        }

        .stat-card p {
            margin-bottom: 5px;
            font-size: 12px;
            opacity: .92;
        }

        .stat-card h2 {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .stat-card span {
            font-size: 10px;
            opacity: .85;
        }

        .stat-icon {
            font-size: 37px;
            opacity: .3;
        }

        .stat-pink {
            background: linear-gradient(120deg, #ed4c9b, #d83c83);
        }

        .stat-purple {
            background: linear-gradient(120deg, #a477ed, #8254d6);
        }

        .stat-blue {
            background: linear-gradient(120deg, #43b7e8, #398fd6);
        }

        .stat-orange {
            background: linear-gradient(120deg, #ffad66, #f17d5b);
        }

        .modern-card {
            background: #fff;
            border: 1px solid #f1eaf2;
            border-radius: 13px;
            box-shadow: 0 4px 17px rgba(70, 35, 75, .035);
            margin-bottom: 22px;
        }

        .modern-card > .card-header {
            background: #fff;
            border-bottom: 1px solid #f3edf4;
            padding: 16px 20px;
            border-radius: 13px 13px 0 0;
        }

        .modern-card .card-title {
            font-size: 13px;
            font-weight: 600;
        }

        .modern-card .card-title i {
            color: var(--pink);
        }

        .modern-card .card-body {
            padding: 20px;
        }

        .modern-table {
            font-size: 12px;
        }

        .modern-table thead th {
            background: #fff5fa;
            color: #74677c;
            border-top: none;
            border-bottom: 1px solid #f3e7ef;
            font-weight: 600;
            padding: 13px;
        }

        .modern-table tbody td {
            padding: 13px;
            vertical-align: middle;
        }

        .modern-table tbody tr:hover {
            background: #fffafd;
        }

        .btn-pink {
            background: linear-gradient(110deg, #e84393, #c64be0);
            color: #fff !important;
            border: none;
            border-radius: 7px;
            padding: 8px 14px;
        }

        .btn-pink:hover {
            background: var(--pink-dark);
            color: #fff;
        }

        .btn-light-pink {
            background: var(--pink-light);
            color: var(--pink-dark);
            border-radius: 8px;
        }

        .pink-label {
            display: inline-block;
            padding: 5px 10px;
            background: #fff0f7;
            color: #d93689;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .category-summary {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #f4eff5;
        }

        .category-symbol {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #fff0f7;
            color: var(--pink);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .category-info {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .category-info strong {
            font-size: 12px;
        }

        .category-info small {
            color: var(--muted);
            font-size: 10px;
        }

        .category-count {
            color: var(--pink-dark);
            font-weight: 600;
            font-size: 11px;
        }

        .empty-state {
            text-align: center;
            padding: 35px 10px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 45px;
            color: #e8c6dc;
            margin-bottom: 15px;
        }

        .empty-state h5 {
            color: var(--text);
            font-size: 14px;
        }

        .form-control {
            border-radius: 7px;
            border-color: #eee5ef;
            font-size: 12px;
            min-height: 39px;
        }

        .form-control:focus {
            border-color: #e84393;
            box-shadow: 0 0 0 3px rgba(232, 67, 147, .1);
        }

        .main-footer {
            background: #fff;
            border-top: 1px solid #f1eaf2;
            color: #9991a1;
            text-align: center;
            font-size: 11px;
            padding: 15px;
        }

        .alert {
            border-radius: 9px;
        }

        .dataTables_wrapper {
            font-size: 12px;
        }

        .page-item.active .page-link {
            background: var(--pink);
            border-color: var(--pink);
        }

        .page-link {
            color: var(--pink-dark);
        }

        @media (max-width: 767px) {
            .welcome-banner {
                padding: 22px;
            }

            .welcome-banner h2 {
                font-size: 17px;
            }

            .welcome-icon {
                right: 15px;
                font-size: 65px;
            }

            .content-header {
                padding: 18px 10px;
            }

            .content-header h1 {
                font-size: 18px;
            }

            .stat-card {
                min-height: 115px;
            }
        }
    /* ==========================================
   E-PERPUS GLOBAL PINK THEME OVERRIDE
   ========================================== */

/* Warna dasar */
:root {
    --pink: #e84393;
    --pink-dark: #c72c78;
    --pink-light: #fff0f7;
    --purple: #a855f7;
}

/* Semua card */
.card {
    border-color: #f2e7ef !important;
    border-radius: 13px !important;
    box-shadow: 0 4px 17px rgba(70,35,75,.04) !important;
}

.card-primary.card-outline,
.card-warning.card-outline,
.card-info.card-outline,
.card-success.card-outline {
    border-top: 3px solid var(--pink) !important;
}

.card-primary:not(.card-outline) > .card-header,
.card-warning:not(.card-outline) > .card-header {
    background: #fff0f7 !important;
    color: #c72c78 !important;
}

/* Semua tombol utama */
.btn-primary,
.btn-success,
.btn-info {
    background: linear-gradient(110deg,#e84393,#bd5de5) !important;
    border-color: transparent !important;
    color: #fff !important;
}

.btn-primary:hover,
.btn-success:hover,
.btn-info:hover {
    background: #c72c78 !important;
    border-color: #c72c78 !important;
}

/* Tombol warning menjadi pink lembut */
.btn-warning {
    background: #fff0f7 !important;
    color: #c72c78 !important;
    border-color: #f6d3e5 !important;
}

.btn-warning:hover {
    background: #fce0ed !important;
    color: #a51e65 !important;
}

/* Tombol danger tetap merah untuk tindakan hapus */
.btn-danger {
    background: #ef476f !important;
    border-color: #ef476f !important;
}

/* Kotak statistik AdminLTE lama */
.small-box.bg-info,
.small-box.bg-success,
.small-box.bg-warning,
.small-box.bg-primary {
    background: linear-gradient(120deg,#e84393,#a855f7) !important;
    color: #fff !important;
    border-radius: 13px !important;
    box-shadow: 0 6px 16px rgba(201,75,153,.13);
}

.small-box .icon {
    color: rgba(255,255,255,.22) !important;
}

/* Header tabel */
.table thead th {
    background: #fff0f7 !important;
    color: #765b70 !important;
    border-color: #f3e4ed !important;
}

/* Baris tabel */
.table tbody tr:hover {
    background-color: #fff9fc !important;
}

/* Badge */
.badge-info,
.badge-primary,
.badge-success {
    background: #fce4f0 !important;
    color: #c72c78 !important;
}

.badge-warning {
    background: #fff0f7 !important;
    color: #c72c78 !important;
}

/* Form input */
.form-control:focus,
.custom-select:focus {
    border-color: #e84393 !important;
    box-shadow: 0 0 0 .2rem rgba(232,67,147,.12) !important;
}

/* Tombol pagination DataTables */
.page-item.active .page-link {
    background: #e84393 !important;
    border-color: #e84393 !important;
}

.page-link {
    color: #c72c78 !important;
}

/* Alert */
.alert-success {
    background: #fff0f7 !important;
    border-color: #f4c9df !important;
    color: #a52c6b !important;
}

/* Breadcrumb */
.breadcrumb-item a {
    color: #e84393 !important;
}

/* Link */
a:not(.btn):hover {
    color: #c72c78;
}

/* Footer */
.main-footer {
    background: #fff !important;
    border-top: 1px solid #f2e7ef !important;
}

/* Responsive tabel */
.table-responsive {
    border-radius: 9px;
}

    

/* ============================================
   E-PERPUS FULL WIDTH FORM STYLE
   ============================================ */

.content > .container-fluid {
    width: 100%;
    max-width: 100%;
}

.content .card {
    width: 100%;
    border-radius: 14px !important;
    overflow: hidden;
}

.content .card-header {
    padding: 18px 25px;
}

.content .card-body {
    padding: 28px;
}

.content .card-footer {
    padding: 20px 28px;
    background: #fffafd !important;
    border-top: 1px solid #f3e7ef;
}

.content .form-group {
    width: 100%;
    margin-bottom: 23px;
}

.content .form-group label {
    display: block;
    font-weight: 600;
    color: #51445a;
    margin-bottom: 9px;
}

.content .form-control,
.content select.form-control,
.content textarea.form-control {
    display: block;
    width: 100%;
    min-height: 44px;
    border: 1px solid #eee2ed;
    border-radius: 9px;
    padding: 10px 14px;
    background-color: #fff;
}

.content textarea.form-control {
    min-height: 120px;
}

.content .form-control:focus {
    border-color: #e84393;
    box-shadow: 0 0 0 3px rgba(232,67,147,.10);
}

.content .btn {
    border-radius: 8px;
    padding: 9px 17px;
}

.content .btn-secondary {
    background: #777184;
    border-color: #777184;
}

.content .btn-pink,
.content .btn-primary {
    background: linear-gradient(110deg,#e84393,#bd5de5);
    border-color: transparent;
    color: #fff;
}

.content .btn-pink:hover,
.content .btn-primary:hover {
    background: #c72c78;
    color: #fff;
}

@media (max-width: 767px) {
    .content .card-body {
        padding: 17px;
    }

    .content .card-footer {
        padding: 16px 17px;
    }

    .content .card-footer .btn {
        margin-bottom: 7px;
    }

    .content .form-group {
        margin-bottom: 18px;
    }
}

/* END E-PERPUS FULL WIDTH FORM STYLE */

        /* =====================================================
           NAVIGASI E-PERPUS (satu sistem, mengikuti AdminLTE)
           Tinggi navbar = tinggi logo sidebar = 57px
           ===================================================== */
        :root { --nav-h: 57px; }

        /* ---------- Navbar ---------- */
        .main-header {
            height: var(--nav-h);
            min-height: var(--nav-h);
            padding: 0 14px;
            background: #fff;
            border-bottom: 1px solid #f2edf4;
            box-shadow: 0 2px 12px rgba(60, 30, 60, .05);
        }

        .main-header .navbar-nav {
            align-items: center;
            height: var(--nav-h);
        }

        .main-header .nav-link {
            display: flex;
            align-items: center;
            height: 38px;
            padding: 0 12px;
            color: #777184 !important;
            border-radius: 9px;
            font-weight: 500;
            transition: .2s;
        }

        .main-header .nav-link:hover {
            color: var(--pink) !important;
            background: var(--pink-light);
        }

        .main-header .nav-link.nav-current {
            color: var(--pink-dark) !important;
            background: var(--pink-light);
            font-weight: 600;
        }

        .main-header .nav-link i { font-size: 14px; }

        .navbar-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(120deg, #e84393, #a855f7);
            color: #fff;
            font-size: 14px;
            margin-right: 8px;
        }

        .navbar-user-text { line-height: 1.15; text-align: left; }
        .navbar-user-text strong { display: block; font-size: 12px; color: var(--text); }
        .navbar-user-text small { font-size: 10px; color: var(--muted); }

        .main-header .dropdown-menu {
            border: 1px solid #f1eaf2;
            border-radius: 12px;
            box-shadow: 0 10px 28px rgba(70, 35, 75, .12);
            padding: 8px;
            margin-top: 8px;
            font-size: 12px;
        }

        .main-header .dropdown-item {
            border-radius: 8px;
            padding: 9px 12px;
            color: #5b5368;
        }

        .main-header .dropdown-item i {
            width: 20px;
            color: var(--pink);
        }

        .main-header .dropdown-item:hover,
        .main-header .dropdown-item:focus {
            background: var(--pink-light);
            color: var(--pink-dark);
        }

        .main-header .dropdown-header {
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 600;
            color: #b4a9ba;
            padding: 6px 12px;
        }

        .main-header .dropdown-divider { border-color: #f4eff5; }

        /* ---------- Sidebar ---------- */
        .brand-link {
            display: flex;
            align-items: center;
            justify-content: center;
            height: var(--nav-h);
            padding: 0 15px;
            background: linear-gradient(120deg, #e84393, #a855f7);
            border-bottom: none !important;
            color: #fff !important;
            font-size: 1.1rem;
            line-height: 1;
        }

        .brand-link:hover { color: #fff !important; }
        .brand-link .brand-icon { margin-right: 9px; font-size: 1.15rem; }

        .user-panel {
            align-items: center;
            padding: 14px 12px;
            margin: 0 0 6px !important;
            border-bottom: 1px solid #f1eaf2;
        }

        .user-panel .info { padding: 0 0 0 10px; line-height: 1.25; }

        .nav-sidebar .nav-link {
            display: flex;
            align-items: center;
            margin: 2px 10px;
            padding: 10px 13px;
            border-radius: 9px;
            color: #777184 !important;
            transition: .2s;
        }

        .nav-sidebar .nav-link p {
            margin: 0;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-sidebar .nav-icon {
            width: 22px;
            min-width: 22px;
            margin: 0 9px 0 0 !important;
            text-align: center;
            font-size: 14px !important;
        }

        .nav-sidebar .nav-link .right { color: #b4a9ba; font-size: 11px; }
        .nav-sidebar .nav-link.active .right { color: #fff; }

        .nav-sidebar .nav-link:hover .right,
        .nav-sidebar .menu-open > .nav-link:not(.active) .right { color: var(--pink); }

        .nav-sidebar .menu-open > .nav-link:not(.active) {
            color: var(--pink) !important;
            background: var(--pink-light) !important;
        }

        .nav-sidebar .nav-treeview { padding: 2px 0 4px; }

        .nav-sidebar .nav-treeview > .nav-item > .nav-link {
            margin: 1px 10px 1px 22px;
            padding: 8px 12px;
            font-size: 12px;
        }

        .nav-sidebar .nav-treeview > .nav-item > .nav-link .nav-icon {
            width: 18px;
            min-width: 18px;
            font-size: 7px !important;
        }

        .nav-sidebar .nav-treeview > .nav-item > .nav-link.active {
            background: var(--pink-light) !important;
            color: var(--pink-dark) !important;
            box-shadow: none;
            font-weight: 600;
        }

        /* ---------- Halaman baru ---------- */
        .method-badge {
            display: inline-block;
            min-width: 62px;
            padding: 5px 10px;
            border-radius: 7px;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            letter-spacing: .5px;
        }

        .method-get { background: #34a8e0; }
        .method-post { background: #2fb98a; }
        .method-put { background: #f5a03b; }
        .method-delete { background: #ef476f; }

        .code-block {
            background: #2b2538;
            color: #f3e9ff;
            border-radius: 10px;
            padding: 15px 18px;
            font-size: 12px;
            line-height: 1.6;
            overflow-x: auto;
            margin-bottom: 0;
        }

        .endpoint-path {
            font-family: SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            word-break: break-all;
        }

        .info-tile {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f4eff5;
        }

        .info-tile:last-child { border-bottom: none; }
        .info-tile .category-symbol { flex-shrink: 0; }

        /* ---------- Cetak laporan ---------- */
        @media print {
            .main-header,
            .main-sidebar,
            .main-footer,
            .content-header,
            .no-print,
            #sidebar-overlay { display: none !important; }

            .content-wrapper,
            .main-header ~ .content-wrapper { margin: 0 !important; background: #fff !important; }

            .modern-card { box-shadow: none !important; break-inside: avoid; }
        }
    
        /* =========================================================
           E-PERPUS RESPONSIVE SHELL
           Desktop: sidebar 220px, header/content aligned.
           Mobile: full-width header + AdminLTE off-canvas sidebar.
           ========================================================= */
        :root {
            --eperpus-sidebar-width: 220px;
            --eperpus-sidebar-mobile-width: 250px;
            --eperpus-navbar-height: 57px;
        }

        /* Desktop and tablet landscape */
        @media (min-width: 768px) {
            body.layout-fixed .main-sidebar,
            body.layout-fixed.sidebar-collapse .main-sidebar {
                width: var(--eperpus-sidebar-width) !important;
                margin-left: 0 !important;
                left: 0 !important;
                top: 0 !important;
                height: 100vh !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                scrollbar-width: none;
            }

            body.layout-fixed .main-sidebar::-webkit-scrollbar {
                width: 0;
                display: none;
            }

            body.layout-fixed .main-header,
            body.layout-fixed.sidebar-collapse .main-header {
                margin-left: var(--eperpus-sidebar-width) !important;
                width: calc(100% - var(--eperpus-sidebar-width)) !important;
                min-height: var(--eperpus-navbar-height);
                height: var(--eperpus-navbar-height);
                left: 0 !important;
                right: auto !important;
                top: 0 !important;
            }

            body.layout-fixed .content-wrapper,
            body.layout-fixed .main-footer,
            body.layout-fixed.sidebar-collapse .content-wrapper,
            body.layout-fixed.sidebar-collapse .main-footer {
                margin-left: var(--eperpus-sidebar-width) !important;
            }

            body.layout-fixed .main-sidebar .brand-link {
                width: 100% !important;
                height: var(--eperpus-navbar-height);
            }

            /* Desktop navigation is provided by the sidebar, not a hamburger. */
            .eperpus-mobile-menu {
                display: none !important;
            }
        }

        /* Mobile */
        @media (max-width: 767.98px) {
            html, body {
                max-width: 100%;
                overflow-x: hidden;
            }

            body.layout-fixed .main-header {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                height: var(--eperpus-navbar-height);
                min-height: var(--eperpus-navbar-height);
                margin-left: 0 !important;
                z-index: 1040;
            }

            body.layout-fixed .content-wrapper,
            body.layout-fixed .main-footer {
                margin-left: 0 !important;
                width: 100% !important;
            }

            body.layout-fixed .main-sidebar {
                width: var(--eperpus-sidebar-mobile-width) !important;
                max-width: 85vw;
            }

            .eperpus-mobile-menu {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                width: 44px;
                height: 44px;
                color: var(--pink) !important;
            }

            .content-header {
                padding: 18px 14px 12px;
            }

            .content {
                padding: 0 8px 18px;
            }

            .welcome-banner {
                padding: 22px 20px;
            }

            .welcome-icon {
                right: 12px;
                font-size: 58px;
            }

            .stat-card {
                min-height: 108px;
            }

            .modern-card .card-body {
                padding: 15px;
            }

            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

    </style>

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">

@php
    $onDashboard = request()->routeIs('dashboard');
    $onBuku      = request()->routeIs('buku.*');
    $onBukuBaru  = request()->routeIs('buku.create');
    $onKategori  = request()->routeIs('kategori.*');
    $onKatBaru   = request()->routeIs('kategori.create');
    $onLaporan   = request()->routeIs('laporan.*');
    $onApiDocs   = request()->routeIs('api.docs');
    $onTentang   = request()->routeIs('tentang');
@endphp

<div class="wrapper">

    {{-- ===================== NAVBAR ===================== --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link eperpus-mobile-menu d-md-none" data-widget="pushmenu" href="#" role="button" aria-label="Buka menu navigasi" aria-controls="sidebar-navigation">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-md-flex">
                <a href="{{ route('dashboard') }}" class="nav-link {{ $onDashboard ? 'nav-current' : '' }}">
                    <i class="fas fa-chart-pie mr-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item d-none d-md-flex">
                <a href="{{ route('buku.index') }}" class="nav-link {{ $onBuku ? 'nav-current' : '' }}">
                    <i class="fas fa-book mr-2"></i> Data Buku
                </a>
            </li>
            <li class="nav-item d-none d-md-flex">
                <a href="{{ route('kategori.index') }}" class="nav-link {{ $onKategori ? 'nav-current' : '' }}">
                    <i class="fas fa-tags mr-2"></i> Kategori
                </a>
            </li>
            <li class="nav-item d-none d-xl-flex">
                <a href="{{ route('laporan.index') }}" class="nav-link {{ $onLaporan ? 'nav-current' : '' }}">
                    <i class="fas fa-file-alt mr-2"></i> Laporan
                </a>
            </li>
            <li class="nav-item d-none d-xl-flex">
                <a href="{{ route('api.docs') }}" class="nav-link {{ $onApiDocs ? 'nav-current' : '' }}">
                    <i class="fas fa-code mr-2"></i> API
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">

            {{-- Tambah cepat --}}
            <li class="nav-item dropdown">
                <a class="nav-link btn-pink px-3" data-toggle="dropdown" href="#" role="button"
                   aria-expanded="false" style="color:#fff !important; background:linear-gradient(110deg,#e84393,#c64be0);">
                    <i class="fas fa-plus mr-1"></i>
                    <span class="d-none d-sm-inline">Tambah</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-header">TAMBAH DATA BARU</span>
                    <a href="{{ route('buku.create') }}" class="dropdown-item">
                        <i class="fas fa-book"></i> Buku Baru
                    </a>
                    <a href="{{ route('kategori.create') }}" class="dropdown-item">
                        <i class="fas fa-tag"></i> Kategori Baru
                    </a>
                </div>
            </li>

            {{-- Layar penuh --}}
            <li class="nav-item d-none d-sm-flex">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button" aria-label="Layar penuh">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>

            {{-- Profil --}}
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#" role="button" aria-expanded="false">
                    <span class="navbar-avatar"><i class="fas fa-user"></i></span>
                    <span class="navbar-user-text d-none d-sm-block">
                        <strong>Administrator</strong>
                        <small>Pengelola</small>
                    </span>
                    <i class="fas fa-chevron-down ml-2 d-none d-sm-inline" style="font-size:10px"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right" style="min-width:220px">
                    <span class="dropdown-header">AKUN</span>
                    <a href="{{ route('dashboard') }}" class="dropdown-item">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                    <a href="{{ route('laporan.index') }}" class="dropdown-item">
                        <i class="fas fa-file-alt"></i> Laporan Koleksi
                    </a>
                    <a href="{{ route('api.docs') }}" class="dropdown-item">
                        <i class="fas fa-code"></i> Dokumentasi API
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('tentang') }}" class="dropdown-item">
                        <i class="fas fa-info-circle"></i> Tentang Aplikasi
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="main-sidebar elevation-2" id="sidebar-navigation">

        <a href="{{ route('dashboard') }}" class="brand-link">
            <i class="fas fa-book-open brand-icon"></i>
            <span class="brand-text font-weight-bold" style="letter-spacing:1px">E-PERPUS</span>
        </a>

        <div class="sidebar">

            <div class="user-panel d-flex">
                <div class="image">
                    <i class="fas fa-user-circle fa-2x" style="color:#e84393"></i>
                </div>
                <div class="info">
                    <span class="d-block font-weight-bold">Administrator</span>
                    <small class="text-muted">Pengelola Perpustakaan</small>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ $onDashboard ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-pie"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MANAJEMEN DATA</li>

                    <li class="nav-item {{ $onBuku ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $onBuku ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>
                            <p>Data Buku <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('buku.index') }}"
                                   class="nav-link {{ $onBuku && !$onBukuBaru ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-circle"></i>
                                    <p>Daftar Buku</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('buku.create') }}"
                                   class="nav-link {{ $onBukuBaru ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-circle"></i>
                                    <p>Tambah Buku</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item {{ $onKategori ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $onKategori ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Kategori Buku <i class="right fas fa-angle-left"></i></p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('kategori.index') }}"
                                   class="nav-link {{ $onKategori && !$onKatBaru ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-circle"></i>
                                    <p>Daftar Kategori</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('kategori.create') }}"
                                   class="nav-link {{ $onKatBaru ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-circle"></i>
                                    <p>Tambah Kategori</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-header">LAPORAN</li>

                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ $onLaporan ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>Laporan Koleksi</p>
                        </a>
                    </li>

                    <li class="nav-header">INTEGRASI</li>

                    <li class="nav-item">
                        <a href="{{ route('api.docs') }}" class="nav-link {{ $onApiDocs ? 'active' : '' }}">
                            <i class="nav-icon fas fa-code"></i>
                            <p>Dokumentasi API</p>
                        </a>
                    </li>

                    <li class="nav-header">LAINNYA</li>

                    <li class="nav-item">
                        <a href="{{ route('tentang') }}" class="nav-link {{ $onTentang ? 'active' : '' }}">
                            <i class="nav-icon fas fa-info-circle"></i>
                            <p>Tentang Aplikasi</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    {{-- ===================== KONTEN ===================== --}}
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page-title')</h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active">
                                @yield('breadcrumb')
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle mr-1"></i>
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>E-PERPUS | Sistem Manajemen Data Buku Perpustakaan</strong>
        <div>Laravel 13 · AdminLTE 3</div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

@stack('scripts')
</body>
</html>
