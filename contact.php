<?php

require_once 'config.php';

$success_notification = "";
$error_notification = "";

// 2. Form submission trigger
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $sender_email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $sender_msg = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    if (empty($sender_name) || empty($sender_email) || empty($sender_msg)) {
        $error_notification = "Could not deliver message! Please check that all form inputs are completely filled out.";
    } elseif (!filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
        $error_notification = "Could not deliver message! The email address format structure is invalid.";
    } else {
        try {
            // Prepared insertion query
            $insert_sql = "INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)";
            $insert_stmt = $conn->prepare($insert_sql);
            
            // Execute statements by binding form inputs
            $insert_executed = $insert_stmt->execute([
                ':name' => $sender_name,
                ':email' => $sender_email,
                ':message' => $sender_msg
            ]);
            
            if ($insert_executed) {
                // Return success notification
                $success_notification = "Congratulations! Your feedback message has been persistently saved into PakNews databases.";
            } else {
                $error_notification = "Failed to submit message details. Connection drop occurred.";
            }
            
        } catch (PDOException $e) {
            $error_notification = "SQL Insertion Failure: " . $e->getMessage();
        }
    }
}

// 3. Load Header Template
include 'libraries/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        
        <div class="card border border-slate-200 shadow-sm rounded-4 bg-white p-4 sm:p-5">
            
            <div class="mb-4">
                <h1 class="h3 font-weight-bold text-dark mb-1">Express Feedback &amp; Contact</h1>
                <p class="text-muted small">Submit reports, ask queries, or share constructive opinions with group members.</p>
            </div>

            <!-- Form submission status alerts -->
            <?php if (!empty($success_notification)): ?>
                <div class="alert alert-success small mb-4 py-3" role="alert">
                    ✓ <?php echo htmlspecialchars($success_notification); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_notification)): ?>
                <div class="alert alert-danger small mb-4 py-3" role="alert">
                    ⚠️ <?php echo htmlspecialchars($error_notification); ?>
                </div>
            <?php endif; ?>

            <!-- Contact Input Elements -->
            <form action="contact.php" method="POST" class="space-y-3">
                
                <div class="mb-3">
                    <label class="form-label text-muted uppercase font-weight-bold" style="font-size: 0.7rem; tracking-wider;">Full Name</label>
                    <input 
                        type="text" 
                        class="form-control" 
                        name="name" 
                        placeholder="e.g. Hammad Malik" 
                        required 
                        style="font-size: 0.85rem; padding: 10px; background-color: #f8fafc;"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted uppercase font-weight-bold" style="font-size: 0.7rem; tracking-wider;">E-mail Address</label>
                    <input 
                        type="email" 
                        class="form-control" 
                        name="email" 
                        placeholder="name@gmail.com" 
                        required 
                        style="font-size: 0.85rem; padding: 10px; background-color: #f8fafc;"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted uppercase font-weight-bold" style="font-size: 0.7rem; tracking-wider;">Message Description</label>
                    <textarea 
                        name="message" 
                        rows="4" 
                        class="form-control" 
                        placeholder="Write any message text or feedback reviews for the group..." 
                        required 
                        style="font-size: 0.85rem; padding: 10px; background-color: #f8fafc; resize: none;"
                    ></textarea>
                </div>

                <button 
                    type="submit" 
                    class="btn btn-danger w-100 font-weight-bold py-2.5 rounded-3 uppercase shadow-sm"
                    style="font-size: 0.8rem; letter-spacing: 0.5px;"
                >
                    Submit Message Record
                </button>

            </form>

        </div>

    </div>
</div>

<?php 
// 4. Load Footer Template
include 'libraries/footer.php';
?>
