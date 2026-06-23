<style>
    /* Apple-style aesthetic */
    #chat-container {
        animation: fadeInUp 0.3s ease-out;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", sans-serif;
        backdrop-filter: blur(10px);
        border-radius: 1rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        transition: all 0.3s cubic-bezier(.4, 0, .2, 1);
        border: 1.5px solid #e5e7eb;
        overflow: hidden;
    }

    #chat-container .apple-header {
        background: linear-gradient(90deg, #f5f5f7 0%, #e5e5ea 100%);
        color: #111;
        font-weight: 600;
        letter-spacing: 0.02em;
        border-bottom: 1px solid #e5e7eb;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 1rem 1rem 0 0;
    }

    #chat-container .apple-header .fa-apple {
        color: #111;
        margin-right: 0.5rem;
        font-size: 1.3rem;
    }

    #chat-container .apple-header .fa-xmark {
        font-size: 1.1rem;
    }

    #chat-container .bot-msg {
        background: linear-gradient(90deg, #f5f5f7 0%, #e5e5ea 100%);
        color: #222;
        border-radius: 1.5rem 1.5rem 1.5rem 0.3rem;
        padding: 0.7rem 1.1rem;
        margin-bottom: 0.3rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        font-size: 1rem;
        display: inline-block;
        max-width: 75%;
    }

    #chat-container .user-msg {
        background: linear-gradient(90deg, #007aff 0%, #0051a8 100%);
        color: #fff;
        border-radius: 1.5rem 1.5rem 0.3rem 1.5rem;
        padding: 0.7rem 1.1rem;
        margin-bottom: 0.3rem;
        font-size: 1rem;
        display: inline-block;
        max-width: 75%;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* Typing indicator (dot loader) */
    .typing-indicator {
        display: flex;
        gap: 6px;
        align-items: center;
        margin-left: 0.2rem;
        margin-bottom: 0.2rem;
    }

    .typing-dot {
        width: 8px;
        height: 8px;
        background-color: #bdbdbd;
        border-radius: 50%;
        animation: blink 1.2s infinite;
        display: inline-block;
    }

    .typing-dot:nth-child(2) {
        animation-delay: 0.2s;
    }

    .typing-dot:nth-child(3) {
        animation-delay: 0.4s;
    }

    @keyframes blink {

        0%,
        80%,
        100% {
            opacity: 0;
        }

        40% {
            opacity: 1;
        }
    }

    /* Chat button hover animation */
    #chat-toggle-btn:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        background: linear-gradient(to right, #111, #333);
    }

    /* Fade in animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Fade out & slide down animation */
    @keyframes fadeOutDown {
        from {
            opacity: 1;
            transform: translateY(0);
        }

        to {
            opacity: 0;
            transform: translateY(40px);
        }
    }

    .fade-out {
        animation: fadeOutDown 0.3s ease forwards;
    }

    /* Add this CSS at the end of your <style> block */
    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
            animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
        }

        50% {
            transform: translateY(-18%);
            animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
        }
    }

    #chat-toggle-btn {
        animation: bounce 1.2s infinite;
    }

    #chat-toggle-btn.active {
        animation: none;
    }
</style>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

<!-- Chat Toggle Button with Tooltip -->
<div style="position: fixed; bottom: 5.5rem; right: 2rem; z-index: 60;">
    <div id="chat-toggle-btn"
        class="fixed left-4 w-12 h-12 bg-black rounded-full shadow-lg text-white text-2xl flex items-center justify-center cursor-pointer z-50 transition-transform transform hover:scale-105 duration-200 relative group">
        <i class="fa-solid fa-headset"></i>
        <!-- Tooltip -->
        <div class="absolute right-14 top-1/2 -translate-y-1/2 bg-white text-black text-xs px-4 py-2 rounded-lg shadow-lg opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-200 whitespace-nowrap"
            style="min-width: 160px;">
            <strong>Hi, I'm CareBuddy!</strong><br>
            Ask me anything or just say hello!
        </div>
    </div>
</div>

