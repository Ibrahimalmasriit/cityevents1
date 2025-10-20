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

$event = null;
if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']);
    try {
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$event_id]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
    }
}

if (!$event) {
    header('Location: events.php');
    exit();
}

// لمعالجة الصور الإضافية
$additional_images = [];
if (!empty($event["additional_images"])) {
    $additional_images = explode(",", $event["additional_images"]);
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang['html_lang']; ?>" dir="<?php echo $lang['html_dir']; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - <?php echo $lang['page_title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</head>

<body>
    <!-- شريط الرأس -->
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
                    <li class="nav-item"><a class="nav-link active"
                            href="events.php"><?php echo $lang['nav_events']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php"><?php echo $lang['nav_about']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php"><?php echo $lang['nav_contact']; ?></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-globe"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="event.php?id=<?php echo $event_id; ?>&lang=ar"><img
                                        src="img/sy.png" alt="العربية" width="20" class="me-2"> العربية</a></li>
                            <li><a class="dropdown-item" href="event.php?id=<?php echo $event_id; ?>&lang=en"><img
                                        src="img/us.png" alt="English" width="20" class="me-2"> English</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- أزرار التحكم -->
    <button class="dark-mode-toggle" id="darkModeToggle" title="<?php echo $lang['toggle_dark_mode']; ?>">
        <i class="fas fa-moon"></i>
    </button>

    <button class="scroll-to-top" id="scrollToTop" title="<?php echo $lang['scroll_to_top']; ?>">
        <i class="fas fa-chevron-up"></i>
    </button>

    <main>
        <!-- قسم الهيرو-->
        <section class="event-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="event-meta-badge mb-3 d-inline-block"><?php echo displayCategory($event['category'], $_SESSION["lang"]); ?></span>
                        <h1 class="display-4 fw-bold mb-3"><?php echo htmlspecialchars($event['title']); ?></h1>
                        <p class="lead mb-4"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                        <div class="event-meta-main">
                            <span class="me-4"><i class="far fa-calendar-alt me-2"></i>
                                <?php echo htmlspecialchars($event['event_date']); ?></span>
                            <span><i class="fas fa-map-marker-alt me-2"></i>
                                <?php echo htmlspecialchars($event['location']); ?></span>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center">
                        <img src="<?php echo htmlspecialchars($event["image"]); ?>"
                            alt="<?php echo $lang['event_image_alt']; ?>" class="event-main-image img-fluid">
                    </div>
                </div>
            </div>
        </section>

        <!-- تفاصيل الفعالية  -->
        <section class="section event-details-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <!--  اجرائية الفعالية -->
                        <div class="card event-details-card mb-4">
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4 mb-3">
                                        <button class="btn btn-primary action-btn w-100" onclick="addToCalendar(
                                            '<?php echo htmlspecialchars($event['title']); ?>',
                                            '<?php echo htmlspecialchars($event['event_date']); ?>',
                                            '<?php echo htmlspecialchars($event['location']); ?>',
                                            '<?php echo htmlspecialchars(str_replace(array("\r", "\n"), " ", $event['description'])); ?>'
                                        )">
                                            <i
                                                class="far fa-calendar-plus me-2"></i><?php echo $lang['add_to_calendar_button']; ?>
                                        </button>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <button class="btn btn-primary action-btn w-100" onclick="shareEvent(
                                            '<?php echo htmlspecialchars($event['title']); ?>',
                                            window.location.href
                                        )">
                                            <i
                                                class="fas fa-share-alt me-2"></i><?php echo $lang['share_event_button']; ?>
                                        </button>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <a href="events.php?category=<?php echo urlencode($event['category']); ?>"
                                            class="btn btn-primary action-btn w-100">
                                            <i
                                                class="fas fa-list me-2"></i><?php echo $lang['similar_events_button']; ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--  معلومات الفعالية -->
                        <div class="card event-details-card event-details-card-x mb-4">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0"><i
                                        class="fas fa-info-circle me-2"></i><?php echo $lang['event_info_title']; ?>
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <h6 class="text-primary"><i
                                                    class="fas fa-calendar-day me-2"></i><?php echo $lang['event_date_label']; ?>
                                            </h6>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="mb-0"><?php echo htmlspecialchars($event['event_date']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <h6 class="text-primary"><i
                                                    class="fas fa-map-marker-alt me-2"></i><?php echo $lang['event_location_label']; ?>
                                            </h6>
                                        </div>
                                        <div class="col-sm-8">
                                            <p class="mb-0"><?php echo htmlspecialchars($event['location']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <h6 class="text-primary"><i
                                                    class="fas fa-tags me-2"></i><?php echo $lang['event_category_label']; ?>
                                            </h6>
                                        </div>
                                        <div class="col-sm-8">
                                            <span class="badge bg-primary fs-6"><?php echo displayCategory($event['category'], $_SESSION["lang"]); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <?php if (!empty($event['organizer'])): ?>
                                    <div class="info-item">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <h6 class="text-primary"><i
                                                        class="fas fa-user-tie me-2"></i><?php echo $lang['event_organizer_label']; ?>
                                                </h6>
                                            </div>
                                            <div class="col-sm-8">
                                                <p class="mb-0"><?php echo htmlspecialchars($event['organizer']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!--  معرض الصور -->
                        <div class="card event-details-card event-details-card-x mb-4">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0"><i class="fas fa-images me-2"></i><?php echo $lang['gallery_title']; ?>
                                </h4>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($additional_images)): ?>
                                    <div class="row g-3" id="eventGallery">
                                        <?php foreach ($additional_images as $key => $img_path):
                                            if (!empty(trim($img_path))):
                                                ?>
                                                <div class="col-md-4 col-6">
                                                    <div class="gallery-item">
                                                        <img src="<?php echo htmlspecialchars(trim($img_path)); ?>"
                                                            class="img-fluid w-100 rounded shadow-sm cursor-pointer"
                                                            alt="<?php echo $lang['event_image_alt']; ?>"
                                                            style="height: 200px; object-fit: cover;" data-bs-toggle="modal"
                                                            data-bs-target="#galleryModal" data-bs-slide-to="<?php echo $key; ?>">
                                                    </div>
                                                </div>
                                                <?php
                                            endif;
                                        endforeach;
                                        ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-images text-muted fa-3x mb-3"></i>
                                        <p class="text-muted mb-0"><?php echo $lang['no_additional_images']; ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!--  اجرائيات سريعة -->
                        <div class="card event-details-card event-details-card-o mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i
                                        class="fas fa-bolt me-2"></i><?php echo $lang['quick_actions_title']; ?></h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="events.php" class="btn btn-outline-primary">
                                        <i class="fas fa-arrow-right me-2"></i><?php echo $lang['view_all_events']; ?>
                                    </a>
                                    <a href="contact.php" class="btn btn-outline-primary">
                                        <i
                                            class="fas fa-envelope me-2"></i><?php echo $lang['contact_us_for_inquiry']; ?>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!--  اجرائيات اخرى -->
                        <div class="card event-details-card event-details-card-o">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i
                                        class="fas fa-link me-2"></i><?php echo $lang['other_events_title']; ?></h5>
                            </div>
                            <div class="card-body">
                                <div id="relatedEvents">
                                    <?php
                                    try {
                                        $related_events_stmt = $pdo->prepare("SELECT * FROM events WHERE id != ? ORDER BY RAND() LIMIT 3");
                                        $related_events_stmt->execute([$event["id"]]);
                                        $related_events = $related_events_stmt->fetchAll(PDO::FETCH_ASSOC);
                                    } catch (PDOException $e) {
                                        $related_events = [];
                                    }
                                    if (!empty($related_events)):
                                        foreach ($related_events as $related_event):
                                            ?>
                                            <div class="related-event-item">
                                                <div class="d-flex align-items-start">
                                                    <img src="<?php echo htmlspecialchars($related_event['image']); ?>"
                                                        alt="<?php echo htmlspecialchars($related_event['title']); ?>"
                                                        class="img-fluid rounded me-3"
                                                        style="width: 60px; height: 60px; object-fit: cover;">
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">
                                                            <?php echo htmlspecialchars($related_event["title"]); ?>
                                                        </h6>
                                                        <small class="text-muted d-block mb-2">
                                                            <i class="far fa-calendar-alt me-1"></i>
                                                            <?php echo htmlspecialchars($related_event["event_date"]); ?>
                                                        </small>
                                                        <a href="event.php?id=<?php echo $related_event['id']; ?>"
                                                            class="btn btn-sm btn-outline-primary"><?php echo $lang['details']; ?></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        endforeach;
                                    else:
                                        ?>
                                        <div class="text-center py-3">
                                            <i class="fas fa-calendar-times text-muted fa-2x mb-2"></i>
                                            <p class="text-muted mb-0"><?php echo $lang['no_related_events']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!--  معرض الصور-->
    <?php if (!empty($additional_images)): ?>
        <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header bg-light border-0">
                        <h6 class="modal-title text-dark">
                            <i class="fas fa-images me-2 text-primary"></i>
                            <?php echo $lang['gallery_title']; ?>
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($additional_images as $key => $img_path):
                                    if (!empty(trim($img_path))):
                                        ?>
                                        <div class="carousel-item <?php echo ($key === 0) ? 'active' : ''; ?>">
                                            <img src="<?php echo htmlspecialchars(trim($img_path)); ?>"
                                                class="d-block w-100 rounded" alt="<?php echo $lang['event_image_alt']; ?>"
                                                style="max-height: 70vh; object-fit: contain;">
                                        </div>
                                        <?php
                                    endif;
                                endforeach;
                                ?>
                            </div>

                            <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon bg-primary rounded-circle"
                                    aria-hidden="true"></span>
                                <span class="visually-hidden"><?php echo $lang['previous']; ?></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon bg-primary rounded-circle"
                                    aria-hidden="true"></span>
                                <span class="visually-hidden"><?php echo $lang['next']; ?></span>
                            </button>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 justify-content-center py-3">
                        <small class="text-muted">
                            الصورة <span id="currentSlide">1</span> من <span
                                id="totalSlides"><?php echo count(array_filter($additional_images)); ?></span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- الفوتر -->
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
        function addToCalendar(title, date, location, description) {
            alert(`تم إضافة الفعالية "${title}" إلى التقويم\nالتاريخ: ${date}\nالموقع: ${location}`);
        }

        function shareEvent(title, url) {
            if (navigator.share) {
                navigator.share({
                    title: title,
                    text: `تحقق من هذه الفعالية: ${title}`,
                    url: url
                });
            } else {
                navigator.clipboard.writeText(url).then(function () {
                    alert('تم نسخ رابط الفعالية إلى الحافظة!');
                });
            }
        }

        // تفعيل معرض الصور
        document.addEventListener('DOMContentLoaded', function () {
            const galleryModal = document.getElementById('galleryModal');
            if (!galleryModal) return;

            const carousel = new bootstrap.Carousel(document.getElementById('galleryCarousel'));
            const currentSlideEl = document.getElementById('currentSlide');

            // تحديث رقم الفعالية ال id
            document.getElementById('galleryCarousel').addEventListener('slid.bs.carousel', function (e) {
                if (currentSlideEl) {
                    currentSlideEl.textContent = e.to + 1;
                }
            });

            // النقر على الصور المصغرة
            const galleryThumbs = document.querySelectorAll('[data-bs-slide-to]');
            galleryThumbs.forEach((thumb) => {
                thumb.addEventListener('click', function () {
                    const slideIndex = parseInt(this.getAttribute('data-bs-slide-to'));
                    carousel.to(slideIndex);
                });
            });
        });
    </script>
</body>
z</html>