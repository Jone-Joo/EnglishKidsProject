<?php
session_start();

// 1. داتا الكلمات الشاملة والسهلة جداً من A لـ Z (صورة واحدة ثابتة لكل حرف)
$megaExamData = [
    "A" => ["display" => "🍎", "correct_word" => "Apple", "hint_letter" => "Type the FIRST letter of this red fruit:", "hint_word" => "What red fruit is this? (Type the whole word)"],
    "B" => ["display" => "🍌", "correct_word" => "Banana", "hint_letter" => "Type the FIRST letter of this yellow fruit:", "hint_word" => "What yellow fruit is this? (Type the whole word)"],
    "C" => ["display" => "🐱", "correct_word" => "Cat", "hint_letter" => "Type the FIRST letter of this animal (Meow):", "hint_word" => "What animal says Meow? (Type the whole word)"],
    "D" => ["display" => "🐶", "correct_word" => "Dog", "hint_letter" => "Type the FIRST letter of this animal (Woof):", "hint_word" => "What animal barks? (Type the whole word)"],
    "E" => ["display" => "🥚", "correct_word" => "Egg", "hint_letter" => "Type the FIRST letter of this breakfast food:", "hint_word" => "What do chickens give us to eat? (Type the whole word)"],
    "F" => ["display" => "🐟", "correct_word" => "Fish", "hint_letter" => "Type the FIRST letter of this sea animal:", "hint_word" => "What animal swims in water? (Type the whole word)"],
    "G" => ["display" => "🍇", "correct_word" => "Grapes", "hint_letter" => "Type the FIRST letter of this small fruit:", "hint_word" => "What fruit grows in bunches? (Type the whole word)"],
    "H" => ["display" => "🎩", "correct_word" => "Hat", "hint_letter" => "Type the FIRST letter of what we wear on head:", "hint_word" => "What do you wear on your head? (Type the whole word)"],
    "I" => ["display" => "🍦", "correct_word" => "Ice", "hint_letter" => "Type the FIRST letter of this cold summer treat:", "hint_word" => "What cold treat is this? (Type the whole word: Ice)"],
    "J" => ["display" => "🧃", "correct_word" => "Juice", "hint_letter" => "Type the FIRST letter of this yummy drink:", "hint_word" => "What drink is this? (Type the whole word)"],
    "K" => ["display" => "🔑", "correct_word" => "Key", "hint_letter" => "Type the FIRST letter of what opens the door:", "hint_word" => "What do you use to open a door? (Type the whole word)"],
    "L" => ["display" => "🦁", "correct_word" => "Lion", "hint_letter" => "Type the FIRST letter of the king of jungle:", "hint_word" => "What animal is the king of the jungle? (Type the whole word)"],
    "M" => ["display" => "🐵", "correct_word" => "Monkey", "hint_letter" => "Type the FIRST letter of this banana lover:", "hint_word" => "What animal loves to eat bananas? (Type the whole word)"],
    "N" => ["display" => "🪹", "correct_word" => "Nest", "hint_letter" => "Type the FIRST letter of a bird's home:", "hint_word" => "What is a bird's home called? (Type the whole word)"],
    "O" => ["display" => "🍊", "correct_word" => "Orange", "hint_letter" => "Type the FIRST letter of this round fruit:", "hint_word" => "What orange fruit gives us juice? (Type the whole word)"],
    "P" => ["display" => "🖊️", "correct_word" => "Pen", "hint_letter" => "Type the FIRST letter of what we write with:", "hint_word" => "What do you use to write on paper? (Type the whole word)"],
    "Q" => ["display" => "👑", "correct_word" => "Queen", "hint_letter" => "Type the FIRST letter of the king's wife:", "hint_word" => "Who wears a crown and rules? (Type the whole word)"],
    "R" => ["display" => "🚀", "correct_word" => "Rocket", "hint_letter" => "Type the FIRST letter of what flies to space:", "hint_word" => "What goes fast into outer space? (Type the whole word)"],
    "S" => ["display" => "☀️", "correct_word" => "Sun", "hint_letter" => "Type the FIRST letter of what shines in day sky:", "hint_word" => "What shines bright in the daytime sky? (Type the whole word)"],
    "T" => ["display" => "🧸", "correct_word" => "Toy", "hint_letter" => "Type the FIRST letter of your teddy bear:", "hint_word" => "What is this teddy bear? (Type the whole word: Toy)"],
    "U" => ["display" => "☂️", "correct_word" => "Umbrella", "hint_letter" => "Type the FIRST letter of what keeps us dry in rain:", "hint_word" => "What protects us from the rain? (Type the whole word)"],
    "V" => ["display" => "🚗", "correct_word" => "Van", "hint_letter" => "Type the FIRST letter of this big family car:", "hint_word" => "What big car is this? (Type the whole word: Van)"],
    "W" => ["display" => "🍉", "correct_word" => "Watermelon", "hint_letter" => "Type the FIRST letter of this huge green fruit:", "hint_word" => "What big fruit is pink inside? (Type the whole word)"],
    "X" => ["display" => "🪘", "correct_word" => "Xylophone", "hint_letter" => "Type the FIRST letter of this musical instrument:", "hint_word" => "What musical instrument is this? (Type the whole word)"],
    "Y" => ["display" => "🪀", "correct_word" => "Yo-yo", "hint_letter" => "Type the FIRST letter of this spinning toy:", "hint_word" => "What spinning toy is this? (Type the whole word: Yo-yo)"],
    "Z" => ["display" => "🦓", "correct_word" => "Zebra", "hint_letter" => "Type the FIRST letter of the striped animal:", "hint_word" => "What animal has black and white stripes? (Type the whole word)"]
];

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'menu';

