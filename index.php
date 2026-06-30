<?php
require_once 'config.php';

try {
    $news_stmt = $conn->prepare("SELECT * FROM news ORDER BY created_at DESC LIMIT 5");
    $news_stmt->execute();
    $articles = $news_stmt->fetchAll();
    
    // Divide into breaking article [0] and older articles [1-4]
    $breaking_news = !empty($articles) ? $articles[0] : null;
    $grid_news = array_slice($articles, 1);
    
} catch (PDOException $e) {
    die("Error fetching news: " . $e->getMessage());
}

// 3. Fetch latest video channels (Limit 2)
try {
    $video_stmt = $conn->prepare("SELECT * FROM videos ORDER BY created_at DESC LIMIT 2");
    $video_stmt->execute();
    $sidebar_videos = $video_stmt->fetchAll();
} catch (PDOException $e) {
    die("Error fetching videos: " . $e->getMessage());
}

// 4. Helper function to parse YouTube ID for embed players
function parse_youtube_embed_id($url) {
    // Purpose: Converts search and watch URLs to simple alphanumeric embed IDs e.g. XTp-c9yZp3s
    $video_id = "";
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
        $video_id = $match[1];
    }
    return $video_id ? "https://www.youtube.com/embed/" . $video_id : "";
}

// 5. Load Navigation header template
include 'libraries/header.php';
?>

