<?php
// db.php - ملف الاتصال بقاعدة البيانات
$host = 'sql107.infinityfree.com';
$db   = 'if0_40203651_event';
$user = 'if0_40203651';
$pass = 'kN8P8Re2Zmq';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// دالة تأمين المدخلات
function secure_input($data) {
    $data = trim($data);
    $data = htmlspecialchars($data);
    return $data;
}
// دالة لترجمة التصنيفات للعرض فقط 
function displayCategory($category, $lang) {
    $categories_map = [
        'موسيقى' => ['ar' => 'موسيقى', 'en' => 'Music'],
        'رياضة الكترونية' => ['ar' => 'رياضة الكترونية', 'en' => 'E-Sports'],
        'ثقافة' => ['ar' => 'ثقافة', 'en' => 'Culture'],
        'تعليم' => ['ar' => 'تعليم', 'en' => 'Education'],
        'تكنولوجيا' => ['ar' => 'تكنولوجيا', 'en' => 'Technology'],
        'ترفيه' => ['ar' => 'ترفيه', 'en' => 'Entertainment']
    ];
    
    return $categories_map[$category][$lang] ?? $category;
}
?>