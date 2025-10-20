<?php
session_start();
require_once '../db.php';

// إذا كان المستخدم مسجل دخول بالفعل، توجيهه للوحة التحكم


// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input_username = trim($_POST['username'] ?? '');
    $input_password = trim($_POST['password'] ?? '');
    
    // طريقة تسجيل دخول غير آمنة لأغراض الاختبار فقط
    if ($input_username === 'admin' && $input_password === 'admin') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = 1; // قيمة افتراضية للمعرف
        $_SESSION['admin_username'] = 'admin';
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            padding-top: 0 !important; /* لإزالة المساحة العلوية */
            margin: 0 !important;
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #198754, #146c43);
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            border: 1px solid var(--border-light);
        }
        
        /* التأكد من عدم وجود مسافات زائدة */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* تحسين التجاوب */
        @media (max-width: 576px) {
            .login-card {
                padding: 2rem 1.5rem;
                margin: 10px;
            }
            
            .login-container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="text-center mb-4">
                <img src="../img/logo.png" alt="شعار الدليل" width="80" height="80" class="mb-3 rounded">
                <h3 class="text-primary">تسجيل الدخول</h3>
                <p class="text-muted">لوحة تحكم دليل الفعاليات</p>
            </div>

            <?php if (isset($_SESSION['admin_logged_in'])): ?>
                <div class="alert alert-info text-center">أنت مسجل دخول بالفعل كمدير. يمكنك <a href="dashboard.php">الانتقال إلى لوحة التحكم</a> أو <a href="logout.php">تسجيل الخروج</a>.</div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">اسم المستخدم</label>
                    <input type="text" class="form-control" id="username" name="username" required 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">كلمة المرور</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-lg">تسجيل الدخول</button>
            </form>

            <div class="text-center mt-3">
                <small class="text-muted">بيانات الدخول الافتراضية: admin / admin</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>