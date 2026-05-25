<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المواعيد</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: right; }
        th { background-color: #f8f9fa; }
        .status { padding: 4px 8px; border-radius: 4px; font-size: 13px; color: white; }
        .status-pending { background-color: #ffc107; color: #212529; }
        .status-completed { background-color: #28a745; }
        .status-canceled { background-color: #dc3545; }
        .action-btn { text-decoration: none; padding: 4px 8px; border-radius: 4px; font-size: 12px; color: white; margin-left: 5px; }
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .back-btn { display: inline-block; margin-bottom: 15px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php?page=dashboard" class="back-btn">← العودة للوحة التحكم</a>
    <h2>إدارة مواعيد المرضى</h2>

    <table>
        <thead>
            <tr>
                <th>رقم الموعد</th>
                <th>اسم المريض</th>
                <th>التاريخ والوقت</th>
                <th>الحالة</th>
                <th>تغيير الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($appointments)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">لا يوجد مواعيد محجوزة.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($appointments as $app): ?>
                    <tr>
                        <td><?php echo $app['id']; ?></td>
                        <td><?php echo $app['patient_name']; ?></td>
                        <td><?php echo $app['appointment_date']; ?></td>
                        <td>
                            <span class="status status-<?php echo $app['status']; ?>">
                                <?php 
                                    if($app['status'] == 'pending') echo 'قيد الانتظار';
                                    if($app['status'] == 'completed') echo 'مكتمل';
                                    if($app['status'] == 'canceled') echo 'ملغي';
                                ?>
                            </span>
                        </td>
                        <td>
                            <a href="index.php?page=update-appointment&id=<?php echo $app['id']; ?>&status=completed" class="action-btn btn-success">اعتماد</a>
                            <a href="index.php?page=update-appointment&id=<?php echo $app['id']; ?>&status=canceled" class="action-btn btn-danger">إلغاء</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>