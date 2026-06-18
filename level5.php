 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LingoStar - Level 5: Spelling Master 🏆</title>
    <style>
        body {
            margin: 0; padding: 0;
            background: #fdfcf0 url('https://img.freepik.com/free-vector/hand-drawn-childish-background_23-2148483785.jpg') no-repeat center center fixed;
            background-size: cover; font-family: 'Comic Sans MS', cursive;
        }
        .header-top {
            background: linear-gradient(90deg, #66bb6a, #43a047);
            color: white; padding: 25px; text-align: center;
            font-size: 32px; font-weight: bold; border-bottom: 6px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .container { display: flex; flex-direction: column; align-items: center; padding: 40px 10px; }
        .card {
            background: rgba(255, 255, 255, 0.96);
            width: 95%; max-width: 750px;
            border-radius: 60px; border: 12px solid #66bb6a;
            padding: 40px; box-shadow: 0 20px 50px rgba(0,0,0,0.15);
            text-align: center; min-height: 550px;
        }
        .levels-grid { display: grid; grid-template-columns: 1fr; gap: 15px; width: 100%; max-height: 500px; overflow-y: auto; padding-right: 10px; }
        .lvl-btn { background: #ffa726; color: white; border: 4px solid #fff; padding: 20px; border-radius: 30px; font-size: 26px; font-weight: bold; cursor: pointer; box-shadow: 0 6px #fb8c00; }
        #game-view { display: none; }
        .img-box { font-size: 150px; margin: 10px 0; min-height: 200px; }
        .answer-display { font-size: 50px; font-weight: bold; color: #2e7d32; letter-spacing: 10px; margin: 20px 0; min-height: 75px; border-bottom: 5px dashed #66bb6a; display: inline-block; padding: 0 20px; }
        .letters-stack { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; margin-top: 25px; }
        .char-btn { background: #4fc3f7; color: white; border: 4px solid #fff; border-radius: 15px; width: 75px; height: 75px; font-size: 38px; font-weight: bold; cursor: pointer; box-shadow: 0 5px #0288d1; }
        .tools { display: flex; gap: 15px; justify-content: center; margin-bottom: 20px; }
        .tool-btn { padding: 12px 25px; border-radius: 20px; border: none; color: white; font-weight: bold; cursor: pointer; font-size: 18px; }
        .feedback { font-size: 35px; font-weight: bold; margin-top: 20px; min-height: 50px; }
        .recording { background: #ff5252 !important; animation: pulse 1s infinite; }
        @keyframes pulse { 50% { opacity: 0.7; } }
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-thumb { background: #66bb6a; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="header-top" id="header-txt">🏆 LEVEL 5: SPELLING MASTER 🏆</div>
<div class="container">
    <div class="card">
        <div id="menu-view" class="levels-grid">
            <?php
            foreach (range('A', 'Z') as $L) {
                echo "<button class='lvl-btn' onclick='initLevel(\"$L\")'>🧩 Level $L Spelling Challenge 🧩</button>";
            }
            ?>
        </div>
        <div id="game-view">
            <div class="tools">
                <button class="tool-btn" style="background:#ffa726" onclick="location.reload()">⬅ Back</button>
                <button class="tool-btn" style="background:#ff5252" id="mic-btn" onclick="toggleMic()" disabled>🎤 Speak Word</button>
                <button class="tool-btn" style="background:#90a4ae" onclick="resetSpelling()">🔄 Reset</button>
            </div>
            <div id="progress-txt" style="font-size: 22px; color: #666; font-weight: bold;"></div>
            <div id="img-display" class="img-box"></div>
 <div id="answer-text" class="answer-display"></div>
            <div class="letters-stack" id="letters-box"></div>
            <div id="feedback" class="feedback"></div>
        </div>
    </div>
</div>
<script>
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
        'X': [{n:'BOX', i:'📦'}, {n:'X-RAY', i:'🩻'}, {n:'AXE', i:'🪓'}],
        'Y': [{n:'YO-YO', i:'🪀'}, {n:'YELLOW', i:'💛'}, {n:'YACHT', i:'⛵'}],
        'Z': [{n:'ZEBRA', i:'🦓'}, {n:'ZOO', i:'🦁'}, {n:'ZERO', i:'0️⃣'}]
    };

    let currentLetter = "";
    let wordIndex = 0;
    let targetWord = "";
    let currentInput = "";
    let isRec = false;

    function playVoice(t) {
        window.speechSynthesis.cancel();
        let s = new SpeechSynthesisUtterance(t);
        s.lang = 'en-US';
        window.speechSynthesis.speak(s);
    }

    function initLevel(letter) {
        currentLetter = letter;
        wordIndex = 0;
        startSpelling();
    }

    function startSpelling() {
        document.getElementById('menu-view').style.display = 'none';
        document.getElementById('game-view').style.display = 'block';
        
        const words = dataAZ[currentLetter];
        const item = words[wordIndex];
        
        targetWord = item.n;
        currentInput = "";
        
        document.getElementById('header-txt').innerText = "CHALLENGE: LETTER " + currentLetter;
        document.getElementById('progress-txt').innerText = "Word " + (wordIndex + 1) + " of " + words.length;
        document.getElementById('img-display').innerText = item.i;
        document.getElementById('answer-text').innerText = "";
        document.getElementById('feedback').innerText = "";
        document.getElementById('mic-btn').disabled = true;

        let scrambled = targetWord.split('').sort(() => Math.random() - 0.5);
        const box = document.getElementById('letters-box');
        box.innerHTML = "";
        
        scrambled.forEach(char => {
            const btn = document.createElement('button');
            btn.className = 'char-btn';
            btn.innerText = char;
            btn.onclick = () => addLetter(char, btn);
            box.appendChild(btn);
        });
    }

    function addLetter(char, btn) {
        currentInput += char;
        document.getElementById('answer-text').innerText = currentInput;
        btn.style.visibility = 'hidden';
 if (currentInput.length === targetWord.length) {
            if (currentInput === targetWord) {
                document.getElementById('feedback').innerHTML = "<span style='color:#2e7d32'>🌟 Excellent! Correct!</span>";
                
                // ينطق جملة التشجيع واسم الكلمة مع بعض
                playVoice("Excellent! " + targetWord);
                
                document.getElementById('mic-btn').disabled = false;
                
                setTimeout(() => {
                    if (wordIndex < dataAZ[currentLetter].length - 1) {
                        wordIndex++;
                        startSpelling();
                    } else {
                        document.getElementById('feedback').innerHTML = "<span style='color:#1976d2'>🎉 All Words Complete!</span>";
                        playVoice("Fantastic! You finished all words for letter " + currentLetter);
                    }
                }, 4000); 
            } else {
                document.getElementById('feedback').innerHTML = "<span style='color:#d32f2f'>❌ No, Try Again!</span>";
                playVoice("No, try again");
                setTimeout(resetSpelling, 1500);
            }
        }
    }

    function resetSpelling() { startSpelling(); }

    const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
    const rec = new SpeechRec();
    rec.lang = 'en-US';

    function toggleMic() {
        if(!isRec) {
            rec.start(); isRec = true;
            document.getElementById('mic-btn').classList.add('recording');
        } else {
            rec.stop(); isRec = false;
            document.getElementById('mic-btn').classList.remove('recording');
        }
    }

    rec.onresult = (e) => {
        const said = e.results[0][0].transcript.toUpperCase();
        document.getElementById('feedback').innerText = "You said: " + said;
        if(said.includes(targetWord)) {
             document.getElementById('feedback').innerHTML = "<span style='color:#2e7d32'>🎯 Great Pronunciation!</span>";
             playVoice("Very good! Next word is coming.");
        }
        toggleMic();
    };
</script>
</body>
</html>