 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoStar - Level 4 Final 🌟</title>
    <style>
        body {
            margin: 0; padding: 0;
            background: #fdfcf0; /* لون خلفية ثابت في حال اختفاء صورة الإنترنت */
            background-image: url('https://img.freepik.com/free-vector/hand-drawn-childish-background_23-2148483785.jpg');
            background-repeat: no-repeat; background-attachment: fixed; background-size: cover;
            font-family: 'Comic Sans MS', cursive;
        }

        .header-top {
            background: linear-gradient(90deg, #64b5f6, #4dd0e1);
            color: white; padding: 25px; text-align: center;
            font-size: 32px; font-weight: bold; border-bottom: 6px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .container { display: flex; flex-direction: column; align-items: center; padding: 40px 10px; }

        .card {
            background: rgba(255, 255, 255, 0.96);
            width: 95%; max-width: 750px;
            border-radius: 60px; border: 12px solid #64b5f6;
            padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            text-align: center; min-height: 500px;
        }

        /* قائمة المستويات تحت بعضها */
        .levels-grid { 
            display: grid; grid-template-columns: 1fr; /* جعلها عمود واحد تحت بعض */
            gap: 15px; width: 100%; max-height: 500px; overflow-y: auto; padding-right: 10px;
        }
        .lvl-btn { 
            background: #ffb74d; color: white; border: 4px solid #fff; 
            padding: 20px; border-radius: 30px; font-size: 26px; font-weight: bold; 
            cursor: pointer; box-shadow: 0 6px #ffa726; transition: 0.3s;
        }
        .lvl-btn:hover { background: #ffa726; transform: translateY(-3px); }

        /* منطقة التحدي */
        #game-view { display: none; }
        .img-box { font-size: 200px; margin: 20px 0; min-height: 250px; }
        
        .choices-stack { display: flex; flex-direction: column; gap: 15px; margin-top: 25px; width: 100%; align-items: center; }
        .word-choice {
            background: #4fc3f7; color: white; border: 5px solid #fff;
            border-radius: 25px; width: 90%; padding: 22px; font-size: 38px;
            font-weight: bold; cursor: pointer; box-shadow: 0 8px #0288d1;
        }

        .tools { display: flex; gap: 15px; justify-content: center; margin-bottom: 25px; }
        .tool-btn { padding: 15px 30px; border-radius: 20px; border: none; color: white; font-weight: bold; cursor: pointer; font-size: 20px; }
        
        .feedback { font-size: 35px; font-weight: bold; margin-top: 25px; min-height: 50px; }
        .recording { background: #ff5252 !important; animation: pulse 1s infinite; }
        @keyframes pulse { 50% { opacity: 0.7; } }

        /* سكرول بار للمستويات */
        ::-webkit-scrollbar { width: 12px; }
        ::-webkit-scrollbar-thumb { background: #64b5f6; border-radius: 10px; }
    </style>
</head>
<body>

    <div class="header-top" id="header-txt">🌈 LEVEL 4: CHOOSE & SPEAK 🌈</div>

<div class="container">
    <div class="card">
        <div id="menu-view" class="levels-grid">
            <?php
            foreach (range('A', 'Z') as $L) {
                echo "<button class='lvl-btn' onclick='startChallenge(\"$L\")'>🌟 Level $L Challenge 🌟</button>";
            }
            ?>
        </div>

        <div id="game-view">
            <div class="tools">
                <button class="tool-btn" style="background:#ffb74d" onclick="playVoice(correctWord)">🔊 Hear</button>
                <button class="tool-btn" style="background:#ff5252" id="mic-btn" onclick="toggleMic()">🎤 Record</button>
                 <button class="tool-btn" style="background:#90a4ae" onclick="location.reload()">⬅ Back</button>
            </div>
            
            <div id="img-display" class="img-box"></div>
            
            <div class="choices-stack" id="choices-box"></div>
            
            <div id="feedback" class="feedback"></div>
        </div>
    </div>
</div>

<script>
    // الداتا متخزنة هنا عشان ماتضيعش أبداً
    const dataAZ = {
        'A': [{n:'APPLE', i:'🍎'}, {n:'ANT', i:'🐜'}, {n:'ARM', i:'💪'}],
        'B': [{n:'BALL', i:'⚽'}, {n:'BEE', i:'🐝'}, {n:'BOOK', i:'📖'}],
        'C': [{n:'CAT', i:'🐱'}, {n:'CAR', i:'🚗'}, {n:'CAKE', i:'🍰'}],
        'D': [{n:'DOG', i:'🐶'}, {n:'DUCK', i:'🦆'}, {n:'DOOR', i:'🚪'}],
        'E': [{n:'EGG', i:'🥚'}, {n:'EAR', i:'👂'}, {n:'EYE', i:'👁️'}],
        'F': [{n:'FISH', i:'🐟'}, {n:'FAN', i:'🌬️'}, {n:'FOX', i:'🦊'}],
        'G': [{n:'GOAT', i:'🐐'}, {n:'GIRL', i:'👧'}, {n:'GRAPE', i:'🍇'}],
        'H': [{n:'HAT', i:'🎩'}, {n:'HEN', i:'🐔'}, {n:'HAND', i:'✋'}],
        'I': [{n:'ICE', i:'🧊'}, {n:'INK', i:'✒️'}, {n:'IGLOO', i:'🏠'}],
        'J': [{n:'JAM', i:'🍯'}, {n:'JET', i:'✈️'}, {n:'JAR', i:'🫙'}],
        'K': [{n:'KITE', i:'🪁'}, {n:'KEY', i:'🔑'}, {n:'KING', i:'👑'}],
        'L': [{n:'LION', i:'🦁'}, {n:'LAMP', i:'💡'}, {n:'LEAF', i:'🍃'}],
        'M': [{n:'MOON', i:'🌙'}, {n:'MONKEY', i:'🐒'}, {n:'MOUSE', i:'🖱️'}],
        'N': [{n:'NET', i:'🕸️'}, {n:'NOSE', i:'👃'}, {n:'NUT', i:'🥜'}],
        'O': [{n:'ORANGE', i:'🍊'}, {n:'OWL', i:'🦉'}, {n:'OCTOPUS', i:'🐙'}],
        'P': [{n:'PEN', i:'🖊️'}, {n:'PIG', i:'🐷'}, {n:'PLANE', i:'✈️'}],
        'Q': [{n:'QUEEN', i:'👸'}, {n:'QUIET', i:'🤫'}, {n:'QUILT', i:'🧵'}],
        'R': [{n:'RABBIT', i:'🐰'}, {n:'RING', i:'💍'}, {n:'RAIN', i:'🌧️'}],
        'S': [{n:'SUN', i:'☀️'}, {n:'STAR', i:'⭐'}, {n:'SNAKE', i:'🐍'}],
        'T': [{n:'TREE', i:'🌳'}, {n:'TIGER', i:'🐯'}, {n:'TRAIN', i:'🚂'}],
        'U': [{n:'UMBRELLA', i:'☂️'}, {n:'UP', i:'⬆️'}, {n:'UNCLE', i:'👨'}],
        'V': [{n:'VAN', i:'🚐'}, {n:'VASE', i:'🏺'}, {n:'VEST', i:'🎽'}],
        'W': [{n:'WATCH', i:'⌚'}, {n:'WIND', i:'💨'}, {n:'WATER', i:'💧'}],
        'X': [{n:'XYLOPHONE', i:'🎹'}, {n:'X-RAY', i:'🩻'}, {n:'BOX', i:'📦'}],
        'Y': [{n:'YO-YO', i:'🪀'}, {n:'YELLOW', i:'💛'}, {n:'YACHT', i:'⛵'}],
        'Z': [{n:'ZEBRA', i:'🦓'}, {n:'ZOO', i:'🦁'}, {n:'ZERO', i:'0️⃣'}]
    };

    let correctWord = "";
    let isRec = false;

    function playVoice(text) {
        window.speechSynthesis.cancel();
        let msg = new SpeechSynthesisUtterance(text);
        msg.lang = 'en-US';
        window.speechSynthesis.speak(msg);
    }

    function startChallenge(letter) {
        document.getElementById('menu-view').style.display = 'none';
        document.getElementById('game-view').style.display = 'block';
        document.getElementById('header-txt').innerText = "CHALLENGE: LETTER " + letter;
        
        const group = dataAZ[letter];
        const item = group[Math.floor(Math.random() * group.length)];
        correctWord = item.n;

        document.getElementById('img-display').innerText = item.i;
        const box = document.getElementById('choices-box');
        box.innerHTML = "";
        
        group.forEach(opt => {
            const btn = document.createElement('button');
            btn.className = 'word-choice';
            btn.innerText = opt.n;
            btn.onclick = () => {
                if(opt.n === correctWord) {
                    document.getElementById('feedback').innerHTML = "<span style='color:#4caf50'>🌟 Correct! Well Done!</span>";
                    playVoice("Excellent! " + correctWord);
                    setTimeout(() => startChallenge(letter), 2000);
                } else {
                    document.getElementById('feedback').innerHTML = "<span style='color:#f44336'>❌ Try Again!</span>";
                    playVoice("Try again");
                }
            };
            box.appendChild(btn);
        });
    }
 const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
    const rec = new SpeechRec();
    rec.lang = 'en-US';

    function toggleMic() {
        if(!isRec) {
            rec.start(); isRec = true;
            document.getElementById('mic-btn').classList.add('recording');
            document.getElementById('mic-btn').innerText = "🛑 Stop";
        } else {
            rec.stop(); isRec = false;
            document.getElementById('mic-btn').classList.remove('recording');
            document.getElementById('mic-btn').innerText = "🎤 Record";
        }
    }

    rec.onresult = (e) => {
        const said = e.results[0][0].transcript.toUpperCase();
        document.getElementById('feedback').innerText = "You said: " + said;
        if(said.includes(correctWord)) {
             document.getElementById('feedback').innerHTML = "<span style='color:#4caf50'>🌟 Great Pronunciation!</span>";
        }
        toggleMic();
    };
</script>

</body>
</html>