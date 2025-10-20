<?php
require_once 'db.php'; // ملف الاتصال بقاعدة البيانات
session_start();

// تحديد اللغة من المستخدم
if (isset($_GET["lang"])) {
    $_SESSION["lang"] = $_GET["lang"];
} elseif (!isset($_SESSION["lang"])) {
    $_SESSION["lang"] = "ar"; // اللغة الافتراضية عربي
}

// ملفات اللغة
require_once __DIR__ . "/lang_" . $_SESSION["lang"] . ".php";

$message = ""; // تهيئة المتغير لكي لا تظهر رسالة غير محدد

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // تأمين المدخلات باستخدام htmlspecialchars مباشرة
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message_body = trim($_POST["message"] ?? "");

    // تنظيف المدخلات
    $name = htmlspecialchars($name);
    $email = htmlspecialchars($email);
    $subject = htmlspecialchars($subject);
    $message_body = htmlspecialchars($message_body);

    // تحقق متقدم من البيانات
    $errors = [];

    if (empty($name) || strlen($name) < 2) {
        $errors[] = $lang['message_error_name_length'];
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = $lang['message_error_invalid_email'];
    }

    if (empty($subject)) {
        $errors[] = $lang['message_error_no_subject'];
    }

    if (empty($message_body) || strlen($message_body) < 10) {
        $errors[] = $lang['message_error_message_length'];
    }

    if (empty($errors)) {
        try {
            //  إرسال بريد إلكتروني 
            $to = "cityevents@gmail.com";
            $email_subject = "رسالة جديدة من موقع الفعاليات: " . $subject;
            $email_body = "
                اسم المرسل: $name
                البريد الإلكتروني: $email
                الموضوع: $subject
                الرسالة:
                $message_body
                
                تم الإرسال في: " . date('Y-m-d H:i:s') . "
            ";

            $message = '<div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                ' . $lang['message_success'] . '
            </div>';

            // لتفريغ الحقول بعد الإرسال الناجح
            $_POST = array();

        } catch (Exception $e) {
            $message = '<div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                ' . $lang['message_success_mock'] . '
            </div>';
        }
    } else {
        $error_message = implode("<br>", $errors);
        $message = '<div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            ' . $error_message . '
        </div>';
    }
}
?>
<!DOCTYPE html>

