<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Dinas Pendidikan Kab. Banyumas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Scrollbar kustom untuk area chat */
        #chat-messages::-webkit-scrollbar { width: 6px; }
        #chat-messages::-webkit-scrollbar-track { background: transparent; }
        #chat-messages::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-blue-800 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo_dindik.png') }}" alt="Logo Dindik Banyumas" class="w-10 h-10 object-contain">
                    <span class="font-bold text-xl tracking-wide">Dindik Banyumas</span>
                </div>
                <div class="hidden md:flex space-x-6 text-sm font-medium">
                    <a href="#" class="hover:text-yellow-300 transition">Beranda</a>
                    <a href="#profil" class="hover:text-yellow-300 transition">Profil Dinas</a>
                    <a href="#layanan" class="hover:text-yellow-300 transition">Layanan</a>
                    <a href="#berita" class="hover:text-yellow-300 transition">Berita</a>
                    <a href="{{ route('publik.dokumen') ?? '#' }}" class="hover:text-yellow-300 transition">Dokumen</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-gradient-to-br from-blue-900 to-blue-700 text-white">
        <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">Mewujudkan Pendidikan Banyumas <br><span class="text-yellow-400">Berkualitas & Berkarakter</span></h1>
            <p class="text-lg text-blue-100 max-w-2xl mx-auto mb-10">Pusat informasi, layanan administrasi, dan dokumentasi resmi Dinas Pendidikan Kabupaten Banyumas yang transparan dan akuntabel.</p>
            <div class="flex justify-center gap-4">
                <a href="#layanan" class="bg-yellow-400 text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-yellow-300 transition shadow-lg">Layanan Publik</a>
                <a href="{{ route('publik.dokumen') ?? '#' }}" class="bg-transparent border border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-900 transition">Cari Dokumen</a>
            </div>
        </div>
    </header>

    <section id="profil" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-12 items-center">
                <div class="md:w-1/2">
                    <div class="aspect-video bg-gray-200 rounded-xl overflow-hidden shadow-lg border border-gray-100">
                        <img src="{{ asset('images/gedung_dindik.jpg') }}" 
                            alt="Gedung Dinas Pendidikan Kabupaten Banyumas" 
                            class="w-full h-full object-cover transform hover:scale-105 transition duration-500">
                    </div>
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Tentang Dinas Pendidikan</h2>
                    <div class="w-16 h-1 bg-yellow-400 mb-6"></div>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Dinas Pendidikan Kabupaten Banyumas adalah unsur pelaksana urusan pemerintahan bidang pendidikan yang menjadi kewenangan daerah. Kami berkomitmen untuk terus meningkatkan akses, mutu, relevansi, dan daya saing pendidikan di wilayah Banyumas.
                    </p>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&check;</span> Pembinaan SD, SMP, dan PAUD</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&check;</span> Pengembangan Karir Pendidik & Tenaga Kependidikan</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">&check;</span> Pengelolaan Dana Bantuan Operasional Sekolah (BOS)</li>
                    </ul>
                    <a href="{{ route('publik.profil') }}" class="inline-block mt-8 text-blue-700 font-semibold hover:underline">Baca Profil Lengkap &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Layanan Utama</h2>
            <p class="text-gray-500 mb-12">Akses cepat menuju portal layanan pendidikan</p>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Info PPDB</h3>
                    <p class="text-sm text-gray-500">Penerimaan Peserta Didik Baru Online</p>
                </a>
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Layanan GTK</h3>
                    <p class="text-sm text-gray-500">Info Guru dan Tenaga Kependidikan</p>
                </a>
                <a href="{{ route('publik.dokumen') ?? '#' }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Dokumen Publik</h3>
                    <p class="text-sm text-gray-500">Unduh Juknis, Edaran, dan Peraturan</p>
                </a>
                <a href="#" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition group">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Pengaduan</h3>
                    <p class="text-sm text-gray-500">Layanan aspirasi dan pengaduan masyarakat</p>
                </a>
            </div>
        </div>
    </section>

    <main id="berita" class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800 border-l-4 border-yellow-400 pl-3">Kabar Terbaru</h2>
            <a href="{{ route('publik.berita') ?? '#' }}" class="text-blue-600 font-semibold hover:underline">Lihat Semua Berita &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse ($berita as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                    <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-400 text-sm">Tanpa Gambar</span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-2">
                            {{ $item->category->name }}
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-blue-700">
                            <a href="{{ route('publik.baca-berita', $item->slug) ?? '#' }}">{{ $item->title }}</a>
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-1">
                            {{ Str::limit(strip_tags($item->content), 120) }}
                        </p>
                        <div class="flex items-center text-xs text-gray-400 mt-auto border-t pt-4">
                            <span>Admin Dindik</span>
                            <span class="mx-2">&bull;</span>
                            <span>{{ $item->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500">Belum ada publikasi terbaru.</p>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="bg-gray-900 text-gray-400 py-12 border-t-4 border-yellow-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h4 class="text-white text-lg font-bold mb-4">Dinas Pendidikan Kab. Banyumas</h4>
                <p class="text-sm leading-relaxed">Jl. Perintis Kemerdekaan No.75, Purwokerto Selatan, Kabupaten Banyumas, Jawa Tengah.</p>
            </div>
            <div>
                <h4 class="text-white text-lg font-bold mb-4">Tautan Penting</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Kementerian Pendidikan</a></li>
                    <li><a href="#" class="hover:text-white transition">Pemerintah Kab. Banyumas</a></li>
                    <li><a href="#" class="hover:text-white transition">Data Pokok Pendidikan (Dapodik)</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white text-lg font-bold mb-4">Kontak Kami</h4>
                <ul class="space-y-2 text-sm">
                    <li>Email: dindik@banyumaskab.go.id</li>
                    <li>Telp: (0281) 636198</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-sm">
            <p>&copy; {{ date('Y') }} Dinas Pendidikan Kabupaten Banyumas. Dikembangkan untuk Pengabdian Masyarakat.</p>
        </div>
    </footer>

    <button id="chat-toggle-btn" class="fixed bottom-6 right-6 w-14 h-14 bg-blue-600 text-white rounded-full shadow-2xl flex items-center justify-center hover:bg-blue-700 transition duration-300 z-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
    </button>

    <div id="chat-window" class="hidden fixed bottom-24 right-6 w-80 md:w-96 h-[28rem] bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 flex flex-col overflow-hidden transition-all duration-300 transform scale-100 origin-bottom-right">
        
        <div class="bg-blue-600 text-white px-4 py-3 flex justify-between items-center shadow-sm z-10">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                <h6 class="font-semibold text-sm m-0">Asisten AI Dindik</h6>
            </div>
            <button id="close-chat-btn" class="text-white hover:text-gray-200 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 bg-blue-50/50 space-y-4">
            <div class="flex justify-start">
                <div class="bg-white border border-gray-100 text-gray-700 rounded-2xl rounded-tl-none px-4 py-2.5 text-sm max-w-[85%] shadow-sm leading-relaxed">
                    Halo! 👋 Saya asisten virtual Dinas Pendidikan Banyumas. Ada informasi yang bisa saya bantu carikan hari ini?
                </div>
            </div>
        </div>
        
        <div class="p-3 bg-white border-t border-gray-100">
            <div class="flex items-center bg-gray-100 rounded-full p-1 border border-transparent focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-100 transition-all">
                <input type="text" id="chat-input" class="flex-1 bg-transparent border-none px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-0 placeholder-gray-400" placeholder="Tulis pertanyaanmu..." autocomplete="off">
                <button id="send-btn" class="bg-blue-600 text-white rounded-full p-2 h-8 w-8 flex items-center justify-center hover:bg-blue-700 transition flex-shrink-0 mr-1 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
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
                chatWindow.classList.toggle('hidden');
                if(!chatWindow.classList.contains('hidden')) {
                    chatInput.focus();
                }
            });

            closeChatBtn.addEventListener('click', () => {
                chatWindow.classList.add('hidden');
            });

            // Fungsi untuk menambahkan pesan ke UI (disesuaikan dengan Tailwind)
            function appendMessage(sender, message, isError = false) {
                const messageContainer = document.createElement('div');
                messageContainer.className = sender === 'user' ? 'flex justify-end' : 'flex justify-start';
                
                let bubbleClass = '';
                if (sender === 'user') {
                    // Balon chat user (Biru, sudut kanan bawah siku)
                    bubbleClass = 'bg-blue-600 text-white rounded-2xl rounded-tr-none px-4 py-2.5 text-sm max-w-[85%] shadow-sm leading-relaxed';
                } else {
                    // Balon chat bot (Putih/Merah, sudut kiri atas siku)
                    const bgClass = isError ? 'bg-red-50 border-red-200 text-red-600' : 'bg-white border-gray-100 text-gray-700';
                    bubbleClass = `${bgClass} border rounded-2xl rounded-tl-none px-4 py-2.5 text-sm max-w-[85%] shadow-sm leading-relaxed`;
                }
                
                // Render Markdown sederhana (Opsional: mengubah **teks** menjadi bold dan \n menjadi <br>)
                const formattedMessage = message
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\n/g, '<br>');

                messageContainer.innerHTML = `<div class="${bubbleClass}">${formattedMessage}</div>`;
                chatMessages.appendChild(messageContainer);
                chatMessages.scrollTop = chatMessages.scrollHeight; // Auto-scroll
            }

            // Fungsi kirim pesan ke Backend Laravel
            async function sendMessage() {
                const message = chatInput.value.trim();
                if (!message) return;

                // Tampilkan pesan user
                appendMessage('user', message);
                chatInput.value = '';
                
                // Tambahkan indikator loading
                const loadingId = 'loading-' + Date.now();
                const loadingHTML = `
                <div id="${loadingId}" class="flex justify-start">
                    <div class="bg-white border border-gray-100 rounded-2xl rounded-tl-none px-4 py-3 text-sm max-w-[85%] shadow-sm flex items-center gap-1">
                        <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
                        <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s;"></div>
                        <div class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s;"></div>
                    </div>
                </div>`;
                chatMessages.insertAdjacentHTML('beforeend', loadingHTML);
                chatMessages.scrollTop = chatMessages.scrollHeight;

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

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
                    
                    // Hapus indikator loading
                    document.getElementById(loadingId).remove();

                    if (response.ok) {
                        appendMessage('bot', data.reply);
                    } else {
                        appendMessage('bot', data.reply || 'Maaf, terjadi kesalahan sistem.', true);
                    }

                } catch (error) {
                    document.getElementById(loadingId).remove();
                    appendMessage('bot', 'Gagal terhubung ke server. Periksa koneksi internetmu.', true);
                }
            }

            // Event listener
            sendBtn.addEventListener('click', sendMessage);
            chatInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
        });
    </script>
</body>
</html>