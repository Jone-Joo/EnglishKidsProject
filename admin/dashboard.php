<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>لوحة التحكم - LingoStar</title>
</head>
<body>
    <div class="overlay">
        <div class="card">
            <h1>أهلاً يا أدمن علا 🛡️</h1>
            <p>من هنا تقدري تتحكمي في كل محتوى الأكاديمية</p>
            <hr>
            <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
                <a href="add_lesson.php" class="btn-main">➕ إضافة درس جديد</a>
                <a href="manage_students.php" class="btn-main" style="background:#4db8ff;">👥 متابعة الطلاب</a>
                <a href="../index.php" class="btn-main" style="background:#666;">🏠 العودة للموقع</a>
            </div>
        </div>
    </div>
</body>
</html>