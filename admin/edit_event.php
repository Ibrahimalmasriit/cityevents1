<?php
session_start();
require_once '../db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// التحقق من وجود معرف الفعالية
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$event_id = intval($_GET['id']);
$errors = [];
$success = '';

// جلب بيانات الفعالية الحالية
try {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$event) {
        header('Location: dashboard.php');
        exit;
    }
} catch (PDOException $e) {
    die("خطأ في جلب بيانات الفعالية: " . $e->getMessage());
}

// معالجة تحديث الفعالية
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $event_date = trim($_POST['event_date']);
    $image = $event["image"]; // الاحتفاظ بالصورة الحالية
    $additional_images_str = $event["additional_images"]; // الاحتفاظ بالصور الإضافية الحالية

    // معالجة حذف الصور الإضافية الموجودة
    if (isset($_POST["removed_additional_images"]) && !empty($_POST["removed_additional_images"])) {
        $removed_images = explode(",", $_POST["removed_additional_images"]);
        $existing_images_array = explode(",", $additional_images_str);
        $updated_images_array = array_diff($existing_images_array, $removed_images);
        $additional_images_str = implode(",", $updated_images_array);

        foreach ($removed_images as $removed_img) {
            if (!empty(trim($removed_img)) && file_exists("../" . trim($removed_img))) {
                @unlink("../" . trim($removed_img));
            }
        }
    }

    // معالجة رفع الصور الإضافية الجديدة
    if (isset($_FILES["additional_images"]) && !empty($_FILES["additional_images"]["name"][0])) {
        $uploaded_additional_images = [];
        $total_additional_size = 0;
        $additional_max_size = 5 * 1024 * 1024; // 5MB for all additional images

        foreach ($_FILES["additional_images"]["name"] as $key => $name) {
            if ($_FILES["additional_images"]["error"][$key] === 0) {
                $total_additional_size += $_FILES["additional_images"]["size"][$key];
            }
        }

        if ($total_additional_size > $additional_max_size) {
            $errors[] = "الحجم الإجمالي للصور الإضافية يتجاوز الحد المسموح به (5MB)";
        } else {
            foreach ($_FILES["additional_images"]["name"] as $key => $name) {
                if ($_FILES["additional_images"]["error"][$key] === 0) {
                    $file_tmp = $_FILES["additional_images"]["tmp_name"][$key];
                    $file_type = $_FILES["additional_images"]["type"][$key];

                    $allowed_types = ["image/jpeg", "image/jpg", "image/png", "image/gif"];

                    if (in_array($file_type, $allowed_types)) {
                        $upload_dir = "../img/";
                        $file_name = time() . "_" . uniqid() . "_" . $name;
                        $file_path = $upload_dir . $file_name;

                        if (move_uploaded_file($file_tmp, $file_path)) {
                            $uploaded_additional_images[] = "img/" . $file_name;
                        } else {
                            $errors[] = "حدث خطأ أثناء رفع الصورة الإضافية: " . $name;
                        }
                    } else {
                        $errors[] = "نوع الملف غير مسموح به للصورة الإضافية: " . $name . ". المسموح: JPG, JPEG, PNG, GIF";
                    }
                }
            }
        }
        if (!empty($uploaded_additional_images)) {
            $additional_images_str = empty($additional_images_str) ? implode(",", $uploaded_additional_images) : $additional_images_str . "," . implode(",", $uploaded_additional_images);
        }
    }

    // التحقق من الحقول المطلوبة
    if (empty($title)) $errors[] = 'العنوان مطلوب';
    if (empty($description)) $errors[] = 'الوصف مطلوب';
    if (empty($category)) $errors[] = 'التصنيف مطلوب';
    if (empty($location)) $errors[] = 'المكان مطلوب';
    if (empty($event_date)) $errors[] = 'التاريخ مطلوب';

    // معالجة رفع الصورة الجديدة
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
                // حذف الصورة القديمة إذا كانت ليست الافتراضية
                if ($event['image'] !== 'img/event-default.jpg') {
                    @unlink('../' . $event['image']);
                }
            } else {
                $errors[] = 'حدث خطأ أثناء رفع الصورة';
            }
        } else {
            $errors[] = 'نوع الملف غير مسموح به. المسموح: JPG, JPEG, PNG, GIF';
        }
    }
}

    // إذا لا توجد أخطاء، تحديث الفعالية
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, category = ?, 
                                  location = ?, event_date = ?, image = ?, additional_images = ? 
                                  WHERE id = ?");
            $stmt->execute([$title, $description, $category, $location, $event_date, $image, $additional_images_str, $event_id]);
            
            header("Location: dashboard.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = 'خطأ في تحديث الفعالية: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الفعالية - لوحة التحكم</title>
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
                        <h5 class="mb-0"><i class="fas fa-edit me-2"></i>تعديل الفعالية</h5>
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

                        <!-- نموذج التعديل -->
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="title" class="form-label">عنوان الفعالية *</label>
                                    <input type="text" class="form-control" id="title" name="title" required
                                           value="<?php echo htmlspecialchars($event['title']); ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="category" class="form-label">التصنيف *</label>
                                    <select class="form-select" id="category" name="category" required>
                                        <option value="">اختر التصنيف</option>
                                        <option value="موسيقى" <?php echo ($event['category'] == 'موسيقى') ? 'selected' : ''; ?>>موسيقى</option>
                                        <option value="رياضة الكترونية" <?php echo ($event['category'] == 'رياضة الكترونية') ? 'selected' : ''; ?>>رياضة الكترونية</option>
                                        <option value="ثقافة" <?php echo ($event['category'] == 'ثقافة') ? 'selected' : ''; ?>>ثقافة</option>
                                        <option value="تعليم" <?php echo ($event['category'] == 'تعليم') ? 'selected' : ''; ?>>تعليم</option>
                                        <option value="ترفيه" <?php echo ($event['category'] == 'ترفيه') ? 'selected' : ''; ?>>ترفيه</option>
                                        <option value="تكنولوجيا" <?php echo ($event['category'] == 'تكنولوجيا') ? 'selected' : ''; ?>>تكنولوجيا</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">وصف الفعالية *</label>
                                <textarea class="form-control" id="description" name="description" rows="5" required
                                          placeholder="اكتب وصفاً مفصلاً للفعالية..."><?php echo htmlspecialchars($event['description']); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label">المكان *</label>
                                    <input type="text" class="form-control" id="location" name="location" required
                                           value="<?php echo htmlspecialchars($event['location']); ?>"
                                           placeholder="مثال: مسرح المدينة، مركز المؤتمرات...">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="event_date" class="form-label">تاريخ الفعالية *</label>
                                    <input type="date" class="form-control" id="event_date" name="event_date" required
                                           value="<?php echo $event['event_date']; ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">صورة الفعالية الرئيسية</label>
                                
                                <?php if (!empty($event['image']) && file_exists('../' . $event['image'])): ?>
                                    <div class="mb-2">
                                        <img src="../<?php echo $event['image']; ?>" 
                                             alt="الصورة الحالية" 
                                             style="max-width: 200px; max-height: 150px;"
                                             class="img-thumbnail">
                                        <div class="form-text">الصورة الحالية</div>
                                    </div>
                                <?php endif; ?>
                                
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="form-text">اختر صورة جديدة لتغيير الصورة الحالية (JPG, PNG, GIF). الحجم الأقصى: 2MB</div>
                            </div>

                            <div class="mb-3">
                                <label for="additional_images" class="form-label">صور إضافية للفعالية</label>
                                <input type="file" class="form-control" id="additional_images" name="additional_images[]" accept="image/*" multiple>
                                <div class="form-text">يمكنك رفع صور إضافية للفعالية (JPG, PNG, GIF).</div>
                                <?php if (!empty($event["additional_images"])): ?>
                                    <div class="mt-2">
                                        <h6>الصور الإضافية الحالية:</h6>
                                        <div class="d-flex flex-wrap">
                                            <?php foreach (explode(",", $event["additional_images"]) as $img_path): if (!empty(trim($img_path))): ?>
                                                <div class="position-relative me-2 mb-2">
                                                    <img src="../<?php echo htmlspecialchars(trim($img_path)); ?>" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 start-100 translate-middle rounded-circle remove-additional-image" data-image-path="<?php echo htmlspecialchars(trim($img_path)); ?>">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            <?php endif; endforeach; ?>
                                        </div>
                                        <input type="hidden" name="existing_additional_images" value="<?php echo htmlspecialchars($event["additional_images"]); ?>" id="existingAdditionalImages">
                                        <input type="hidden" name="removed_additional_images" id="removedAdditionalImages" value="">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-right me-1"></i>إلغاء
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>حفظ التعديلات
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".remove-additional-image").forEach(button => {
                button.addEventListener("click", function() {
                    const imagePath = this.dataset.imagePath;
                    let existingImagesInput = document.getElementById("existingAdditionalImages");
                    let existingImages = existingImagesInput.value.split(",").map(img => img.trim()).filter(img => img !== "");

                    const updatedImages = existingImages.filter(img => img !== imagePath);
                    existingImagesInput.value = updatedImages.join(",");

                    // Add the removed image path to a hidden input field
                    let removedImagesInput = document.getElementById("removedAdditionalImages");
                    let currentRemovedImages = removedImagesInput.value.split(",").map(img => img.trim()).filter(img => img !== "");
                    currentRemovedImages.push(imagePath);
                    removedImagesInput.value = currentRemovedImages.join(",");

                    // Optionally, visually remove the image from the display
                    this.closest(".position-relative").remove();
                });
            });
        });
    </script>
</body>
</html>