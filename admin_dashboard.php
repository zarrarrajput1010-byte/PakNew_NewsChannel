<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
require_once 'config.php';

$success_msg = "";
$error_msg = "";

if (isset($_GET['delete_news'])) {
    $news_id_to_delete = intval($_GET['delete_news']);
    try {
        $del_stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
        $del_success = $del_stmt->execute([$news_id_to_delete]);
        if ($del_success) {
            $success_msg = "News article was deleted successfully!";
        }
    } catch (PDOException $e) {
        $error_msg = "Error deleting news: " . $e->getMessage();
    }
}

if (isset($_GET['delete_video'])) {
    $video_id_to_delete = intval($_GET['delete_video']);
    try {
        $del_vid_stmt = $conn->prepare("DELETE FROM videos WHERE id = ?");
        $del_vid_success = $del_vid_stmt->execute([$video_id_to_delete]);
        if ($del_vid_success) {
            $success_msg = "Video link record removed successfully!";
        }
    } catch (PDOException $e) {
        $error_msg = "Error deleting video: " . $e->getMessage();
    }
}

// Command Controller: CREATE news article submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_create_news'])) {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $summary = isset($_POST['summary']) ? trim($_POST['summary']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : 'National';
    $image_url = isset($_POST['image_url']) ? trim($_POST['image_url']) : '';
    
    // Set fallback thumbnail image if left empty
    if (empty($image_url)) {
        $image_url = "https://images.unsplash.com/photo-1596484542845-f0bba47a9ff6?auto=format&fit=crop&q=80&w=800";
    }
    
    if (empty($title) || empty($summary) || empty($content)) {
        $error_msg = "Please fill out all required fields to create a news article!";
    } else {
        try {
            $add_stmt = $conn->prepare("INSERT INTO news (title, summary, content, category, image_url) VALUES (?, ?, ?, ?, ?)");
            $inserted = $add_stmt->execute([$title, $summary, $content, $category, $image_url]);
            if ($inserted) {
                $success_msg = "Success! News article published successfully into MySQL tables.";
            }
        } catch (PDOException $e) {
            $error_msg = "Database News creation failure: " . $e->getMessage();
        }
    }
}

// 6. Command Controller: CREATE video record submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_create_video'])) {
    $v_title = isset($_POST['video_title']) ? trim($_POST['video_title']) : '';
    $v_url = isset($_POST['video_url']) ? trim($_POST['video_url']) : '';
    $v_cat = isset($_POST['video_category']) ? trim($_POST['video_category']) : 'Tourism';
    
    if (empty($v_title) || empty($v_url)) {
        $error_msg = "Please specify a title and YouTube share URL to publish video records!";
    } else {
        try {
            $add_vid_stmt = $conn->prepare("INSERT INTO videos (title, youtube_url, category) VALUES (?, ?, ?)");
            $vid_inserted = $add_vid_stmt->execute([$v_title, $v_url, $v_cat]);
            if ($vid_inserted) {
                $success_msg = "Success! Video play record added to lists.";
            }
        } catch (PDOException $e) {
            $error_msg = "Database Video creation failure: " . $e->getMessage();
        }
    }
}

// 7. Data fetchers: retrieve active item elements
try {
    // Fetch all news
    $all_news = $conn->query("SELECT id, title, category, created_at FROM news ORDER BY created_at DESC")->fetchAll();
    
    // Fetch all videos
    $all_videos = $conn->query("SELECT id, title, category FROM videos ORDER BY created_at DESC")->fetchAll();
    
    // Fetch user message feedback list
    $all_msgs = $conn->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
    
} catch (PDOException $e) {
    $error_msg = "Failed to synchronize listings: " . $e->getMessage();
}

// 8. Load nav header
include 'libraries/header.php';
?>

<!-- Alert overlay notices -->
<?php if (!empty($success_msg)): ?>
    <div class="alert alert-success mt-1 mb-4 py-3 small">
        ✓ <?php echo htmlspecialchars($success_msg); ?>
    </div>
<?php endif; ?>

<?php if (!empty($error_msg)): ?>
    <div class="alert alert-danger mt-1 mb-4 py-3 small">
        ⚠️ <?php echo htmlspecialchars($error_msg); ?>
    </div>
<?php endif; ?>

