<?php
session_start();
require_once '../db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = '';

// معالجة إضافة الفعالية
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $event_date = trim($_POST["event_date"]);
    $image = 'img/event-default.jpg'; // صورة افتراضية
    $additional_images_str = '';

    // معالجة رفع الصور الإضافية
    if (isset($_FILES["additional_images"]) && !empty($_FILES["additional_images"]["name"][0])) {
        $uploaded_additional_images = [];
        $total_additional_size = 0;
        $additional_max_size = 5 * 1024 * 1024; // 5MB لجميع الصور الإضافية

        foreach ($_FILES["additional_images"]["name"] as $key => $name) {
            if ($_FILES["additional_images"]["error"][$key] === 0) {
                $total_additional_size += $_FILES["additional_images"]["size"][$key];
            }
        }

        if ($total_additional_size > $additional_max_size) {
            $errors[] = 'الحجم الإجمالي للصور الإضافية يتجاوز الحد المسموح به (5MB)';
        } else {
            foreach ($_FILES["additional_images"]["name"] as $key => $name) {
                if ($_FILES["additional_images"]["error"][$key] === 0) {
                    $file_tmp = $_FILES["additional_images"]["tmp_name"][$key];
                    $file_type = $_FILES["additional_images"]["type"][$key];
                    $file_size = $_FILES["additional_images"]["size"][$key];

                    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

                    if (in_array($file_type, $allowed_types)) {
                        $upload_dir = '../img/';
                        $file_name = time() . '_' . uniqid() . '_' . $name;
                        $file_path = $upload_dir . $file_name;

                        if (move_uploaded_file($file_tmp, $file_path)) {
                            $uploaded_additional_images[] = 'img/' . $file_name;
                        } else {
                            $errors[] = 'حدث خطأ أثناء رفع الصورة الإضافية: ' . $name;
                        }
                    } else {
                        $errors[] = 'نوع الملف غير مسموح به للصورة الإضافية: ' . $name . '. المسموح: JPG, JPEG, PNG, GIF';
                    }
                }
            }
        }
        $additional_images_str = implode(',', $uploaded_additional_images);
    }

    // التحقق من الحقول المطلوبة
    if (empty($title)) $errors[] = 'العنوان مطلوب';
    if (empty($description)) $errors[] = 'الوصف مطلوب';
    if (empty($category)) $errors[] = 'التصنيف مطلوب';
    if (empty($location)) $errors[] = 'المكان مطلوب';
    if (empty($event_date)) $errors[] = 'التاريخ مطلوب';

    // معالجة رفع الصورة
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $max_size = 2 * 1024 * 1024; // 2MB
        if ($_FILES['image']['size'] > $max_size) {
            $errors[] = 'حجم الملف يتجاوز الحد المسموح به (2MB)';
        } else {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = '../img/';
            $file_name = time() . '_' . $_FILES['image']['name'];
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                $image = 'img/' . $file_name;
            } else {
                $errors[] = 'حدث خطأ أثناء رفع الصورة';
            }
        } else {
            $errors[] = 'نوع الملف غير مسموح به. المسموح: JPG, JPEG, PNG, GIF';
        }
    }
}

    // إذا لا توجد أخطاء، إضافة الفعالية
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO events (title, description, category, location, event_date, image, additional_images) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $category, $location, $event_date, $image, $additional_images_str]);
            
            header('Location: dashboard.php?success=تم إضافة الفعالية بنجاح');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'خطأ في إضافة الفعالية: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة فعالية جديدة - لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <!-- التنقل -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <img src="../img/logo.png" alt="شعار الدليل" class="navbar-logo me-2">
                لوحة التحكم
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-arrow-right me-1"></i>العودة للوحة التحكم
                </a>
            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>إضافة فعالية جديدة</h5>
                    </div>
                    <div class="card-body">
                        <!-- عرض الرسائل -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <!-- نموذج الإضافة -->
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label">عنوان الفعالية *</label>
                                    <input type="text" class="form-control" id="title" name="title" required
                                           value="<?php echo isset($_POST['title']) ? $_POST['title'] : ''; ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="category" class="form-label">التصنيف *</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">اختر التصنيف</option>
                                        <option value="موسيقى" <?php echo (isset($_POST['category']) && $_POST['category'] == 'موسيقى') ? 'selected' : ''; ?>>موسيقى</option>
                                        <option value="رياضة الكترونية" <?php echo (isset($_POST['category']) && $_POST['category'] == 'رياضة الكترونية') ? 'selected' : ''; ?>>رياضة الكترونية</option>
                                        <option value="ثقافة" <?php echo (isset($_POST['category']) && $_POST['category'] == 'ثقافة') ? 'selected' : ''; ?>>ثقافة</option>
                                        <option value="تعليم" <?php echo (isset($_POST['category']) && $_POST['category'] == 'تعليم') ? 'selected' : ''; ?>>تعليم</option>
                                        <option value="ترفيه" <?php echo (isset($_POST['category']) && $_POST['category'] == 'ترفيه') ? 'selected' : ''; ?>>ترفيه</option>
                                        <option value="تكنولوجيا" <?php echo (isset($_POST['category']) && $_POST['category'] == 'تكنولوجيا') ? 'selected' : ''; ?>>تكنولوجيا</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">وصف الفعالية *</label>
                                <textarea class="form-control" id="description" name="description" rows="5" required
                                          placeholder="اكتب وصفاً مفصلاً للفعالية..."><?php echo isset($_POST['description']) ? $_POST['description'] : ''; ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label">المكان *</label>
                                    <input type="text" class="form-control" id="location" name="location" required
                                           value="<?php echo isset($_POST['location']) ? $_POST['location'] : ''; ?>"
                                           placeholder="مثال: مسرح المدينة، مركز المؤتمرات...">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="event_date" class="form-label">تاريخ الفعالية *</label>
                                    <input type="date" class="form-control" id="event_date" name="event_date" required
                                           value="<?php echo isset($_POST['event_date']) ? $_POST['event_date'] : ''; ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">صورة الفعالية الرئيسية</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="form-text">يمكنك رفع صورة رئيسية للفعالية (JPG, PNG, GIF). الحجم الأقصى: 2MB</div>
                            </div>

                            <div class="mb-3">
                                <label for="additional_images" class="form-label">صور إضافية للفعالية</label>
                                <input type="file" class="form-control" id="additional_images" name="additional_images[]" accept="image/*" multiple>
                                <div class="form-text">يمكنك رفع صور إضافية للفعالية (JPG, PNG, GIF).</div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-right me-1"></i>إلغاء
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>حفظ الفعالية
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>