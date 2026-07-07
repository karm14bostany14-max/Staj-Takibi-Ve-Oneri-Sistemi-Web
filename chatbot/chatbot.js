const chatForm = document.getElementById("chatForm");
const userMessage = document.getElementById("userMessage");
const chatBox = document.getElementById("chatBox");

function addMessage(type, text) {
    const row = document.createElement("div");
    row.className = type === "user" ? "message-row user-row" : "message-row bot-row";

    const avatar = document.createElement("div");
    avatar.className = "message-avatar";
    avatar.textContent = type === "user" ? "👤" : "🤖";

    const messageDiv = document.createElement("div");
    messageDiv.className = type === "user" ? "user-message" : "bot-message";
    messageDiv.textContent = text;

    if (type === "user") {
        row.appendChild(messageDiv);
        row.appendChild(avatar);
    } else {
        row.appendChild(avatar);
        row.appendChild(messageDiv);
    }

    chatBox.appendChild(row);
    chatBox.scrollTop = chatBox.scrollHeight;
}

chatForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const message = userMessage.value.trim();
    if (!message) return;

    addMessage("user", message);
    userMessage.value = "";

    try {
        const response = await fetch("chatbot_api.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8"
            },
            body: "message=" + encodeURIComponent(message)
        });

        const data = await response.json();

        addMessage("bot", data.reply || "Cevap alınamadı.");

    } catch (error) {
        addMessage("bot", "Bir hata oluştu.");
    }
});