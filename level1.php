 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoStar - Level 1: Magic Alphabet 🌟</title>
    <style>
        body {
            margin: 0; padding: 0;
            background: #fdfcf0 url('https://img.freepik.com/free-vector/hand-drawn-childish-background_23-2148483785.jpg') no-repeat center center fixed;
            background-size: cover; font-family: 'Comic Sans MS', cursive;
        }

        .header-top {
            background: linear-gradient(90deg, #64b5f6, #4dd0e1);
            color: white; padding: 20px; text-align: center;
            font-size: 30px; font-weight: bold; border-bottom: 6px solid #fff;
            position: sticky; top: 0; z-index: 1000;
        }

        /* شريط التقدم الجديد */
        .progress-container {
            background: rgba(255, 255, 255, 0.8); width: 100%; padding: 10px 0;
            text-align: center; border-bottom: 3px dashed #64b5f6;
        }
        .star-box { font-size: 24px; color: #ffa726; font-weight: bold; }

        .container { display: flex; flex-direction: column; align-items: center; gap: 40px; padding: 30px 10px; }

        .card {
            background: rgba(255, 255, 255, 0.96);
            width: 90%; max-width: 850px;
            border-radius: 60px; border: 12px solid #64b5f6;
            padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            text-align: center; transition: 0.3s;
        }

        .letters-row { display: flex; justify-content: space-around; align-items: center; gap: 30px; }

        .box-letter {
            background: #fff; border: 6px dashed #ffb74d;
            border-radius: 50px; width: 320px; padding: 30px;
            box-shadow: inset 0 0 15px rgba(0,0,0,0.05);
            transition: 0.4s ease;
        }

        /* أنيميشن للحروف */
        .txt-main { font-size: 180px; color: #1976d2; margin: 0; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .txt-sub { font-size: 140px; color: #ff7043; margin: 0; font-weight: bold; cursor: pointer; transition: 0.3s; }

        /* تأثير النجاح الذهبي */
        .correct-answer { color: #ffd700 !important; text-shadow: 0 0 20px #ffb300; transform: scale(1.1); }

        .btn-group { display: flex; flex-direction: column; gap: 15px; margin-top: 25px; }

        button { padding: 18px; border-radius: 40px; border: none; font-weight: bold; font-size: 22px; cursor: pointer; transition: 0.3s; }
        .btn-listen { background: #ffb74d; color: #5d4037; box-shadow: 0 6px #ffa726; }
        .btn-record { background: #4fc3f7; color: white; box-shadow: 0 6px #29b6f6; }
        
        .recording { background: #ff5252 !important; animation: pulse 1s infinite; box-shadow: none; }
        .feedback { height: 45px; margin-top: 20px; font-weight: bold; font-size: 28px; }

        @keyframes pulse { 50% { transform: scale(1.05); } }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        .dance { animation: bounce 0.5s ease; }

        .alphabet-list-footer {
            background: rgba(255, 255, 255, 0.9); width: 80%; max-width: 500px;
            margin: 40px 0; border-radius: 40px; border: 8px solid #4dd0e1; padding: 30px; text-align: center;
        }
        .footer-title { font-size: 30px; color: #1976d2; margin-bottom: 20px; border-bottom: 2px solid #ddd; }
        .letter-row-simple { font-size: 50px; font-weight: bold; padding: 10px; border-bottom: 1px solid #eee; color: #333; }
    </style>
</head>
<body>

    <div class="header-top">🌈 LEVEL 1: SOUNDS & LETTERS 🌈</div>
    
    <div class="progress-container">
        <div class="star-box">⭐ Letters Mastered: <span id="star-count">0</span> / 26</div>
    </div>
 <div class="container">
        <?php
        $alphabet = range('A', 'Z');
        foreach ($alphabet as $char) {
            $sml = strtolower($char);
            echo "
            <div class='card' id='card-$char'>
                <div class='letters-row'>
                    <div class='box-letter' id='box-$char'>
                        <p class='txt-main' id='txt-$char' onclick='playVoice(\"$char\", \"txt-$char\")'>$char</p>
                        <div class='btn-group'>
                            <button class='btn-listen' onclick='playVoice(\"$char\", \"txt-$char\")'>🔊 Listen</button>
                            <button class='btn-record' onclick='startMic(\"$char\", \"res-$char\", \"txt-$char\", this)'>🎤 Record $char</button>
                        </div>
                    </div>
                    <div class='box-letter' id='box-$sml'>
                        <p class='txt-sub' id='txt-$sml' onclick='playVoice(\"$sml\", \"txt-$sml\")'>$sml</p>
                        <div class='btn-group'>
                            <button class='btn-listen' onclick='playVoice(\"$sml\", \"txt-$sml\")'>🔊 Listen</button>
                            <button class='btn-record' onclick='startMic(\"$sml\", \"res-$sml\", \"txt-$sml\", this)'>🎤 Record $sml</button>
                        </div>
                    </div>
                </div>
                <div id='res-$char' class='feedback'></div>
                <div id='res-$sml' class='feedback'></div>
            </div>";
        }
        ?>

        <div class="alphabet-list-footer">
            <div class="footer-title">📖 ABC Mastery List</div>
            <?php foreach ($alphabet as $letter) echo "<div class='letter-row-simple'>$letter <span>" . strtolower($letter) . "</span></div>"; ?>
        </div>
    </div>

    <script>
        let score = 0;
        const finishedLetters = new Set();
        const cheers = ["Excellent!", "Super Star!", "You are a Hero!", "Amazing Job!", "Perfect!"];

        function playVoice(text, elementId) {
            window.speechSynthesis.cancel();
            let msg = new SpeechSynthesisUtterance(text);
            msg.lang = 'en-US';
            msg.rate = 0.8;
            
            // حركة الحرف عند النطق
            const el = document.getElementById(elementId);
            el.classList.add('dance');
            setTimeout(() => el.classList.remove('dance'), 500);
            
            window.speechSynthesis.speak(msg);
        }

        function startMic(target, resId, txtId, btn) {
            const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SpeechRec) return alert("Please use Chrome!");

            const rec = new SpeechRec();
            rec.lang = 'en-US';
            const resDiv = document.getElementById(resId);
            const txtEl = document.getElementById(txtId);

            rec.onstart = () => {
                btn.classList.add('recording');
                btn.innerHTML = "🎙 Listening...";
                resDiv.innerHTML = "<span style='color:blue;'>Go ahead!</span>";
            };

            rec.onresult = (e) => {
                const result = e.results[0][0].transcript.toUpperCase().trim();
                btn.classList.remove('recording');
                btn.innerHTML = "🎤 Record " + target;

                if (result.includes(target.toUpperCase()) || result === target.toUpperCase()) {
                    const randomCheer = cheers[Math.floor(Math.random() * cheers.length)];
                    resDiv.innerHTML = "<span style='color:#4caf50;'>🌟 " + randomCheer + "</span>";
                    
                    // تحويل الحرف للذهبي كجائزة
                    txtEl.classList.add('correct-answer');
                    playVoice(randomCheer, txtId);
 // تحديث سكور النجوم
                    if (!finishedLetters.has(target.toUpperCase())) {
                        finishedLetters.add(target.toUpperCase());
                        score++;
                        document.getElementById('star-count').innerText = score;
                    }
                } else {
                    resDiv.innerHTML = "<span style='color:#f44336;'>❌ Try again!</span>";
                    playVoice("Try again");
                }
            };

            rec.onerror = () => {
                btn.classList.remove('recording');
                resDiv.innerHTML = "⚠️ Check mic!";
            };
            rec.start();
        }
    </script>
</body>
</html>