// تهيئة اللعب عند الضغط على زر البداية
if (isset($_GET['action']) && $_GET['action'] == 'start') {
    $_SESSION['score'] = 0;
    $_SESSION['current_index'] = 0;
    $_SESSION['quiz_pool'] = array_values($megaExamData); 
    shuffle($_SESSION['quiz_pool']); 
    header("Location: ?mode=" . $mode);
    exit();
}

$feedback = "";
$speakWord = "";

// فحص الإجابة المكتوبة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['quiz_pool'])) {
    $idx = $_SESSION['current_index'];
    $current = $_SESSION['quiz_pool'][$idx];
    $userAnswer = trim($_POST['user_answer']);
    
    if ($mode == 'letters') {
        foreach($megaExamData as $letterKey => $val) {
            if($val['correct_word'] == $current['correct_word']) {
                $correctTarget = $letterKey;
                break;
            }
        }
    } else {
        $correctTarget = $current['correct_word'];
    }
    
    if (strtolower($userAnswer) === strtolower($correctTarget)) {
        $_SESSION['score']++;
        $feedback = "correct";
    } else {
        $feedback = "wrong";
    }
    $speakWord = $current['correct_word']; 
    $_SESSION['current_index']++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LingoStar - Level 6 Dynamic Exam</title>
    <style>
        body { 
            margin: 0; padding: 20px;
            background: linear-gradient(to bottom, #87CEEB 60%, #4CAF50 60%);
            font-family: 'Comic Sans MS', cursive, sans-serif; text-align: center; min-height: 90vh;
        }
        body::before { content: "☀️"; position: absolute; top: 20px; left: 40px; font-size: 70px; z-index: -1; }
        .game-card {
            background: rgba(255, 255, 255, 0.95); max-width: 630px; margin: 40px auto;
            border-radius: 40px; border: 10px solid #9c27b0; padding: 35px; box-shadow: 0 15px 0 #7b1fa2;
        }
        .mode-btn {
            background: #ff9800; color: white; padding: 20px 40px; margin: 15px;
            border-radius: 25px; font-size: 26px; font-weight: bold; text-decoration: none;
            display: inline-block; min-width: 250px; box-shadow: 0 8px 0 #e65100;
        }
        .mode-btn.words { background: #00bcd4; box-shadow: 0 8px 0 #0097a7; }
        .item-display {
            font-size: 110px; margin: 15px auto; padding: 15px; background: #f5f5f5;
            border-radius: 25px; border: 5px dashed #ff9800; display: inline-block; min-width: 180px;
        }
        .typing-input {
            font-size: 26px; padding: 12px 20px; width: 75%; border: 4px solid #2196f3;
            border-radius: 15px; text-align: center; font-family: 'Comic Sans MS', cursive; outline: none;
        }
        .btn-check { 
            background: #4caf50; color: white; border: none; padding: 12px 40px; 
            border-radius: 15px; font-size: 24px; cursor: pointer; margin-top: 15px;
            box-shadow: 0 5px 0 #388e3c; font-family: 'Comic Sans MS', cursive; font-weight: bold;
        }
        .btn-back {
            background: #f44336; color: white; padding: 10px 25px; border-radius: 15px;
            text-decoration: none; font-weight: bold; display: inline-block; margin-top: 20px; box-shadow: 0 4px 0 #d32f2f;
            cursor: pointer; border: none; font-family: 'Comic Sans MS', cursive; font-size: 18px;
        }
        .msg-box { font-size: 24px; font-weight: bold; padding: 15px; margin: 15px 0; border-radius: 15px; }
        .msg-box.success { background: #e8f5e9; color: #2e7d32; border: 3px solid #4caf50; }
        .msg-box.error { background: #ffebee; color: #c62828; border: 3px solid #f44336; }
        .btn-audio-retry { background: #e91e63; color: white; border: none; padding: 8px 20px; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 5px; }
    </style>
</head>
<body>

    <div class="game-card">
        
        <?php if($mode == 'menu'): ?>
            <h1 style="color:#9c27b0; text-shadow: 2px 2px #fff; font-size: 36px; margin:0;">📝 Level 6 Super Test 📝</h1>
            <p style="font-size: 20px; color: #444; font-weight: bold;">Same pictures, two different challenges! 🏆</p>
            <hr style="border: 2px dashed #9c27b0; margin: 25px 0;">
            
            <a href="?mode=letters&action=start" class="mode-btn">🔤 Write First Letter</a>
            <a href="?mode=words&action=start" class="mode-btn words">🍎 Write Whole Word</a>
            
            <br><br>
            <button onclick="history.back()" class="btn-back">🔙 Back to Levels Menu</button>
        
        <?php elseif($mode == 'letters' || $mode == 'words'): ?>
            
            <?php if($feedback != ""): ?>
                <?php if($feedback == "correct"): ?>
                    <div class="msg-box success">🌟 Brilliant! Correct Answer! 🎯</div>
                    <script>
                        window.addEventListener('DOMContentLoaded', () => {
                            try {
                                window.speechSynthesis.cancel();
                                let msg = new SpeechSynthesisUtterance('<?php echo $speakWord; ?>');
                                msg.lang = 'en-US'; msg.rate = 0.75; window.speechSynthesis.speak(msg);
                            } catch(e) {}
                        });
                        function forceSpeak() {
                            window.speechSynthesis.cancel();
                            let msg = new SpeechSynthesisUtterance('<?php echo $speakWord; ?>');
                            msg.lang = 'en-US'; msg.rate = 0.75; window.speechSynthesis.speak(msg);
                        }
                    </script>
                    <button class="btn-audio-retry" onclick="forceSpeak()">🔊 Hear the Word Again</button>
                <?php else: ?>
                    <div class="msg-box error">🎈 Keep Trying! The correct answer is: <?php echo $speakWord; ?></div>
                <?php endif; ?>
                
                <br>
                <a href="?mode=<?php echo $mode; ?>" class="btn-check" style="text-decoration: none; display: inline-block;">Next Question ➡️</a>
            
            <?php else: ?>
                
                <?php 
                $idx = $_SESSION['current_index'];
                if ($idx >= count($_SESSION['quiz_pool'])): ?>
                    <h1 style="color:#9c27b0; text-shadow: 2px 2px #fff; font-size: 36px;">🏆 Challenge Completed! 🏆</h1>
                    <p style="font-size: 26px; color: #222; font-weight: bold;">Your Super Score: <?php echo $_SESSION['score']; ?> / <?php echo count($_SESSION['quiz_pool']); ?></p>
                    
                    <a href="?mode=menu" class="mode-btn" style="text-decoration: none;">Test Menu 🔄</a>
                    <button onclick="history.go(-2)" class="btn-back" style="margin-top:0;">Main Levels 🏆</button>
                <?php else: 
                    $current = $_SESSION['quiz_pool'][$idx];
                ?>
                    <h3 style="color:#9c27b0; font-size: 24px; margin: 0;">Question <?php echo ($idx + 1); ?> of <?php echo count($_SESSION['quiz_pool']); ?></h3>
                    
                    <p style="font-size: 24px; color: #222; font-weight: bold; margin: 15px 0;">
                        <?php echo ($mode == 'letters') ? $current['hint_letter'] : $current['hint_word']; ?>
                    </p>
                    
                    <div class="item-display"><?php echo $current['display']; ?></div>
                    
                    <form method="POST" action="">
                        <input type="text" name="user_answer" class="typing-input" 
                               placeholder="<?php echo ($mode == 'letters') ? 'Type ONE letter...' : 'Type the word...'; ?>" 
                               maxlength="<?php echo ($mode == 'letters') ? '1' : '30'; ?>"
                               autocomplete="off" required autofocus>
                        <br>
                        <button type="submit" class="btn-check">Check Answer ⭐</button>
                    </form>
                <?php endif; ?>
                
            <?php endif; ?>
            
            <br><br>
            <button onclick="history.go(-2)" class="btn-back">🔙 Exit to Levels</button>
        <?php endif; ?>

    </div>

</body>
</html>