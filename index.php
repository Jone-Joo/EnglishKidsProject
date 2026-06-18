 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoStar Academy | Master English! 🌟</title>
    <style>
        /* 1. شاشة الهدية (Splash Screen) */
        #splash-screen {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            /* خلفية كرتونية هادئة */
            background: #fdfcf0 url('https://img.freepik.com/free-vector/colorful-hand-drawn-childish-background_23-2148476725.jpg') no-repeat center center;
            background-size: cover;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            z-index: 10000; transition: 0.8s ease-in-out;
        }

        /* شكل الهدية */
        .gift-box {
            width: 200px; height: 200px;
            background: url('https://cdn-icons-png.flaticon.com/512/3159/3159066.png') no-repeat center;
            background-size: contain;
            cursor: pointer;
            animation: shakeGift 1.5s infinite; /* حركة اهتزاز لجذب الطفل */
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));
        }

        @keyframes shakeGift {
            0%, 100% { transform: rotate(0deg) scale(1); }
            20% { transform: rotate(-10deg) scale(1.1); }
            40% { transform: rotate(10deg) scale(1.1); }
            60% { transform: rotate(-10deg) scale(1.1); }
            80% { transform: rotate(10deg) scale(1.1); }
        }

        .gift-hint {
            margin-top: 20px; font-size: 24px; color: #ff7043; font-weight: bold;
            background: rgba(255,255,255,0.8); padding: 10px 20px; border-radius: 20px;
            font-family: 'Comic Sans MS', cursive;
        }

        /* 2. تنسيق الموقع (المنيو الاحترافي الأصلي) */
        #main-site { display: none; opacity: 0; transition: 1s; }

        body {
            margin: 0; padding: 0;
            background: url('https://img.freepik.com/free-vector/hand-drawn-childish-background_23-2148483785.jpg') no-repeat center center fixed;
            background-size: cover; font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .top-navbar {
            background: linear-gradient(90deg, #ff7043, #fbc02d);
            height: 80px; display: flex; justify-content: space-between; align-items: center;
            padding: 0 30px; border-bottom: 5px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .sidebar {
            height: 100%; width: 0; position: fixed; z-index: 2000;
            top: 0; left: 0; background-color: rgba(44, 62, 80, 0.98);
            overflow-x: hidden; transition: 0.5s; padding-top: 60px;
        }
        .sidebar a {
            padding: 15px 25px; text-decoration: none; font-size: 18px; color: #ecf0f1;
            display: flex; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar a:hover { background: #ff7043; }
        .sidebar img { width: 35px; height: 35px; margin-right: 15px; background: white; border-radius: 5px; padding: 2px; }

        .welcome-card {
            background: rgba(255, 255, 255, 0.92); border-radius: 50px; border: 6px solid #ff7043;
            padding: 40px; text-align: center; max-width: 750px; margin: 120px auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .btn-main {
            background: #ff7043; color: white; padding: 15px 40px; border-radius: 50px;
            text-decoration: none; font-weight: bold; font-size: 22px; display: inline-block;
            box-shadow: 0 5px #d84315; transition: 0.3s;
        }
    </style>
</head>
<body>

    <div id="splash-screen">
        <h1 style="color: #2c3e50; margin-bottom: 30px; font-family: 'Comic Sans MS';">You have a surprise! 🎁</h1>
        <div class="gift-box" onclick="openGift()"></div>
        <p class="gift-hint">Click the gift to open!</p>
    </div>
 <div id="main-site">
        <div class="top-navbar">
            <span style="font-size:35px; cursor:pointer; color:white;" onclick="openNav()">☰ Menu</span>
            <div style="color:white; font-size:28px; font-weight:bold; text-shadow:2px 2px #d84315;">LingoStar Academy 🌟</div>
            <a href="profile.php" style="color:white; text-decoration:none; font-weight:bold;">👤 Profile</a>
        </div>

        <div id="mySidebar" class="sidebar">
            <a href="javascript:void(0)" onclick="closeNav()" style="font-size:35px; color:#ff7043; margin-bottom:20px;">&times; Close</a>
            <p style="color:#ffb74d; padding-left:20px; font-weight:bold;">EDUCATIONAL LEVELS</p>
            <a href="level1.php"><img src="https://cdn-icons-png.flaticon.com/512/3521/3521944.png"> Lv1: Alphabet Scouts</a>
            <a href="level2.php"><img src="https://cdn-icons-png.flaticon.com/512/3145/3145827.png"> Lv2: Word Builders</a>
            <a href="level3.php"><img src="https://cdn-icons-png.flaticon.com/512/3503/3503816.png"> Lv3: Sentence Pilots</a>
            <a href="level4.php"><img src="https://cdn-icons-png.flaticon.com/512/2855/2855513.png"> Lv4: Story Explorers</a>
            <a href="level5.php"><img src="https://cdn-icons-png.flaticon.com/512/1159/1159740.png"> Lv5: Voice Champions</a>
            <a href="level6.php"><img src="https://cdn-icons-png.flaticon.com/512/3112/3112946.png"> Lv6: Grand Masters 🏆</a>
            <p style="color:#ffb74d; padding-left:20px; font-weight:bold; margin-top:20px;">OTHERS</p>
            <a href="register.php">📝 Register Now</a>
            <a href="complaints.php">📩 Complaints Centre</a>
            <a href="admin_login.php">🛡️ Admin Dashboard</a>
        </div>

        <div class="welcome-card">
            <h1 style="font-size: 3.5rem; color: #2c3e50; margin: 0;">Hello, Little Star!</h1>
            <p style="font-size: 1.6rem; color: #ff7043; font-weight: bold; margin: 10px 0;">"Unlock Your Potential with LingoStar"</p>
            <br>
            <a href="register.php" class="btn-main">Start Adventure 🚀</a>
        </div>
    </div>

    <script>
        function playAudio(text) {
            window.speechSynthesis.cancel();
            let msg = new SpeechSynthesisUtterance(text);
            msg.lang = 'en-US';
            window.speechSynthesis.speak(msg);
        }

        // وظيفة فتح الهدية
        function openGift() {
            // تشغيل صوت "بوم" أو ترحيب
            playAudio("Surprise! Welcome, Super Star! Ready to learn English?");
            
            const splash = document.getElementById('splash-screen');
            const site = document.getElementById('main-site');
            
            // حركة اختفاء الشاشة
            splash.style.opacity = '0';
            splash.style.transform = 'scale(1.5)';
            
            setTimeout(() => {
                splash.style.display = 'none';
                site.style.display = 'block';
                setTimeout(() => { site.style.opacity = '1'; }, 50);
            }, 800);
        }

        function openNav() { document.getElementById("mySidebar").style.width = "300px"; }
        function closeNav() { document.getElementById("mySidebar").style.width = "0"; }
    </script>
</body>
</html>