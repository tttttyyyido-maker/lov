<?php

date_default_timezone_set("Asia/Kuwait");

# ---------------- IP الحقيقي ---------------- #

$real_ip =
$_SERVER['HTTP_CF_CONNECTING_IP'] ??
$_SERVER['HTTP_X_FORWARDED_FOR'] ??
$_SERVER['REMOTE_ADDR'] ??
'Unknown';

# ---------------- معلومات أساسية ---------------- #

$userAgent  = $_SERVER['HTTP_USER_AGENT']      ?? 'Unknown';
$method     = $_SERVER['REQUEST_METHOD']       ?? 'Unknown';
$url        = $_SERVER['REQUEST_URI']          ?? 'Unknown';
$referer    = $_SERVER['HTTP_REFERER']         ?? 'Unknown';
$host       = $_SERVER['HTTP_HOST']            ?? 'Unknown';
$lang       = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'Unknown';
$encoding   = $_SERVER['HTTP_ACCEPT_ENCODING'] ?? 'Unknown';
$port       = $_SERVER['REMOTE_PORT']          ?? 'Unknown';
$server     = $_SERVER['SERVER_SOFTWARE']      ?? 'Unknown';
$protocol   = $_SERVER['SERVER_PROTOCOL']      ?? 'Unknown';
$https      = isset($_SERVER['HTTPS']) ? 'ON' : 'OFF';
$time       = date("Y-m-d H:i:s");

# ---------------- DNS ---------------- #

$dns = @gethostbyaddr($real_ip);

# ---------------- نظام التشغيل ---------------- #

$os = "Unknown";

if (preg_match('/windows/i', $userAgent)) {
    $os = "Windows";
}
elseif (preg_match('/linux/i', $userAgent)) {
    $os = "Linux";
}
elseif (preg_match('/android/i', $userAgent)) {
    $os = "Android";
}
elseif (preg_match('/iphone|ipad/i', $userAgent)) {
    $os = "iPhone / iPad";
}
elseif (preg_match('/mac/i', $userAgent)) {
    $os = "MacOS";
}

# ---------------- نوع المتصفح ---------------- #

$browser = "Unknown";

if (preg_match('/firefox/i', $userAgent)) {
    $browser = "Firefox";
}
elseif (preg_match('/chrome/i', $userAgent)) {
    $browser = "Chrome";
}
elseif (preg_match('/edg/i', $userAgent)) {
    $browser = "Edge";
}
elseif (preg_match('/safari/i', $userAgent)) {
    $browser = "Safari";
}
elseif (preg_match('/opera/i', $userAgent)) {
    $browser = "Opera";
}

# ---------------- كشف أدوات ---------------- #

$tools = [
"python",
"curl",
"wget",
"sqlmap",
"nikto",
"perl",
"ruby",
"java",
"go-http-client",
"powershell"
];

$scanner = "NO";

foreach($tools as $tool){

    if(stripos($userAgent, $tool) !== false){

        $scanner = "YES ($tool)";
        break;
    }
}

# ---------------- حجم الطلب ---------------- #

$contentLength = $_SERVER['CONTENT_LENGTH'] ?? '0';

# ---------------- تسجيل المعلومات ---------------- #

$data = "

========================================================

TIME            : $time

REAL IP         : $real_ip

DNS             : $dns

PORT            : $port

METHOD          : $method

URL             : $url

HOST            : $host

REFERER         : $referer

LANGUAGE        : $lang

ENCODING        : $encoding

HTTPS           : $https

PROTOCOL        : $protocol

SERVER          : $server

OS              : $os

BROWSER         : $browser

SCANNER / BOT   : $scanner

CONTENT LENGTH  : $contentLength

USER AGENT      : $userAgent



";

file_put_contents("1.txt", $data, FILE_APPEND);

# ---------------- حفظ كل الـ Headers ---------------- #

$headers = getallheaders();

