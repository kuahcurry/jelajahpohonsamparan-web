// Data for Samparan Village Digital Map
// This file contains all the data for locations, facilities, and village information

// Village basic information
const villageInfo = {
    name: "Padukuhan Samparan",
    fullAddress: "Caturharjo, Pandak, Bantul, DIY",
    coordinates: [-7.9391872,110.2577040], // Center of village based on POI locations
    population: "600 jiwa",
    households: "150 KK",
    area: "2.5 km²",
    headName: "Bapak Suyanto",
    phoneNumber: "+62 274-XXXXXX",
    email: "samparan.caturharjo@gmail.com"
};

// Map layers configuration
const mapLayers = {
    residential: {
        name: "Pemukiman",
        color: "#ff6b6b",
        icon: "home",
        active: true
    },
    facilities: {
        name: "Fasilitas Umum",
        color: "#4ecdc4",
        icon: "building",
        active: true
    },
    mosque: {
        name: "Masjid & Mushola",
        color: "#097969",
        icon: "mosque",
        active: true
    },
    agriculture: {
        name: "Area Pertanian",
        color: "#45b7d1",
        icon: "seedling",
        active: true
    },
    umkm: {
        name: "Usaha Mikro, Kecil, dan Menengah",
        color: "#f9ca24",
        icon: "shopping-cart",
        active: true
    },
    klinik: {
        name: "Klinik",
        color: "#8e44ad",
        icon: "hospital",
        active: true
    },
    travel: {
        name: "Agen Travel",
        color: "#f39c12",
        icon: "bus",
        active: true
    },
    kuliner: {
        name: "Kuliner",
        color: "#d35400",
        icon: "utensils",
        active: true
    },
    pendidikan: {
        name: "Pendidikan",
        color: "#8e44ad",
        icon: "book",
        active: true
    },
    bengkel: {
        name: "Bengkel",
        color: "#e67e22",
        icon: "wrench",
        active: true
    },
    rt01: {
        name: "RT 01",
        color: "#e74c3c",
        icon: "map-pin",
        active: false
    },
    rt02: {
        name: "RT 02", 
        color: "#9b59b6",
        icon: "map-pin",
        active: false
    },
    rt03: {
        name: "RT 03",
        color: "#3498db",
        icon: "map-pin", 
        active: false
    },
    rt04: {
        name: "RT 04",
        color: "#2ecc71",
        icon: "map-pin",
        active: false
    }
};

