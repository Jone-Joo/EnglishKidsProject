<?php include 'includes/db.php'; include 'includes/functions.php'; 
$lvl = $_GET['level'];
$res = mysqli_query($conn, "SELECT * FROM lessons WHERE level_num = $lvl LIMIT 1");
$row = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>LingoStar - المستوى <?php echo $lvl; ?></title>
</head>
<body>
    <div class="overlay">
        <div class="card">
            <h2>المستوى: <?php echo $lvl; ?></h2>
            <img src="<?php echo $row['image_url']; ?>" width="180" style="margin-bottom:20px;">
            
            <h1 id="targetText" style="font-size:3.5rem; color:#2c3e50; direction:ltr;"><?php echo $row['english_text']; ?></h1>
            
            <div style="margin:20px;">
                <button onclick="speakText()" class="btn-main" style="background:#4db8ff;">▶️ تشغيل النطق</button>
                <button onclick="stopText()" class="btn-main" style="background:#e91e63;">⏹️ إيقاف</button>
            </div>

            <hr style="border:1px dashed #ddd; margin:30px;">

            <div id="feedback" style="font-size:1.3rem; font-weight:bold; color:#666; margin-bottom:15px;">
                اضغطي على المايك وقولي: "<?php echo $row['english_text']; ?>"
            </div>

            <button id="micBtn" onclick="recordAndCheck()" style="width:100px; height:100px; border-radius:50%; border:none; background:#ff7043; cursor:pointer; box-shadow: 0 6px #d84315;">
                <img src="https://cdn-icons-png.flaticon.com/512/708/708816.png" width="50">
            </button>
        </div>
    </div>

    <script>
        // 1. وظيفة تشغيل النطق الأصلي
        let synth = window.speechSynthesis;
        let utterance;

        function speakText() {
            synth.cancel(); // وقف أي صوت شغال الأول
            utterance = new SpeechSynthesisUtterance("<?php echo $row['english_text']; ?>");
            utterance.lang = 'en-US';
            utterance.rate = 0.8; // سرعة هادية للتعلم
            synth.speak(utterance);
        }

        // 2. وظيفة إيقاف الصوت فوراً
        function stopText() {
            synth.cancel();
        }

        // 3. وظيفة التسجيل والرد الآلي (صح/غلط)
        function recordAndCheck() {
            const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
            recognition.lang = 'en-US';
            const feedback = document.getElementById('feedback');
            const target = "<?php echo $row['english_text']; ?>".toLowerCase();

            recognition.onstart = () => {
                feedback.innerHTML = "🎙️ أنا أسمعك الآن يا علا... تكلمي!";
                feedback.style.color = "#ff7043";
            };

            recognition.onresult = (event) => {
                const speechToText = event.results[0][0].transcript.toLowerCase();
                
                // الرد الآلي
                if (speechToText.includes(target)) {
                    feedback.innerHTML = "✅ شطورة! نطقك صحيح: (" + speechToText + ")";
                    feedback.style.color = "green";
                    // هنا ممكن نبعث طلب لملف update_stars.php يزود النجوم في القاعدة
                } else {
                    feedback.innerHTML = "❌ حاولي تاني! أنتي قلتي: (" + speechToText + ")";
                    feedback.style.color = "red";
                }
            };

            recognition.onerror = () => {
                feedback.innerHTML = "⚠️ عذراً، لم أسمعك جيداً. حاولي مرة أخرى.";
            };

            recognition.start();
        }
    </script>
</body>
</html>