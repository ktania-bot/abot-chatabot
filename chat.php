
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tania AI Chatbot</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app-container">

    <header class="chat-header">
        <div class="bot-avatar">AI</div>
        <div class="header-info">
            <h2>Tania AI Chatbot</h2>
            <p><span class="online-dot"></span> Online</p>
        </div>
        <button id="clearChat" class="clear-button">
            Hapus Chat
        </button>
    </header>

    <main class="chat-area" id="chatArea">

        <div class="message bot-message">
            <div class="message-avatar">AI</div>
            <div class="message-content">
                <p>Halo! Selamat datang di Tania AI Chatbot.</p>
                <p>Ada yang bisa saya bantu hari ini?</p>
                <span class="message-time">Sekarang</span>
            </div>
        </div>

    </main>

    <div class="suggestions">
        <button class="suggestion" data-message="Halo">
            Halo
        </button>
        <button class="suggestion" data-message="Siapa kamu?">
            Siapa kamu?
        </button>
        <button class="suggestion" data-message="Apa kabar?">
            Apa kabar?
        </button>
    </div>

    <form id="chatForm" class="chat-input-area">
        <input
            type="text"
            id="userInput"
            placeholder="Ketik pesan kamu di sini..."
            autocomplete="off"
            required
        >
        <button type="submit" id="sendButton">
            Kirim ➤
        </button>
    </form>

    <footer>
        Tania AI Chatbot &copy; 2026
    </footer>

</div>

<script src="script.js"></script>
</body>
</html>
