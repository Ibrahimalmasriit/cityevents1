<?php 
session_start();
require_once '../db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// جلب جميع الفعاليات من قاعدة البيانات
try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "خطأ في جلب البيانات: " . $e->getMessage();
    $events = [];
}

// نمط فلاش
if ( isset($_SESSION['error']) ) { 
    echo '<p style="color:red">'.$_SESSION['error']."</p>\n"; 
    unset($_SESSION['error']); 
} 
if ( isset($_SESSION['success']) ) { 
    echo '<p style="color:green">'.$_SESSION['success']."</p>\n"; 
    unset($_SESSION['success']); 
} 

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - دليل الفعاليات</title>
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
                <span class="navbar-text me-3">
                    مرحباً، <?php echo $_SESSION['admin_username'] ?? 'مدير'; ?>
                </span>

                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>تسجيل الخروج
                </a>
            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <div class="container mt-4">
        <!-- رسائل النجاح/الخطأ -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- رأس لوحة التحكم -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">إدارة الفعاليات</h2>
            <a href="add_event.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>إضافة فعالية جديدة
            </a>
        </div>

        <!-- جدول الفعاليات -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>قائمة الفعاليات</h5>
            </div>
            <div class="card-body">
                <?php if (empty($events)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد فعاليات مضافة بعد</p>
                        <a href="add_event.php" class="btn btn-primary">إضافة أول فعالية</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الصورة</th>
                                    <th>العنوان</th>
                                    <th>التصنيف</th>
                                    <th>التاريخ</th>
                                    <th>المكان</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($events as $index => $event): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <?php if (!empty($event['image'])): ?>
                                            <img src="../<?php echo htmlspecialchars($event['image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($event['title']); ?>" 
                                                 style="width: 60px; height: 60px; object-fit: cover;" 
                                                 class="rounded">
                                        <?php else: ?>
                                            <span class="text-muted">لا توجد صورة</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($event['title']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                                    <td><?php echo htmlspecialchars($event['location']); ?></td>
                                    <td>
                                        <a href="edit_event.php?id=<?php echo $event['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                           <i class="fas fa-edit me-1"></i>تعديل
                                        </a>
                                        <a href="delete_event.php?id=<?php echo $event['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('هل أنت متأكد من حذف هذه الفعالية؟')">
                                           <i class="fas fa-trash me-1"></i>حذف
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
