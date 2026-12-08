
const chatForm = document.getElementById("chatForm");
const userInput = document.getElementById("userInput");
const chatArea = document.getElementById("chatArea");
const sendButton = document.getElementById("sendButton");
const clearChat = document.getElementById("clearChat");

const API_KEY = "qna-st407";

function getTime() {
    return new Date().toLocaleTimeString("id-ID", {
        hour: "2-digit",
        minute: "2-digit"
    });
}

function addMessage(message, sender) {
    const messageDiv = document.createElement("div");
    messageDiv.className = `message ${sender}-message`;

    if (sender === "bot") {
        const avatar = document.createElement("div");
        avatar.className = "message-avatar";
        avatar.textContent = "AI";
        messageDiv.appendChild(avatar);
    }

    const content = document.createElement("div");
    content.className = "message-content";

    const paragraph = document.createElement("p");
    paragraph.textContent = message;

    const time = document.createElement("span");
    time.className = "message-time";
    time.textContent = getTime();

    content.appendChild(paragraph);
    content.appendChild(time);
    messageDiv.appendChild(content);

    chatArea.appendChild(messageDiv);

    chatArea.scrollTop = chatArea.scrollHeight;
}

async function sendMessage(message) {
    message = message.trim();

    if (!message) return;

    addMessage(message, "user");

    userInput.value = "";
    sendButton.disabled = true;
    userInput.disabled = true;
    sendButton.textContent = "...";

    const loading = document.createElement("div");
    loading.className = "message bot-message";
    loading.textContent = "AI sedang mengetik...";
    loading.id = "loadingMessage";

    chatArea.appendChild(loading);
    chatArea.scrollTop = chatArea.scrollHeight;

    try {
        const params = new URLSearchParams({
            key: API_KEY,
            input: message
        });

        const response = await fetch(
            "index.php?" + params.toString()
        );

        const result = await response.json();

        if (!response.ok || result.message !== "OK") {
            throw new Error(
                result.message || "Terjadi kesalahan pada server."
            );
        }

        addMessage(result.response, "bot");

    } catch (error) {
        addMessage(
            "Maaf, terjadi kesalahan: " + error.message,
            "bot"
        );

        console.error(error);

    } finally {
        const loadingMessage =
            document.getElementById("loadingMessage");

        if (loadingMessage) {
            loadingMessage.remove();
        }

        sendButton.disabled = false;
        userInput.disabled = false;
        sendButton.textContent = "Kirim ➤";
        userInput.focus();
    }
}

chatForm.addEventListener("submit", function(event) {
    event.preventDefault();
    sendMessage(userInput.value);
});

document.querySelectorAll(".suggestion").forEach(button => {
    button.addEventListener("click", function() {
        sendMessage(this.dataset.message);
    });
});

clearChat.addEventListener("click", function() {
    chatArea.innerHTML = "";

    addMessage(
        "Halo! Selamat datang kembali. Ada yang bisa saya bantu?",
        "bot"
    );
});
