@extends('layouts.app')

@section('content')
    <div
        class="flex flex-col h-[85vh] max-w-4xl mx-auto my-6 bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="bg-blue-600 p-4 text-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-robot text-xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg">Personal Assistant</h1>
                    <p class="text-xs text-blue-100 flex items-center">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse mr-2"></span>
                        Local AI Active (Qwen 2.5)
                    </p>
                </div>
            </div>
        </div>

        <div id="chat-box" class="flex-grow overflow-y-auto p-6 space-y-4 bg-gray-50 flex flex-col">
            <div
                class="self-start bg-white border border-gray-200 text-gray-800 p-3 rounded-2xl rounded-tl-none shadow-sm max-w-[80%]">
                Hello! How can I help you with your tasks or habits today?
            </div>
            @foreach($history as $chat)
                <div class="self-end bg-blue-600 text-white p-3 rounded-2xl rounded-tr-none shadow-md max-w-[80%]">
                    {{ $chat->message }}
                </div>
                <div class="self-start bg-white border border-gray-200 text-gray-800 p-3 rounded-2xl rounded-tl-none shadow-sm max-w-[80%]">
                    {{ $chat->reply }}
                </div>
            @endforeach
        </div>

        <div id="typing-indicator" class="hidden px-6 py-2 text-xs text-gray-500 italic">
            Assistant is thinking...
        </div>

        <div class="p-4 border-t border-gray-100 bg-white">
            <form id="chat-form" class="relative">
                @csrf
                <input type="text" name="message" id="message-input"
                    class="w-full border-gray-200 focus:ring-blue-500 focus:border-blue-500 rounded-full pl-4 pr-12 py-3 bg-gray-100"
                    placeholder="Type your message..." required autocomplete="off">
                <button type="submit" id="send-btn"
                    class="absolute right-2 top-1.5 bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full transition-all flex items-center justify-center w-9 h-9">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-90" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
            <p class="text-[10px] text-gray-400 text-center mt-2">Powered by Ollama</p>
        </div>
    </div>

    <script>
        const form = document.getElementById("chat-form");
        const box = document.getElementById("chat-box");
        const input = document.getElementById("message-input");
        const indicator = document.getElementById("typing-indicator");
        const sendBtn = document.getElementById("send-btn");

        function appendMessage(role, text) {
            const isUser = role === 'user';
            const msgDiv = document.createElement('div');
            msgDiv.className = isUser ? 'self-end bg-blue-600 text-white p-3 rounded-2xl rounded-tr-none shadow-md max-w-[80%]'
                : 'self-start bg-white border border-gray-200 text-gray-800 p-3 rounded-2xl rounded-tl-none shadow-sm max-w-[80%]';

            msgDiv.textContent = text;
            box.appendChild(msgDiv);
            box.scrollTop = box.scrollHeight;
        }

        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            let message = input.value.trim();
            if (!message) return;

            appendMessage('user', message);
            input.value = "";
            input.disabled = true;
            indicator.classList.remove('hidden');

            let lat = null, lng = null;
            try {
                const position = await new Promise((resolve, reject) => {
                    navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 5000 });
                });
                lat = position.coords.latitude;
                lng = position.coords.longitude;
            } catch (err) {
                console.warn("GPS access denied or timeout.");
            }

            try {
                const response = await fetch("{{ route('chat.send') }}", {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message, lat, lng })
                });

                const raw = await response.text();
                let data;
                try {
                    data = JSON.parse(raw);
                } catch {
                    appendMessage('ai', "The assistant could not return a valid response. Please try again.");
                    return;
                }

                if (!response.ok) {
                    appendMessage('ai', data.reply || data.message || ("Request failed (" + response.status + ")."));
                    return;
                }

                appendMessage('ai', data.reply ?? "No reply in response.");
            } catch (error) {
                console.error(error);
                appendMessage('ai', 'Error: Could not connect to the AI engine.');
            } finally {
                indicator.classList.add('hidden');
                input.disabled = false;
                input.focus();
            }
        });
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection
