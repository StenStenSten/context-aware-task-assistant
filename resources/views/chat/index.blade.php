@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-4">AI Chatbot</h1>

        <div id="chat-box" class="border rounded p-4 h-96 overflow-y-auto bg-gray-50 mb-4"></div>

        <form id="chat-form">
            @csrf
            <div class="flex">
                <input type="text" name="message" id="message-input" class="border p-2 flex-grow rounded-l"
                    placeholder="Type your message..." required>

                <button type="submit" class="bg-blue-600 text-white px-4 rounded-r">
                    Send
                </button>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById("chat-form");
        const box = document.getElementById("chat-box");
        const input = document.getElementById("message-input");

        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            let message = input.value.trim();
            if (!message) return;

            // Add user message
            box.innerHTML += `<p><strong>You:</strong> ${message}</p>`;
            input.value = "";

            const response = await fetch("{{ route('chat.send') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();

            // Add AI reply
            box.innerHTML += `<p><strong>AI:</strong> ${data.reply}</p>`;
            box.scrollTop = box.scrollHeight;
        });
    </script>
@endsection