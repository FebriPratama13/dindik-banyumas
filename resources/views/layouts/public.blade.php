<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinas Pendidikan Kabupaten Banyumas - @yield('title', 'Beranda')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Dinas Pendidikan Banyumas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="/berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="/dokumen">Dokumen Publik</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main style="min-height: 80vh;">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Banyumas. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

<button id="chat-toggle-btn" class="btn btn-primary rounded-circle shadow" style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; z-index: 1000;">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-chat-dots-fill" viewBox="0 0 16 16">
        <path d="M16 8c0 3.866-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.584.296-1.925.864-4.181 1.234-.2.032-.352-.176-.273-.362.354-.836.674-1.95.77-2.966C.744 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7zM5 8a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
    </svg>
</button>

<div id="chat-window" class="card shadow-lg d-none" style="position: fixed; bottom: 90px; right: 20px; width: 350px; height: 450px; z-index: 1000; display: flex; flex-direction: column;">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Tanya Asisten AI Dinas</h6>
        <button id="close-chat-btn" class="btn-close btn-close-white" aria-label="Close"></button>
    </div>
    
    <div id="chat-messages" class="card-body" style="overflow-y: auto; flex-grow: 1; background-color: #f8f9fa;">
        <div class="mb-2 text-start">
            <span class="badge bg-secondary text-wrap text-start p-2" style="font-size: 0.9rem;">
                Halo! Saya asisten virtual Dinas Pendidikan Banyumas. Ada yang bisa saya bantu terkait informasi sekolah atau dinas?
            </span>
        </div>
    </div>
    
    <div class="card-footer">
        <div class="input-group">
            <input type="text" id="chat-input" class="form-control" placeholder="Ketik pertanyaan di sini..." autocomplete="off">
            <button class="btn btn-primary" id="send-btn" type="button">Kirim</button>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const chatToggleBtn = document.getElementById('chat-toggle-btn');
        const chatWindow = document.getElementById('chat-window');
        const closeChatBtn = document.getElementById('close-chat-btn');
        const sendBtn = document.getElementById('send-btn');
        const chatInput = document.getElementById('chat-input');
        const chatMessages = document.getElementById('chat-messages');

        // Buka/Tutup Chat Window
        chatToggleBtn.addEventListener('click', () => {
            chatWindow.classList.toggle('d-none');
        });

        closeChatBtn.addEventListener('click', () => {
            chatWindow.classList.add('d-none');
        });

        // Fungsi untuk menambahkan pesan ke UI
        function appendMessage(sender, message, isError = false) {
            const messageDiv = document.createElement('div');
            messageDiv.className = sender === 'user' ? 'mb-2 text-end' : 'mb-2 text-start';
            
            const badgeClass = sender === 'user' ? 'bg-primary' : (isError ? 'bg-danger' : 'bg-secondary');
            
            messageDiv.innerHTML = `
                <span class="badge ${badgeClass} text-wrap text-${sender === 'user' ? 'end' : 'start'} p-2" style="font-size: 0.9rem;">
                    ${message}
                </span>
            `;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight; // Auto-scroll ke bawah
        }

        // Fungsi kirim pesan ke Backend Laravel
        async function sendMessage() {
            const message = chatInput.value.trim();
            if (!message) return;

            // Tampilkan pesan user di UI
            appendMessage('user', message);
            chatInput.value = ''; // Kosongkan input
            
            // Tambahkan indikator loading (opsional)
            appendMessage('bot', 'Mengetik...');
            const loadingMsg = chatMessages.lastChild;

            try {
                // Ambil CSRF token dari meta tag
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Kirim request ke route Laravel yang kita buat sebelumnya
                const response = await fetch('/chatbot/ask', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: message })
                });

                const data = await response.json();
                
                // Hapus tulisan "Mengetik..."
                chatMessages.removeChild(loadingMsg);

                if (response.ok) {
                    // Tampilkan balasan dari Gemini
                    appendMessage('bot', data.reply);
                } else {
                    appendMessage('bot', data.reply || 'Terjadi kesalahan pada sistem.', true);
                }

            } catch (error) {
                chatMessages.removeChild(loadingMsg);
                appendMessage('bot', 'Gagal terhubung ke server. Periksa koneksi internetmu.', true);
            }
        }

        // Event listener klik tombol kirim
        sendBtn.addEventListener('click', sendMessage);

        // Event listener tekan Enter di keyboard
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    });
</script>
</body>
</html>