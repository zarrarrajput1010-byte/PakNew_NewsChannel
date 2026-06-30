<?php
/**
 * PURPOSE: Interactive Video Broadcast Gallery.
 * WHAT IT DOES: 
 * 1. Connects to database.
 * 2. Fetches all registered YouTube URLs.
 * 3. Builds a grid layout with responsive play containers using standard embedded <iframe>.
 * 
 * VIVA EXPLANATION FOR STUDENTS:
 * - Direct YouTube links (e.g. www.youtube.com/watch?v=id) are parsed into embedding syntax inside PHP.
 * - By playing files within iframes, videos run locally inside the webpage without triggering painful redirection.
 */

// 1. Establish MySQL database configuration
require_once 'config.php';

// 2. Fetch all registered video streams
try {
    $video_stmt = $conn->prepare("SELECT * FROM videos ORDER BY created_at DESC");
    $video_stmt->execute();
    $videos_list = $video_stmt->fetchAll();
} catch (PDOException $e) {
    die("Database video retrieval error: " . $e->getMessage());
}

// 3. Helper utility to parse youtube IDs
function parse_youtube_embed_id($url) {
    $video_id = "";
    if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
        $video_id = $match[1];
    }
    return $video_id ? "https://www.youtube.com/embed/" . $video_id : "";
}

// 4. Load nav template
include 'libraries/header.php';
?>

<div class="mb-5 pb-3 border-bottom">
    <h1 class="h3 font-weight-bold text-dark mb-1">Pakistani Media &amp; Video Streams</h1>
    <p class="text-muted small mb-0">Stream dynamic vlogs, sports analyses and independent educational summaries live</p>
</div>

<div class="row g-4">
    <?php if (!empty($videos_list)): ?>
        <?php foreach ($videos_list as $vid): 
            $embed_url = parse_youtube_embed_id($vid['youtube_url']);
        ?>
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 border border-slate-200 shadow-sm rounded-3 overflow-hidden" style="background-color: #ffffff;">
                    
                    <!-- HTML Embedded Player screen -->
                    <div class="ratio ratio-16x9 bg-black shadow-inner">
                        <?php if ($embed_url): ?>
                            <iframe 
                                src="<?php echo $embed_url; ?>" 
                                title="<?php echo htmlspecialchars($vid['title']); ?>" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen
                            ></iframe>
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center text-muted small p-4">
                                [Incorrect YouTube Link Syntax]
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger-subtle text-danger text-uppercase px-2" style="font-size: 8px;"><?php echo htmlspecialchars($vid['category']); ?></span>
                            <span class="text-muted small font-mono" style="font-size: 10px;"><?php echo date('Y-m-d', strtotime($vid['created_at'])); ?></span>
                        </div>
                        <h4 class="card-title font-weight-bold h6 text-dark text-slate-800 leading-tight">
                            <?php echo htmlspecialchars($vid['title']); ?>
                        </h4>
                        <!-- External auxiliary play triggers -->
                        <a 
                            href="<?php echo htmlspecialchars($vid['youtube_url']); ?>" 
                            target="_blank" 
                            rel="noreferrer" 
                            class="text-danger font-weight-semibold text-decoration-none small d-inline-flex align-items-center gap-1 mt-2"
                            style="font-size: 11px;"
                        >
                            Open on YouTube External ↗
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <p class="text-muted italic small">[No video streams currently cataloged in the database structure.]</p>
        </div>
    <?php endif; ?>
</div>

<?php 
// 5. Load footer exclusions
include 'libraries/footer.php';
?>