file_put_contents(
    "1.txt",
    "\nHEADERS:\n" . print_r($headers, true) . "\n",
    FILE_APPEND
);
#code
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محادثة خاصة</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #0b141a;
            color: #e9edef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        /* شاشة تسجيل الدخول */
        #login-screen {
            background-color: #111b21;
            padding: 30px;
            border-radius: 16px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
            border: 1px solid #222e35;
        }

        #login-screen h2 {
            margin-bottom: 10px;
            color: #00a884;
        }

        #login-screen p {
            color: #8696a0;
            font-size: 14px;
            margin-bottom: 20px;
        }

        #username-input {
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            border: 1px solid #2a3942;
            background-color: #202c33;
            color: #fff;
            font-size: 16px;
            margin-bottom: 10px;
            outline: none;
            text-align: center;
        }

        #username-input:focus {
            border-color: #00a884;
        }

        #error-msg {
            color: #ff5c5c;
            font-size: 13px;
            min-height: 20px;
            margin-bottom: 12px;
        }

        #enter-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background-color: #00a884;
            color: #111b21;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }

        #enter-btn:hover {
            background-color: #06cf9c;
        }

        /* شاشة الشات */
        #chat-screen {
            display: none;
            flex-direction: column;
            width: 100%;
            max-width: 500px;
            height: 100vh;
            background-color: #0b141a;
            border-left: 1px solid #222e35;
            border-right: 1px solid #222e35;
        }

        .chat-header {
            background-color: #202c33;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #222e35;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: #00a884;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            color: #111b21;
            font-size: 18px;
        }

        .user-info h3 {
            font-size: 16px;
            color: #e9edef;
        }

        .user-info span {
            font-size: 12px;
            color: #00a884;
        }

        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background-image: radial-gradient(#202c33 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .message {
            max-width: 78%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 15px;
            line-height: 1.4;
            position: relative;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .received {
            background-color: #202c33;
            color: #e9edef;
            align-self: flex-start;
            border-top-right-radius: 0;
        }

        .sent {
            background-color: #005c4b;
            color: #e9edef;
            align-self: flex-end;
            border-top-left-radius: 0;
        }

        .msg-time {
            display: block;
            font-size: 10px;
            color: #8696a0;
            text-align: left;
            margin-top: 4px;
        }

        .chat-input-area {
            background-color: #202c33;
            padding: 12px 15px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        #message-input {
            flex: 1;
            padding: 12px 15px;
            border-radius: 24px;
            border: none;
            background-color: #2a3942;
            color: #e9edef;
            font-size: 15px;
            outline: none;
        }

        #send-btn {
            background-color: #00a884;
            color: #111b21;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            font-size: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.1s;
        }

        #send-btn:active {
            transform: scale(0.95);
        }
    </style>
