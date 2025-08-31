const messageInput = document.getElementById("message-input");
const chatBox = document.getElementById("historic");
const historyList = document.getElementById("history-list");

// Mensagem inicial do bot ao carregar a página
window.onload = function () {
    setTimeout(() => {
        addMessage("🚀 TECHBOT ASSIST 🚀\n\nOlá, tudo bem? Como posso te ajudar hoje?", "bot-message");
    }, 500);
};

async function sendMessage() {
    const userMessage = messageInput.value.trim();
    if (!userMessage) return;

    addMessage(userMessage, "user-message");
    messageInput.value = "";

    const botResponse = await fetchBotResponse(userMessage);
    addMessage(botResponse, "bot-message");

    // Armazena no histórico
    addToHistory(userMessage, botResponse);
}

// Adiciona mensagens no chat
function addMessage(text, className) {
    const messageDiv = document.createElement("div");
    messageDiv.classList.add("message", className);
    messageDiv.innerText = text;
    chatBox.appendChild(messageDiv);

    // Rola para a última mensagem
    chatBox.scrollTop = chatBox.scrollHeight;
}
const conversationHistory = []; // Armazena conversas anteriores
// Adiciona a pergunta ao histórico (lado direito)
function addToHistory(userMessage, botResponse) {
    const conversation = { user: userMessage, bot: botResponse };
    conversationHistory.push(conversation);

    const listItem = document.createElement("li");
    listItem.textContent = userMessage;

    // Restaurar a conversa ao clicar
    listItem.onclick = function() {
        restoreConversation(conversation);
    };

    historyList.appendChild(listItem);
}
function restoreConversation(conversation) {
    chatBox.innerHTML = ""; // Limpa o chat atual

    addMessage(conversation.user, "user-message"); // Adiciona a pergunta antiga
    addMessage(conversation.bot, "bot-message"); // Adiciona a resposta associada
}

// Alternar o menu lateral esquerdo
function toggleMenu() {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.toggle("open");
}

// Requisição à API OpenRouter
async function fetchBotResponse(userMessage) {
    const apiKey = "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"; // Substitua pela sua chave da OpenAI ou OpenRouter
    try {
        const response = await fetch("https://openrouter.ai/api/v1/chat/completions", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Authorization": `Bearer ${apiKey}`
            },
            body: JSON.stringify({
                model: "gpt-3.5-turbo",
                messages: [{ role: "user", content: userMessage }]
            })
        });
  
        if (!response.ok) {
            const errorData = await response.json();
            console.error("Erro na API:", errorData);
            return "Erro ao obter resposta.";
        }
  
        const data = await response.json();
        return data.choices[0]?.message?.content || "Erro ao obter resposta.";
    } catch (error) {
        console.error("Erro na requisição:", error);
        return "Erro na requisição.";
    }
}
function addToHistory(userMessage, botResponse) {
    const conversation = { user: userMessage, bot: botResponse };
    conversationHistory.push(conversation);

    // SALVAR NO localStorage
    localStorage.setItem("conversationHistory", JSON.stringify(conversationHistory));

    const listItem = document.createElement("li");
    listItem.textContent = userMessage;

    // Restaurar a conversa ao clicar
    listItem.onclick = function() {
        restoreConversation(conversation);
    };

    historyList.appendChild(listItem);
}
window.onload = function () {
    setTimeout(() => {
        addMessage("🚀 TECHBOT ASSIST 🚀\n\nOlá, tudo bem? Como posso te ajudar hoje?", "bot-message");
    }, 500);

    // CARREGAR histórico salvo
    const savedHistory = localStorage.getItem("conversationHistory");
    if (savedHistory) {
        const conversations = JSON.parse(savedHistory);
        conversations.forEach(conversation => {
            conversationHistory.push(conversation);

            // Criar item da lista e setar clique para restaurar
            const listItem = document.createElement("li");
            listItem.textContent = conversation.user;
            listItem.onclick = function() {
                restoreConversation(conversation);
            };
            historyList.appendChild(listItem);
        });
    }
};
