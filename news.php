<?php
/**
 * PURPOSE: Detailed view of a single news article, or filter list for searching.
 * WHAT IT DOES:
 * 1. Checks if a single ID has been supplied (e.g. `news.php?id=5`).
 *    - If YES, displays the complete article, summary, content, and category cover image.
 * 2. If NO ID, displays a full list grid of all news articles.
 *    - Allows text filtering based on matching title, summary, or category.
 * 
 * VIVA EXPLANATION FOR STUDENTS:
 * - When reading a single news item, we protect against SQL injection using prepared statements: `SELECT * FROM news WHERE id = ?`.
 * - If search parameters are entered, we use SQL '%Like%' matching: `title LIKE :s OR summary LIKE :s`.
 */

// 1. Establish database connection
require_once 'config.php';

// Prepare view states
$action_single_view = false;
$single_article = null;
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';

// 2. Routing logic: Check if viewing singular item
if (isset($_GET['id'])) {
    $article_id = intval($_GET['id']);
    try {
        // Query database for article matching key ID
        $single_stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
        $single_stmt->execute([$article_id]);
        $single_article = $single_stmt->fetch();
        
        if ($single_article) {
            $action_single_view = true;
        } else {
            $error_message = "Requested news article was not found in our database system.";
        }
    } catch (PDOException $e) {
        $error_message = "SQL Error: " . $e->getMessage();
    }
}

