<?php
// admin-header.php
// This file contains the HTML for the admin dashboard header.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0D5EF4;
            --secondary: #6c757d;
            --success: #2ECC71;
            --info: #3498DB;
            --warning: #F39C12;
            --danger: #E74C3C;
            --purple: #9B59B6;
            --pink: #E84393;
            --cyan: #00CEC9;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            --header-height: 70px;
            --transition: all 0.3s ease;
            
            /* Light theme variables (default) */
            --body-bg: #f8fafc;
            --body-color: #333;
            --header-bg: #ffffff;
            --header-border: #eaeaea;
            --card-bg: #ffffff;
            --card-border: #eaeaea;
            --search-bg: #f8fafc;
            --search-border: #e2e8f0;
            --dropdown-bg: #ffffff;
            --dropdown-border: #eaeaea;
            --dropdown-color: #333;
            --stat-card-bg: #ffffff;
        }

        /* Dark theme variables */
        [data-theme="dark"] {
            --body-bg: #1a2235;
            --body-color: #e9ecef;
            --header-bg: #1a2235;
            --header-border: #2d3748;
            --card-bg: #24344d;
            --card-border: #344b6b;
            --search-bg: #2d3748;
            --search-border: #4a5568;
            --dropdown-bg: #24344d;
            --dropdown-border: #344b6b;
            --dropdown-color: #e9ecef;
            --stat-card-bg: #24344d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--body-bg);
            color: var(--body-color);
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: #0f172a;
            color: white;
            transition: var(--transition);
            z-index: 1000;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-logo {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            height: var(--header-height);
            display: flex;
            align-items: center;
            background: #0a0f1d;
        }

        .logo-text {
            font-weight: 700;
            font-size: 1.5rem;
            margin-left: 10px;
            transition: opacity 0.3s;
            color: #0D5EF4;
        }

        .sidebar.collapsed .logo-text {
            opacity: 0;
            display: none;
        }

        .sidebar-menu {
            padding: 20px 0;
            overflow-y: auto;
            height: calc(100vh - var(--header-height));
        }

        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
            position: relative;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(13, 94, 244, 0.2);
            color: white;
        }

        .menu-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #0D5EF4;
        }

        .menu-icon {
            width: 24px;
            text-align: center;
            margin-right: 15px;
            font-size: 18px;
        }

        .menu-text {
            transition: opacity 0.3s;
        }

        .sidebar.collapsed .menu-text {
            opacity: 0;
            display: none;
        }

        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: var(--header-bg);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            transition: var(--transition);
            z-index: 900;
            border-bottom: 1px solid var(--header-border);
        }

        .header.collapsed {
            left: var(--sidebar-collapsed-width);
        }

        .toggle-sidebar {
            background: none;
            border: none;
            font-size: 24px;
            color: var(--body-color);
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .toggle-sidebar:hover {
            background: rgba(13, 94, 244, 0.1);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            position: relative;
        }

        .search-input {
            border: 1px solid var(--search-border);
            border-radius: 20px;
            padding: 8px 15px 8px 40px;
            font-size: 14px;
            width: 250px;
            transition: var(--transition);
            background: var(--search-bg);
            color: var(--body-color);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13, 94, 244, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
        }

        .header-action {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--body-color);
            background: var(--search-bg);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            border: none;
        }

        .header-action:hover {
            background: var(--primary);
            color: white;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            font-size: 10px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 20px;
            transition: var(--transition);
        }

        .user-profile:hover {
            background: rgba(13, 94, 244, 0.1);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--body-color);
        }

        .user-role {
            font-size: 12px;
            color: var(--secondary);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .header {
                left: 0;
            }
            .header.collapsed {
                left: 0;
            }
            .search-input {
                width: 180px;
            }
            .dropdown-menu {
                width: 320px;
            }
        }

        @media (max-width: 768px) {
            .header-right .user-info {
                display: none;
            }
            .search-input {
                width: 140px;
            }
            .dropdown-menu {
                width: 280px;
                right: -50px !important;
                left: auto !important;
            }
        }

        @media (max-width: 576px) {
            .header {
                padding: 0 15px;
            }
            .search-box {
                display: none;
            }
            .dropdown-menu {
                width: 260px;
                right: -80px !important;
            }
        }

        /* Dropdown Styles - Enhanced for notifications */
        .dropdown-menu {
            background: var(--dropdown-bg);
            border: 1px solid var(--dropdown-border);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 15px 0;
            width: 380px; /* Increased width for notifications */
            max-height: 450px;
            overflow-y: auto;
        }
        .dropdown-header {
            padding: 0 15px 10px;
            font-weight: 600;
            color: var(--body-color);
            border-bottom: 1px solid var(--dropdown-border);
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dropdown-item {
            color: var(--dropdown-color);
            padding: 10px 15px;
            transition: var(--transition);
            border-radius: 0;
            display: flex;
            align-items: center;
        }
        .dropdown-item:hover {
            background: rgba(13, 94, 244, 0.1);
            color: #0D5EF4;
        }
        .dropdown-divider {
            border-top: 1px solid var(--dropdown-border);
            margin: 8px 0;
        }
        .dropdown-footer {
            padding: 10px 15px 0;
            text-align: center;
            font-size: 14px;
        }

        /* NEW: Enhanced notification dropdown items */
        .notification-dropdown-item {
            padding: 12px 15px;
            border-bottom: 1px solid var(--dropdown-border);
            transition: var(--transition);
            display: flex;
            align-items: flex-start;
        }
        .notification-dropdown-item:last-child {
            border-bottom: none;
        }
        .notification-dropdown-item:hover {
            background: rgba(13, 94, 244, 0.05);
        }
        .notification-dropdown-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
            font-size: 14px;
        }
        .notification-dropdown-content {
            flex: 1;
            min-width: 0;
        }
        .notification-dropdown-title {
            font-weight: 500;
            margin-bottom: 4px;
            color: var(--body-color);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .notification-dropdown-time {
            font-size: 12px;
            color: var(--secondary);
        }
        .notification-dropdown-badge {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 500;
            margin-left: 8px;
        }
        .badge-primary { background: rgba(13, 94, 244, 0.1); color: var(--primary); }
        .badge-success { background: rgba(46, 204, 113, 0.1); color: var(--success); }
        .badge-warning { background: rgba(243, 156, 18, 0.1); color: var(--warning); }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="header" id="header">
        <div class="header-left">
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <div class="header-right">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Search...">
            </div>
            
            <button class="header-action" id="fullscreenBtn">
                <i class="fas fa-expand"></i>
            </button>
            
            <button class="header-action" id="themeBtn">
                <i class="fas fa-moon"></i>
            </button>
            
            <div class="dropdown">
                <button class="header-action" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">5</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="dropdown-header">
                        <span>Notifications</span>
                        <span class="badge bg-primary rounded-pill">5 New</span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="notification-dropdown-item" href="#">
                            <div class="notification-dropdown-icon bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-comment"></i>
                            </div>
                            <div class="notification-dropdown-content">
                                <div class="notification-dropdown-title">Caleb Flakeier commented on Admin</div>
                                <div class="notification-dropdown-time">1 min ago</div>
                            </div>
                            <span class="notification-dropdown-badge badge-primary">New</span>
                        </a>
                    </li>
                    <li>
                        <a class="notification-dropdown-item" href="#">
                            <div class="notification-dropdown-icon bg-success bg-opacity-10 text-success">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="notification-dropdown-content">
                                <div class="notification-dropdown-title">New user registered - Priya Sharma</div>
                                <div class="notification-dropdown-time">1 hour ago</div>
                            </div>
                            <span class="notification-dropdown-badge badge-success">User</span>
                        </a>
                    </li>
                    <li>
                        <a class="notification-dropdown-item" href="#">
                            <div class="notification-dropdown-icon bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="notification-dropdown-content">
                                <div class="notification-dropdown-title">Website traffic increased by 53.5% this week</div>
                                <div class="notification-dropdown-time">Yesterday</div>
                            </div>
                            <span class="notification-dropdown-badge badge-warning">Trending</span>
                        </a>
                    </li>
                    <li>
                        <a class="notification-dropdown-item" href="#">
                            <div class="notification-dropdown-icon bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-award"></i>
                            </div>
                            <div class="notification-dropdown-content">
                                <div class="notification-dropdown-title">12 new scholarship applications received</div>
                                <div class="notification-dropdown-time">2 days ago</div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="notification-dropdown-item" href="#">
                            <div class="notification-dropdown-icon bg-success bg-opacity-10 text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="notification-dropdown-content">
                                <div class="notification-dropdown-title">System update completed successfully</div>
                                <div class="notification-dropdown-time">3 days ago</div>
                            </div>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="dropdown-footer">
                        <a href="#" class="text-primary">View all notifications</a>
                    </li>
                </ul>
            </div>
            
            <div class="dropdown">
                <div class="user-profile" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="icon.jpg" alt="Admin" class="user-avatar">
                    <div class="user-info">
                        <span class="user-name">Admin User</span>
                        <span class="user-role">Administrator</span>
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-envelope me-2"></i> Messages</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </header>
