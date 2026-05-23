<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertanyaan Istimewa 💕</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pink': {
                            50: '#fdf2f8', 100: '#fce7f3', 200: '#fbcfe8', 300: '#f9a8d4',
                            400: '#f472b6', 500: '#ec4899', 600: '#db2777', 700: '#be185d',
                            800: '#9d174d', 900: '#831843',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .romantic-bg {
            background: linear-gradient(-45deg, #ff9a9e, #fecfef, #fecfef, #ff9a9e);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .floating-hearts {
            position: absolute; width: 100%; height: 100%; overflow: hidden;
            top: 0; left: 0; pointer-events: none;
        }
        .heart {
            position: absolute; font-size: 20px; color: rgba(255, 182, 193, 0.8);
            animation: float-up 6s infinite ease-in-out;
        }
        @keyframes float-up {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
        .heart-beat { animation: heartbeat 1.5s ease-in-out infinite; }
        @keyframes heartbeat {
            0%, 50%, 100% { transform: scale(1); }
            25%, 75% { transform: scale(1.1); }
        }
        .fade-in { animation: fadeIn 2s ease-in-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .slide-up { animation: slideUp 1s ease-out forwards; }
        @keyframes slideUp {
            from { transform: translateY(100px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .sparkle { animation: sparkle 2s ease-in-out infinite; }
        @keyframes sparkle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }
        .proposal-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .celebration { animation: celebration 0.6s ease-out; }
        @keyframes celebration {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .runaway-button {
            transition: all 0.3s ease-out;
            position: relative;
        }
    </style>
</head>
<body class="romantic-bg min-h-screen relative overflow-x-hidden">
    <div class="floating-hearts" id="heartsContainer"></div>
    
    <div class="min-h-screen flex items-center justify-center p-4 relative z-10">
        <div class="max-w-2xl w-full">
            
            <!-- Initial Proposal Card -->
            <div id="proposalCard" class="proposal-card rounded-3xl shadow-2xl p-12 text-center fade-in">
                <div class="mb-8">
                    <div class="text-8xl mb-6 heart-beat">💕</div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                        Pertanyaan Istimewa
                    </h1>
                    <div class="w-24 h-1 bg-gradient-to-r from-pink-400 to-purple-400 mx-auto rounded-full mb-6"></div>
                </div>
                
                <div class="mb-8 space-y-6">
                    <p class="text-lg md:text-xl text-gray-700 leading-relaxed">
                        Setelah semua momen indah yang kita lewati bersama, semua tawa, 
                        semua kenangan yang membuat hatiku berdebar...
                    </p>
                    <p class="text-lg md:text-xl text-gray-700 leading-relaxed">
                        Setiap foto bercerita, setiap video mengabadikan senyuman, 
                        dan setiap suara mengingatkanku mengapa kamu begitu istimewa bagiku.
                    </p>
                    <div class="flex justify-center space-x-4 text-3xl my-8">
                        <span class="sparkle">✨</span>
                        <span class="sparkle" style="animation-delay: 0.5s;">💖</span>
                        <span class="sparkle" style="animation-delay: 1s;">✨</span>
                    </div>
                </div>
                
                <div class="mb-8">
                    <button 
                        onclick="revealProposal()" 
                        class="bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 text-white text-xl font-bold py-4 px-8 rounded-full hover:from-pink-600 hover:via-red-600 hover:to-yellow-600 transition duration-300 transform hover:scale-105 shadow-xl heart-beat"
                    >
                        💫 Buka Pertanyaannya 💫
                    </button>
                </div>
            </div>
            
            <!-- The Big Question -->
            <div id="bigQuestion" class="proposal-card rounded-3xl shadow-2xl p-12 text-center hidden">
                <div class="mb-8">
                    <div class="text-9xl mb-6 heart-beat">💍</div>
                    <h1 class="text-5xl md:text-6xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-600 via-red-500 to-yellow-500 mb-6">
                        Mau Jadi Pacar Aku?
                    </h1>
                    <div class="w-32 h-1 bg-gradient-to-r from-pink-400 to-purple-400 mx-auto rounded-full mb-8"></div>
                </div>
                
                <div class="mb-12">
                    <p class="text-xl md:text-2xl text-gray-700 leading-relaxed mb-6">
                        Kamu berarti segalanya buat aku, dan aku gak bisa bayangin hari-hari tanpa kamu.
                    </p>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Mau nggak ngejalanin perjalanan ini sama aku? Mau jadi milik aku seperti aku berjanji jadi milik kamu?
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <button 
                        onclick="showAgreement('yes')" 
                        class="bg-gradient-to-r from-green-400 to-blue-500 text-white text-2xl font-bold py-6 px-8 rounded-2xl hover:from-green-500 hover:to-blue-600 transition duration-300 transform hover:scale-105 shadow-xl"
                    >
                        💕 YA! 💕
                    </button>
                    <button 
                        id="runawayButton"
                        class="runaway-button bg-gradient-to-r from-gray-400 to-gray-600 text-white text-xl font-bold py-6 px-8 rounded-2xl hover:from-gray-500 hover:to-gray-700 transition duration-300 transform hover:scale-105 shadow-xl"
                    >
                        💙 Mungkin Nanti 💙
                    </button>
                </div>
                
                <div class="flex justify-center space-x-4 text-4xl">
                    <span class="sparkle">🌟</span>
                    <span class="sparkle" style="animation-delay: 0.3s;">💖</span>
                    <span class="sparkle" style="animation-delay: 0.6s;">🌟</span>
                    <span class="sparkle" style="animation-delay: 0.9s;">💕</span>
                    <span class="sparkle" style="animation-delay: 1.2s;">🌟</span>
                </div>
            </div>
            
            <!-- Agreement Form -->
            <div id="agreementForm" class="proposal-card rounded-3xl shadow-2xl p-12 text-center hidden">
                <div class="mb-8">
                    <div id="agreementEmoji" class="text-8xl mb-6"></div>
                    <h2 id="agreementTitle" class="text-4xl font-bold text-gray-800 mb-4"></h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-pink-400 to-purple-400 mx-auto rounded-full mb-6"></div>
                </div>
                
                <div id="agreementContent" class="mb-8"></div>
                
                <form id="relationshipAgreement" class="space-y-6">
                    <div id="agreementOptions"></div>
                    
                    <div>
                        <label for="personalMessage" class="block text-lg font-medium text-gray-700 mb-3">
                            Tulis pesan buat aku 💌
                        </label>
                        <textarea 
                            id="personalMessage" 
                            name="message"
                            rows="4"
                            class="w-full px-6 py-4 border-2 border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition duration-200 text-lg"
                            placeholder="Ceritain perasaan kamu... 💕"
                        ></textarea>
                    </div>
                    
                    <button 
                        type="submit" 
                        id="submitAgreement"
                        class="w-full bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 text-white text-xl font-bold py-4 px-8 rounded-2xl hover:from-pink-600 hover:via-red-600 hover:to-yellow-600 transition duration-300 transform hover:scale-105 shadow-xl"
                    >
                        💖 Kirim Jawaban 💖
                    </button>
                </form>
            </div>
            
            <!-- Final Response -->
            <div id="finalResponse" class="proposal-card rounded-3xl shadow-2xl p-12 text-center hidden">
                <div id="responseContent"></div>
                
                <div class="mt-8">
                    <button 
                        onclick="restartJourney()" 
                        class="bg-gradient-to-r from-purple-500 to-pink-500 text-white text-lg font-bold py-3 px-8 rounded-full hover:from-purple-600 hover:to-pink-600 transition duration-300 transform hover:scale-105 shadow-xl"
                    >
                        🏠 Kembali ke Home
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div id="confetti" class="fixed inset-0 pointer-events-none z-50 hidden"></div>

    <script>
        const API_BASE_URL = '/api';
        let userChoice = '';

        function createFloatingHearts() {
            const heartsContainer = document.getElementById('heartsContainer');
            const hearts = ['💕', '💖', '💗', '💝', '🌸', '🌺', '🦋', '✨'];
            
            setInterval(() => {
                if (heartsContainer.children.length < 15) {
                    const heart = document.createElement('div');
                    heart.className = 'heart';
                    heart.textContent = hearts[Math.floor(Math.random() * hearts.length)];
                    heart.style.left = Math.random() * 100 + '%';
                    heart.style.animationDuration = (Math.random() * 3 + 4) + 's';
                    heart.style.fontSize = (Math.random() * 10 + 15) + 'px';
                    heartsContainer.appendChild(heart);
                    
                    setTimeout(() => {
                        if (heart.parentNode) heart.parentNode.removeChild(heart);
                    }, 7000);
                }
            }, 300);
        }

        function revealProposal() {
            document.getElementById('proposalCard').style.display = 'none';
            document.getElementById('bigQuestion').classList.remove('hidden');
            document.getElementById('bigQuestion').classList.add('slide-up');
        }

        function showAgreement(choice) {
            userChoice = choice;
            document.getElementById('bigQuestion').style.display = 'none';
            document.getElementById('agreementForm').classList.remove('hidden');
            document.getElementById('agreementForm').classList.add('slide-up');
            
            const agreementEmoji = document.getElementById('agreementEmoji');
            const agreementTitle = document.getElementById('agreementTitle');
            const agreementContent = document.getElementById('agreementContent');
            const agreementOptions = document.getElementById('agreementOptions');
            
            if (choice === 'yes') {
                agreementEmoji.textContent = '🎉';
                agreementTitle.textContent = 'Perjanjian Pacaran 💕';
                agreementContent.innerHTML = `
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        Keren! Sekarang kita bikin ini resmi dengan perjanjian pacaran kita:
                    </p>
                    <div class="text-left bg-pink-50 p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">💕 Janji Kita Berdua:</h3>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start"><span class="text-pink-500 mr-2">💖</span> Selalu jujur dan berkomunikasi terbuka</li>
                            <li class="flex items-start"><span class="text-pink-500 mr-2">🌟</span> Saling mendukung mimpi dan tujuan masing-masing</li>
                            <li class="flex items-start"><span class="text-pink-500 mr-2">🤗</span> Selalu ada di saat senang maupun susah</li>
                            <li class="flex items-start"><span class="text-pink-500 mr-2">😄</span> Gak pernah lupa untuk tertawa bareng</li>
                            <li class="flex items-start"><span class="text-pink-500 mr-2">💝</span> Menghargai setiap momen yang kita lewati bersama</li>
                        </ul>
                    </div>
                `;
                agreementOptions.innerHTML = `
                    <div class="space-y-4">
                        <label class="flex items-center text-lg">
                            <input type="radio" name="agreement" value="yes" class="mr-3 h-5 w-5 text-pink-600" required>
                            <span>💕 Ya, aku setuju jadi pacar kamu dan ikuti perjanjian pacaran kita</span>
                        </label>
                        <label class="flex items-center text-lg">
                            <input type="radio" name="agreement" value="reconsider" class="mr-3 h-5 w-5 text-pink-600">
                            <span>🤔 Aku perlu mikir lagi deh</span>
                        </label>
                    </div>
                `;
                createCelebrationEffect();
            } else {
                agreementEmoji.textContent = '💙';
                agreementTitle.textContent = 'Mungkin Kapan-kapan 💙';
                agreementContent.innerHTML = `
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        Aku ngerti kok, dan aku menghargai perasaan kamu. Makasih udah jujur sama aku.
                    </p>
                    <div class="text-left bg-blue-50 p-6 rounded-xl mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">💙 Apapun yang terjadi:</h3>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start"><span class="text-blue-500 mr-2">🤝</span> Persahabatan kita berarti segalanya buat aku</li>
                            <li class="flex items-start"><span class="text-blue-500 mr-2">⭐</span> Aku akan selalu ada buat kamu</li>
                            <li class="flex items-start"><span class="text-blue-500 mr-2">🌈</span> Kamu orang yang luar biasa</li>
                            <li class="flex items-start"><span class="text-blue-500 mr-2">💫</span> Mungkin nanti waktu kita akan datang</li>
                        </ul>
                    </div>
                `;
                agreementOptions.innerHTML = `
                    <div class="space-y-4">
                        <label class="flex items-center text-lg">
                            <input type="radio" name="agreement" value="no" class="mr-3 h-5 w-5 text-blue-600" required>
                            <span>💙 Aku menghargai perasaan kamu, tapi aku belum siap saat ini</span>
                        </label>
                        <label class="flex items-center text-lg">
                            <input type="radio" name="agreement" value="friends" class="mr-3 h-5 w-5 text-blue-600">
                            <span>🤗 Ayo tetap jadi temen deket dan lihat apa yang terjadi</span>
                        </label>
                    </div>
                `;
            }
        }

        function createCelebrationEffect() {
            const confetti = document.getElementById('confetti');
            confetti.classList.remove('hidden');
            
            for (let i = 0; i < 50; i++) {
                setTimeout(() => {
                    const confettiPiece = document.createElement('div');
                    confettiPiece.style.position = 'absolute';
                    confettiPiece.style.left = Math.random() * 100 + '%';
                    confettiPiece.style.top = '-50px';
                    confettiPiece.style.fontSize = '20px';
                    confettiPiece.textContent = ['🎉', '🎊', '💕', '💖', '🌟', '✨'][Math.floor(Math.random() * 6)];
                    confettiPiece.style.animation = 'float-up 3s ease-out forwards';
                    confetti.appendChild(confettiPiece);
                    
                    setTimeout(() => {
                        if (confettiPiece.parentNode) confettiPiece.parentNode.removeChild(confettiPiece);
                    }, 3000);
                }, i * 100);
            }
            
            setTimeout(() => confetti.classList.add('hidden'), 5000);
        }

        document.getElementById('relationshipAgreement').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const agreement = formData.get('agreement');
            const message = formData.get('message');
            
            try {
                const response = await fetch(`${API_BASE_URL}/confession/proposal/agreement`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ agreement, message }),
                });
                
                const result = await response.json();
                showFinalResponse(result);
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            }
        });

        function showFinalResponse(result) {
            document.getElementById('agreementForm').style.display = 'none';
            document.getElementById('finalResponse').classList.remove('hidden');
            document.getElementById('finalResponse').classList.add('slide-up');
            
            const responseContent = document.getElementById('responseContent');
            
            if (result.success) {
                responseContent.innerHTML = `
                    <div class="celebration">
                        <div class="text-8xl mb-6">🎊</div>
                        <h2 class="text-4xl font-bold text-green-600 mb-4">YES! 🎉💕</h2>
                        <div class="w-32 h-1 bg-gradient-to-r from-green-400 to-blue-400 mx-auto rounded-full mb-6"></div>
                        <p class="text-xl text-gray-700 leading-relaxed mb-6">${result.message}</p>
                        <div class="bg-green-50 p-6 rounded-xl mb-6">
                            <p class="text-lg text-green-700 mb-4">🌟 Selamat datang di perjalanan indah kita berdua! 🌟</p>
                            <p class="text-sm text-green-600">📱 Notifikasi WhatsApp udah dikirim otomatis!</p>
                        </div>
                        <div class="flex justify-center space-x-4 text-4xl">
                            <span class="sparkle">💕</span>
                            <span class="sparkle" style="animation-delay: 0.3s;">🎉</span>
                            <span class="sparkle" style="animation-delay: 0.6s;">💖</span>
                            <span class="sparkle" style="animation-delay: 0.9s;">🌟</span>
                        </div>
                    </div>
                `;
                createCelebrationEffect();
                if (result.whatsapp_url) {
                    setTimeout(() => window.open(result.whatsapp_url, '_blank'), 2000);
                }
            } else {
                responseContent.innerHTML = `
                    <div class="text-6xl mb-6">💙</div>
                    <h2 class="text-3xl font-bold text-blue-600 mb-4">Makasih Udah Jujur 💙</h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-blue-400 to-purple-400 mx-auto rounded-full mb-6"></div>
                    <p class="text-xl text-gray-700 leading-relaxed mb-6">${result.message}</p>
                    <div class="bg-blue-50 p-6 rounded-xl mb-6">
                        <p class="text-lg text-blue-700 mb-4">💫 Kamu tetap luar biasa, dan ini gak mengubah betapa istimewanya kamu buat aku. 💫</p>
                        <p class="text-sm text-blue-600">📱 A WhatsApp notification has been sent.</p>
                    </div>
                `;
                if (result.whatsapp_url) {
                    setTimeout(() => window.open(result.whatsapp_url, '_blank'), 2000);
                }
            }
        }

        function restartJourney() {
            window.location.href = '/confession/home';
        }

        window.addEventListener('load', () => {
            createFloatingHearts();
            setupRunawayButton();
        });

        function setupRunawayButton() {
            const runawayButton = document.getElementById('runawayButton');
            let attempts = 0;
            const maxAttempts = 5;
            
            function moveButton() {
                const container = runawayButton.parentElement;
                const containerRect = container.getBoundingClientRect();
                const buttonRect = runawayButton.getBoundingClientRect();
                
                const maxX = containerRect.width - buttonRect.width - 20;
                const maxY = 100;
                
                const randomX = Math.random() * maxX - (maxX / 2);
                const randomY = (Math.random() * maxY - (maxY / 2)) * (Math.random() > 0.5 ? 1 : -1);
                
                runawayButton.style.transform = `translateX(${randomX}px) translateY(${randomY}px)`;
                attempts++;
                
                if (attempts === 3) {
                    runawayButton.innerHTML = '😏 Kagak! Coba Lagi! 😏';
                } else if (attempts === 5) {
                    runawayButton.innerHTML = '🤔 Serius? 🤔';
                } else if (attempts >= maxAttempts) {
                    runawayButton.innerHTML = '😅 Oke Deh, Kamu Menang! 😅';
                    runawayButton.onclick = () => {
                        alert('😄 Haha! Kamu gigih banget! Tapi deep down, kita berdua tau jawaban yang sebenarnya... 💕');
                        setTimeout(() => showAgreement('yes'), 2000);
                    };
                    runawayButton.onmouseenter = null;
                    runawayButton.style.transform = 'translateX(0) translateY(0)';
                    return;
                }
            }
            
            runawayButton.addEventListener('mouseenter', moveButton);
            runawayButton.addEventListener('touchstart', moveButton);
            
            runawayButton.addEventListener('click', (e) => {
                if (attempts < maxAttempts) {
                    e.preventDefault();
                    const messages = ['😉 Not so fast!', '🏃‍♂️ Catch me if you can!', '😜 Nice try!', '🎯 Almost there!', '😂 One more time!'];
                    runawayButton.innerHTML = messages[Math.min(attempts - 1, messages.length - 1)];
                    setTimeout(() => {
                        if (attempts < 3) runawayButton.innerHTML = '💙 Mungkin Nanti 💙';
                        moveButton();
                    }, 800);
                }
            });
        }
    </script>
</body>
</html>
