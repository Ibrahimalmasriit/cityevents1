<?php
require_once 'db.php';

session_start();

// تحديد اللغة من المستخدم
if (isset($_GET["lang"])) {
    $_SESSION["lang"] = $_GET["lang"];
} elseif (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "ar";  // اللغة الافتراضية  عربي
}

// ملفات اللغة
require_once __DIR__ . "/lang_" . $_SESSION["lang"] . ".php";

// تابع لعرض المزيد في نص الفعالية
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

// اخذ فعاليات هذا الأسبوع 
try {
    $stmt = $pdo->query("SELECT * FROM events 
                        WHERE event_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) 
                        ORDER BY event_date ASC LIMIT 3");
    $weekly_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $weekly_events = [];
}

// اخذ أحدث الفعاليات 
try {
    $stmt = $pdo->query("SELECT * FROM events 
                        ORDER BY event_date DESC LIMIT 3");
    $latest_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $latest_events = [];
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang['html_lang']; ?>" dir="<?php echo $lang['html_dir']; ?>">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $lang['page_title']; ?></title>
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
          <li class="nav-item"><a class="nav-link active" href="index.php"><?php echo $lang['nav_home']; ?></a></li>
          <li class="nav-item"><a class="nav-link" href="events.php"><?php echo $lang['nav_events']; ?></a></li>
          <li class="nav-item"><a class="nav-link" href="about.php"><?php echo $lang['nav_about']; ?></a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php"><?php echo $lang['nav_contact']; ?></a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-globe"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="index.php?lang=ar"><img src="img/sy.png" alt="العربية" width="20" class="me-2"> العربية</a></li>
              <li><a class="dropdown-item" href="index.php?lang=en"><img src="img/us.png" alt="English" width="20" class="me-2"> English</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main>
    <!-- قسم الهيرو  -->
    <section class="hero-section">
      <div class="hero-slider">
        <div class="slide slide-4 active"></div>
        <div class="slide slide-3"></div>
        <div class="slide slide-1"></div>
        <div class="slide slide-2"></div>
      </div>

      <div class="hero-overlay">
        <div class="container">
          <div class="hero-content">
            <h1 class="hero-title"><?php echo $lang['hero_title']; ?></h1>
            <p class="hero-subtitle"><?php echo $lang['hero_subtitle']; ?></p>
            <a href="events.php" class="hero-btn"><?php echo $lang['hero_button']; ?></a>
          </div>
        </div>
      </div>
    </section>

    <!-- قسم فعاليات هذا الأسبوع  -->
    <section class="section weekly-events-section">
      <div class="container">
        <h2 class="section-title"><?php echo $lang['featured_events_title']; ?></h2>
        <?php if (!empty($weekly_events)): ?>
          <div class="row">
            <?php foreach($weekly_events as $event): ?>
            <div class="col-lg-4 col-md-6 mb-4">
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
          </div>
        <?php else: ?>
          <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <p class="text-muted"><?php echo $lang['no_weekly_events']; ?></p>
            <a href="events.php" class="btn btn-primary"><?php echo $lang['explore_all_events']; ?></a>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- قسم التصنيفات -->
    <section class="section categories-section">
      <div class="container">
        <h2 class="section-title"><?php echo $lang['categories_title']; ?></h2>
        <div class="categories-grid">
          <div class="category-card" onclick="window.location.href='events.php?category=موسيقى'">
            <div class="category-icon">
              <i class="fas fa-music"></i>
            </div>
            <h4><?php echo $lang['category_music']; ?></h4>
          </div>

          <div class="category-card" onclick="window.location.href='events.php?category=رياضة الكترونية'">
            <div class="category-icon">
              <i class="fas fa-running"></i>
            </div>
            <h4><?php echo $lang['category_esports']; ?></h4>
          </div>

          <div class="category-card" onclick="window.location.href='events.php?category=ثقافة'">
            <div class="category-icon">
              <i class="fas fa-theater-masks"></i>
            </div>
            <h4><?php echo $lang['category_culture']; ?></h4>
          </div>

          <div class="category-card" onclick="window.location.href='events.php?category=تعليم'">
            <div class="category-icon">
              <i class="fas fa-graduation-cap"></i>
            </div>
            <h4><?php echo $lang['category_education']; ?></h4>
          </div>

          <div class="category-card" onclick="window.location.href='events.php?category=تكنولوجيا'">
            <div class="category-icon">
              <i class="fas fa-laptop"></i>
            </div>
            <h4><?php echo $lang['category_technology']; ?></h4>
          </div>
        </div>
      </div>
    </section>

    <!-- قسم أحدث الفعاليات  -->
    <section class="section latest-events-section bg-light">
      <div class="container">
        <h2 class="section-title"><?php echo $lang['latest_events_title']; ?></h2>
        <div class="row">
          <?php if (!empty($latest_events)): ?>
            <?php foreach($latest_events as $event): ?>
            <div class="col-lg-4 col-md-6 mb-4">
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
              <p class="text-muted"><?php echo $lang['no_latest_events']; ?></p>
            </div>
          <?php endif; ?>
        </div>
        
        <?php if (!empty($latest_events)): ?>
        <div class="text-center mt-4">
          <a href="events.php" class="btn btn-primary btn-lg"><?php echo $lang['view_all_events']; ?></a>
        </div>
        <?php endif; ?>
      </div>
    </section>

      <!-- الطلاب المشلركين -->
      <section class="team-section">
            <div class="container">
                <h2 class="section-title"><?php echo $lang['team_section_title']; ?></h2>
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu1.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_1_name']; ?></h4>
                            <h4>alma_232709</h4>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu2.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_2_name']; ?></h4>
                            <h4>amgiyan_254576</h4>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu3.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_3_name']; ?></h4>
                            <h4>ibrahim_207485</h4>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu4.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_4_name']; ?></h4>
                            <h4>ibrahim_197132</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>
  </main>

  <!-- ازار السكرول والدارك مود والفوتر -->
  <button class="dark-mode-toggle" id="darkModeToggle" title="<?php echo $lang['toggle_dark_mode']; ?>">
    <i class="fas fa-moon"></i>
  </button>

  <button class="scroll-to-top" id="scrollToTop" title="<?php echo $lang['scroll_to_top']; ?>">
    <i class="fas fa-chevron-up"></i>
  </button>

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
</body>

</html>