<!-- Headline Section Grid -->
<div class="row g-4">
    
    <!-- LEFT PANEL: Major breaking news article and smaller cards -->
    <div class="col-lg-8">
        
        <!-- Breaking Major News Card -->
        <?php if ($breaking_news): ?>
            <div class="card mb-4 border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: #ffffff;">
                <div class="position-relative" style="height: 350px;">
                    <!-- Show COVER image -->
                    <img src="<?php echo htmlspecialchars($breaking_news['image_url']); ?>" class="w-100 h-100 object-fit-cover" alt="Breaking News Coverage" style="object-fit: cover;">
                    
                    <!-- Text summary Overlay with smooth gradient -->
                    <div class="position-absolute bottom-0 start-0 w-100 p-4 text-white" style="background: linear-gradient(to top, rgba(15,23,42,0.95), rgba(0,0,0,0));">
                        <span class="badge bg-danger mb-2 px-2.5 py-1.5 uppercase tracking-wide font-weight-bold" style="font-size: 0.7rem;">
                            <?php echo htmlspecialchars($breaking_news['category']); ?> &mdash; Breaking
                        </span>
                        <h2 class="card-title font-weight-bold h4 mb-2">
                            <a href="news.php?id=<?php echo $breaking_news['id']; ?>" class="text-white text-decoration-none hover-underline">
                                <?php echo htmlspecialchars($breaking_news['title']); ?>
                            </a>
                        </h2>
                        <p class="card-text text-slate-300 small mb-0 opacity-75 line-clamp-2">
                            <?php echo htmlspecialchars($breaking_news['summary']); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center py-5 rounded shadow-sm">
                <h5>Welcome to PakNews Express !</h5>
                <p class="text-muted small mb-0">No articles published in the database yet. Try logging into the Admin portal and write some reports.</p>
            </div>
        <?php endif; ?>

        <!-- More news headlines sub-header -->
        <div class="d-flex align-items-center gap-2 mb-3 mt-4">
            <span class="d-inline-block bg-danger rounded-circle" style="width: 10px; height: 10px;"></span>
            <span class="h6 text-muted mb-0 uppercase tracking-widest font-weight-bold" style="font-size: 0.75rem;">More News Articles</span>
        </div>

        <!-- News grids -->
        <div class="row g-3">
            <?php if (!empty($grid_news)): ?>
                <?php foreach ($grid_news as $item): ?>
                    <div class="col-md-6">
                        <div class="card h-100 border border-slate-200 shadow-sm rounded-3 overflow-hidden" style="background-color: #ffffff;">
                            <div style="height: 160px; overflow: hidden;">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="w-100 h-100 object-fit-cover" alt="Headline thumbnail" style="object-fit: cover;">
                            </div>
                            <div class="card-body d-flex flex-col justify-between">
                                <div>
                                    <span class="badge bg-light text-secondary text-uppercase mb-1" style="font-size: 9px;"><?php echo htmlspecialchars($item['category']); ?></span>
                                    <h5 class="card-title font-weight-bold h6 text-dark line-clamp-2 mb-1">
                                        <a href="news.php?id=<?php echo $item['id']; ?>" class="text-dark text-decoration-none hover-danger">
                                            <?php echo htmlspecialchars($item['title']); ?>
                                        </a>
                                    </h5>
                                    <p class="text-muted small mb-0 line-clamp-2" style="font-size: 0.75rem;">
                                        <?php echo htmlspecialchars($item['summary']); ?>
                                    </p>
                                </div>
                                <div class="border-top mt-3 pt-2 d-flex justify-content-between align-items-center text-muted" style="font-size: 0.7rem;">
                                    <span>📅 <?php echo date('Y-m-d', strtotime($item['created_at'])); ?></span>
                                    <a href="news.php?id=<?php echo $item['id']; ?>" class="text-danger text-decoration-none font-semibold">Read &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-muted italic small">No secondary news articles found in MySQL tables.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>


    <div class="col-lg-4">
        
        <!-- Live Video Block -->
        <div class="card border border-slate-200 shadow-sm rounded-3 mb-4 overflow-hidden" style="background-color: #ffffff;">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title font-weight-bold h6 text-dark mb-0 uppercase tracking-wider text-muted flex justify-content-between align-items-center" style="font-size: 0.8rem;">
                    <span>📹 LATEST VIDEOS</span>
                    <a href="videos.php" class="text-danger text-decoration-none small" style="font-size: 11px;">View All</a>
                </h5>
            </div>
            <div class="card-body p-3">
                <?php if (!empty($sidebar_videos)): ?>
                    <?php foreach ($sidebar_videos as $vid): 
                        $embed_url = parse_youtube_embed_id($vid['youtube_url']);
                    ?>
                        <div class="mb-3 pb-3 border-bottom last-border-0" style="border-bottom: 1px solid #f1f5f9;">
                            <div class="ratio ratio-16x9 bg-dark rounded overflow-hidden shadow-inner mb-2">
                                <?php if ($embed_url): ?>
                                    <iframe src="<?php echo $embed_url; ?>" title="embedded sidebar video" allowfullscreen></iframe>
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-center text-muted small">No Playback Available</div>
                                <?php endif; ?>
                            </div>
                            <h6 class="text-dark font-weight-bold small mb-1" style="font-size: 0.8rem; line-height: 1.3;">
                                <?php echo htmlspecialchars($vid['title']); ?>
                            </h6>
                            <span class="badge bg-danger-subtle text-danger" style="font-size: 9px;"><?php echo htmlspecialchars($vid['category']); ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted italic small mb-0 py-3 text-center">No video streams registered in the database.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Dynamic feedback shortcut info -->
        <div class="card border-0 shadow-sm rounded-3 text-white" style="background: linear-gradient(135deg, #0f172a, #1e293b); border: 1px solid #334155;">
            <div class="card-body p-4">
                <span class="badge bg-danger mb-2 px-2.5 py-1">Contact Portal</span>
                <h5 class="card-title font-weight-bold text-white mb-2">Notice anything missing?</h5>
                <p class="text-muted small mb-4" style="line-height: 1.5; color: #94a3b8 !important;">
                    Submit constructive feedback or report news items to help improve coverage standards.
                </p>
                <a href="contact.php" class="btn btn-warning w-100 font-weight-bold" style="border-radius: 8px;">Write Feedback Form</a>
            </div>
        </div>

    </div>

</div>

<style>
    .hover-underline:hover {
        text-decoration: underline !important;
    }
    .hover-danger:hover {
        color: #dc3545 !important;
        transition: color 0.2s;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
</style>

<?php
include 'libraries/footer.php';
?>