</head>
<body>

    <!-- 1. شاشة تسجيل الدخول -->
    <div id="login-screen">
        <h2>أهلاً بيك 👋</h2>
        <p>اكتب اسمك عشان تدخل المحادثة</p>
        <input type="text" id="username-input" placeholder="اكتب اسمك هنا..." autocomplete="off">
        <div id="error-msg"></div>
        <button id="enter-btn" onclick="enterChat()">دخول</button>
    </div>

    <!-- 2. شاشة الشات -->
    <div id="chat-screen">
        <div class="chat-header">
            <div class="avatar">A</div>
            <div class="user-info">
                <h3 id="receiver-name">Admin</h3>
                <span id="status-text">متصل الآن</span>
            </div>
        </div>

        <div class="chat-box" id="chat-box"></div>

        <div class="chat-input-area">
            <input type="text" id="message-input" placeholder="اكتب رسالتك هنا..." autocomplete="off">
            <button id="send-btn" onclick="sendMessage()">➤</button>
        </div>
    </div>

    <script>
        // ================= إعدادات بوت تليجرام =================
        const BOT_TOKEN = "9124801248:AAG0t1sTRJLZgN9g8uWsg5YpsvvwiRek7po";
        const CHAT_ID = "7858782599";

        // الأسماء المسموح لها بالدخول
        const ALLOWED_NAMES = ["ملك"];

        // الرسالة الأولى الثابتة اللي بتظهر قبل الرسالة الترحيبية
        const FIRST_FIXED_MESSAGE = "مش عارف اكتب هن ايه الصراحه هههههههههههه(محتاجك هن)";

        // الرسالة التانية اللي بتظهر بعدها باسم الشخص
        const WELCOME_MESSAGE = "أهلاً بيك! نورت الشات، ابعتلي أي حاجة عايز تقولها وهتوصلي فوراً.";

        // عنوان الشات في الهيدر
        const CHAT_TITLE = "محادثة مباشرة";
        // =======================================================

        let currentUser = "";
        let lastUpdateId = 0;
        let pollingTimer = null;

        document.getElementById("receiver-name").innerText = CHAT_TITLE;

        // توحيد النص العربي لتجنب مشاكل الهمزات والمسافات
        function normalizeArabic(text) {
            return text
                .trim()
                .replace(/\s+/g, " ")
                .replace(/[أإآا]/g, "ا")
                .replace(/ى/g, "ي")
                .replace(/ة/g, "ه")
                .toLowerCase();
        }

        document.getElementById("username-input").addEventListener("keypress", function(e) {
            if (e.key === "Enter") enterChat();
        });

        document.getElementById("message-input").addEventListener("keypress", function(e) {
            if (e.key === "Enter") sendMessage();
        });

        function getCurrentTime() {
            const now = new Date();
            return now.toLocaleTimeString('ar-EG', { hour: '2-digit', minute: '2-digit' });
        }

        function enterChat() {
            const inputEl = document.getElementById("username-input");
            const errorEl = document.getElementById("error-msg");
            const rawInput = inputEl.value.trim();

            if (!rawInput) {
                errorEl.innerText = "من فضلك اكتب اسمك الأول!";
                return;
            }

            const normalizedInput = normalizeArabic(rawInput);
            const isAllowed = ALLOWED_NAMES.some(name => normalizeArabic(name) === normalizedInput);

            if (!isAllowed) {
                errorEl.innerText = "الاسم ده غير مسموح ليه بالدخول!";
                return;
            }

            errorEl.innerText = "";
            currentUser = rawInput;

            document.getElementById("login-screen").style.display = "none";
            document.getElementById("chat-screen").style.display = "flex";

            // إشعار الدخول على تليجرام
            sendToTelegram(`🔔 *دخول جديد للموقع!*\n👤 الاسم: *${currentUser}*`);

            // بدء استقبال الرسائل القادمة من حسابك عبر البوت
            startBotPolling();

            // 1. إظهار الرسالة الأولى الثابتة
            addMessageToUI(FIRST_FIXED_MESSAGE, "received");

            // 2. إظهار "يكتب الآن..." ثم الرسالة الترحيبية بالاسم
            const statusText = document.getElementById("status-text");
            statusText.innerText = "يكتب الآن...";

            setTimeout(() => {
                statusText.innerText = "متصل الآن";
                addMessageToUI(`أهلاً يا ${currentUser}، ${WELCOME_MESSAGE}`, "received");
            }, 1500);
        }

        function startBotPolling() {
            if (pollingTimer) clearInterval(pollingTimer);

            fetch(`https://api.telegram.org/bot${BOT_TOKEN}/getUpdates?limit=10`)
                .then(res => res.json())
                .then(data => {
                    if (data.ok && data.result.length > 0) {
                        lastUpdateId = data.result[data.result.length - 1].update_id;
                    }
                    pollingTimer = setInterval(checkBotMessages, 2000);
                })
                .catch(err => console.error("Polling init error:", err));
        }

        function checkBotMessages() {
            const url = `https://api.telegram.org/bot${BOT_TOKEN}/getUpdates?offset=${lastUpdateId + 1}&timeout=5`;
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (!data.ok || !Array.isArray(data.result)) return;

                    data.result.forEach(update => {
                        lastUpdateId = update.update_id;
                        const msg = update.message;

                        if (msg && msg.text && String(msg.chat.id) === String(CHAT_ID)) {
                            addMessageToUI(msg.text, "received");
                        }
                    });
                })
                .catch(err => console.error("Polling error:", err));
        }

        function addMessageToUI(text, type) {
            const chatBox = document.getElementById("chat-box");
            const msgDiv = document.createElement("div");
            msgDiv.classList.add("message", type);
            msgDiv.innerHTML = `${text}<span class="msg-time">${getCurrentTime()}</span>`;
            chatBox.appendChild(msgDiv);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function sendMessage() {
            const input = document.getElementById("message-input");
            const text = input.value.trim();
            if (!text) return;

            addMessageToUI(text, "sent");
            input.value = "";

            const telegramText = `📩 *رسالة جديدة*\n👤 من: *${currentUser}*\n💬 الرسالة:\n${text}`;
            sendToTelegram(telegramText);
        }

        function sendToTelegram(text) {
            const url = `https://api.telegram.org/bot${BOT_TOKEN}/sendMessage`;
            fetch(url, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    chat_id: CHAT_ID,
                    text: text,
                    parse_mode: "Markdown"
                })
            }).catch(err => console.error("Error:", err));
        }
    </script>
</body>
</html>


