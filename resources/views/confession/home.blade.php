<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perjalanan Indah Kita 💕</title>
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
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .pulse-heart {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        .media-placeholder {
            background: linear-gradient(45deg, #f3f4f6, #e5e7eb);
            background-size: 20px 20px;
            background-image: 
                linear-gradient(45deg, rgba(255,255,255,.2) 25%, transparent 25%), 
                linear-gradient(-45deg, rgba(255,255,255,.2) 25%, transparent 25%), 
                linear-gradient(45deg, transparent 75%, rgba(255,255,255,.2) 75%), 
                linear-gradient(-45deg, transparent 75%, rgba(255,255,255,.2) 75%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-sm shadow-lg sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-800">
                        <span class="pulse-heart">💕</span> Museum of You, and Us! 💕
                    </h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="pulse-heart text-pink-500 text-2xl">💖</div>
                    <span class="text-gray-600">Halooooo, Sayang!</span>
                    <div class="pulse-heart text-pink-500 text-2xl">💖</div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">
                The beauty of our captured moments 📸
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Setiap momen yang tertangkap, setiap tawa yang terlempar, setiap kenangan yang tercipta bersamamu. 
                Membuatku sadar betapa asik dan berharga di setiap detik yang kita lalui bersama.
                Ini adalah cerita kita yang diceritakan melalui visual, gerakan, dan suara yang berakar dari cinta.
            </p>
        </div>

        <!-- Photo Gallery Section -->
        <section class="mb-16">
            <div class="flex items-center justify-center mb-8">
                <div class="flex-grow h-px bg-pink-300"></div>
                <h3 class="px-6 text-2xl font-semibold text-gray-800 flex items-center">
                    <span class="mr-2">📷</span>
                    Galeri Foto
                    <span class="ml-2">🌸</span>
                </h3>
                <div class="flex-grow h-px bg-pink-300"></div>
            </div>
            
            <div id="photoGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Photos will be loaded dynamically from Google Drive -->
                <div class="text-center col-span-full py-8">
                    <div class="text-4xl mb-4">📸</div>
                    <p class="text-gray-600">Loading beautiful memories...</p>
                </div>
            </div>
        </section>

        <!-- Video Gallery Section -->
        <section class="mb-16">
            <div class="flex items-center justify-center mb-8">
                <div class="flex-grow h-px bg-purple-300"></div>
                <h3 class="px-6 text-2xl font-semibold text-gray-800 flex items-center">
                    <span class="mr-2">🎬</span>
                    Video Collection
                    <span class="ml-2">🎭</span>
                </h3>
                <div class="flex-grow h-px bg-purple-300"></div>
            </div>
            
            <div class="flex justify-center">
                <div id="videoContainer" class="w-full max-w-2xl">
                    <div class="card-hover bg-white rounded-2xl shadow-lg overflow-hidden">
                        <div class="media-placeholder h-80 flex items-center justify-center relative">
                            <div class="text-center">
                                <div class="text-8xl mb-4">🎥</div>
                                <p class="text-gray-600 font-medium text-lg">Upload Video to Google Drive</p>
                                <p class="text-sm text-gray-400">Replace with video file ID</p>
                            </div>
                            <div class="absolute bottom-4 right-4 bg-black/70 text-white px-3 py-1 rounded-full text-sm">
                                00:00
                            </div>
                        </div>
                        <div class="p-6">
                            <h4 class="font-semibold text-gray-800 text-lg">Our Beautiful Journey 💕</h4>
                            <p class="text-gray-600 mt-2">The story of us, captured in moving pictures and filled with love...</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- My Writing for You Section -->
        <section class="mb-16">
            <div class="flex items-center justify-center mb-8">
                <div class="flex-grow h-px bg-yellow-300"></div>
                <h3 class="px-6 text-2xl font-semibold text-gray-800 flex items-center">
                    <span class="mr-2">✍️</span>
                    Tulisan Aku Buat Kamu
                    <span class="ml-2">💌</span>
                </h3>
                <div class="flex-grow h-px bg-yellow-300"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Writing 1 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">💕</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Tentang Senyuman Kamu</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Senyuman kamu itu kayak matahari pagi yang selalu berhasil ngusir gelap di hari-hari aku. 
                        Setiap kali kamu senyum, dunia jadi lebih indah dan hidup aku jadi lebih bermakna. 
                        Aku bisa menatap senyuman itu selamanya tanpa pernah bosan.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Dengan cinta, untukmu</div>
                </div>

                <!-- Writing 2 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">🌙</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Malam-Malam Tanpa Kamu</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Di malam yang sunyi, aku sering kepikiran kamu. Gimana kabarmu, apa yang lagi kamu lakuin, 
                        apakah kamu juga mikirin aku? Bintang-bintang di langit jadi saksi betapa aku rindu 
                        ngobrol sama kamu sampai larut.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Dalam rindu yang mendalam</div>
                </div>

                <!-- Writing 3 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">🦋</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Perubahan yang Kamu Bawa</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Sejak mengenal kamu, aku jadi versi yang lebih baik dari diriku. Kamu mengajarkan aku 
                        arti kebahagiaan yang sederhana, cinta yang tulus, dan harapan yang tak pernah padam. 
                        Terima kasih sudah menjadi alasan aku untuk terus berkembang.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Dengan rasa syukur</div>
                </div>

                <!-- Writing 4 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">🌸</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Ketika Kamu Tertawa</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Tawa kamu itu musik terindah yang pernah aku dengar. Genuine, hangat, dan bikin hati 
                        tenang. Aku rela melakukan hal konyol apapun cuma buat denger tawa kamu lagi. 
                        Karena di sana, aku nemuin kebahagiaan yang paling murni.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Penggemar tawa terindahmu</div>
                </div>

                <!-- Writing 5 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">⭐</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Mimpi Tentang Kita</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Aku sering bermimpi tentang masa depan kita. Jalan-jalan bareng ke tempat yang belum 
                        pernah kita kunjungi, ketawa bareng di pagi hari, dan berbagi cerita di sore yang 
                        tenang. Semua mimpi itu terasa sempurna karena ada kamu di dalamnya.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Pemimpi yang berharap</div>
                </div>

                <!-- Writing 6 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">🍃</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Kedamaian di Dekatmu</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Ada sesuatu yang magic dari kehadiran kamu. Entah kenapa, semua masalah jadi terasa 
                        ringan, semua beban jadi mudah ditanggung. Kamu kayak tempat pulang yang selalu aku 
                        rindukan, safe space yang bikin aku bisa jadi diri sendiri tanpa takut.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Dalam kedamaian hati</div>
                </div>

                <!-- Writing 7 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">🎨</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Kamu dalam Setiap Warna</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Kalau hidup ini lukisan, kamu adalah semua warna yang bikin lukisan itu indah. 
                        Merah dari semangat kamu, biru dari ketenangan yang kamu bawa, kuning dari 
                        keceriaan kamu, dan pink dari kelembutan hati kamu. Tanpa kamu, hidupku cuma hitam putih.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Pelukis hidup yang bersyukur</div>
                </div>

                <!-- Writing 8 -->
                <div class="card-hover bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="text-3xl mr-3">💫</div>
                        <h4 class="font-semibold text-gray-800 text-lg">Janji Untukmu</h4>
                    </div>
                    <p class="text-gray-700 leading-relaxed">
                        Aku berjanji akan selalu ada buat kamu, dalam suka maupun duka. Akan jadi pendengar 
                        terbaik untuk semua cerita kamu, pelindung ketika dunia terasa kejam, dan penyemangat 
                        ketika kamu merasa lelah. Karena kamu layak mendapatkan cinta yang sebesar itu.
                    </p>
                    <div class="mt-4 text-sm text-gray-500 italic">- Janji yang tak akan pernah pudar</div>
                </div>
            </div>
        </section>

        <!-- Audio Gallery Section -->
        <section class="mb-16">
            <div class="flex items-center justify-center mb-8">
                <div class="flex-grow h-px bg-blue-300"></div>
                <h3 class="px-6 text-2xl font-semibold text-gray-800 flex items-center">
                    <span class="mr-2">🎵</span>
                    Audio Memories
                    <span class="ml-2">🎶</span>
                </h3>
                <div class="flex-grow h-px bg-blue-300"></div>
            </div>
            
            <div id="audioGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Audio files will be loaded dynamically from Google Drive -->
                <div class="text-center col-span-full py-8">
                    <div class="text-4xl mb-4">🎧</div>
                    <p class="text-gray-600">Loading sweet melodies...</p>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <div class="text-center bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl p-12">
            <h3 class="text-3xl font-bold text-gray-800 mb-4">
                Ready for Something Special? ✨
            </h3>
            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                Our journey together has been amazing, but I have something very important to ask you...
                Are you ready to take the next step with me?
            </p>
            <button 
                onclick="goToProposal()" 
                class="bg-gradient-to-r from-pink-500 via-red-500 to-yellow-500 text-white text-xl font-bold py-4 px-12 rounded-full hover:from-pink-600 hover:via-red-600 hover:to-yellow-600 transition duration-300 transform hover:scale-105 shadow-2xl pulse-heart"
            >
                💖 Something Special Awaits 💖
            </button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white/90 backdrop-blur-sm mt-20 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-gray-600 text-lg">
                Made with 💕 for someone very special
            </p>
            <div class="mt-4 flex justify-center space-x-4 text-3xl">
                <span class="pulse-heart">💕</span>
                <span class="pulse-heart" style="animation-delay: 0.5s;">💖</span>
                <span class="pulse-heart" style="animation-delay: 1s;">💗</span>
                <span class="pulse-heart" style="animation-delay: 1.5s;">💝</span>
            </div>
        </div>
    </footer>

    <script>
        // Google Drive Image Configuration
        const GOOGLE_DRIVE_IMAGES = {
            photos: [
                {
                    id: 'YOUR_GOOGLE_DRIVE_FILE_ID_1',
                    title: 'Pertemuan Pertama Kita 💕',
                    description: 'Hari dimana segalanya berubah...',
                    placeholder: '📸'
                },
                {
                    id: 'YOUR_GOOGLE_DRIVE_FILE_ID_2',
                    title: 'Beautiful Day Together ☀️',
                    description: 'Sunshine and smiles...',
                    placeholder: '🌺'
                },
                {
                    id: 'YOUR_GOOGLE_DRIVE_FILE_ID_3',
                    title: 'Laughing Together 😄',
                    description: 'Joy in every moment...',
                    placeholder: '🎀'
                },
                {
                    id: 'YOUR_GOOGLE_DRIVE_FILE_ID_4',
                    title: 'Celebrating Us 🎉',
                    description: 'Special moments worth remembering...',
                    placeholder: '💐'
                },
                {
                    id: 'YOUR_GOOGLE_DRIVE_FILE_ID_5',
                    title: 'Under the Stars ⭐',
                    description: 'When the night sky witnessed our love...',
                    placeholder: '🌙'
                },
                {
                    id: 'YOUR_GOOGLE_DRIVE_FILE_ID_6',
                    title: 'Exploring Together 🗺️',
                    description: 'New places, shared experiences...',
                    placeholder: '🦋'
                }
            ],
            video: {
                id: 'YOUR_GOOGLE_DRIVE_VIDEO_ID',
                title: 'Our Beautiful Journey 💕',
                description: 'The story of us, captured in moving pictures and filled with love...'
            },
            audio: [
                {
                    id: 'YOUR_GOOGLE_DRIVE_AUDIO_ID_1',
                    title: 'Sweet Whispers 💕',
                    description: 'Your voice saying sweet things...',
                    placeholder: '🎤',
                    type: 'Voice Note',
                    color: 'pink'
                },
                {
                    id: 'YOUR_GOOGLE_DRIVE_AUDIO_ID_2',
                    title: 'Our Special Song 🎵',
                    description: 'The melody that reminds us of each other...',
                    placeholder: '🎼',
                    type: 'Our Song',
                    color: 'blue'
                },
                {
                    id: 'YOUR_GOOGLE_DRIVE_AUDIO_ID_3',
                    title: 'Laughter Track 😄',
                    description: 'The sound of your beautiful laughter...',
                    placeholder: '🎧',
                    type: 'Recording',
                    color: 'green'
                }
            ]
        };

        const API_BASE_URL = '/api';

        function getGoogleDriveImageUrl(fileId) {
            return `https://drive.google.com/uc?export=view&id=${fileId}`;
        }

        function getGoogleDriveThumbnailUrl(fileId, size = 400) {
            return `https://drive.google.com/thumbnail?id=${fileId}&sz=w${size}`;
        }

        window.addEventListener('load', () => {
            loadGoogleDriveImages();
            checkAccess();
        });

        function loadGoogleDriveImages() {
            const photoGrid = document.getElementById('photoGrid');
            const videoContainer = document.getElementById('videoContainer');
            const audioGrid = document.getElementById('audioGrid');

            if (photoGrid) {
                photoGrid.innerHTML = '';
                GOOGLE_DRIVE_IMAGES.photos.forEach((photo, index) => {
                    const photoCard = createPhotoCard(photo, index);
                    photoGrid.appendChild(photoCard);
                });
            }

            if (videoContainer && GOOGLE_DRIVE_IMAGES.video.id !== 'YOUR_GOOGLE_DRIVE_VIDEO_ID') {
                const videoCard = createVideoCard(GOOGLE_DRIVE_IMAGES.video);
                videoContainer.innerHTML = '';
                videoContainer.appendChild(videoCard);
            }

            if (audioGrid) {
                audioGrid.innerHTML = '';
                GOOGLE_DRIVE_IMAGES.audio.forEach((audio, index) => {
                    const audioCard = createAudioCard(audio, index);
                    audioGrid.appendChild(audioCard);
                });
            }
        }

        function createPhotoCard(photo, index) {
            const card = document.createElement('div');
            card.className = 'card-hover bg-white rounded-2xl shadow-lg overflow-hidden';
            
            const hasValidId = photo.id && photo.id !== 'YOUR_GOOGLE_DRIVE_FILE_ID_' + (index + 1);
            
            card.innerHTML = `
                <div class="h-64 flex items-center justify-center ${hasValidId ? '' : 'media-placeholder'}">
                    ${hasValidId ? 
                        `<img 
                            src="${getGoogleDriveThumbnailUrl(photo.id)}" 
                            alt="${photo.title}"
                            class="w-full h-full object-cover"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="text-center hidden">
                            <div class="text-6xl mb-4">${photo.placeholder}</div>
                            <p class="text-gray-600 font-medium">Image Loading...</p>
                        </div>` 
                        : 
                        `<div class="text-center">
                            <div class="text-6xl mb-4">${photo.placeholder}</div>
                            <p class="text-gray-600 font-medium">Upload to Google Drive</p>
                            <p class="text-sm text-gray-400">Replace with file ID</p>
                        </div>`
                    }
                </div>
                <div class="p-4">
                    <h4 class="font-semibold text-gray-800">${photo.title}</h4>
                    <p class="text-sm text-gray-600 mt-1">${photo.description}</p>
                </div>
            `;
            
            return card;
        }

        function createVideoCard(video) {
            const card = document.createElement('div');
            card.className = 'card-hover bg-white rounded-2xl shadow-lg overflow-hidden max-w-2xl w-full';
            
            const hasValidId = video.id && video.id !== 'YOUR_GOOGLE_DRIVE_VIDEO_ID';
            
            card.innerHTML = `
                <div class="h-80 flex items-center justify-center relative ${hasValidId ? '' : 'media-placeholder'}">
                    ${hasValidId ? 
                        `<video 
                            controls 
                            class="w-full h-full object-cover"
                            poster="${getGoogleDriveThumbnailUrl(video.id)}"
                        >
                            <source src="${getGoogleDriveImageUrl(video.id)}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>` 
                        : 
                        `<div class="text-center">
                            <div class="text-8xl mb-4">🎥</div>
                            <p class="text-gray-600 font-medium text-lg">Upload Video to Google Drive</p>
                            <p class="text-sm text-gray-400">Replace with video file ID</p>
                        </div>
                        <div class="absolute bottom-4 right-4 bg-black/70 text-white px-3 py-1 rounded-full text-sm">
                            00:00
                        </div>`
                    }
                </div>
                <div class="p-6">
                    <h4 class="font-semibold text-gray-800 text-lg">${video.title}</h4>
                    <p class="text-gray-600 mt-2">${video.description}</p>
                </div>
            `;
            
            return card;
        }

        function createAudioCard(audio, index) {
            const card = document.createElement('div');
            card.className = 'card-hover bg-white rounded-2xl shadow-lg p-6';
            
            const hasValidId = audio.id && audio.id !== 'YOUR_GOOGLE_DRIVE_AUDIO_ID_' + (index + 1);
            
            const colorMap = {
                pink: 'from-purple-100 to-pink-100',
                blue: 'from-blue-100 to-purple-100', 
                green: 'from-green-100 to-teal-100'
            };
            
            const buttonColorMap = {
                pink: 'bg-pink-500 hover:bg-pink-600',
                blue: 'bg-blue-500 hover:bg-blue-600',
                green: 'bg-green-500 hover:bg-green-600'
            };
            
            card.innerHTML = `
                <div class="flex items-center justify-center h-32 bg-gradient-to-br ${colorMap[audio.color]} rounded-xl mb-4">
                    <div class="text-center">
                        <div class="text-5xl mb-2">${audio.placeholder}</div>
                        <p class="text-gray-600 font-medium">${audio.type}</p>
                    </div>
                </div>
                <h4 class="font-semibold text-gray-800">${audio.title}</h4>
                <p class="text-sm text-gray-600 mt-1">${audio.description}</p>
                <div class="mt-4 flex items-center space-x-2">
                    ${hasValidId ? 
                        `<audio controls class="w-full">
                            <source src="${getGoogleDriveImageUrl(audio.id)}" type="audio/mpeg">
                            <source src="${getGoogleDriveImageUrl(audio.id)}" type="audio/mp4">
                            Your browser does not support the audio element.
                        </audio>` 
                        : 
                        `<button class="${buttonColorMap[audio.color]} text-white rounded-full p-2 transition duration-200" disabled>
                            ▶️
                        </button>
                        <div class="flex-grow bg-gray-200 rounded-full h-2">
                            <div class="bg-${audio.color}-500 h-2 rounded-full w-0"></div>
                        </div>
                        <span class="text-xs text-gray-500">Upload audio to Google Drive</span>`
                    }
                </div>
            `;
            
            return card;
        }

        async function checkAccess() {
            try {
                const response = await fetch(`${API_BASE_URL}/confession/check-access`);
                const result = await response.json();
                
                if (!result.access_granted) {
                    alert('Please register first!');
                    window.location.href = '/confession';
                }
            } catch (error) {
                console.error('Error checking access:', error);
            }
        }

        function goToProposal() {
            window.location.href = '/confession/proposal';
        }
    </script>
</body>
</html>