<html lang="<?php echo $lang['html_lang']; ?>" dir="<?php echo $lang['html_dir']; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['nav_contact']; ?> - <?php echo $lang['page_title']; ?></title>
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
                    <li class="nav-item"><a class="nav-link" href="events.php"><?php echo $lang['nav_events']; ?></a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="about.php"><?php echo $lang['nav_about']; ?></a></li>
                    <li class="nav-item"><a class="nav-link active"
                            href="contact.php"><?php echo $lang['nav_contact']; ?></a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-globe"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="contact.php?lang=ar"><img src="img/sy.png" alt="العربية"
                                        width="20" class="me-2"> العربية</a></li>
                            <li><a class="dropdown-item" href="contact.php?lang=en"><img src="img/us.png" alt="English"
                                        width="20" class="me-2"> English</a></li>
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
        <section class="contact-hero">
            <div class="container">
                <h1 class="page-title"><?php echo $lang['contact_page_title']; ?></h1>
                <p class="page-subtitle"><?php echo $lang['contact_page_subtitle']; ?></p>
            </div>
        </section>

        <!-- ميزات التواصل -->
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="contact-feature">
                            <div class="contact-feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h4><?php echo $lang['contact_feature_1_title']; ?></h4>
                            <p class="text-muted"><?php echo $lang['contact_feature_1_desc']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="contact-feature">
                            <div class="contact-feature-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h4><?php echo $lang['contact_feature_2_title']; ?></h4>
                            <p class="text-muted"><?php echo $lang['contact_feature_2_desc']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="contact-feature">
                            <div class="contact-feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4><?php echo $lang['contact_feature_3_title']; ?></h4>
                            <p class="text-muted"><?php echo $lang['contact_feature_3_desc']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- نموذج الاتصال ومعلومات التواصل -->
        <section class="section bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="contact-form-card p-4">
                            <h3 class="mb-4"><i
                                    class="fas fa-envelope me-2"></i><?php echo $lang['send_message_title']; ?></h3>

                            <!-- رسائل النجاح او الخطأ -->
                            <div id="formMessages" class="mb-4"><?php echo $message; ?></div>

                            <form id="contactForm" method="POST" action="contact.php" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name"
                                            class="form-label"><?php echo $lang['form_label_full_name']; ?></label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required
                                            minlength="2">
                                        <div class="invalid-feedback"><?php echo $lang['invalid_feedback_name']; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email"
                                            class="form-label"><?php echo $lang['form_label_email']; ?></label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                        <div class="invalid-feedback"><?php echo $lang['invalid_feedback_email']; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="subject"
                                        class="form-label"><?php echo $lang['form_label_subject']; ?></label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value=""><?php echo $lang['form_option_select_subject']; ?></option>
                                        <option value="استفسار" <?php echo ($_POST['subject'] ?? '') == 'استفسار' ? 'selected' : ''; ?>><?php echo $lang['form_option_inquiry']; ?></option>
                                        <option value="مقترح" <?php echo ($_POST['subject'] ?? '') == 'مقترح' ? 'selected' : ''; ?>><?php echo $lang['form_option_suggestion']; ?></option>
                                        <option value="شكوى" <?php echo ($_POST['subject'] ?? '') == 'شكوى' ? 'selected' : ''; ?>><?php echo $lang['form_option_complaint']; ?></option>
                                        <option value="فعالية" <?php echo ($_POST['subject'] ?? '') == 'فعالية' ? 'selected' : ''; ?>><?php echo $lang['form_option_event_add']; ?></option>
                                        <option value="تعاون" <?php echo ($_POST['subject'] ?? '') == 'تعاون' ? 'selected' : ''; ?>><?php echo $lang['form_option_collaboration']; ?></option>
                                        <option value="أخرى" <?php echo ($_POST['subject'] ?? '') == 'أخرى' ? 'selected' : ''; ?>><?php echo $lang['form_option_other']; ?></option>
                                    </select>
                                    <div class="invalid-feedback"><?php echo $lang['invalid_feedback_subject']; ?></div>
                                </div>
                                <div class="mb-3">
                                    <label for="message"
                                        class="form-label"><?php echo $lang['form_label_message']; ?></label>
                                    <textarea class="form-control" id="message" name="message" rows="6" required
                                        placeholder="<?php echo $lang['form_placeholder_message']; ?>"
                                        minlength="10"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                    <div class="invalid-feedback"><?php echo $lang['invalid_feedback_message']; ?></div>
                                    <div class="form-text"><?php echo $lang['form_text_min_length']; ?></div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-paper-plane me-2"></i><?php echo $lang['send_message_button']; ?>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!-- معلومات التواصل -->
                        <div class="contact-info-card p-4 mb-4">
                            <h4 class="mb-4"><i
                                    class="fas fa-info-circle me-2"></i><?php echo $lang['contact_info_title']; ?></h4>
                            <div class="contact-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-envelope text-primary me-3"></i>
                                    <h6 class="mb-0"><?php echo $lang['email_value']; ?></h6>
                                </div>
                            </div>
                            <div class="contact-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-phone text-primary me-3"></i>
                                    <h6 class="mb-0"><?php echo $lang['phone_value']; ?></h6>
                                </div>
                            </div>
                            <div class="contact-item mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-3"></i>
                                    <h6 class="mb-0"><?php echo $lang['address_value']; ?></h6>
                                </div>
                            </div>
                        </div>

                        <!-- وسائل التواصل الاجتماعي -->
                        <div class="contact-info-card contact-info-card-s p-4 mb-4">
                            <h4 class="mb-4"><i
                                    class="fas fa-share-alt me-2"></i><?php echo $lang['follow_us_title']; ?></h4>
                            <div class="d-flex justify-content-around">
                                <a href="#" class="btn btn-primary btn-social">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="btn btn-info btn-social">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="btn btn-danger btn-social">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>

                        <!-- أوقات العمل -->
                        <div class="contact-info-card p-4 contact-info-card-t">
                            <h4 class="mb-4"><i
                                    class="fas fa-clock me-2"></i><?php echo $lang['working_hours_title']; ?></h4>
                            <div class="time-item mb-3">
                                <h6 class="mb-1"><?php echo $lang['saturday_thursday']; ?></h6>
                                <p class="text-muted mb-0"><?php echo $lang['working_hours_time']; ?></p>
                            </div>
                            <div class="time-item">
                                <h6 class="mb-1"><?php echo $lang['friday']; ?></h6>
                                <p class="text-muted mb-0"><?php echo $lang['closed']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- خريطة الموقع -->
        <section class="section">
            <div class="container">
                <h2 class="section-title"><?php echo $lang['map_title']; ?></h2>
                <div class="map-container">
                    <div class="ratio ratio-16x9">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d347.8477134696643!2d36.2986108!3d33.5202118!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1518e7251d2e265f%3A0x572a1bf97a881586!2sNew%20Horizons%20Institute!5e0!3m2!1sen!2sus!4v1697690000000!5m2!1sen!2sus"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>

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

    <script>
        // تحقق من النموذج باستخدام JavaScript
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('contactForm');

            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');
            });

            // تحقق في الوقت الحقيقي
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('input', function () {
                    if (input.checkValidity()) {
                        input.classList.remove('is-invalid');
                        input.classList.add('is-valid');
                    } else {
                        input.classList.remove('is-valid');
                        input.classList.add('is-invalid');
                    }
                });
            });
        });
    </script>
</body>
</html>