 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LingoStar - Level 2: Magic Discovery 🌟</title>
    <style>
        body {
            margin: 0; padding: 0;
            background: #fdfcf0 url('https://img.freepik.com/free-vector/hand-drawn-childish-background_23-2148483785.jpg') no-repeat center center fixed;
            background-size: cover; font-family: 'Comic Sans MS', cursive;
        }

        .header-top {
            background-color: #4db6ac; 
            color: white; padding: 15px; text-align: center;
            font-size: 26px; font-weight: bold; border-bottom: 4px solid #fff;
            position: sticky; top: 0; z-index: 1000;
        }

        /* عداد النجوم الجديد */
        .star-counter {
            background: #ffecb3; padding: 10px 20px; border-radius: 20px;
            font-size: 20px; color: #ffa000; font-weight: bold;
            margin-top: 10px; display: inline-block; border: 2px solid #ffa000;
        }

        .container {
            display: flex; flex-direction: column; align-items: center;
            gap: 40px; padding: 40px 10px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            width: 85%; max-width: 600px;
            border-radius: 40px; border: 10px solid #ff8a65; 
            padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center; position: relative;
            overflow: hidden;
        }

        .top-info {
            display: flex; justify-content: space-around; align-items: center;
            margin-bottom: 20px;
        }

        .big-char { font-size: 90px; color: #1976d2; margin: 0; font-weight: bold; }
        .word-text { font-size: 65px; color: #333; margin: 0; font-weight: bold; }

        /* منطقة الصورة السحرية */
        .magic-box {
            position: relative; width: 220px; height: 220px; margin: 15px auto;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
        }

        .hidden-img {
            width: 200px; height: 200px; object-fit: contain;
            filter: blur(15px) grayscale(100%); transition: 0.5s ease;
            opacity: 0.3;
        }

        .revealed-img {
            filter: blur(0) grayscale(0); opacity: 1; transform: scale(1.1);
        }

        /* غطاء الصندوق (علامة استفهام) */
        .cover {
            position: absolute; font-size: 100px; color: #ff8a65;
            animation: bounce 2s infinite; z-index: 2;
        }

        button { cursor: pointer; border: none; font-weight: bold; transition: 0.2s; }
        
        .btn-listen { 
            padding: 10px 30px; border-radius: 25px;
            background: #ffb74d; color: #fff; font-size: 18px;
            box-shadow: 0 4px #fb8c00; margin: 5px;
        }

        .btn-record { 
            padding: 15px; border-radius: 35px;
            background: #4fc3f7; color: white; 
            width: 90%; font-size: 22px; margin-top: 15px;
            box-shadow: 0 5px #0288d1;
        }
        
        .recording { background: #ff5252 !important; animation: pulse 0.8s infinite; }
        
        .feedback { 
            height: 40px; margin-top: 15px; font-weight: bold; 
            font-size: 28px; color: #2e7d32; 
        }

        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.7; } 100% { opacity: 1; } }
    </style>
</head>
<body>

    <div class="header-top">
        🌈 LEVEL 2: SOUNDS & WORDS 🌈<br>
        <div class="star-counter">⭐ Stars: <span id="star-total">0</span></div>
    </div>

    <div class="container">
        <?php
        $data = [
            "A" => ["Apple", "https://cdn-icons-png.flaticon.com/512/415/415733.png"],
 "B" => ["Ball", "https://cdn-icons-png.flaticon.com/512/2965/2965306.png"],
            "C" => ["Cat", "https://cdn-icons-png.flaticon.com/512/616/616430.png"],
            "D" => ["Dog", "https://cdn-icons-png.flaticon.com/512/616/616408.png"],
            "E" => ["Egg", "https://cdn-icons-png.flaticon.com/512/3037/3037042.png"],
            "F" => ["Fish", "https://cdn-icons-png.flaticon.com/512/2275/2275066.png"],
            "G" => ["Goat", "https://cdn-icons-png.flaticon.com/512/1996/1996161.png"],
            "H" => ["Hen", "https://cdn-icons-png.flaticon.com/512/1996/1996071.png"],
            "I" => ["Ice cream", "https://cdn-icons-png.flaticon.com/512/938/938063.png"],
            "J" => ["Jam", "https://cdn-icons-png.flaticon.com/512/3076/3076113.png"],
            "K" => ["Kite", "https://cdn-icons-png.flaticon.com/512/3133/3133180.png"],
            "L" => ["Lion", "https://cdn-icons-png.flaticon.com/512/616/616412.png"],
            "M" => ["Monkey", "https://cdn-icons-png.flaticon.com/512/616/616414.png"],
            "N" => ["Net", "https://cdn-icons-png.flaticon.com/512/2913/2913506.png"],
            "O" => ["Orange", "https://cdn-icons-png.flaticon.com/512/1415/1415442.png"],
            "P" => ["Pen", "https://cdn-icons-png.flaticon.com/512/583/583416.png"],
            "Q" => ["Queen", "https://cdn-icons-png.flaticon.com/512/2550/2550186.png"],
            "R" => ["Rabbit", "https://cdn-icons-png.flaticon.com/512/616/616421.png"],
            "S" => ["Sun", "https://cdn-icons-png.flaticon.com/512/4814/4814268.png"],
            "T" => ["Tree", "https://cdn-icons-png.flaticon.com/512/489/489969.png"],
            "U" => ["Umbrella", "https://cdn-icons-png.flaticon.com/512/2855/2855513.png"],
            "V" => ["Van", "https://cdn-icons-png.flaticon.com/512/1700/1700983.png"],
            "W" => ["Watch", "https://cdn-icons-png.flaticon.com/512/3252/3252562.png"],
            "X" => ["Xylophone", "https://cdn-icons-png.flaticon.com/512/5551/5551465.png"],
            "Y" => ["Yo-yo", "https://cdn-icons-png.flaticon.com/512/3067/3067448.png"],
            "Z" => ["Zebra", "https://cdn-icons-png.flaticon.com/512/2395/2395171.png"]
        ];

        foreach ($data as $char => $info) {
            $word = $info[0]; $img = $info[1];
            echo "
            <div class='card'>
                <div class='top-info'>
                    <div>
                        <p class='big-char'>$char</p>
                        <button class='btn-listen' onclick='playVoice(\"$char\")'>🔊 Listen</button>
                    </div>
                    <div style='font-size: 40px; color:#ff8a65;'>➔</div>
                    <div>
                        <p class='word-text'>$word</p>
                        <button class='btn-listen' onclick='playVoice(\"$word\")'>🔊 Listen</button>
                    </div>
                </div>
                
                <div class='magic-box' onclick='revealImage(\"img-$char\", \"cover-$char\")'>
                    <div id='cover-$char' class='cover'>🎁</div>
                    <img id='img-$char' src='$img' class='hidden-img' alt='$word'>
                </div>

                <button class='btn-record' onclick='startMic(\"$word\", \"res-$char\", \"img-$char\", \"cover-$char\", this)'>🎤 Speak: $word</button>
                <div id='res-$char' class='feedback'></div>
            </div>";
        }
        ?>
    </div>

    <script>
        let stars = 0;

        function playVoice(text) {
            window.speechSynthesis.cancel();
            let msg = new SpeechSynthesisUtterance(text);
            msg.lang = 'en-US';
            msg.rate = 0.8;
            window.speechSynthesis.speak(msg);
        }

        function revealImage(imgId, coverId) {
            const img = document.getElementById(imgId);
            const cover = document.getElementById(coverId);
            img.classList.add('revealed-img');
            cover.style.display = 'none';
        }
 function startMic(target, resId, imgId, coverId, btn) {
            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRec) return alert("Please use Chrome!");

            const rec = new SpeechRec();
            rec.lang = 'en-US';
            const resDiv = document.getElementById(resId);

            rec.onstart = () => {
                btn.classList.add('recording');
                btn.innerHTML = "🎙️ I'm Listening...";
                resDiv.innerHTML = "";
            };

            rec.onresult = (e) => {
                const result = e.results[0][0].transcript.toLowerCase().trim();
                btn.classList.remove('recording');
                btn.innerHTML = "🎤 Speak: " + target;

                if (result.includes(target.toLowerCase())) {
                    resDiv.innerHTML = "🌟 Amazing! +1 Star";
                    revealImage(imgId, coverId); // الصورة تظهر أوتوماتيك لما ينطق صح
                    stars++;
                    document.getElementById('star-total').innerText = stars;
                    playVoice("Excellent! You are a superstar!");
                } else {
                    resDiv.innerHTML = "<span style='color:#d32f2f'>❌ Try again!</span>";
                    playVoice("Don't give up, try again");
                }
            };

            rec.onerror = () => {
                btn.classList.remove('recording');
                resDiv.innerHTML = "⚠️ Try again!";
            };
            rec.start();
        }
    </script>
</body>
</html>