// 3. Routing logic: Fetch matches for search directory
$articles_list = [];
if (!$action_single_view) {
    try {
        $sql = "SELECT * FROM news";
        $conditions = [];
        $params = [];
        
        // Match Search Query text
        if (!empty($search_query)) {
            $conditions[] = "(title LIKE :search OR summary LIKE :search OR content LIKE :search)";
            $params[':search'] = '%' . $search_query . '%';
        }
        
        // Match Category filters
        if (!empty($category_filter)) {
            $conditions[] = "category = :category";
            $params[':category'] = $category_filter;
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $list_stmt = $conn->prepare($sql);
        $list_stmt->execute($params);
        $articles_list = $list_stmt->fetchAll();
        
    } catch (PDOException $e) {
        $error_message = "SQL Directory Error: " . $e->getMessage();
    }
}

// 4. Load navigation header
include 'libraries/header.php';
?>

<!-- Alert displays is any error occurred -->
<?php if (isset($error_message)): ?>
    <div class="alert alert-danger shadow-sm rounded mb-4" role="alert">
        <strong>Warning:</strong> <?php echo htmlspecialchars($error_message); ?>
        <div class="mt-2"><a href="news.php" class="btn btn-sm btn-outline-dark">Return to database directory</a></div>
    </div>
<?php endif; ?>


<!-- STAGE A: DETAILED SINGLE ARTICLE VIEW -->
<?php if ($action_single_view && $single_article): ?>
    <div class="row justify-content-center">
        <div class="col-md-9">
            
            <!-- Turn back card -->
            <a href="news.php" class="btn btn-outline-secondary btn-sm mb-4 px-3 rounded-pill">&larr; Back to Catalog</a>

            <!-- Cover Box -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div style="height: 400px; max-height: 40vh; overflow: hidden; position: relative;">
                    <img src="<?php echo htmlspecialchars($single_article['image_url']); ?>" class="w-100 h-100 object-fit-cover" alt="Article banner" style="object-fit: cover;">
                    <span class="position-absolute left-0 bottom-0 m-4 badge bg-danger px-3 py-2 uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">
                        <?php echo htmlspecialchars($single_article['category']); ?>
                    </span>
                </div>
                
                <div class="card-body p-4 md:p-5">
                    <h1 class="font-weight-bold text-dark mb-3" style="font-weight: 800; font-size: 1.85rem; line-height: 1.35;">
                        <?php echo htmlspecialchars($single_article['title']); ?>
                    </h1>
                    <div class="d-flex text-muted small border-bottom pb-3 mb-4" style="font-size: 0.75rem;">
                        <span class="me-3">📅 Published on: <?php echo date('M d, Y - h:i A', strtotime($single_article['created_at'])); ?></span>
                        <span>Source: Independent Journalism Verified ✓</span>
                    </div>

                    <!-- Article Body text -->
                    <div class="article-content" style="color: #334155; line-height: 1.75; font-size: 0.95rem;">
                        <p class="font-weight-bold p-3 border-start border-danger-subtle bg-light rounded italic" style="font-size: 1.05rem; color: #1e293b; font-style: italic;">
                            "<?php echo htmlspecialchars($single_article['summary']); ?>"
                        </p>
                        <!-- Print detailed double spaced coverage -->
                        <div class="mt-4" style="white-space: pre-line;">
                            <?php echo htmlspecialchars($single_article['content']); ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


<!-- STAGE B: FILTERABLE NEWS DIRECTORY LIST -->
<?php else: ?>
    
    <!-- Filtering Header bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h1 class="h3 font-weight-bold text-dark mb-1">National News Articles</h1>
            <p class="text-muted small mb-0">Browse latest developments, sports and technology feeds in Pakistan</p>
        </div>
        
        <!-- Category Pill selectors -->
        <div class="d-flex flex-wrap gap-1.5 shrink-0">
            <a href="news.php" class="btn btn-sm <?php echo (empty($category_filter)) ? 'btn-danger' : 'btn-outline-secondary'; ?> rounded-pill px-3">All Articles</a>
            <a href="news.php?category=National" class="btn btn-sm <?php echo ($category_filter == 'National') ? 'btn-danger' : 'btn-outline-secondary'; ?> rounded-pill px-3">National</a>
            <a href="news.php?category=Tourism" class="btn btn-sm <?php echo ($category_filter == 'Tourism') ? 'btn-danger' : 'btn-outline-secondary'; ?> rounded-pill px-3">Tourism</a>
            <a href="news.php?category=Sports" class="btn btn-sm <?php echo ($category_filter == 'Sports') ? 'btn-danger' : 'btn-outline-secondary'; ?> rounded-pill px-3">Sports</a>
            <a href="news.php?category=Tech" class="btn btn-sm <?php echo ($category_filter == 'Tech') ? 'btn-danger' : 'btn-outline-secondary'; ?> rounded-pill px-3">Tech</a>
        </div>
    </div>

    <!-- Active Search Filter context line -->
    <?php if (!empty($search_query)): ?>
        <p class="text-sm bg-danger-subtle text-danger p-2 px-3 rounded-pill mb-4" style="font-size: 0.8rem; display: inline-block;">
            Filtered listing matching search query: <strong>"<?php echo htmlspecialchars($search_query); ?>"</strong>
        </p>
    <?php endif; ?>

    <!-- News Grid -->
    <div class="row g-4">
        <?php if (!empty($articles_list)): ?>
            <?php foreach ($articles_list as $item): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card h-100 border border-slate-200 shadow-sm rounded-3 overflow-hidden hover-shadow" style="background-color: #ffffff; transition: 0.2s;">
                        <div style="height: 180px; overflow: hidden; position: relative;">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="w-100 h-100 object-fit-cover" alt="Article Preview cover" style="object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-3 badge bg-danger text-uppercase px-2" style="font-size: 8px;"><?php echo htmlspecialchars($item['category']); ?></span>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h3 class="card-title font-weight-bold h6 text-dark line-clamp-2 hover-red-main">
                                    <a href="news.php?id=<?php echo $item['id']; ?>" class="text-decoration-none text-dark hover-danger">
                                        <?php echo htmlspecialchars($item['title']); ?>
                                    </a>
                                </h3>
                                <p class="text-muted small line-clamp-3 mt-2" style="font-size: 0.75rem;">
                                    <?php echo htmlspecialchars($item['summary']); ?>
                                </p>
                            </div>
                            <div class="border-top mt-3 pt-2 d-flex justify-content-between align-items-center text-muted" style="font-size: 0.72rem;">
                                <span>📅 <?php echo date('Y-m-d', strtotime($item['created_at'])); ?></span>
                                <a href="news.php?id=<?php echo $item['id']; ?>" class="text-danger text-decoration-none font-semibold">Read Coverage &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted italic small mb-0">[No news articles match your parameters inside the database directory.]</p>
                <div class="mt-3"><a href="news.php" class="btn btn-sm btn-outline-danger px-4 rounded-pill">Reset filters</a></div>
            </div>
        <?php endif; ?>
    </div>

<?php endif; ?>

<style>
    .hover-shadow:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.075) !important;
    }
    .hover-danger:hover {
        color: #dc3545 !important;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
</style>

<?php 
// 5. Load footer inclusions
include 'libraries/footer.php';
?>