// Points of Interest (POI) data
const pointsOfInterest = [
    {
        id: 1,
        name: "Balai Dusun Samparan",
        type: "facilities",
        coordinates: [-7.9145, 110.2912],
        description: "Pusat kegiatan dan administrasi dusun",
        details: "Tempat berkumpul warga untuk berbagai kegiatan kemasyarakatan",
        facilities: ["Ruang pertemuan", "Kantor", "Aula"],
        image: "images/balai-dusun.jpg"
    },
    {
        id: 2,
        name: "Masjid Al-Mubarok",
        type: "mosque",
        coordinates: [-7.939777, 110.257917],
        description: "Masjid utama dusun untuk kegiatan ibadah",
        details: "Masjid dengan kapasitas 200 jamaah, dibangun tahun 1985",
        facilities: ["Ruang sholat", "Tempat wudhu", "Perpustakaan"],
        image: "images/masjid.jpg"
    },
    {
        id: 3,
        name: "PPPA Darul Qur'an",
        type: "mosque",
        coordinates: [-7.939976, 110.257502],
        description: "Masjid utama dusun untuk kegiatan ibadah",
        details: "Masjid dengan kapasitas 200 jamaah, dibangun tahun 1985",
        facilities: ["Ruang sholat", "Tempat wudhu", "Perpustakaan"],
        image: "images/masjid.jpg"
    },
    {
        id: 4,
        name: "Green House H. Suminardi., S.Pd., MM",
        type: "umkm",
        coordinates: [-7.939787506588482, 110.25829357038549],
        description: "Green House dengan keanekaragaman tanaman",
        details: "Green House yang dimiliki oleh Pak Haji Suminardi dengan tanaman yang dirawat sepenuh hati",
        facilities: ["Ruang tanam", "Ruang pertemuan", "Ruang Sejuk"],
        image: "images/green-house.jpg"
    },
    {
        id: 5,
        name: "PT. Anugrah Utama Tour",
        type: "travel",
        coordinates: [-7.939468062853891, 110.25723362458754],
        description: "Perusahaan yang bergerak di bidang pariwisata",
        details: "Menyediakan layanan tour dan travel untuk wisatawan",
        facilities: ["Kantor", "Ruang tunggu", "Area parkir"],
        image: "images/pt-anugrah.jpg"
    },
    {
        id: 6,
        name: "Praktek dr. Ahmad Ali Zulkarnain",
        type: "klinik",
        coordinates: [-7.940069, 110.257775],
        description: "Klinik untuk layanan kesehatan masyarakat yang disediakan oleh dr. Ahmad Ali",
        details: "Klinik ini menyediakan layanan kesehatan umum dan spesialis",
        facilities: ["Ruang pemeriksaan", "Ruang tunggu", "Apotek"],
        image: "images/klinik.jpg"
    }, 
    {
        id: 7,
        name: "Depras Tour",
        type: "travel",
        coordinates: [-7.941406596307658, 110.2586978061546],
        description: "Perusahaan yang bergerak di bidang pariwisata",
        details: "Menyediakan layanan tour dan travel untuk wisatawan",
        facilities: ["Kantor", "Ruang tunggu", "Area parkir"],
        image: "images/depras-tour.jpg"
    },
    {
        id: 8,
        name: "Warung Mie Bogasari꧋ꦮꦫꦸꦁꦩꦶꦪꦺꦧꦺꦴꦒꦱꦫꦶ",
        type: "kuliner",
        coordinates: [-7.941291, 110.258843],
        description: "Warung mie dengan berbagai pilihan menu",
        details: "Menyediakan mie ayam, mie goreng, dan aneka minuman",
        facilities: ["Ruang makan", "Dapur", "Toilet"],
        image: "images/.jpg"
    },
    {
        id: 9,
        name: "Bimbingan Belajar Rumah Ilmu",
        type: "pendidikan",
        coordinates: [-7.940685879542489, 110.26006565475613],
        description: "Tempat bimbingan belajar untuk anak-anak",
        details: "Menyediakan program belajar untuk anak-anak usia dini",
        facilities: ["Ruang kelas", "Perpustakaan", "Ruang bermain"],
        image: "images/.jpg"
    },
    {
        id: 10,
        name: "Toko Maju",
        type: "umkm",
        coordinates: [-7.9386401, 110.2569707],
        description: "Toko serba ada untuk kebutuhan sehari-hari",
        details: "Menyediakan berbagai kebutuhan pokok dan sembako",
        facilities: ["Ruang display", "Area parkir", "Toilet"],
        image: "images/toko-maju.jpg"
    },
    {
        id: 11,
        name: "PAUD Impress",
        type: "pendidikan",
        coordinates: [-7.940255, 110.256989],
        description: "Pendidikan Anak Usia Dini",
        details: "PAUD ini menyediakan pendidikan untuk anak usia dini",
        facilities: ["Ruang kelas", "Ruang bermain", "Toilet"],
        image: "images/paud.jpg"
    },
    {
        id: 12,
        name: "Bengkel Jok Mobil 'Jiu JOK'",
        type: "bengkel",
        coordinates: [-7.940359, 110.259258],
        description: "Bengkel untuk perbaikan jok mobil",
        details: "Menyediakan layanan perbaikan dan modifikasi jok mobil",
        facilities: ["Ruang tunggu", "Area parkir", "Peralatan lengkap"],
        image: "images/bengkel.jpg"
    },
    {
        id: 13,
        name: "Joni Jaring",
        type: "umkm",
        coordinates: [-7.938494, 110.257164],
        description: "Toko jaring bagi nelayan setempat maupun luar daerah",
        details: "Perlengkapan jaring dan alat tangkap ikan",
        facilities: ["Ruang luas", "Area parkir", "Toilet"],
        image: "images/joni-jaring.jpg"
    },
    {
        id: 14,
        name: "Penggilingan Beras",
        type: "umkm",
        coordinates: [-7.9387781,110.2581956],
        description: "Penggilingan beras untuk kebutuhan lokal",
        details: "Menyediakan layanan penggilingan beras untuk petani",
        facilities: ["Ruang penggilingan", "Area parkir", "Toilet"],
        image: "images/penggilingan-beras.jpg"
    },
    {
        id: 15,
        name: "Pembuatan Tempe Mbah Noto",
        type: "umkm",
        coordinates: [-7.9395413,110.2570753],
        description: "Usaha pembuatan tempe tradisional",
        details: "Menyediakan tempe dengan bahan baku kedelai pilihan",
        facilities: ["Ruang produksi", "Area parkir", "Toilet"],
        image: "images/pembuatan-tempe.jpg"
    },
    {
        id: 16,
        name: "Warung Sayur Mbah ... ",
        type: "umkm",
        coordinates: [-7.9387625,110.2569054],
        description: "Warung sayur dengan berbagai pilihan menu",
        details: "Menyediakan sayur segar dan masakan rumahan",
        facilities: ["Ruang makan", "Dapur", "Toilet"],
        image: "images/warung-sayur.jpg"
    },
    {
        id: 17,
        name: "Yadi Sablon",
        type: "umkm",
        coordinates: [-7.9401988,110.2566446],
        description: "Usaha sablon untuk berbagai kebutuhan",
        details: "Menyediakan layanan sablon kaos, spanduk, dan media promosi lainnya",
        facilities: ["Ruang kerja", "Area parkir", "Toilet"],
        image: "images/yadi-sablon.jpg"
    },
    {
        id: 18,
        name: "Warung Bakmi \"Bu Ami\"",
        type: "kuliner",
        coordinates: [-7.9403162,110.2565063],
        description: "Warung bakmi dengan berbagai pilihan menu",
        details: "Menyediakan bakmi dan masakan rumahan",
        facilities: ["Ruang makan", "Dapur", "Toilet"],
        image: "images/warung-bakmi.jpg"
    },
    {
        id: 19,
        name: "Pakan Ternak Berkah Jaya",
        type: "umkm",
        coordinates: [-7.9380932,110.2568106],
        description: "Usaha penyediaan pakan ternak",
        details: "Menyediakan berbagai jenis pakan ternak berkualitas",
        facilities: ["Ruang penyimpanan", "Area parkir", "Toilet"],
        image: "images/pakan-ternak.jpg"
    },
    {
        id: 20,
        name: "Giba Jaya (Spesialis Gypsum Dan Konstruksi Baja)",
        type: "umkm",
        coordinates: [-7.9392165,110.2566723],
        description: "Usaha penyediaan gypsum dan konstruksi baja",
        details: "Menyediakan berbagai jenis gypsum dan layanan konstruksi baja",
        facilities: ["Ruang penyimpanan", "Area parkir", "Toilet"],
        image: "images/giba-jaya.jpg"
    }
    
];
// Facilities data for the facilities section
const facilities = [
    {
        icon: "fas fa-mosque",
        title: "Masjid",
        description: "2 masjid utama",
        color: "#2c5f41"
    },
    {
        icon: "fas fa-school",
        title: "Pendidikan",
        description: "PAUD",
        color: "#4a7c59"
    },
    {
        icon: "fas fa-hospital",
        title: "Kesehatan",
        description: "Puskesmas Pembantu dan Posyandu",
        color: "#ff6b6b"
    },
    {
        icon: "fas fa-road",
        title: "Infrastruktur",
        description: "Jalan beraspal dan penerangan",
        color: "#4ecdc4"
    },
    {
        icon: "fas fa-tint",
        title: "Air Bersih",
        description: "Sumur bor dan PDAM",
        color: "#45b7d1"
    },
    {
        icon: "fas fa-futbol",
        title: "Olahraga",
        description: "Lapangan serbaguna",
        color: "#f9ca24"
    }
];

