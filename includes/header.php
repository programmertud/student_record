<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Student Record System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4361ee 100%);
            --accent-color: #4361ee;
            --bg-color: #f1f5f9;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Modern Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0f172a;
            color: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: 10px 0 30px rgba(0,0,0,0.1);
        }

        #sidebar .sidebar-header {
            padding: 30px 25px;
            background: linear-gradient(to bottom, #1e293b, #0f172a);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        #sidebar ul.components {
            padding: 20px 15px;
        }

        #sidebar ul li a {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            transition: 0.2s;
            border-radius: 12px;
            margin-bottom: 5px;
            font-weight: 500;
        }

        #sidebar ul li a:hover, #sidebar ul li.active > a {
            color: #fff;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }

        #sidebar ul li.active > a {
            background: var(--primary-gradient);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        #sidebar ul li a i {
            margin-right: 15px;
            font-size: 1.2rem;
        }

        /* Glassmorphism Cards */
        .card {
            border: none;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        /* Modern Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 30px;
            border-radius: 0 0 20px 20px;
            margin-bottom: 30px;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 15px rgba(67, 97, 238, 0.3);
        }

        /* Stats Cards */
        .stat-card-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        /* Dark Mode */
        [data-bs-theme="dark"] body {
            background-color: #020617;
            color: #f8fafc;
        }
        [data-bs-theme="dark"] .card {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255,255,255,0.05);
        }
        [data-bs-theme="dark"] .navbar {
            background: rgba(15, 23, 42, 0.8);
        }

        #content {
            margin-left: var(--sidebar-width);
            padding: 0 30px 30px 30px;
            transition: all 0.4s;
        }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['admin_id'])): ?>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0 text-white"><i class="bi bi-mortarboard-fill me-2"></i>SRMS</h4>
        </div>
        <ul class="list-unstyled components">
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="/student_record_system/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </li>
            <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'students') !== false ? 'active' : ''; ?>">
                <a href="/student_record_system/students/view_students.php"><i class="bi bi-people"></i> Students</a>
            </li>
            <li>
                <a href="/student_record_system/students/add_student.php"><i class="bi bi-person-plus"></i> Add Student</a>
            </li>
            <li>
                <a href="/student_record_system/reports/generate.php"><i class="bi bi-file-earmark-bar-graph"></i> Reports</a>
            </li>
            <li>
                <a href="/student_record_system/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg mb-4 rounded-3">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn btn-light d-md-none">
                    <i class="bi bi-list"></i>
                </button>
                <div class="ms-auto d-flex align-items-center">
                    <button class="btn btn-outline-secondary me-3" id="darkModeToggle">
                        <i class="bi bi-moon-stars"></i>
                    </button>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=4361ee&color=fff" class="rounded-circle me-1" width="32" height="32">
                            <span>Admin</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/student_record_system/logout.php">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif; ?>
    <div class="container-fluid">