<!-- Chat Container -->
<div id="chat-container"
    class="hidden fixed bottom-40 right-4 w-80 bg-white shadow-2xl rounded-xl text-sm border border-gray-300 z-50">
    <div class="apple-header">
        <span><i class="fa-brands fa-apple"></i> CareBuddy</span>
        <button id="chat-close" class="text-gray-500 hover:text-black text-sm"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div id="chat-messages" class="p-3 h-64 overflow-y-auto bg-gray-50 space-y-3 text-sm"></div>
    <form id="chat-form" class="flex border-t border-gray-200 bg-white">
        <input type="text" id="chat-input" class="flex-1 p-3 text-black focus:outline-none placeholder-gray-400"
            placeholder="Ask something..." />
        <button type="submit"
            class="px-4 bg-black hover:bg-gray-900 text-white transition rounded-r-xl">Send</button>
    </form>
</div>

<script>
    const chatBtn = document.getElementById('chat-toggle-btn');
    const chatBox = document.getElementById('chat-container');
    const chatClose = document.getElementById('chat-close');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatMessages = document.getElementById('chat-messages');
    // Add this function before your chatBtn.addEventListener('click', ...) block

    function showWelcomeMessage() {
        // Only show if there are no bot messages yet
        if (!chatMessages.querySelector('.bot-msg')) {
            const welcome = document.createElement('div');
            welcome.className = 'text-left flex items-start gap-2';
            welcome.innerHTML = `
                <span class="text-sm text-black"><i class="fa-brands fa-apple"></i></span>
                <div class="bot-msg">
                Hi 👋, I’m CareBuddy!<br>
                You can ask me anything here.<br>
                မြန်မာဘာသာဖြင့်လည်း ဆွေးနွေးနိုင်ပါတယ် 🤗
                </div>`;

            chatMessages.appendChild(welcome);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    chatBtn.addEventListener('click', () => {
        if (chatBox.classList.contains('hidden')) {
            chatBox.classList.remove('hidden', 'fade-out');
            chatBox.style.display = 'block';
            chatBtn.classList.add('active'); // Stop bounce animation
            showWelcomeMessage();
        } else {
            chatBox.classList.add('fade-out');
            setTimeout(() => {
                chatBox.classList.add('hidden');
                chatBox.style.display = 'none';
                chatBox.classList.remove('fade-out');
                chatBtn.classList.remove('active'); // Resume bounce animation when closed
            }, 300);
        }
    });

    chatClose.addEventListener('click', () => {
        chatBox.classList.add('fade-out');
        setTimeout(() => {
            chatBox.classList.add('hidden');
            chatBox.style.display = 'none';
            chatBox.classList.remove('fade-out');
        }, 300);
    });

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = chatInput.value.trim();
        if (!message) return;

        // User message
        const userMsg = document.createElement('div');
        userMsg.className = 'text-right flex items-end justify-end gap-2';
        userMsg.innerHTML = `
            <div class="user-msg">${message}</div>
            <span class="text-xl text-black"><i class="fa-solid fa-user"></i></span>`;
        chatMessages.appendChild(userMsg);
        chatInput.value = '';
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // Typing indicator
        const typingContainer = document.createElement('div');
        typingContainer.className = 'text-left flex items-center gap-2';
        typingContainer.innerHTML = `
            <span class="text-xl text-black"><i class="fa-brands fa-apple"></i></span>
            <div class="typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>`;
        chatMessages.appendChild(typingContainer);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // Simulate response fetch
        const formData = new FormData();
        formData.append('message', message);
        const res = await fetch('ai_chatbot.php', {
            method: 'POST',
            body: formData
        });
        const botReply = await res.text();

        // Remove typing animation
        chatMessages.removeChild(typingContainer);

        // Bot message
        const botMsg = document.createElement('div');
        botMsg.className = 'text-left flex items-start gap-2';
        botMsg.innerHTML = `
            <span class="text-xl text-black"><i class="fa-brands fa-apple"></i></span>
            <div class="bot-msg">${botReply}</div>`;
        chatMessages.appendChild(botMsg);

        chatMessages.scrollTop = chatMessages.scrollHeight;
    });
</script>