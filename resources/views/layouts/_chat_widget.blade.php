<!-- AI Chatbot Floating Widget -->
<style>
    .ai-chatbot-widget {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        font-family: 'Inter', sans-serif;
    }
    
    .ai-chatbot-button {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: #4B49AC;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .ai-chatbot-button:hover {
        transform: scale(1.1);
    }
    
    .ai-chatbot-button i {
        font-size: 24px;
    }
    
    .ai-chatbot-panel {
        display: none;
        position: absolute;
        bottom: 80px;
        right: 0;
        width: 350px;
        height: 500px;
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.2);
        flex-direction: column;
        overflow: hidden;
    }
    
    .ai-chatbot-header {
        background-color: #4B49AC;
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .ai-chatbot-header h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
    }
    
    .ai-chatbot-close {
        cursor: pointer;
    }
    
    .ai-chatbot-messages {
        flex: 1;
        padding: 15px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
        background-color: #f5f7ff;
    }
    
    .ai-msg {
        max-width: 85%;
        padding: 10px 15px;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.4;
    }
    
    .ai-msg.user {
        align-self: flex-end;
        background-color: #4B49AC;
        color: white;
        border-bottom-right-radius: 0;
    }
    
    .ai-msg.bot {
        align-self: flex-start;
        background-color: white;
        color: #333;
        border: 1px solid #e0e0e0;
        border-bottom-left-radius: 0;
    }
    
    .ai-msg-media img {
        max-width: 100%;
        border-radius: 8px;
        margin-top: 5px;
    }
    
    .ai-chatbot-input-area {
        padding: 15px;
        border-top: 1px solid #e0e0e0;
        display: flex;
        gap: 10px;
        background-color: white;
    }
    
    .ai-chatbot-input-area input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 20px;
        outline: none;
    }
    
    .ai-chatbot-input-area button {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #4B49AC;
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .ai-chatbot-input-area button:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }
    
    /* Loading dot animation */
    .typing-indicator {
      display: inline-block;
    }
    .typing-indicator span {
      display: inline-block;
      width: 5px;
      height: 5px;
      background-color: #333;
      border-radius: 50%;
      margin: 0 2px;
      animation: bounce 1.4s infinite ease-in-out both;
    }
    .typing-indicator span:nth-child(1) { animation-delay: -0.32s; }
    .typing-indicator span:nth-child(2) { animation-delay: -0.16s; }
    @keyframes bounce {
      0%, 80%, 100% { transform: scale(0); }
      40% { transform: scale(1); }
    }
    
    .ai-msg-error {
        color: #d9534f;
        font-size: 12px;
        text-align: center;
        margin-top: 5px;
    }
    
    @media (max-width: 768px) {
        .ai-chatbot-widget {
            bottom: 80px;
            right: 15px;
        }
        .ai-chatbot-panel {
            width: 320px;
            height: 400px;
            bottom: 70px;
            right: -10px;
        }
    }
</style>

<div class="ai-chatbot-widget">
    <div class="ai-chatbot-panel" id="aiChatPanel">
        <div class="ai-chatbot-header">
            <h5>AI Assistant</h5>
            <div class="ai-chatbot-close" onclick="toggleChat()">
                <i class="fas fa-times"></i>
            </div>
        </div>
        <div class="ai-chatbot-messages" id="aiChatMessages">
            <div class="ai-msg bot">
                Halo! Saya asisten AI. Ada yang bisa saya bantu terkait platform ini?
            </div>
        </div>
        <div class="ai-chatbot-input-area">
            <input type="text" id="aiChatInput" placeholder="Ketik pertanyaan..." onkeypress="handleChatEnter(event)">
            <button id="aiChatSendBtn" onclick="sendChatMessage()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
    <div class="ai-chatbot-button" onclick="toggleChat()">
        <i class="fas fa-comment-dots"></i>
    </div>
</div>