// Gallery images data
const gallery = [
    {
        id: 1,
        title: "Pemandangan Sawah",
        description: "Hamparan sawah hijau yang indah",
        image: "images/gallery/sawah-1.jpg",
        category: "pertanian"
    },
    {
        id: 2,
        title: "Kegiatan Gotong Royong",
        description: "Warga bergotong royong membersihkan lingkungan",
        image: "images/gallery/gotong-royong.jpg",
        category: "sosial"
    },
    {
        id: 3,
        title: "Panen Raya",
        description: "Momen panen padi bersama",
        image: "images/gallery/panen.jpg",
        category: "pertanian"
    },
    {
        id: 4,
        title: "Balai Dusun",
        description: "Gedung balai dusun yang representatif",
        image: "images/gallery/balai.jpg",
        category: "fasilitas"
    },
    {
        id: 5,
        title: "Kerajinan Bambu",
        description: "Produk kerajinan bambu khas dusun",
        image: "images/gallery/kerajinan.jpg",
        category: "ekonomi"
    },
    {
        id: 6,
        title: "Sungai Desa",
        description: "Sungai kecil yang melintasi dusun",
        image: "images/gallery/sungai.jpg",
        category: "alam"
    }
];

// Area boundaries (example polygon for village boundary)
const villageBoundary = [
    [-7.937634, 110.257331],
    [-7.9380680, 110.2567211],
    [-7.938239, 110.256346],
    [-7.938281, 110.255930],
    [-7.938645, 110.255839],
    [-7.938651, 110.255766],
    [-7.938964, 110.255557],
    [-7.939302, 110.255498],
    [-7.939156, 110.254309],
    [-7.9404196,110.2539277],
    [-7.9405642, 110.2545943],
    [-7.9406711,110.2553117],
    [-7.9402687,110.2554196],
    [-7.940481, 110.256823],
    [-7.940082, 110.256909],
    [-7.9404510,110.2576225],
    [-7.9407780,110.2576733],
    [-7.9409478,110.2581050],
    [-7.9411741,110.2581622],
    [-7.9413753,110.2585431],
    [-7.9417463,110.2585240],
    [-7.9411364,110.2597239],
    [-7.9407466,110.2602635],
    [-7.9402813,110.2603778],
    [-7.9401807,110.2596795],
    [-7.9399606,110.2586827],
    [-7.9386590,110.2588161],
    [-7.9386653,110.2588288],
    [-7.9383384,110.2571464]
];

