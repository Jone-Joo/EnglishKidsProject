<?php 
include '../includes/db.php'; 
include '../includes/functions.php'; 

// التأكد إن اللي فاتح الصفحة هو الأدمن فقط
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("عذراً، هذه الصفحة مخصصة للإدارة فقط.");
}

$query = "SELECT id, full_name, email, stars_count FROM users WHERE role = 'student' ORDER BY stars_count DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>إدارة الطلاب - LingoStar 🛡️</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 15px; overflow: hidden; }
        th, td { padding: 15px; text-align: center; border-bottom: 1px solid #eee; }
        th { background-color: #ff7043; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .star-icon { color: #f1c40f; font-weight: bold; }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="card" style="max-width: 900px;">
            <h1>قائمة الأبطال (الطلاب) 👥</h1>
            <p>هنا يمكنك متابعة تقدم الأطفال وعدد النجوم التي حصلوا عليها.</p>
            
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>رصيد النجوم ⭐</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td class="star-icon"><?php echo $row['stars_count']; ?> ⭐</td>
                        <td>
                            <button style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer;">حذف</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <br>
            <a href="dashboard.php" class="btn-main" style="background: #2c3e50;">العودة للوحة التحكم</a>
        </div>
    </div>
</body>
</html>