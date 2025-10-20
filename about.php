<?php
session_start();

// تحديد اللغة من المستخدم
if (isset($_GET["lang"])) {
    $_SESSION["lang"] = $_GET["lang"];
} elseif (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "ar"; // اللغة الافتراضية عربي
}

// ملفات اللغة
require_once __DIR__ . "/lang_" . $_SESSION["lang"] . ".php";
?>

<!DOCTYPE html>
<html lang="<?php echo $lang['html_lang']; ?>" dir="<?php echo $lang['html_dir']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['nav_about']; ?> - <?php echo $lang['page_title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</head>

<body>
    <!-- شريط الهيدر -->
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
                    <li class="nav-item"><a class="nav-link" href="events.php"><?php echo $lang['nav_events']; ?></a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php"><?php echo $lang['nav_about']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php"><?php echo $lang['nav_contact']; ?></a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-globe"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="about.php?lang=ar"><img src="img/sy.png" alt="العربية" width="20" class="me-2"> العربية</a></li>
                            <li><a class="dropdown-item" href="about.php?lang=en"><img src="img/us.png" alt="English" width="20" class="me-2"> English</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- العودة للاعلى والدارك مود-->
    <button class="dark-mode-toggle" id="darkModeToggle" title="<?php echo $lang['toggle_dark_mode']; ?>">
        <i class="fas fa-moon"></i>
    </button>

    <button class="scroll-to-top" id="scrollToTop" title="<?php echo $lang['scroll_to_top']; ?>">
        <i class="fas fa-chevron-up"></i>
    </button>
    
    <main>
        <!-- قسم الهيرو -->
        <section class="page-hero">
            <div class="container">
                <h1 class="page-title"><?php echo $lang['about_page_title']; ?></h1>
                <p class="page-subtitle"><?php echo $lang['about_page_subtitle']; ?></p>
            </div>
        </section>

        <!-- الرؤية والرسالة -->
        <section class="mission-vision-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="mission-card">
                            <h3><i class="fas fa-bullseye"></i> <?php echo $lang['our_vision_title']; ?></h3>
                            <p><?php echo $lang['our_vision_desc_1']; ?></p>
                            <p><?php echo $lang['our_vision_desc_2']; ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="vision-card">
                            <h3><i class="fas fa-rocket"></i> <?php echo $lang['our_mission_title']; ?></h3>
                            <p><?php echo $lang['our_mission_desc_1']; ?></p>
                            <p><?php echo $lang['our_mission_desc_2']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- فريق العمل -->
        <section class="team-section">
            <div class="container">
                <h2 class="section-title"><?php echo $lang['team_section_title']; ?></h2>
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu1.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_1_name']; ?></h4>
                            <h4>alma_232709</h4>
                            <p class="position"><?php echo $lang['team_member_1_role']; ?></p>
                            <p><?php echo $lang['team_member_1_desc']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu2.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_2_name']; ?></h4>
                            <h4>amgiyan_254576</h4>
                            <p class="position"><?php echo $lang['team_member_2_role']; ?></p>
                            <p><?php echo $lang['team_member_2_desc']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu3.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_3_name']; ?></h4>
                            <h4>ibrahim_207485</h4>
                            <p class="position"><?php echo $lang['team_member_3_role']; ?></p>
                            <p><?php echo $lang['team_member_3_desc']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="team-member">
                            <img src="img/stu4.png" alt="عضو الفريق" class="team-img">
                            <h4><?php echo $lang['team_member_4_name']; ?></h4>
                            <h4>ibrahim_197132</h4>
                            <p class="position"><?php echo $lang['team_member_4_role']; ?></p>
                            <p><?php echo $lang['team_member_4_desc']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- السياسات -->
        <section class="policies-section">
            <div class="container">
                <h2 class="section-title"><?php echo $lang['policies_section_title']; ?></h2>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="policy-card">
                            <div class="card-header">
                                <?php echo $lang['policy_criteria_title']; ?>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><?php echo $lang['policy_criteria_item_1']; ?></li>
                                    <li><?php echo $lang['policy_criteria_item_2']; ?></li>
                                    <li><?php echo $lang['policy_criteria_item_3']; ?></li>
                                    <li><?php echo $lang['policy_criteria_item_4']; ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="policy-card">
                            <div class="card-header">
                                <?php echo $lang['policy_privacy_title']; ?>
                            </div>
                            <div class="card-body">
                                <p class="mb-0"><?php echo $lang['policy_privacy_desc']; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="policy-card">
                            <div class="card-header">
                                <?php echo $lang['policy_add_event_title']; ?>
                            </div>
                            <div class="card-body">
                                <ol class="mb-0">
                                    <li><?php echo $lang['policy_add_event_item_1']; ?></li>
                                    <li><?php echo $lang['policy_add_event_item_2']; ?></li>
                                    <li><?php echo $lang['policy_add_event_item_3']; ?></li>
                                    <li><?php echo $lang['policy_add_event_item_4']; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="policy-card">
                            <div class="card-header">
                                <?php echo $lang['policy_organizer_commitments_title']; ?>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><?php echo $lang['policy_organizer_commitments_item_1']; ?></li>
                                    <li><?php echo $lang['policy_organizer_commitments_item_2']; ?></li>
                                    <li><?php echo $lang['policy_organizer_commitments_item_3']; ?></li>
                                    <li><?php echo $lang['policy_organizer_commitments_item_4']; ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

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
</body>
</html>