// RT (Rukun Tetangga) boundaries
const rtBoundaries = {
    rt01: {
        name: "RT 02 - Wilayah Utara",
        coordinates: [
            [-7.937634, 110.257331],
            [-7.9380680, 110.2567211],
            [-7.938239, 110.256346],
            [-7.938281, 110.255930],
            [-7.938645, 110.255839],
            [-7.938651, 110.255766],
            [-7.938964, 110.255557],
            [-7.939302, 110.255498],
            [-7.939621, 110.256981],
            [-7.939004, 110.257072],
            [-7.938324, 110.257190]
        ],
        population: "110 jiwa",
        households: "30 KK",
        head: "Bapak Sutrisno",
        description: "Wilayah RT 01 mencakup area utara dusun dengan pemukiman padat"
    },
    rt02: {
        name: "RT 01 - Wilayah Timur",
        coordinates: [
            [-7.939302, 110.255498],
            [-7.939156, 110.254309],
            [-7.9404196,110.2539277],
            [-7.9405642, 110.2545943],
            [-7.9406711,110.2553117],
            [-7.9402687,110.2554196],
            [-7.940481, 110.256823],
            [-7.940082, 110.256909],
            [-7.939601, 110.256965]
        ],
        population: "125 jiwa",
        households: "35 KK",
        head: "Bapak Sugeng",
        description: "Wilayah RT 02 di bagian timur dengan area pertanian"
    },
    rt03: {
        name: "RT 03 - Wilayah Selatan",
        coordinates: [
            [-7.939601, 110.256965],
            [-7.940082, 110.256909],
            [-7.9404510,110.2576225],
            [-7.9407780,110.2576733],
            [-7.9409478,110.2581050],
            [-7.9411741,110.2581622],
            [-7.9413753,110.2585431],
            [-7.9417463,110.2585240],
            [-7.9411364,110.2597239],
            [-7.9407466,110.2602635],
            [-7.9402813,110.2603778],
            [-7.9401807,110.2596795],
            [-7.9399606,110.2586827]
        ],
        population: "105 jiwa",
        households: "32 KK",
        head: "Bapak Wahono",
        description: "Wilayah RT 03 di selatan dengan potensi wisata"
    },
    rt04: {
        name: "RT 04 - Wilayah Barat",
        coordinates: [
            [-7.9399606,110.2586827],
            [-7.9386590,110.2588161],
            [-7.9386653,110.2588288],
            [-7.9383384,110.2571464],
            [-7.939601, 110.256965]
        ],
        population: "110 jiwa",
        households: "28 KK",
        head: "Bapak Sumardi",
        description: "Wilayah RT 04 di barat dengan fasilitas umum"
    }
};

// Export data for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        villageInfo,
        mapLayers,
        pointsOfInterest,
        facilities,
        gallery,
        villageBoundary,
        rtBoundaries
    };
}
