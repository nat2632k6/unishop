<!-- Live Chat Widget -->
<div id="chatWidget" class="fixed bottom-4 right-4 z-50">
    <!-- Chat Button -->
    <button onclick="toggleChat()" id="chatButton" class="bg-blue-600 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg hover:bg-blue-700 transition-all">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L7.586 10 5.293 7.707a1 1 0 010-1.414zM11 12a1 1 0 100 2h3a1 1 0 100-2h-3z"></path>
        </svg>
    </button>

    <!-- Chat Box -->
    <div id="chatBox" class="hidden absolute bottom-16 right-0 w-80 bg-white rounded-lg shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="bg-blue-600 text-white p-4 flex justify-between items-center">
            <div>
                <h3 class="font-bold">Hỗ trợ khách hàng</h3>
                <p class="text-xs text-blue-100">Chúng tôi luôn sẵn sàng hỗ trợ bạn</p>
            </div>
            <button onclick="toggleChat()" class="text-white hover:text-gray-200">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>

        <!-- Messages -->
        <div id="chatMessages" class="h-80 overflow-y-auto p-4 bg-gray-50 space-y-3">
            <!-- Bot Welcome Message -->
            <div class="flex items-start gap-2">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    CS
                </div>
                <div class="bg-white rounded-lg p-3 shadow-sm max-w-[70%]">
                    <p class="text-sm">Xin chào! Tôi có thể giúp gì cho bạn?</p>
                    <p class="text-xs text-gray-400 mt-1">Vừa xong</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="p-3 bg-gray-100 border-t">
            <p class="text-xs text-gray-600 mb-2">Câu hỏi thường gặp:</p>
            <div class="space-y-1">
                <button onclick="sendQuickMessage('Làm sao để theo dõi đơn hàng?')" class="w-full text-left text-xs bg-white hover:bg-gray-50 p-2 rounded border text-gray-700">
                    📦 Theo dõi đơn hàng
                </button>
                <button onclick="sendQuickMessage('Chính sách đổi trả như thế nào?')" class="w-full text-left text-xs bg-white hover:bg-gray-50 p-2 rounded border text-gray-700">
                    🔄 Chính sách đổi trả
                </button>
                <button onclick="sendQuickMessage('Thời gian giao hàng bao lâu?')" class="w-full text-left text-xs bg-white hover:bg-gray-50 p-2 rounded border text-gray-700">
                    🚚 Thời gian giao hàng
                </button>
            </div>
        </div>

        <!-- Input -->
        <div class="p-3 bg-white border-t flex gap-2">
            <input type="text" id="chatInput" placeholder="Nhập tin nhắn..." class="flex-1 px-3 py-2 border rounded-lg text-sm focus:outline-none focus:border-blue-500" onkeypress="if(event.key==='Enter') sendMessage()">
            <button onclick="sendMessage()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
function toggleChat() {
    const chatBox = document.getElementById('chatBox');
    const chatButton = document.getElementById('chatButton');
    chatBox.classList.toggle('hidden');
    
    if (!chatBox.classList.contains('hidden')) {
        document.getElementById('chatInput').focus();
    }
}

function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    
    if (!message) return;
    
    addUserMessage(message);
    input.value = '';
    
    // Simulate bot response
    setTimeout(() => {
        addBotResponse(message);
    }, 1000);
}

function sendQuickMessage(message) {
    addUserMessage(message);
    setTimeout(() => {
        addBotResponse(message);
    }, 1000);
}

function addUserMessage(message) {
    const messagesDiv = document.getElementById('chatMessages');
    const messageHtml = `
        <div class="flex items-start gap-2 justify-end">
            <div class="bg-blue-600 text-white rounded-lg p-3 shadow-sm max-w-[70%]">
                <p class="text-sm">${message}</p>
                <p class="text-xs text-blue-100 mt-1">Vừa xong</p>
            </div>
        </div>
    `;
    messagesDiv.insertAdjacentHTML('beforeend', messageHtml);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function addBotResponse(userMessage) {
    const messagesDiv = document.getElementById('chatMessages');
    let response = '';
    
    if (userMessage.includes('theo dõi') || userMessage.includes('đơn hàng')) {
        response = 'Bạn có thể theo dõi đơn hàng tại mục "Đơn hàng của tôi" trong tài khoản. Hoặc liên hệ hotline: 0123 456 789 để được hỗ trợ.';
    } else if (userMessage.includes('đổi trả')) {
        response = 'Chúng tôi hỗ trợ đổi trả trong vòng 30 ngày kể từ ngày nhận hàng. Sản phẩm phải còn nguyên tem mác và chưa qua sử dụng.';
    } else if (userMessage.includes('giao hàng')) {
        response = 'Thời gian giao hàng từ 2-3 ngày làm việc đối với nội thành và 3-5 ngày đối với ngoại thành. Miễn phí ship cho đơn từ 500.000đ.';
    } else if (userMessage.includes('thanh toán')) {
        response = 'Chúng tôi hỗ trợ thanh toán COD (tiền mặt khi nhận hàng) và chuyển khoản ngân hàng.';
    } else {
        response = 'Cảm ơn bạn đã liên hệ! Để được hỗ trợ tốt nhất, vui lòng gọi hotline: 0123 456 789 hoặc email: support@unishop.vn';
    }
    
    const messageHtml = `
        <div class="flex items-start gap-2">
            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                CS
            </div>
            <div class="bg-white rounded-lg p-3 shadow-sm max-w-[70%]">
                <p class="text-sm">${response}</p>
                <p class="text-xs text-gray-400 mt-1">Vừa xong</p>
            </div>
        </div>
    `;
    messagesDiv.insertAdjacentHTML('beforeend', messageHtml);
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
}
</script>
