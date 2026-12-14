
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Tech Market') &middot; Tech Market</title>

    <style>
        :root {
            --ink: #111d3d;
            --purple: #514bdf;
            --canvas: #f4f6fa;
            --nav: #202a3c;
            --white: #fff;
            --muted: #64748b;
            --border: #e2e8f0;
            --green: #15803d;
            --red: #dc2626;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 20px;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--canvas);
            color: #1e293b;
            line-height: 1.5;
        }

        a {
            color: var(--purple);
        }

        button,
        input,
        textarea,
        select {
            font: inherit;
        }

        /* HEADER */

        .site-header {
            min-height: 76px;
            padding: 14px 4%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            background: var(--ink);
            color: white;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: white;
            font-size: 19px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: .6px;
            line-height: 1.1;
        }

        .brand-logo img {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            border-radius: 12px;
            object-fit: cover;
        }

        .brand-logo small {
            display: block;
            margin-top: 4px;
            color: #a6eaff;
            font-size: 9px;
            letter-spacing: 2.4px;
        }

        .brand-logo > span { color: #fff; }

        .brand-logo span {
            color: #a5b4fc;
        }

        .header-home {
            color: #c7d2fe;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .header-nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 14px;
        }

        .header-user {
            color: #e2e8f0;
            font-size: 13px;
        }

        .header-account {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            color: #e2e8f0;
            text-decoration: none;
        }

        .header-account:hover { color: white; }

        .header-avatar {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            overflow: hidden;
            border: 2px solid #64748b;
            border-radius: 50%;
            background: #e0e7ff;
            color: #3730a3;
            font-size: 16px;
            font-weight: 700;
            object-fit: cover;
        }

        .header-account-text { display: flex; flex-direction: column; line-height: 1.25; }
        .header-account-name { max-width: 220px; overflow: hidden; color: white; font-size: 13px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .header-account-role { color: #cbd5e1; font-size: 11px; }

        .header-nav a {
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .header-nav a:hover {
            color: #c7d2fe;
        }

        .header-nav form {
            margin: 0;
        }

        .store-links { display:flex; align-items:center; gap:8px; white-space:nowrap; }
        .store-links a { padding:9px 13px; border-radius:999px; color:#e5eaff; font-size:13px; font-weight:700; text-decoration:none; }
        .store-links a:hover, .store-links a.active { background:linear-gradient(100deg,#6849ea,#287de8); color:#fff; }
        .header-search { display:flex; align-items:center; gap:8px; width:min(34vw,430px); min-width:210px; height:44px; padding:0 8px 0 15px; border:1px solid rgba(255,255,255,.22); border-radius:999px; background:#fff; box-shadow:0 5px 16px rgba(5,12,38,.16); }
        .header-search input { width:100%; min-width:0; border:0; outline:0; background:transparent; color:#17213e; font-size:13px; }
        .header-search button { display:grid; place-items:center; width:34px; height:34px; flex:0 0 34px; border:0; border-radius:50%; background:linear-gradient(135deg,#6047e9,#138fe8); color:#fff; cursor:pointer; }
        .header-search svg { width:16px; height:16px; }

        .logout-btn {
            padding: 9px 16px;
            border: 1px solid #475569;
            border-radius: 8px;
            background: #334155;
            color: white;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #475569;
        }

        /* MAIN APPLICATION LAYOUT */

        .app-shell {
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            align-items: start;
            gap: 22px;
            max-width: 1680px;
            margin: 0 auto;
            padding: 24px;
        }

        .sidebar {
            position: sticky;
            top: 20px;
            min-width: 0;
            min-height: 70vh;
            padding: 17px 12px;
            overflow: hidden;
            border: 1px solid #263449;
            border-radius: 16px;
            background: linear-gradient(180deg, #111b39, #17264c);
            color: white;
        }

        .sidebar .side-label {
            margin: 7px 10px 15px;
            color: #aebbd0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            margin: 4px 0;
            padding: 12px;
            border-radius: 9px;
            color: #e2e8f0;
            font-size: 13px;
            text-decoration: none;
            transition: background .2s ease, color .2s ease;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: linear-gradient(100deg, #6849ea, #287de8);
            color: #fff;
        }

        .sidebar-toggle-bar,
        .sidebar-backdrop,
        .sidebar-close {
            display: none;
        }

        main {
            min-width: 0;
            width: 100%;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: var(--purple);
            color: white;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: opacity .2s ease;
        }

        .btn:hover {
            opacity: .86;
        }

        .btn-dark {
            background: #172033;
            color: white;
        }

        .btn-light {
            border-color: var(--border);
            background: #f1f5f9;
            color: #172033;
        }

        button:disabled,
        .btn:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        /* FORMS */

        input,
        textarea,
        select {
            width: 100%;
            margin: 6px 0 14px;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #172033;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #818cf8;
            outline: 3px solid #e0e7ff;
        }

        label {
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        /* NOTIFICATIONS */

        .success {
            margin-bottom: 18px;
            padding: 13px 16px;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            background: #f0fdf4;
            color: #166534;
        }

        .error {
            color: #b91c1c;
        }

        .card.error {
            border-color: #fecaca;
            background: #fff7f7;
        }

        .card,
        .section-panel {
            min-width: 0;
            margin-bottom: 22px;
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        /* DASHBOARD HEADINGS */

        .dashboard-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin: 4px 0 24px;
        }

        .dashboard-heading h1 {
            margin: 4px 0 8px;
            color: #172033;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .dashboard-heading p {
            color: var(--muted);
        }

        .eyebrow {
            margin: 0 0 8px;
            color: var(--purple);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        /* STATISTICS */

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            display: flex;
            min-width: 0;
            flex-direction: column;
            gap: 10px;
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        }

        .stat-card span {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-card strong {
            color: #172033;
            font-size: 30px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .stat-card a {
            margin-top: 3px;
            color: var(--purple);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .stat-card a:hover {
            text-decoration: underline;
        }

        /* SECTION HEADINGS */

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .section-head h2 {
            margin: 0;
            color: #172033;
            font-size: 20px;
            font-weight: 800;
        }

        .section-head p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        /* PRODUCT CARDS */

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .product-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(15, 23, 42, .07);
        }

        .product-card img {
            display: block;
            width: 100%;
            height: 190px;
            padding: 10px;
            object-fit: contain;
            background: #f8fafc;
        }

        .product-placeholder {
            display: grid;
            height: 190px;
            place-items: center;
            background: #f1f5f9;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .product-info {
            padding: 16px;
        }

        .product-info h3 {
            margin: 0 0 7px;
            color: #172033;
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .product-info p {
            color: var(--muted);
            font-size: 13px;
        }

        .product-info strong {
            color: #15803d;
            font-size: 19px;
        }

        .action-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .profile-panel {
            max-width: 760px;
        }

        /* TABLES */

        .table-scroll,
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        main table {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
            border-spacing: 0;
            background: white;
        }

        main table th {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        main table td {
            padding: 14px;
            border-bottom: 1px solid #edf0f4;
            background: white;
            color: #334155;
            font-size: 13px;
            text-align: left;
            vertical-align: middle;
        }

        main table tbody tr:last-child td {
            border-bottom: 0;
        }

        main table tbody tr:hover td {
            background: #fafcff;
        }

        main table td a {
            color: var(--purple);
            font-weight: 700;
            text-decoration: none;
        }

        main table td a:hover {
            text-decoration: underline;
        }

        /* ADMIN DASHBOARD */

        .admin-shell {
            min-height: 75vh;
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 18px;
            background: #eef2f7;
            color: #172033;
        }

        .admin-nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 22px;
            padding: 10px;
            border-radius: 12px;
            background: #172033;
        }

        .admin-nav a {
            flex: 1;
            min-width: 110px;
            padding: 11px 13px;
            border-radius: 8px;
            background: #334155;
            color: white;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            background: #e0e7ff;
            color: #312e81;
        }

        .admin-title {
            margin: 12px 0 22px;
            color: #172033;
            font-size: 29px;
            font-weight: 800;
            text-align: center;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .admin-panel {
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: white;
            color: #172033;
        }

        .admin-panel h2 {
            margin: 0 0 16px;
            font-size: 19px;
        }

        .admin-stat {
            min-height: 95px;
            padding: 18px;
            border-radius: 12px;
            background: #f1f5f9;
            color: #172033;
            text-align: center;
        }

        .admin-stat small {
            display: block;
            margin-bottom: 9px;
            color: #64748b;
            font-size: 12px;
        }

        .admin-stat strong {
            font-size: 28px;
        }

        .admin-wide {
            grid-column: span 2;
        }

        .status-dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--green);
        }

        .status-dot.off {
            background: var(--red);
        }

        /* MOBILE AND TABLET */

        @media (max-width: 1100px) {
            .app-shell {
                grid-template-columns: 195px minmax(0, 1fr);
                gap: 16px;
                padding: 18px;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-wide {
                grid-column: span 2;
            }
        }

        @media (max-width: 760px) {
            .site-header {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 12px;
                padding: 16px;
            }

            .brand-logo { font-size: 17px; }
            .brand-logo img { width: 40px; height: 40px; flex-basis: 40px; }

            .header-home {
                align-self: center;
            }

            .header-nav {
                width: 100%;
                justify-content: space-between;
                gap: 10px;
            }

            .store-links { order:3; width:auto; flex:1; gap:2px; overflow-x:auto; }
            .store-links a { padding:8px 10px; font-size:12px; }
            .header-search { order:4; width:100%; min-width:0; }

            .app-shell {
                display: block;
                padding: 14px 10px;
            }

            .sidebar {
                position: static;
                min-height: 0;
                margin-bottom: 18px;
                padding: 12px;
            }

            .sidebar .side-label {
                margin: 5px 8px 10px;
            }

            .sidebar a {
                padding: 11px 9px;
                font-size: 12px;
            }

            .stat-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 19px;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-card img,
            .product-placeholder {
                height: 155px;
            }

            .product-info {
                padding: 12px;
            }

            .section-panel,
            .card {
                padding: 16px;
                margin-bottom: 16px;
            }

            .section-head {
                align-items: flex-start;
            }

            .admin-shell {
                padding: 12px;
            }

            .admin-nav a {
                flex: 1 1 40%;
            }
        }

        @media (max-width: 480px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .product-card img,
            .product-placeholder {
                height: 210px;
            }

            .dashboard-heading h1 {
                font-size: 26px;
            }

            .section-head {
                flex-direction: column;
            }

            .admin-grid {
                grid-template-columns: 1fr;
            }

            .admin-wide {
                grid-column: span 1;
            }

            .admin-title {
                font-size: 24px;
            }
        }
        

/* FIX: MAIN CONTENT WIDTH */
.app-shell {
    width: 100%;
    max-width: 1680px;
    grid-template-columns: 230px minmax(0, 1fr);
}

.app-shell > main {
    width: 100%;
    min-width: 0;
    max-width: none;
}

/* FIX: PRODUCTS PAGE GRID */
.products-page {
    display: block;
    width: 100%;
    max-width: none;
    min-width: 0;
    margin: 0;
}

.products-page .products-grid {
    display: grid;
    width: 100%;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr));
    gap: 24px;
}

.products-page .product-item {
    width: 100%;
    min-width: 0;
}

.products-page .product-info h3 {
    overflow-wrap: break-word;
    word-break: normal;
}

@media (max-width: 760px) {
    .app-shell {
        display: block;
        padding: 14px;
    }

    .products-page .products-grid {
        gap: 12px;
    }
}

/* FIX: Full width kapag walang sidebar */
.app-shell.no-sidebar {
    grid-template-columns: minmax(0, 1fr) !important;
}

.app-shell.no-sidebar > main {
    grid-column: 1 / -1;
    width: 100%;
    min-width: 0;
    max-width: none;
}

/* Panatilihin ang sidebar kapag naka-login */
.app-shell.has-sidebar {
    grid-template-columns: 230px minmax(0, 1fr);
}

@media (max-width: 1100px) {
    .app-shell.has-sidebar {
        grid-template-columns: 195px minmax(0, 1fr);
    }
}

@media (max-width: 760px) {
    .app-shell,
    .app-shell.has-sidebar,
    .app-shell.no-sidebar {
        display: block;
        width: 100%;
    }

    .sidebar-toggle-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 12px 14px 0;
        padding: 10px 14px;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        background: #fff;
        color: #172033;
        font-weight: 700;
        cursor: pointer;
    }

    .sidebar-toggle-icon {
        display: grid;
        gap: 4px;
        width: 18px;
    }

    .sidebar-toggle-icon span {
        display: block;
        height: 2px;
        border-radius: 2px;
        background: currentColor;
    }

    .sidebar-backdrop {
        position: fixed;
        z-index: 1000;
        inset: 0;
        display: block;
        background: rgba(15, 23, 42, .5);
        opacity: 0;
        visibility: hidden;
        transition: opacity .22s ease, visibility .22s ease;
    }

    .sidebar-backdrop.is-open {
        opacity: 1;
        visibility: visible;
    }

    .app-shell.has-sidebar > .sidebar {
        position: fixed;
        z-index: 1001;
        top: 0;
        bottom: 0;
        left: 0;
        width: min(300px, 86vw);
        height: 100dvh;
        min-height: 0;
        padding: 18px 14px;
        overflow-y: auto;
        border-radius: 0 16px 16px 0;
        box-shadow: 12px 0 36px rgba(15, 23, 42, .2);
        transform: translateX(-105%);
        transition: transform .22s ease;
    }

    .app-shell.has-sidebar > .sidebar.is-open {
        transform: translateX(0);
    }

    .sidebar-close {
        display: inline-flex;
        float: right;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid #475569;
        border-radius: 8px;
        background: #334155;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
    }

    body.sidebar-open {
        overflow: hidden;
    }
}

/* Slide-in navigation on every authenticated screen size */
.app-shell.has-sidebar {
    grid-template-columns: minmax(0, 1fr);
}

.sidebar-toggle-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    margin: 12px 24px 0;
    padding: 10px;
    border: 1px solid #dbe2ea;
    border-radius: 10px;
    background: #fff;
    color: #172033;
    font-weight: 700;
    cursor: pointer;
}

.sidebar-toggle-icon {
    display: grid;
    gap: 4px;
    width: 22px;
}

.sidebar-toggle-icon span {
    display: block;
    width: 100%;
    height: 2px;
    border-radius: 2px;
    background: #172033;
}

.sidebar-backdrop {
    position: fixed;
    z-index: 1000;
    inset: 0;
    display: block;
    background: rgba(15, 23, 42, .5);
    opacity: 0;
    visibility: hidden;
    transition: opacity .22s ease, visibility .22s ease;
}

.sidebar-backdrop.is-open {
    opacity: 1;
    visibility: visible;
}

.app-shell.has-sidebar > .sidebar {
    position: fixed;
    z-index: 1001;
    top: 0;
    bottom: 0;
    left: 0;
    width: min(320px, 88vw);
    height: 100vh;
    height: 100dvh;
    min-height: 0;
    padding: 18px 14px;
    overflow-y: auto;
    border-radius: 0 16px 16px 0;
    box-shadow: 12px 0 36px rgba(15, 23, 42, .2);
    transform: translateX(-105%);
    transition: transform .22s ease;
}

.app-shell.has-sidebar > .sidebar.is-open {
    transform: translateX(0);
}

.sidebar-close {
    display: inline-flex;
    float: right;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border: 1px solid #475569;
    border-radius: 8px;
    background: #334155;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
}

body.sidebar-open {
    overflow: hidden;
}

@media (max-width: 760px) {
    .sidebar-toggle-bar {
        margin-right: 14px;
        margin-left: 14px;
    }
}

/* Role and shop menus use a left-side slide-out drawer. */
.site-header.auth-header, .site-header.store-sidebar-header { position:relative; z-index:3; min-height:68px; height:68px; margin:0; padding:10px 28px; background:#f8faff; color:#17213e; box-shadow:0 1px 0 #e5eaf5; }
.auth-header .brand-logo, .store-sidebar-header .brand-logo { display:inline-flex; }
.store-sidebar-header .header-nav { display:none; }
.store-sidebar-header .header-search { width:min(42vw,520px); margin-left:auto; }
.auth-header .header-nav { margin-left:auto; }
.auth-header .header-nav a { color:#17213e; }
.auth-header .header-nav a:hover { color:#514bdf; }
.auth-header .header-account-name { color:#17213e; }
.auth-header .header-account-role { color:#74809a; }
.auth-header .logout-btn { border:0; border-radius:10px; background:#111d3d; }
.app-shell.has-sidebar { display:block; max-width:none; margin:0; padding:22px clamp(18px,2.2vw,34px) 42px; }
.app-shell.has-sidebar > main { width:100%; max-width:1600px; margin:0 auto; }
.app-shell.has-sidebar > .sidebar { position:fixed; z-index:1001; inset:0 auto 0 0; width:min(300px,88vw); height:100vh; height:100dvh; min-height:100vh; padding:18px 14px; overflow-y:auto; border:0; border-radius:0 18px 18px 0; box-shadow:12px 0 36px rgba(15,23,42,.22); transform:translateX(-105%); transition:transform .24s ease; }
.app-shell.has-sidebar > .sidebar.is-open { transform:translateX(0); }
.app-shell.has-sidebar .sidebar-close { display:inline-flex; }
.app-shell.has-sidebar ~ .sidebar-backdrop { display:block; }
.sidebar-backdrop { position:fixed; z-index:1000; inset:0; display:block; background:rgba(9,16,38,.5); opacity:0; visibility:hidden; transition:opacity .22s ease,visibility .22s ease; }
.sidebar-backdrop.is-open { opacity:1; visibility:visible; }
.auth-header .sidebar-toggle-bar, .store-sidebar-header .sidebar-toggle-bar { display:flex; align-items:center; justify-content:center; width:42px; height:42px; flex:0 0 42px; margin:0 14px 0 0; border:0; border-radius:11px; background:#e8edff; color:#253567; cursor:pointer; }
.auth-header .sidebar-toggle-bar:hover, .store-sidebar-header .sidebar-toggle-bar:hover { background:#dce5ff; }
.sidebar-brand { display:flex!important; align-items:center; gap:10px; margin:0 4px 22px!important; padding:5px 6px 16px!important; border-bottom:1px solid #344363; color:#fff!important; font-size:17px!important; font-weight:800; letter-spacing:.5px; line-height:1.1; }
.sidebar-brand img { width:42px; height:42px; flex:0 0 42px; border-radius:12px; object-fit:cover; }
.sidebar-brand small { display:block; margin-top:4px; color:#a6eaff; font-size:8px; letter-spacing:2px; }
.sidebar .side-label { margin:7px 10px 13px; }
.sidebar .sidebar-close { display:none; }
.sidebar a:not(.sidebar-brand) { margin:4px 0; padding:11px 12px; border-radius:10px; }
.guest-sidebar .guest-account-label { margin-top:25px; padding-top:18px; border-top:1px solid #344363; }
.guest-sidebar .guest-register-link { margin-top:12px!important; background:linear-gradient(100deg,#6849ea,#287de8); color:#fff!important; font-weight:800; text-align:center; }
.guest-sidebar .guest-register-link:hover { filter:brightness(1.08); }
button, .btn, .sidebar a, .header-nav a, .store-links a { touch-action:manipulation; }
button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
    outline: 3px solid #818cf8;
    outline-offset: 3px;
}
img, video, canvas, svg { max-width:100%; }
main { overflow-wrap:anywhere; }
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        scroll-behavior:auto !important;
        animation-duration:.01ms !important;
        animation-iteration-count:1 !important;
        transition-duration:.01ms !important;
    }
}
@media(max-width:760px) {
    .site-header.auth-header, .site-header.store-sidebar-header { height:auto; min-height:68px; margin:0; padding:12px 16px; }
    .store-sidebar-header .header-search { width:min(100%,520px); margin:0; }
    .app-shell.has-sidebar { margin:0; padding:14px 10px 32px; }
    .app-shell.has-sidebar > .sidebar { min-height:0; }
    .auth-header .sidebar-toggle-bar, .store-sidebar-header .sidebar-toggle-bar { margin-right:10px; }
    .sidebar-brand { margin-right:40px!important; }
}
@media(max-width:380px) {
    .site-header.auth-header, .site-header.store-sidebar-header { padding-right:12px; padding-left:12px; }
    .brand-logo { gap:8px; font-size:15px; }
    .brand-logo small { letter-spacing:1.6px; }
    .store-sidebar-header .sidebar-toggle-bar { margin-right:0; }
    .app-shell.has-sidebar { padding-right:8px; padding-left:8px; }
}


    </style>
</head>

<body>

<header class="site-header {{ auth()->check() ? 'auth-header' : (Route::is('home', 'products.show') ? 'store-sidebar-header' : 'store-header') }}">

    <a class="brand-logo" href="{{ route('home') }}">
        <img src="{{ asset('images/tmk-logo.png') }}" alt="">
        <span>TECH MARKET<small>BUY &amp; SELL</small></span>
    </a>

    @if(auth()->check() || Route::is('home', 'products.show'))
        <button class="sidebar-toggle-bar" type="button" aria-controls="account-sidebar" aria-expanded="false" aria-label="Open navigation menu">
            <span class="sidebar-toggle-icon" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
    @endif

    @if(!auth()->check() && Route::is('home', 'products.show'))
        <form class="header-search" method="GET" action="{{ route('home') }}" role="search">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search anything..." aria-label="Search products">
            <button type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg>
            </button>
        </form>
    @endif


    <nav class="header-nav">
        @auth
            <a class="header-account" href="{{ route('profile.edit') }}" aria-label="My Information for {{ auth()->user()->name }}">
                @if(auth()->user()->profile_photo_path)
                    <img class="header-avatar" src="{{ app(\App\Services\NeocitiesStorage::class)->publicUrl(auth()->user()->profile_photo_path) }}" alt="">
                @else
                    <span class="header-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                @endif
                <span class="header-account-text">
                    <span class="header-account-name">{{ auth()->user()->name }}</span>
                    <span class="header-account-role">{{ ucfirst(auth()->user()->role) }}</span>
                </span>
            </a>

            @include('layouts.logout-form')

        @else
            @unless(Route::is('home', 'products.show'))
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endunless
        @endauth
    </nav>

</header>

@if(auth()->check() || Route::is('home', 'products.show'))
    <div class="sidebar-backdrop" aria-hidden="true"></div>
@endif

<div class="app-shell {{ (auth()->check() || Route::is('home', 'products.show')) ? 'has-sidebar' : 'no-sidebar' }}">

    @if(auth()->check())
        <aside class="sidebar" id="account-sidebar" aria-label="{{ ucfirst(auth()->user()->role) }} navigation">

            <button class="sidebar-close" type="button" aria-label="Close navigation menu">&times;</button>

            <a class="sidebar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/tmk-logo.png') }}" alt="">
                <span>TECH MARKET<small>BUY &amp; SELL</small></span>
            </a>

            <div class="side-label">
                @if(in_array(auth()->user()->role, ['seller', 'buyer'], true))
                    Menu
                @else
                    {{ ucfirst(auth()->user()->role) }} Menu
                @endif
            </div>

            @if(auth()->user()->role === 'admin')

                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('home') }}">Products</a>
                <a href="{{ route('admin.dashboard') }}#top-sales">Top Product Sales</a>
                <a href="{{ route('admin.orders') }}">Process / Orders</a>
                <a href="{{ route('admin.seller-reports') }}">Seller Reports</a>
                <a href="{{ route('admin.activity') }}">Activity Log</a>
                <a href="{{ route('admin.users') }}">User Management</a>
                <a href="{{ route('profile.edit') }}">My Information</a>

            @elseif(auth()->user()->role === 'seller')

                <a href="{{ route('seller.dashboard') }}">Dashboard</a>
                <a href="{{ route('seller.products.index') }}">My Products</a>
                <a href="{{ route('seller.products.create') }}">Add Product</a>
                <a href="{{ route('seller.dashboard') }}#leaderboard">Product Sales</a>
                <a href="{{ route('seller.orders') }}">Process / Orders</a>
                <a href="{{ route('seller.reports.orders') }}">Sales &amp; Cancellation Report</a>
                <a href="{{ route('seller.payments') }}">Payment Verification</a>
                <a href="{{ route('seller.dashboard') }}#activity">Activity Log</a>
                <a href="{{ route('profile.edit') }}">My Information</a>

            @elseif(auth()->user()->role === 'delivery')

                <a href="{{ route('delivery.dashboard') }}">Delivery Dashboard</a>
                <a href="{{ route('delivery.dashboard') }}#activity">Activity Log</a>
                <a href="{{ route('profile.edit') }}">My Information</a>

            @else

                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <a href="{{ route('home') }}">Products</a>
                <a href="{{ route('buyer.orders') }}">My Orders</a>
                <a href="{{ route('buyer.dashboard') }}#activity">Activity Log</a>
                <a href="{{ route('profile.edit') }}">My Information</a>

            @endif

        </aside>
    @elseif(Route::is('home', 'products.show'))
        <aside class="sidebar guest-sidebar" id="account-sidebar" aria-label="Shop navigation">
            <button class="sidebar-close" type="button" aria-label="Close navigation menu">&times;</button>
            <a class="sidebar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/tmk-logo.png') }}" alt="">
                <span>TECH MARKET<small>BUY &amp; SELL</small></span>
            </a>
            <div class="side-label">Shop Menu</div>
            <a class="{{ Route::is('home') && !request('q') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
            <a href="{{ route('home') }}#categories">Shop Categories</a>
            <a href="{{ route('home') }}#popular-products">Popular Products</a>
            <div class="side-label guest-account-label">Your Account</div>
            <a href="{{ route('login') }}">Login</a>
            <a class="guest-register-link" href="{{ route('register') }}">Create Account</a>
        </aside>
    @endif

    <main>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="card error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="card error">
                <strong>Please check the following:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</div>

@if(auth()->check() || Route::is('home', 'products.show'))
<script>
    (() => {
        const sidebar = document.getElementById('account-sidebar');
        const toggle = document.querySelector('.sidebar-toggle-bar');
        const closeButton = document.querySelector('.sidebar-close');
        const backdrop = document.querySelector('.sidebar-backdrop');

        if (!sidebar || !toggle || !backdrop) return;

        const setOpen = (open) => {
            sidebar.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
            document.body.classList.toggle('sidebar-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
            if (open) closeButton?.focus();
            else toggle.focus();
        };

        toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
        closeButton?.addEventListener('click', () => setOpen(false));
        backdrop.addEventListener('click', () => setOpen(false));
        sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open')) setOpen(false);
        });
    })();
</script>
@endif

</body>
</html>
