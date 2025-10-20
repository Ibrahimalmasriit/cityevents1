<?php
require_once 'db.php';
session_start();

// تحديد اللغة من المستخدم
if (isset($_GET["lang"])) {
    $_SESSION["lang"] = $_GET["lang"];
} elseif (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "ar"; // اللغة الافتراضية  عربي
}

// ملفات اللغة
require_once __DIR__ . "/lang_" . $_SESSION["lang"] . ".php";

// معالجة الفلترة
$category_filter = $_GET['category'] ?? 'all';
$search_filter = $_GET['search'] ?? '';
$date_filter = $_GET['date'] ?? '';

$sql = "SELECT * FROM events WHERE 1=1";
$params = [];

if ($category_filter !== 'all') {
    $sql .= " AND category = ?";
    $params[] = $category_filter;
}

if ($search_filter !== '') {
    $sql .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search_filter%";
    $params[] = "%$search_filter%";
}

if ($date_filter !== '') {
    $sql .= " AND event_date = ?";
    $params[] = $date_filter;
}

// عدد الفعاليات الاجمالي
$total_events_sql = str_replace('SELECT *', 'SELECT COUNT(*)', $sql);
$total_events_stmt = $pdo->prepare($total_events_sql);
$total_events_stmt->execute($params);
$total_events = $total_events_stmt->fetchColumn();

// عدد الفعاليات في كل صفحة
$events_per_page = 3;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$total_pages = ceil($total_events / $events_per_page);
$offset = ($current_page - 1) * $events_per_page;
$sql .= " ORDER BY event_date DESC LIMIT ? OFFSET ?";
$params[] = $events_per_page;
$params[] = $offset;

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $all_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $all_events = [];
}

