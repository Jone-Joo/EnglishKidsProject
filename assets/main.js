// 1. إعدادات نطق النصوص (Text-to-Speech)
let synth = window.speechSynthesis;
let currentUtterance = null;

// وظيفة لنطق النص الإنجليزي
function playAudio(text) {
    // إيقاف أي صوت شغال الأول عشان ميسجلوش فوق بعض
    synth.cancel();

    currentUtterance = new SpeechSynthesisUtterance(text);
    currentUtterance.lang = 'en-US'; // اللغة إنجليزي
    currentUtterance.rate = 0.8;    // سرعة هادية تناسب الأطفال
    currentUtterance.pitch = 1.1;   // نبرة صوت مبهجة شوية

    synth.speak(currentUtterance);
}

// وظيفة إيقاف الصوت فوراً
function stopAudio() {
    if (synth.speaking) {
        synth.cancel();
    }
}

// 2. إعدادات التعرف على الصوت (Speech Recognition)
function startUserRecording(correctText) {
    // التأكد إن المتصفح يدعم تسجيل الصوت
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
        alert("عذراً، متصفحك لا يدعم خاصية التعرف على الصوت. يرجى استخدام جوجل كروم.");
        return;
    }

    const recognition = new SpeechRecognition();
    recognition.lang = 'en-US'; // بنسمع الطفل وهو بيتكلم إنجليزي
    recognition.interimResults = false;
    recognition.maxAlternatives = 1;

    const feedbackElement = document.getElementById('feedback');
    const micBtn = document.getElementById('micBtn');

    // لما يبدأ التسجيل
    recognition.onstart = () => {
        feedbackElement.innerHTML = "🎙️ أنا أسمعك الآن.. انطقي الكلمة!";
        feedbackElement.style.color = "#ff7043";
        micBtn.classList.add('recording'); // تشغيل أنيميشن النبض من الـ CSS
    };

    // لما يخلص تسجيل ويطلع نتيجة
    recognition.onresult = (event) => {
        const userSpeech = event.results[0][0].transcript.toLowerCase().replace(/[.,!?;]/g, "");
        const cleanCorrectText = correctText.toLowerCase().replace(/[.,!?;]/g, "");

        console.log("الطفل قال: " + userSpeech);
        console.log("النص الصحيح: " + cleanCorrectText);

        if (userSpeech === cleanCorrectText || userSpeech.includes(cleanCorrectText)) {
            feedbackElement.innerHTML = "✅ شطورة جداً! نطقك ممتاز: (" + userSpeech + ")";
            feedbackElement.style.color = "#27ae60";

            // صوت تشجيعي بسيط (اختياري)
            playSuccessSound();
        } else {
            feedbackElement.innerHTML = "❌ حاولي مرة تانية.. أنتي قلتي: (" + userSpeech + ")";
            feedbackElement.style.color = "#e74c3c";
        }
    };

    // لما يحصل خطأ أو ميسرعش حاجة
    recognition.onerror = (event) => {
        feedbackElement.innerHTML = "⚠️ مسمعتش كويس، ممكن تجربي تاني؟";
        micBtn.classList.remove('recording');
    };

    // لما يقفل التسجيل خالص
    recognition.onend = () => {
        micBtn.classList.remove('recording');
    };

    recognition.start();
}

// وظيفة إضافية للتفاعل عند الفوز (ممكن تطوريها)
function playSuccessSound() {
    // لو حابة تضيفي صوت "تصفيق" أو "نجوم" هنا
    console.log("Stars earned! ⭐");
}

// 3. وظائف المنيو الجانبية (Sidebar)
function openNav() {
    document.getElementById("mySidebar").style.width = "280px";
}

function closeNav() {
    document.getElementById("mySidebar").style.width = "0";
}