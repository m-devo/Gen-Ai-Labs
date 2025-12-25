import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Handle real-time chat updates
function initializeChat() {
    const chatContainer = document.getElementById('chatMessages');
    
    if (!chatContainer) return;

    // Auto-scroll to bottom
    const observer = new MutationObserver(() => {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    });

    observer.observe(chatContainer, { childList: true });
}

// Format message text with markdown-like features
function formatMessage(text) {
    return text
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/`(.*?)`/g, '<code class="bg-gray-800 px-2 py-1 rounded">$1</code>')
        .replace(/\n/g, '<br>');
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', initializeChat);

export { formatMessage, initializeChat };
