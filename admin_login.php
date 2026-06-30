<?php
session_start();

// 1. Handling Logout trigger
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Clear credentials
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    
    // Redirect cleanly
    header("Location: index.php");
    exit();
}

// 2. Redirect to dashboard if session is already active
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}

$alert_err = "";

// 3. Handling Login Form POST triggers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_user = isset($_POST['username']) ? trim($_POST['username']) : '';
    $admin_pass = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    // Valid pairing for University viva evaluation boards
    if ($admin_user === 'admin' && $admin_pass === 'admin123') {
        // Authenticate session
        $_SESSION['admin_logged_in'] = true;
        
        // Redirect cleanly
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $alert_err = "The specified username or password credentials did not match database parameters! Try again.";
    }
}

// Incorporate header navbar
include 'libraries/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        
        <div class="card border border-slate-200 shadow-sm rounded-4 bg-white p-4">
            
            <div class="text-center mb-4">
                <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 50px; height: 50px; font-size: 1.3rem;">
                    🔒
                </div>
                <h2 class="card-title font-weight-bold h5 text-dark mb-1">Administrative Login</h2>
                <p class="text-muted small">Input administrator access keys to unlock database management portals.</p>
            </div>

            <!-- Login validation error notice -->
            <?php if (!empty($alert_err)): ?>
                <div class="alert alert-danger small py-2 text-center rounded border-danger-subtle mb-3">
                    ⚠️ <?php echo htmlspecialchars($alert_err); ?>
                </div>
            <?php endif; ?>

            <form action="admin_login.php" method="POST">
                
                <div class="mb-3">
                    <label class="form-label text-muted uppercase font-weight-bold" style="font-size: 0.7rem;">Dashboard Username</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        name="username" 
                        placeholder="e.g. admin" 
                        required 
                        style="font-size: 0.85rem; padding: 10px; background-color: #f8fafc;"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted uppercase font-weight-bold" style="font-size: 0.7rem;">Password Token</label>
                    <input 
                        type="password" 
                        class="form-control" 
                        name="password" 
                        placeholder="e.g. admin123" 
                        required 
                        style="font-size: 0.85rem; padding: 10px; background-color: #f8fafc;"
                    >
                    <div class="form-text text-muted" style="font-size: 0.65rem;">
                        Project Default: Use username <strong class="text-dark">admin</strong> and password <strong class="text-dark">admin123</strong>
                    </div>
                </div>

                <button 
                    type="submit" 
                    class="btn btn-dark w-100 py-2.5 font-weight-bold rounded-3 uppercase tracking-wide shadow-sm"
                    style="font-size: 0.8rem;"
                >
                    Authenticate Admin User
                </button>

            </form>

        </div>

    </div>
</div>

<?php 
// Incorporate footer
include 'libraries/footer.php';
?>
