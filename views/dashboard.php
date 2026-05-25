<?php


require_once __DIR__ . '/../core/Auth.php';

if (!Auth::check()) {
    header("Location: index.php?page=login");
    exit();
}

$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'المستخدم';
$userRole = Auth::role();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - ClinicDesk</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #343a40; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-right: 15px; }
        .container { padding: 20px; }
        .welcome-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .menu-links { margin-top: 20px; }
        .menu-links a { display: inline-block; padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; margin-left: 10px; }
        .menu-links a.logout { background-color: #dc3545; }
    </style>
</head>
<body>

<div class="navbar">
    <div>أهلاً بك، <?php echo $userName; ?> (بصلاحية: <?php echo $userRole; ?>)</div>
    <div>
        <a href="index.php?page=dashboard">الرئيسية</a>
        <a href="index.php?page=logout" style="color: #ffc107;">تسجيل الخروج</a>
    </div>
</div>

<div class="container">
    <div class="welcome-box">
        <h2>مرحباً بك في نظام ClinicDesk لإدارة العيادات</h2>
        <p>من هنا يمكنك إدارة المواعيد والتخصصات حسب الصلاحيات المتاحة لك.</p>
        
        <div class="menu-links">
            <?php if ($userRole === 'admin'): ?>
                <a href="index.php?page=specializations">إدارة التخصصات والعيادات</a>
            <?php endif; ?>
            
            <?php if ($userRole === 'admin' || $userRole === 'doctor'): ?>
                <a href="index.php?page=appointments">عرض المواعيد</a>
            <?php endif; ?>
            
            <a href="index.php?page=logout" class="logout">خروج</a>
        </div>
    </div>
</div>

</body>
</html>