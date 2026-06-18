<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>إضافة محتوى - LingoStar</title>
</head>
<body>
    <div class="overlay">
        <div class="card">
            <h2>إضافة درس جديد 📚</h2>
            <form action="save_process.php" method="POST">
                <select name="lvl" class="btn-main" style="background:white; color:black; width:90%; margin-bottom:10px;">
                    <option value="1">Level 1 (حروف)</option>
                    <option value="2">Level 2 (كلمات)</option>
                    <option value="3">Level 3 (جمل)</option>
                    <option value="4">Level 4 (جمل طويلة)</option>
                    <option value="5">Level 5 (روايات)</option>
                </select>
                <input type="text" name="title" placeholder="عنوان الدرس (مثلاً: Letter A)" style="width:85%; padding:10px; margin:5px;" required>
                <input type="text" name="en_text" placeholder="النص الإنجليزي (للنطق)" style="width:85%; padding:10px; margin:5px;" required>
                <input type="text" name="img_url" placeholder="رابط الصورة (URL)" style="width:85%; padding:10px; margin:5px;">
                <textarea name="ar_text" placeholder="الترجمة العربية (اختياري لليفل 5)" style="width:85%; height:80px; padding:10px; margin:5px;"></textarea>
                <br>
                <button type="submit" class="btn-main">حفظ في قاعدة البيانات ✅</button>
            </form>
            <br>
            <a href="dashboard.php">العودة للوحة التحكم</a>
        </div>
    </div>
</body>
</html>