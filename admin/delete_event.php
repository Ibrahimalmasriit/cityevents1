<?php 
session_start();
require_once '../db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// التحقق من وجود معرف الفعالية
if ( ! isset($_GET['id']) ) { 
  $_SESSION['error'] = "Missing id"; 
  header('Location: dashboard.php'); 
  return; 
} 

// جلب بيانات الفعالية للتأكد من وجودها قبل الحذف
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = :xyz"); 
$stmt->execute(array(":xyz" => $_GET['id'])); 
$event = $stmt->fetch(PDO::FETCH_ASSOC); 
if ( $event === false ) { 
    $_SESSION['error'] = 'Bad value for event id'; 
    header( 'Location: dashboard.php' ) ; 
    return; 
} 

// معالجة الحذف
try {
    // حذف الصورة إذا كانت ليست الصورة الافتراضية
    if ($event["image"] !== 'img/event-default.jpg' && file_exists(__DIR__ . '/../' . $event['image'])) {
        @unlink(__DIR__ . '/../' . $event['image']);
    }
    
    // حذف الفعالية من قاعدة البيانات
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = :zip"); 
    $stmt->execute(array(':zip' => $_GET['id'])); 
    
    $_SESSION['success'] = 'Record deleted'; 
    header( 'Location: dashboard.php' ) ; 
    return;
} catch (PDOException $e) {
    $_SESSION['error'] = 'خطأ في حذف الفعالية: ' . $e->getMessage();
    header( 'Location: dashboard.php' ) ; 
    return;
}

?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حذف فعالية - دليل فعاليات المدينة</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/styles.css">
   
</head>

<body>
    <!-- قسم الهيرو  -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="../index.php">
                    <img src="../img/logo.png" alt="شعار دليل فعاليات المدينة" width="40" height="40" class="d-inline-block align-text-top me-2"> دليل فعاليات المدينة
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                       <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">لوحة التحكم</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">تسجيل الخروج</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container my-5">
        <h1 class="display-4 fw-bold text-danger">تأكيد الحذف</h1>
        <p class="lead">هل أنت متأكد من حذف الفعالية: **<?php echo htmlentities($event['title']); ?>**؟</p>
        
        <form method="post">
            <input type="hidden" name="id" value="<?php echo htmlentities($_GET['id']); ?>">
            <input type="submit" name="delete" value="حذف" class="btn btn-danger">
            <a href="dashboard.php" class="btn btn-secondary">إلغاء</a>
        </form>
    </main>

    <!--  الفوتر  -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">© 2025 دليل فعاليات المدينة. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>