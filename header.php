<?php


// Start a PHP session if it is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper to determine active state of navbar buttons
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PakNews Express - Independent Pakistani News Portal</title>
    
    <!-- Link to Bootstrap 5 CSS for gorgeous ready-made styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Link to clean modern font from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Slate light background matching sleek theme */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Sleek Red Accented Header classes */
        .navbar-custom {
            background-color: #ffffff;
            border-b: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        
        .logo-red {
            color: #dc3545; /* Crimson/red logo main accent */
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.5rem;
        }
        
        .logo-slate {
            color: #334155;
        }
        
        .nav-link-custom {
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            border-bottom: 2px solid transparent;
            transition: all 0.2s ease-in-out;
        }
        
        .nav-link-custom:hover {
            color: #dc3545;
        }
        
        .nav-link-custom.active {
            color: #dc3545 !important;
            border-bottom: 2px solid #dc3545;
        }
        
        .btn-admin {
            background-color: #1e293b;
            color: white;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .btn-admin:hover {
            background-color: #334155;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top py-3">
        <div class="container">
            
            <!-- Logo link back to index -->
            <a class="navbar-brand logo-red d-flex align-items-center" href="index.php">
                <span>PAK</span><span class="logo-slate">NEWS</span>
                
            </a>
            
            <!-- Mobile Toggle button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContainer" aria-controls="navContainer" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navbar items -->
            <div class="collapse navbar-collapse" id="navContainer">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php if ($current_page == 'index.php') echo 'active'; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php if ($current_page == 'news.php') echo 'active'; ?>" href="news.php">News</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom <?php if ($current_page == 'videos.php') echo 'active'; ?>" href="videos.php">Videos</a>
                    </li>
                </ul>
                
                <!-- Search bar: redirects user search string directly to news.php search parameter -->
                <form class="d-flex me-3" action="news.php" method="GET" style="max-width: 250px;">
                    <div class="input-group input-group-sm">
                        <input class="form-control" type="search" placeholder="Search news..." name="search" aria-label="Search" style="border-radius: 20px 0 0 20px; border-color: #cbd5e1; background-color: #f1f5f9;">
                        <button class="btn btn-danger" type="submit" style="border-radius: 0 20px 20px 0;">🔍</button>
                    </div>
                </form>
                
                <!-- Admin login trigger action -->
                <div class="d-flex align-items-center">
                    <?php if (isset($_SESSION['admin_logged_in'])): ?>
                        <a href="admin_dashboard.php" class="btn_manage me-2 text-red-600 font-semibold text-decoration-none" style="font-size: 0.85rem;">Dashboard ⚙️</a>
                        <a href="admin_login.php?action=logout" class="btn btn-outline-danger btn-sm px-3 rounded-pill" style="font-size: 0.8rem;">Logout</a>
                    <?php else: ?>
                        <a href="admin_login.php" class="btn-admin">Admin Login</a>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </nav>
    
    <!-- Main content page wrapper wrapper -->
    <main class="flex-grow-1 py-4">
        <div class="container">