// تابع لعرض المزيد ....
function truncateText($text, $length = 150) {
    $text = strip_tags($text);
    $text = trim($text);
    
    if (strlen($text) <= $length) {
        return $text;
    }
    
    $text = substr($text, 0, $length);
    $last_space = strrpos($text, ' ');
    
    if ($last_space !== false) {
        $text = substr($text, 0, $last_space);
    }
    
    return $text . '...';
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang['html_lang']; ?>" dir="<?php echo $lang['html_dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['nav_events']; ?> - <?php echo $lang['page_title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="img/logo.png" alt="<?php echo $lang['navbar_brand']; ?>" class="navbar-logo me-2">
                <?php echo $lang['navbar_brand']; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><?php echo $lang['nav_home']; ?></a></li>
                    <li class="nav-item"><a class="nav-link active" href="events.php"><?php echo $lang['nav_events']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php"><?php echo $lang['nav_about']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php"><?php echo $lang['nav_contact']; ?></a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-globe"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="events.php?lang=ar"><img src="img/sy.png" alt="العربية" width="20" class="me-2"> العربية</a></li>
                            <li><a class="dropdown-item" href="events.php?lang=en"><img src="img/us.png" alt="English" width="20" class="me-2"> English</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <button class="dark-mode-toggle" id="darkModeToggle" title="<?php echo $lang['toggle_dark_mode']; ?>">
        <i class="fas fa-moon"></i>
    </button>

    <button class="scroll-to-top" id="scrollToTop" title="<?php echo $lang['scroll_to_top']; ?>">
        <i class="fas fa-chevron-up"></i>
    </button>

    <main>
        <section class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1 class="page-title"><?php echo $lang['all_events_page_title']; ?></h1>
                        <p class="page-subtitle"><?php echo $lang['all_events_page_subtitle']; ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section events-section">
            <div class="container">
                <div class="events-filter">
                    <form method="GET" action="events.php" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="filter-group">
                                    <label for="searchInput" class="form-label"><?php echo $lang['filter_search_label']; ?></label>
                                    <div class="input-group">
                                        <input type="text" name="search" id="searchInput" class="form-control" placeholder="<?php echo $lang['form_placeholder_search']; ?>" value="<?php echo htmlspecialchars($search_filter); ?>">
                                        <button type="submit" class="input-group-text bg-primary text-white">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="filter-group">
                                    <label for="categoryFilter" class="form-label"><?php echo $lang['filter_category_label']; ?></label>
                                    <div class="select-wrapper">
                                        <select class="form-select" id="categoryFilter" name="category">
                                            <option value="all"><?php echo $lang['all_categories']; ?></option>
                                            <option value="موسيقى" <?php echo ($category_filter == 'موسيقى') ? 'selected' : ''; ?>><?php echo $lang['category_music']; ?></option>
                                            <option value="رياضة الكترونية" <?php echo ($category_filter == 'رياضة الكترونية') ? 'selected' : ''; ?>><?php echo $lang['category_esports']; ?></option>
                                            <option value="ثقافة" <?php echo ($category_filter == 'ثقافة') ? 'selected' : ''; ?>><?php echo $lang['category_culture']; ?></option>
                                            <option value="تعليم" <?php echo ($category_filter == 'تعليم') ? 'selected' : ''; ?>><?php echo $lang['category_education']; ?></option>
                                            <option value="ترفيه" <?php echo ($category_filter == 'ترفيه') ? 'selected' : ''; ?>><?php echo $lang['category_entertainment']; ?></option>
                                            <option value="تكنولوجيا" <?php echo ($category_filter == 'تكنولوجيا') ? 'selected' : ''; ?>><?php echo $lang['category_technology']; ?></option>
                                        </select>
                                        <i class="select-arrow fas fa-chevron-down"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="filter-group">
                                    <label for="dateFilter" class="form-label"><?php echo $lang['filter_date_label']; ?></label>
                                    <input type="date" class="form-control" id="dateFilter" name="date" value="<?php echo htmlspecialchars($date_filter); ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="filter-group">
                                    <label class="form-label d-block">&nbsp;</label>
                                    <a href="events.php" class="btn btn-secondary w-100">
                                        <i class="fas fa-redo me-1"></i><?php echo $lang['filter_reset_button']; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="row" id="allEvents">
                    <?php if (!empty($all_events)): ?>
                        <?php foreach($all_events as $event): ?>
                        <div class="col-lg-4 col-md-6 mb-4" data-category="<?php echo $event['category']; ?>">
                            <div class="event-card">
                                <div class="event-image">
                                    <img src="<?php echo $event['image']; ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                                </div>
                                <div class="event-content">
                                    <span class="event-badge"><?php echo displayCategory($event['category'], $_SESSION["lang"]); ?></span>
                                    <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                                    <p class="event-description"><?php echo truncateText($event['description'], 150); ?></p>
                                    <div class="event-meta">
                                        <span class="event-date"><?php echo $event['event_date']; ?></span>
                                        <a href="event.php?id=<?php echo $event['id']; ?>" class="event-link"><?php echo $lang['details']; ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted"><?php echo $lang['no_matching_events']; ?></p>
                            <a href="events.php" class="btn btn-primary"><?php echo $lang['view_all_events']; ?></a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ترقيم الصفحات -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mt-4">
                        <li class="page-item <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $current_page - 1; ?>&category=<?php echo htmlspecialchars($category_filter); ?>&search=<?php echo htmlspecialchars($search_filter); ?>&date=<?php echo htmlspecialchars($date_filter); ?>" aria-label="Previous">
                                <?php echo $lang['previous']; ?>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($current_page == $i) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&category=<?php echo htmlspecialchars($category_filter); ?>&search=<?php echo htmlspecialchars($search_filter); ?>&date=<?php echo htmlspecialchars($date_filter); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $current_page + 1; ?>&category=<?php echo htmlspecialchars($category_filter); ?>&search=<?php echo htmlspecialchars($search_filter); ?>&date=<?php echo htmlspecialchars($date_filter); ?>" aria-label="Next">
                                <?php echo $lang['next']; ?>
                            </a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h5><?php echo $lang['footer_platform_name']; ?></h5>
                    <p><?php echo $lang['footer_platform_desc']; ?></p>
                </div>
                <div class="footer-section">
                    <h5><?php echo $lang['footer_quick_links']; ?></h5>
                    <div class="footer-links">
                        <a href="index.php"><?php echo $lang['nav_home']; ?></a>
                        <a href="events.php"><?php echo $lang['nav_events']; ?></a>
                        <a href="about.php"><?php echo $lang['nav_about']; ?></a>
                        <a href="contact.php"><?php echo $lang['nav_contact']; ?></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h5><?php echo $lang['footer_contact_us']; ?></h5>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> ibrahimalmasri.it@gmail.com</p>
                        <p><i class="fas fa-phone"></i> 0982996320</p>
                    </div>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0"><?php echo $lang['footer_copyright']; ?></p>
                <p><?php echo $lang['footer_project_info']; ?></p>
            </div>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // الفلترة عند تغيير التصنيف أو التاريخ
        const categoryFilter = document.getElementById('categoryFilter');
        const dateFilter = document.getElementById('dateFilter');
        
        if (categoryFilter) {
            categoryFilter.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        }
        
        if (dateFilter) {
            dateFilter.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        }
    });
    </script>
</body>
</html>