<script>
    const chatPanel = document.getElementById('aiChatPanel');
    const chatMessages = document.getElementById('aiChatMessages');
    const chatInput = document.getElementById('aiChatInput');
    const sendBtn = document.getElementById('aiChatSendBtn');
    
    // Manage Session ID in LocalStorage
    let sessionId = localStorage.getItem('ai_session_id');

    function toggleChat() {
        if (chatPanel.style.display === 'flex') {
            chatPanel.style.display = 'none';
        } else {
            chatPanel.style.display = 'flex';
            setTimeout(() => chatInput.focus(), 100);
        }
    }
    
    function handleChatEnter(e) {
        if (e.key === 'Enter') {
            sendChatMessage();
        }
    }
    
    function addMessage(text, sender, media = null) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `ai-msg ${sender}`;
        
        let contentHtml = text.replace(/\n/g, '<br>');
        
        // Handle media rendering based on API doc
        if (media && media.length > 0) {
            let mediaHtml = '<div class="ai-msg-media" style="margin-top:10px;">';
            media.forEach(m => {
                if (m.type === 'image') {
                    mediaHtml += `<img src="${m.thumbnailUrl || m.url}" alt="image" style="width:100%;border-radius:8px;margin-bottom:5px;">`;
                } else if (m.type === 'video') {
                    mediaHtml += `<a href="${m.url}" target="_blank" style="display:block;margin-bottom:5px;text-align:center;">
                                    <img src="${m.thumbnailUrl}" alt="video thumbnail" style="width:100%;border-radius:8px;">
                                    <span style="font-size:12px;color:#007bff;text-decoration:underline;">${m.title}</span>
                                  </a>`;
                } else if (m.type === 'link') {
                    mediaHtml += `<a href="${m.url}" target="_blank" class="btn btn-sm btn-primary" style="display:block;margin-bottom:5px;font-size:12px;">${m.title}</a>`;
                }
            });
            mediaHtml += '</div>';
            contentHtml += mediaHtml;
        }
        
        msgDiv.innerHTML = contentHtml;
        chatMessages.appendChild(msgDiv);
        scrollToBottom();
    }
    
    function addLoadingIndicator() {
        const msgDiv = document.createElement('div');
        msgDiv.className = 'ai-msg bot typing-indicator-container';
        msgDiv.id = 'aiTypingIndicator';
        msgDiv.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
        chatMessages.appendChild(msgDiv);
        scrollToBottom();
    }
    
    function removeLoadingIndicator() {
        const indicator = document.getElementById('aiTypingIndicator');
        if (indicator) {
            indicator.remove();
        }
    }
    
    function addError(msg) {
        const msgDiv = document.createElement('div');
        msgDiv.className = 'ai-msg-error';
        msgDiv.innerText = msg;
        chatMessages.appendChild(msgDiv);
        scrollToBottom();
    }
    
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    async function sendChatMessage() {
        const query = chatInput.value.trim();
        if (!query) return;
        
        // Add user message to UI
        addMessage(query, 'user');
        chatInput.value = '';
        chatInput.disabled = true;
        sendBtn.disabled = true;
        
        addLoadingIndicator();
        
        try {
            const response = await fetch('/api/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    query: query,
                    session_id: sessionId
                })
            });
            
            const data = await response.json();
            removeLoadingIndicator();
            
            if (response.status === 429) {
                // Quota exceeded
                let errorMsg = data.message || "Pengguna sudah melewati batas maximal pertanyaan. Silakan muat ulang halaman atau mulai sesi baru.";
                addMessage(errorMsg, 'bot');
                addError("Sesi limit tercapai.");
            } else if (response.ok && data.status === 'success') {
                // Save/update session ID
                if (data.session && data.session.id) {
                    sessionId = data.session.id;
                    localStorage.setItem('ai_session_id', sessionId);
                }
                
                // Add bot response
                addMessage(data.message, 'bot', data.media || []);
                
            } else {
                // Generic error handling
                let errorMsg = data.message || "Terjadi kesalahan pada sistem chatbot.";
                addMessage(errorMsg, 'bot');
            }
            
        } catch (error) {
            console.error('Chatbot Error:', error);
            removeLoadingIndicator();
            addMessage("Gagal terhubung ke server. Silakan cek koneksi Anda.", 'bot');
        } finally {
            chatInput.disabled = false;
            sendBtn.disabled = false;
            chatInput.focus();
        }
    }
</script>