<!-- Admin Header display -->
<div class="bg-white p-4 rounded-3 border border-slate-200 shadow-sm mb-5 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-4">
    <div>
        <span class="badge bg-danger-subtle text-danger font-weight-bold tracking-wide uppercase" style="font-size: 0.7rem;">Session Authorization Online</span>
        <h1 class="h3 font-weight-bold text-dark mt-1.5 mb-1">Administrative Database Console</h1>
        <p class="text-muted small mb-0">Perform database operations directly on the news channels of your PakNews express portal.</p>
    </div>
    <div>
        <a href="admin_login.php?action=logout" class="btn btn-outline-danger px-4 rounded-pill font-weight-bold btn-sm">Exit Admin Board</a>
    </div>
</div>

<div class="row g-5">
    
    <!-- LEFT SIDE: Insertion forms row -->
    <div class="col-lg-5">
        
        <!-- Form A: Add News Card -->
        <div class="card border border-slate-200 shadow-sm rounded-3 mb-4 bg-white p-4">
            <h3 class="h6 font-weight-extrabold text-uppercase text-danger mb-4 pb-2 border-bottom" style="font-size: 0.8rem; tracking-wider;">
                📝 Publish News Article
            </h3>
            
            <form action="admin_dashboard.php" method="POST">
                
                <input type="hidden" name="action_create_news" value="1">
                
                <div class="mb-3">
                    <label class="form-label text-muted small uppercase font-weight-bold">Headline Title</label>
                    <input type="text" name="title" class="form-control form-control-sm" placeholder="e.g. CPEC Roadways expanded..." required style="padding: 8px;">
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small uppercase font-weight-bold">Brief Teaser Summary</label>
                    <input type="text" name="summary" class="form-control form-control-sm" placeholder="Brief overview of the headline..." required style="padding: 8px;">
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small uppercase font-weight-bold">Category Sector</label>
                    <select name="category" class="form-select form-select-sm" style="padding: 8px;">
                        <option value="National">National</option>
                        <option value="Tourism">Tourism</option>
                        <option value="Sports">Sports</option>
                        <option value="Tech">Tech</option>
                        <option value="International">International</option>
                        <option value="Education">Education</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Politics">Politics</option>
                        <option value="Business">Business</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small uppercase font-weight-bold">Image Link / URL Reference</label>
                    <input type="url" name="image_url" class="form-control form-control-sm" placeholder="https://images.unsplash.com/..." style="padding: 8px; font-family: monospace; font-size: 0.75rem;">
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted small uppercase font-weight-bold">Detailed Article Content</label>
                    <textarea name="content" rows="4" class="form-control form-control-sm" placeholder="Write the complete report details here..." required style="padding: 8px; resize: none;"></textarea>
                </div>

                <button type="submit" class="btn btn-danger btn-sm w-100 font-weight-bold py-2 rounded-2">Publish News Item</button>

            </form>
        </div>

        <!-- Form B: Add Video Card -->
        <div class="card border border-slate-200 shadow-sm rounded-3 bg-white p-4">
            <h3 class="h6 font-weight-extrabold text-uppercase text-danger mb-4 pb-2 border-bottom" style="font-size: 0.8rem; tracking-wider;">
                📹 Register Video Broadcast Link
            </h3>
            
            <form action="admin_dashboard.php" method="POST">
                
                <input type="hidden" name="action_create_video" value="1">
                
                <div class="mb-3">
                    <label class="form-label text-muted small uppercase font-weight-bold">Video Title</label>
                    <input type="text" name="video_title" class="form-control form-control-sm" placeholder="e.g. Hunza travel vlog 2024..." required style="padding: 8px;">
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small uppercase font-weight-bold">YouTube Video URL</label>
                    <input type="url" name="video_url" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=..." required style="padding: 8px; font-family: monospace; font-size: 0.75rem;">
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted small uppercase font-weight-bold">Video Category</label>
                    <select name="video_category" class="form-select form-select-sm" style="padding: 8px;">
                        <option value="Tourism">Tourism</option>
                        <option value="Sports">Sports</option>
                        <option value="Tech">Tech</option>
                        <option value="Education">Education</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Politics">Politics</option>
                        <option value="Business">Business</option>
                        
                    </select>
                </div>

                <button type="submit" class="btn btn-dark btn-sm w-100 font-weight-bold py-2 rounded-2">Publish Video Record</button>

            </form>
        </div>

    </div>

    <!-- RIGHT SIDE: Operations delete lists and feedback listings -->
    <div class="col-lg-7 space-y-4">
        
        <!-- List A: Manage News -->
        <div class="card border border-slate-200 shadow-sm rounded-3 bg-white p-4 mb-4">
            <h3 class="h6 font-weight-extrabold text-slate-800 mb-3 pb-2 border-bottom">News database items (<?php echo count($all_news); ?>)</h3>
            <div class="overflow-y-auto" style="max-height: 350px;">
                <?php if (!empty($all_news)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($all_news as $n): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 bg-transparent" style="border-bottom: 1px solid #f1f5f9;">
                                <div class="truncate me-3" style="max-width: 80%;">
                                    <strong class="d-block text-dark text-truncate" style="font-size: 0.8rem;"><?php echo htmlspecialchars($n['title']); ?></strong>
                                    <span class="text-muted text-uppercase" style="font-size: 9px;"><?php echo htmlspecialchars($n['category']); ?> &bull; <?php echo date('y-m-d', strtotime($n['created_at'])); ?></span>
                                </div>
                                <a href="admin_dashboard.php?delete_news=<?php echo $n['id']; ?>" class="btn btn-sm btn-outline-danger py-0.5 px-2 font-weight-bold" onclick="return confirm('Are you sure you want to delete this news article permanently?')" style="font-size: 10px;">Delete</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted italic small py-3 mb-0 text-center">[No news records are stored inside tables right now.]</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- List B: Manage Videos -->
        <div class="card border border-slate-200 shadow-sm rounded-3 bg-white p-4 mb-4">
            <h3 class="h6 font-weight-extrabold text-slate-800 mb-3 pb-2 border-bottom">Active Video links (<?php echo count($all_videos); ?>)</h3>
            <div class="overflow-y-auto" style="max-height: 250px;">
                <?php if (!empty($all_videos)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($all_videos as $v): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 bg-transparent" style="border-bottom: 1px solid #f1f5f9;">
                                <span class="text-dark text-truncate small me-3" style="font-size: 0.8rem; max-width: 80%;"><?php echo htmlspecialchars($v['title']); ?></span>
                                <a href="admin_dashboard.php?delete_video=<?php echo $v['id']; ?>" class="btn btn-sm btn-outline-danger py-0.5 px-2 font-weight-bold" onclick="return confirm('Are you sure you want to delete this video play session?')" style="font-size: 10px;">Remove</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted italic small py-3 mb-0 text-center">[No video links are stored inside tables right now.]</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- List C: Customer/User Messages Queue -->
        <div class="card border border-[#e2e8f0] shadow-sm rounded-3 bg-white p-4">
            <h3 class="h6 font-weight-extrabold text-slate-800 mb-3 pb-2 border-bottom flex justify-content-between align-items-center">
                <span>💬 User Feedback Inbox</span>
                <span class="badge bg-light text-secondary font-monospace" style="font-size: 10px;"><?php echo count($all_msgs); ?></span>
            </h3>
            <div class="overflow-y-auto" style="max-height: 350px;">
                <?php if (!empty($all_msgs)): ?>
                    <?php foreach ($all_msgs as $msg): ?>
                        <div class="p-3 bg-light rounded rounded-3 border border-slate-100 mb-3 text-xs" style="font-size: 0.8rem;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark"><?php echo htmlspecialchars($msg['name']); ?></strong>
                                <span class="text-muted" style="font-size: 0.7rem; font-family: monospace;"><?php echo date('Y-m-d H:i', strtotime($msg['created_at'])); ?></span>
                            </div>
                            <div class="text-danger-emphasis mb-2" style="font-size: 0.72rem;"><?php echo htmlspecialchars($msg['email']); ?></div>
                            <p class="text-muted mb-0 p-2.5 rounded bg-white shadow-inner" style="font-size: 0.78rem; line-height: 1.4; font-style: italic;">
                                "<?php echo htmlspecialchars($msg['message']); ?>"
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted italic small py-3 mb-0 text-center">[Feedback inbox is currently empty.]</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<?php 
include 'libraries/footer.php';
?>
