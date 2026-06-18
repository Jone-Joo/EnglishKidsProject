 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LingoStar - Level 3: A-Z Sentences 🌟</title>
    <style>
        body {
            margin: 0; padding: 0;
            background: #fdfcf0 url('https://img.freepik.com/free-vector/hand-drawn-childish-background_23-2148483785.jpg') no-repeat center center fixed;
            background-size: cover; font-family: 'Comic Sans MS', cursive;
        }

        .header-top {
            background: linear-gradient(90deg, #4db6ac, #009688);
            color: white; padding: 20px; text-align: center;
            font-size: 30px; font-weight: bold; border-bottom: 6px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .container { display: flex; flex-direction: column; align-items: center; gap: 40px; padding: 40px 10px; }

        .card {
            background: rgba(255, 255, 255, 0.96);
            width: 90%; max-width: 650px;
            border-radius: 50px; border: 10px solid #ff8a65; 
            padding: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            text-align: center; position: relative;
        }

        .sentence-text { font-size: 50px; color: #1976d2; margin: 15px 0; font-weight: bold; }

        /* ستايل الكلمات الإضافية في آخر كل كارت */
        .extra-words {
            background: #e0f2f1; border-radius: 25px; padding: 15px;
            margin-top: 25px; border: 3px dashed #4db6ac;
        }
        .extra-title { color: #00796b; font-weight: bold; font-size: 20px; margin-bottom: 10px; }
        .words-grid { display: flex; justify-content: space-around; font-size: 22px; }
        .word-item { display: flex; flex-direction: column; align-items: center; cursor: pointer; transition: 0.3s; }
        .word-item:hover { transform: scale(1.1); }

        .image-container { font-size: 120px; margin: 10px 0; }

        button { cursor: pointer; border: none; font-weight: bold; transition: 0.3s; }
        
        .btn-listen { 
            padding: 10px 25px; border-radius: 20px;
            background: #ffb74d; color: #fff; font-size: 18px;
            box-shadow: 0 4px #fb8c00;
        }

        .btn-record { 
            padding: 18px; border-radius: 35px;
            background: #4fc3f7; color: white; 
            width: 100%; font-size: 24px; margin-top: 20px;
            box-shadow: 0 6px #0288d1;
        }
        
        .recording { background: #ff5252 !important; animation: pulse 0.8s infinite; }
        
        .feedback { height: 45px; margin-top: 15px; font-weight: bold; font-size: 30px; color: #2e7d32; }

        @keyframes pulse { 50% { transform: scale(1.05); } }
    </style>
</head>
<body>

    <div class="header-top">🌈 LEVEL 3: READ & LEARN NEW WORDS 🌈</div>

    <div class="container">
        <?php
        $data = [
            "A" => ["An Apple", "🍎", ["Ant 🐜", "Arm 💪", "Axe 🪓"]],
            "B" => ["Big Ball", "⚽", ["Bee 🐝", "Book 📖", "Box 📦"]],
            "C" => ["Cute Cat", "🐱", ["Car 🚗", "Cake 🍰", "Cup ☕"]],
            "D" => ["Dancing Dog", "🐶", ["Door 🚪", "Duck 🦆", "Doll 🪆"]],
            "E" => ["Empty Egg", "🥚", ["Ear 👂", "Eye 👁️", "Elephant 🐘"]],
            "F" => ["Fast Fish", "🐟", ["Fan 🌬️", "Fox 🦊", "Frog 🐸"]],
            "G" => ["Green Goat", "🐐", ["Girl 👧", "Grapes 🍇", "Gift 🎁"]],
            "H" => ["Happy Hen", "🐔", ["Hat 🎩", "Hand ✋", "Horse 🐎"]],
            "I" => ["Ice cream", "🍦", ["Ice 🧊", "Ink ✒️", "Igloo 🏠"]],
            "J" => ["Just Jam", "🍯", ["Jet ✈️", "Jar 🫙", "Juice 🧃"]],
            "K" => ["King Kite", "🪁", ["Key 🔑", "King 👑", "Kiwi 🥝"]],
            "L" => ["Little Lion", "🦁", ["Lamp 💡", "Leaf 🍃", "Lemon 🍋"]],
            "M" => ["Mad Monkey", "🐒", ["Moon 🌙", "Mouse 🖱️", "Milk 🥛"]],
            "N" => ["New Net", "🕸️", ["Nose 👃", "Nut 🥜", "Nine 9️⃣"]],
 "O" => ["One Orange", "🍊", ["Owl 🦉", "Octopus 🐙", "Oil 🛢️"]],
            "P" => ["Purple Pen", "🖊️", ["Pig 🐷", "Plane ✈️", "Pear 🍐"]],
            "Q" => ["Quiet Queen", "👸", ["Question ❓", "Quilt 🧵", "Quiet 🤫"]],
            "R" => ["Red Rabbit", "🐰", ["Ring 💍", "Rain 🌧️", "Rat 🐀"]],
            "S" => ["Sunny Sun", "☀️", ["Star ⭐", "Snake 🐍", "Ship 🚢"]],
            "T" => ["Tall Tree", "🌳", ["Tiger 🐯", "Train 🚂", "Tent ⛺"]],
            "U" => ["Up Umbrella", "☂️", ["Up ⬆️", "Uncle 👨", "Uniform 🥋"]],
            "V" => ["Very Van", "🚐", ["Vase 🏺", "Vest 🎽", "Violin 🎻"]],
            "W" => ["White Watch", "⌚", ["Wind 💨", "Water 💧", "Web 🕸️"]],
            "X" => ["Xylophone Box", "🎹", ["X-ray 🩻", "Box 📦", "Six 6️⃣"]],
            "Y" => ["Yellow Yo-yo", "🪀", ["Yellow 💛", "Yacht ⛵", "Yogurt 🍦"]],
            "Z" => ["Zigzag Zebra", "🦓", ["Zoo 🦁", "Zero 0️⃣", "Zip 🤐"]]
        ];

        foreach ($data as $char => $info) {
            $text = $info[0]; $emoji = $info[1]; $extras = $info[2];
            echo "
            <div class='card'>
                <button class='btn-listen' onclick='playVoice(\"$text\")'>🔊 Hear Sentence</button>
                <p class='sentence-text'>$text</p>
                <div class='image-container'>$emoji</div>
                <button class='btn-record' onclick='startMic(\"$text\", \"res-$char\", this)'>🎤 Read Now</button>
                <div id='res-$char' class='feedback'></div>

                <div class='extra-words'>
                    <div class='extra-title'>✨ New Words for Letter $char:</div>
                    <div class='words-grid'>";
                    foreach($extras as $w) {
                        echo "<div class='word-item' onclick='playVoice(\"$w\")'>$w</div>";
                    }
            echo "  </div>
                </div>
            </div>";
        }
        ?>
    </div>

    <script>
        function playVoice(text) {
            window.speechSynthesis.cancel();
            let msg = new SpeechSynthesisUtterance(text);
            msg.lang = 'en-US';
            msg.rate = 0.8;
            window.speechSynthesis.speak(msg);
        }

        function startMic(target, resId, btn) {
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
                btn.innerHTML = "🎤 Read Now";

                if (result.includes(target.toLowerCase())) {
                    resDiv.innerHTML = "🌟 Excellent! You did it!";
                    playVoice("Excellent! Well done.");
                } else {
                    resDiv.innerHTML = "<span style='color:#d32f2f'>❌ Try again, you can do it!</span>";
                    playVoice("Try again, you are brave.");
                }
            };

            rec.onerror = () => {
                btn.classList.remove('recording');
                resDiv.innerHTML = "⚠️ Check your mic!";
            };
            rec.start();
        }
    </script>
</body>
</html>