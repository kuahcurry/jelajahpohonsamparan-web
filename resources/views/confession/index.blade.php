<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Konfesi - Perjalanan Istimewa Menanti 💕</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pink': {
                            50: '#fdf2f8',
                            100: '#fce7f3',
                            200: '#fbcfe8',
                            300: '#f9a8d4',
                            400: '#f472b6',
                            500: '#ec4899',
                            600: '#db2777',
                            700: '#be185d',
                            800: '#9d174d',
                            900: '#831843',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .heart-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Floating hearts decoration -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="heart-float absolute top-20 left-10 text-pink-300 text-2xl">💕</div>
        <div class="heart-float absolute top-40 right-20 text-pink-200 text-xl" style="animation-delay: 1s;">💖</div>
        <div class="heart-float absolute bottom-32 left-20 text-pink-300 text-lg" style="animation-delay: 2s;">💝</div>
        <div class="heart-float absolute bottom-20 right-10 text-pink-200 text-2xl" style="animation-delay: 0.5s;">💗</div>
    </div>

    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8 relative z-10">
        <!-- Header -->
        <div id="headerSection" class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Daftar dulu gih, baruuu bisa liat apa yang di dalem!</h1>
            <p class="text-gray-600">Berangkat dari website ini, kita bisa mulai perjalanan bareng...</p>
        </div>

        <!-- Registration Form -->
        <form id="registrationForm" class="space-y-6">
            <!-- Full Name -->
            <div>
                <label for="fullName" class="block text-sm font-medium text-gray-700 mb-2">
                    Namamuuuu siapaaa? Kalo bukan my pacar gausah kesini <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="fullName" 
                    name="full_name"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition duration-200"
                    placeholder="Masukkan nama lengkap kamu"
                    required
                >
                <div id="fullNameError" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <!-- Call Name -->
            <div>
                <label for="callName" class="block text-sm font-medium text-gray-700 mb-2">
                    Enaknya dipanggil apaaa? <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="callName" 
                    name="call_name"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition duration-200"
                    placeholder="Tebak panggilan sayang yang aku suka..."
                    required
                >
                <div id="callNameError" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <!-- Instagram Username -->
            <div>
                <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">
                    Cewek... Minta IG dong <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="instagram" 
                    name="instagram_username"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition duration-200"
                    placeholder="@usernamekamu"
                    required
                >
                <div id="instagramError" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <!-- Hobby -->
            <div>
                <label for="hobby" class="block text-sm font-medium text-gray-700 mb-2">
                    Hobimuuu apaaaaa? <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="hobby" 
                    name="hobby"
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition duration-200"
                    placeholder="Ceritain hal-hal yang kamu suka lakuin..."
                    required
                ></textarea>
                <div id="hobbyError" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <!-- Preference -->
            <div>
                <label for="preference" class="block text-sm font-medium text-gray-700 mb-2">
                    Preferensi seorang Naprit apaaa? <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="preference" 
                    name="preference"
                    rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition duration-200"
                    placeholder="Apa yang Naprit suka? Apa yang bikin Naprit bahagia?"
                    required
                ></textarea>
                <div id="preferenceError" class="text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <!-- Terms and Conditions -->
            <div class="space-y-3">
                <div class="flex items-start">
                    <input 
                        type="checkbox" 
                        id="terms" 
                        name="terms_accepted"
                        class="mt-1 h-4 w-4 text-pink-600 focus:ring-pink-500 border-gray-300 rounded"
                        required
                    >
                    <label for="terms" class="ml-2 text-sm text-gray-700">
                        Aku udah baca dan setuju dengan 
                        <button type="button" id="showTerms" class="text-pink-600 hover:text-pink-800 underline">
                            Syarat dan Ketentuan
                        </button> <span class="text-red-500">*</span>
                    </label>
                </div>
                <div id="termsError" class="text-red-500 text-sm hidden"></div>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit" 
                id="submitBtn"
                class="w-full bg-gradient-to-r from-pink-500 to-purple-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-pink-600 hover:to-purple-700 transition duration-300 transform hover:scale-105 shadow-lg"
            >
                <span id="submitText">Let's see what's Akip hid...</span>
                <span id="loadingText" class="hidden">We're making the magic happen...</span>
            </button>
        </form>

        <!-- Success Message -->
        <div id="successMessage" class="hidden text-center p-6">
            <div class="text-green-600 text-6xl mb-4">🎉</div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">HALOOOO NAPRIT MY BELOVEDDDD!</h2>
            <p class="text-gray-600 mb-4">The magical journey begin (maybe) right after this...</p>
            <button onclick="goToHome()" class="bg-gradient-to-r from-pink-500 to-purple-600 text-white py-2 px-6 rounded-lg font-semibold hover:from-pink-600 hover:to-purple-700 transition duration-300">
                Get into the Rollercoaster (tapi jangan ntar km aslam) of Experience!
            </button>
        </div>
    </div>

    <!-- Terms Modal -->
    <div id="termsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl p-6 max-w-lg w-full max-h-96 overflow-y-auto">
            <h2 class="text-2xl font-bold mb-4">Terms and Conditions of Relationship</h2>
            <div class="text-sm text-gray-700 space-y-3">
                <p><b>Effective Date: Saat dua hati resmi sepakat menjalin hubungan.<br></b></p>
                <p>1. Definitions <br>
                    "We/Us": merujuk pada kedua belah pihak dalam hubungan ini. <br>
                    "Love": rasa sayang, perhatian, dan kehangatan yang jadi inti hubungan. <br>
                    "Agreement": kesepakatan tidak tertulis yang sekarang ditulis biar makin jelas. <br> <br>

                    2. Acceptance of Agreement <br>
                    Dengan memutuskan untuk menjalani hubungan ini, kedua belah pihak sepakat untuk: <br>
                    Menghormati perasaan masing-masing. <br>
                    Menjaga komunikasi yang sehat. <br>
                    Saling percaya dan jujur. <br> <br>

                    3. Rights and Responsibilities <br>
                    3.1 Rights <br>
                    Setiap pihak berhak dicintai, didengarkan, dan diprioritaskan. <br>
                    Berhak untuk memiliki ruang pribadi (me-time) tanpa dianggap mengabaikan. <br>
                    3.2 Responsibilities <br>
                    Saling support dalam kondisi senang maupun sulit. <br>
                    Tidak menghilang tanpa kabar lebih dari 24 jam (kecuali force majeure: mati listrik, hp rusak, atau bencana alam). <br>
                    Menghargai batasan, privasi, dan kenyamanan pasangan. <br> <br>

                    4. Communication Clause <br>
                    Perbedaan pendapat wajib dibicarakan dengan kepala dingin. <br>
                    Nada marah, ghosting, dan passive-aggressive tidak disarankan. <br>
                    Minimal ada 1 (satu) ucapan "I love you" per hari (fleksibel menyesuaikan konteks). <br> <br>

                    5. Loyalty Policy <br>
                    Hubungan ini bersifat exclusive. <br>
                    Pihak ketiga (selain keluarga/teman) tidak boleh mengganggu stabilitas hubungan. <br> <br>

                    6. Termination Clause <br>
                    Hubungan ini dapat diakhiri apabila: <br>
                    Salah satu pihak melakukan pengkhianatan berat. <br>
                    Saling kehilangan rasa dan gagal menemukan solusi setelah usaha maksimal. <br> <br>

                    7. Governing Emotion <br>
                    Perjanjian ini dijalankan dengan dasar cinta, kasih sayang, dan komitmen tulus.</p>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button onclick="closeTerms()" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition duration-200">
                    Tutup
                </button>
                <button onclick="acceptTerms()" class="px-4 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition duration-200">
                    Wajib Setuju yh
                </button>
            </div>
        </div>
    </div>

    <script>
        // Use relative API URL - works for jelajahpohonsamparan.com
        const API_BASE_URL = '/api';
        
        console.log('API Base URL:', API_BASE_URL);

        // Terms modal functionality
        document.getElementById('showTerms').addEventListener('click', () => {
            document.getElementById('termsModal').classList.remove('hidden');
        });

        function closeTerms() {
            document.getElementById('termsModal').classList.add('hidden');
        }

        function acceptTerms() {
            document.getElementById('terms').checked = true;
            closeTerms();
        }

        // Form submission
        document.getElementById('registrationForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const loadingText = document.getElementById('loadingText');
            
            submitBtn.disabled = true;
            submitText.classList.add('hidden');
            loadingText.classList.remove('hidden');
            
            // Clear previous errors
            clearErrors();
            
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData.entries());
            data.terms_accepted = document.getElementById('terms').checked;
            
            try {
                const response = await fetch(`${API_BASE_URL}/confession/register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data),
                });
                
                const result = await response.json();
                console.log('Response status:', response.status);
                console.log('Response data:', result);
                
                if (response.ok) {
                    // Success - hide header and show success message
                    document.getElementById('headerSection').classList.add('hidden');
                    document.getElementById('registrationForm').classList.add('hidden');
                    document.getElementById('successMessage').classList.remove('hidden');
                } else {
                    // Handle validation errors
                    if (result.errors) {
                        console.log('Validation errors:', result.errors);
                        // Check for specific full_name or call_name validation errors
                        if (result.errors.full_name || result.errors.call_name) {
                            alert('Lah salah njir, tebak lah yang bener');
                            return;
                        }
                        displayErrors(result.errors);
                    } else {
                        alert(result.message || 'Registratisi gagal sayanggg, coba lagi yh.');
                    }
                }
            } catch (error) {
                console.error('Network/Connection Error:', error);
                // Check if it's a network connectivity issue
                if (!navigator.onLine) {
                    alert('Koneksi internet kamu bermasalah nih. Coba cek wifi/data kamu.');
                } else {
                    alert('Server lagi error atau belum nyala. Coba lagi nanti ya!');
                }
            } finally {
                submitBtn.disabled = false;
                submitText.classList.remove('hidden');
                loadingText.classList.add('hidden');
            }
        });

        function clearErrors() {
            const errorElements = document.querySelectorAll('[id$="Error"]');
            errorElements.forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
        }

        function displayErrors(errors) {
            for (const [field, messages] of Object.entries(errors)) {
                const errorElement = document.getElementById(field.replace('_', '') + 'Error');
                if (errorElement) {
                    errorElement.textContent = messages[0];
                    errorElement.classList.remove('hidden');
                }
            }
        }

        function goToHome() {
            window.location.href = '/confession/home';
        }
    </script>
</body>
</html>
