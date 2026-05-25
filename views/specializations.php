<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة التخصصات</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; }
        .form-group { margin-bottom: 15px; }
        input[type="text"] { padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { padding: 8px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-danger { background-color: #dc3545; color: white; text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: right; }
        th { background-color: #f8f9fa; }
        .back-btn { display: inline-block; margin-bottom: 15px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php?page=dashboard" class="back-btn">← العودة للوحة التحكم</a>
    <h2>إدارة التخصصات الطبية</h2>

    <form action="index.php?page=add-specialization" method="POST">
        <div class="form-group">
            <input type="text" name="name" placeholder="اسم التخصص الجديد" required>
            <button type="submit" class="btn">إضافة تخصص</button>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم التخصص</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($specializations)): ?>
                <tr>
                    <td colspan="3" style="text-align: center;">لا يوجد تخصصات مضافة حالياً.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($specializations as $spec): ?>
                    <tr>
                        <td><?php echo $spec['id']; ?></td>
                        <td><?php echo $spec['name']; ?></td>
                        <td>
                            <a href="index.php?page=delete-specialization&id=<?php echo $spec['id']; ?>" class="btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>