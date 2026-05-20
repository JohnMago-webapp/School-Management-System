<?php
session_start();
require_once __DIR__ . '/configs/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - USJ-R School Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            display: flex;
            flex: 1;
        }
        
        .sidebar {
            width: 200px;
            background: #f5f7fa;
            border-right: 1px solid #d9e1ea;
            padding: 20px 0;
            position: fixed;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }
        
        .sidebar ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .sidebar li {
            margin: 0;
        }
        
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #1f2a3a;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        
        .sidebar a:hover {
            background: #eef3fd;
            border-left-color: #3f52a7;
        }
        
        .sidebar a.active {
            background: #eef3fd;
            border-left-color: #3f52a7;
            color: #3f52a7;
            font-weight: 600;
        }
        
        .content {
            margin-left: 200px;
            flex: 1;
            padding: 28px 40px;
        }
        
        .page-header {
            margin-bottom: 28px;
        }
        
        .page-header h2 {
            margin: 0 0 8px;
            font-size: 1.8rem;
            color: #1f2a3a;
        }
        
        .page-header p {
            margin: 0;
            color: #6c7a8a;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .dashboard-card {
            background: #fff;
            border: 1px solid #d9e1ea;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(17, 24, 39, 0.04);
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
        }
        
        .dashboard-card:hover {
            box-shadow: 0 8px 24px rgba(17, 24, 39, 0.12);
            transform: translateY(-2px);
        }
        
        .dashboard-card .icon {
            font-size: 2.4rem;
            margin-bottom: 12px;
        }
        
        .dashboard-card h3 {
            margin: 0 0 8px;
            font-size: 1.1rem;
            color: #1f2a3a;
        }
        
        .dashboard-card p {
            margin: 0 0 14px;
            color: #6c7a8a;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .dashboard-card .btn {
            display: inline-block;
            padding: 8px 16px;
            background: #47b158;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background 0.2s;
        }
        
        .dashboard-card .btn:hover {
            background: #3a9146;
        }
        
        .dashboard-card.user-management {
            border: 2px solid #fbbf24;
            background: #fffbeb;
        }
        
        .dashboard-card.user-management .btn {
            background: #f59e0b;
        }
        
        .dashboard-card.user-management .btn:hover {
            background: #d97706;
        }
    </style>
</head>
<body>
    <header class="top-header">
        <div class="container header-row">
            <div class="brand">
                <img src="css/Usjr_Logo2.png" alt="USJ-R Logo" class="brand-logo">
                <div>
                    <h1>USJ-R School Management System</h1>
                </div>
            </div>
            <div style="color: #fff; font-size: 0.9rem;">
                <span>You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                <a href="?action=logout" style="margin-left: 12px; background: #c00; color: #fff; padding: 6px 12px; border-radius: 4px; text-decoration: none;">Logout</a>
            </div>
        </div>
    </header>

    <div class="main-content">
        <aside class="sidebar">
            <ul>
                <li><a href="dashboard.php" class="active">Home</a></li>
                <li><a href="schools.php">Schools</a></li>
                <li><a href="departments.php">Departments</a></li>
                <li><a href="programs.php">Programs</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="users.php">Users</a></li>
            </ul>
        </aside>

        <div class="content">
            <div class="page-header">
                <h2>Dashboard</h2>
                <p>Manage your school's operations efficiently</p>
            </div>

            <div class="dashboard-grid">
                <a href="schools.php" class="dashboard-card">
                    <div class="icon">🏫</div>
                    <h3>Schools</h3>
                    <p>Manage school information and details</p>
                    <span class="btn">View Schools</span>
                </a>

                <a href="departments.php" class="dashboard-card">
                    <div class="icon">📚</div>
                    <h3>Departments</h3>
                    <p>Organize departments and assign resources efficiently</p>
                    <span class="btn">View Departments</span>
                </a>

                <a href="programs.php" class="dashboard-card">
                    <div class="icon">🎓</div>
                    <h3>Programs</h3>
                    <p>Manage academic programs, courses, and curriculum details</p>
                    <span class="btn">View Programs</span>
                </a>

                <a href="students.php" class="dashboard-card">
                    <div class="icon">👥</div>
                    <h3>Students</h3>
                    <p>Track student records, enrollment, and academic progress</p>
                    <span class="btn">View Students</span>
                </a>

                <a href="users.php" class="dashboard-card user-management">
                    <div class="icon">⚙️</div>
                    <h3>User Management</h3>
                    <p>Manage system users and permissions</p>
                    <span class="btn">Manage Users</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
