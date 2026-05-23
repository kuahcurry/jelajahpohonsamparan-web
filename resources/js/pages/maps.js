// Maps page functionality for Padukuhan Samparan
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

class MapsPage {
    constructor() {
        this.map = null;
        this.markers = [];
        this.layerGroups = {};
        this.villageBoundaryLayer = null;
        this.rtBoundaryLayers = {};
        this.init();
    }

    init() {
        if (document.getElementById('map')) {
            this.initializeData();
            this.initializeMap();
            this.loadPointsOfInterest();
            this.loadVillageBoundary();
            this.loadRTBoundaries();
            this.setupLayerControls();
            this.setupFacilitiesGrid();
            this.setupStatsDisplay();
        }
    }

    initializeData() {
        // Village basic information
        this.villageInfo = {
            name: "Padukuhan Samparan",
            fullAddress: "Caturharjo, Pandak, Bantul, DIY",
            coordinates: [-7.9391872, 110.2577040],
            population: "600 jiwa",
            households: "150 KK",
            area: "2.5 km²",
            headName: "Bapak Juwakir",
            phoneNumber: "+62 851-0195-5432",
            email: "kknr145@gmail.com"
        };

        // Map layers configuration
        this.mapLayers = {
            residential: { name: "Pemukiman", color: "#ff6b6b", icon: "home", active: true },
            facilities: { name: "Fasilitas Umum", color: "#4ecdc4", icon: "building", active: true },
            mosque: { name: "Masjid & Mushola", color: "#097969", icon: "mosque", active: true },
            agriculture: { name: "Area Pertanian", color: "#45b7d1", icon: "seedling", active: true },
            umkm: { name: "UMKM", color: "#f9ca24", icon: "shopping-cart", active: true },
            klinik: { name: "Klinik", color: "#8e44ad", icon: "hospital", active: true },
            travel: { name: "Agen Travel", color: "#f39c12", icon: "bus", active: true },
            kuliner: { name: "Kuliner", color: "#d35400", icon: "utensils", active: true },
            pendidikan: { name: "Pendidikan", color: "#8e44ad", icon: "book", active: true },
            bengkel: { name: "Bengkel", color: "#e67e22", icon: "wrench", active: true },
            rt01: { name: "RT 01", color: "#e74c3c", icon: "map-pin", active: false },
            rt02: { name: "RT 02", color: "#9b59b6", icon: "map-pin", active: false },
            rt03: { name: "RT 03", color: "#3498db", icon: "map-pin", active: false },
            rt04: { name: "RT 04", color: "#2ecc71", icon: "map-pin", active: false }
        };

        // Points of Interest data
        this.pointsOfInterest = [
            {
                id: 1, name: "Balai Dusun Samparan", type: "facilities",
                coordinates: [-7.9145, 110.2912],
                description: "Pusat kegiatan dan administrasi dusun",
                details: "Tempat berkumpul warga untuk berbagai kegiatan kemasyarakatan",
                facilities: ["Ruang pertemuan", "Kantor", "Aula"]
            },
            {
                id: 2, name: "Masjid Al-Mubarok", type: "mosque",
                coordinates: [-7.939777, 110.257917],
                description: "Masjid utama dusun untuk kegiatan ibadah",
                details: "Masjid dengan kapasitas 200 jamaah, dibangun tahun 1985",
                facilities: ["Ruang sholat", "Tempat wudhu", "Perpustakaan"]
            },
            {
                id: 3, name: "PPPA Darul Qur'an", type: "mosque",
                coordinates: [-7.939976, 110.257502],
                description: "Masjid utama dusun untuk kegiatan ibadah",
                details: "Masjid dengan kapasitas 200 jamaah, dibangun tahun 1985",
                facilities: ["Ruang sholat", "Tempat wudhu", "Perpustakaan"]
            },
            {
                id: 4, name: "Green House H. Suminardi., S.Pd., MM", type: "umkm",
                coordinates: [-7.939787506588482, 110.25829357038549],
                description: "Green House dengan keanekaragaman tanaman",
                details: "Green House yang dimiliki oleh Pak Haji Suminardi dengan tanaman yang dirawat sepenuh hati",
                facilities: ["Ruang tanam", "Ruang pertemuan", "Ruang Sejuk"]
            },
            {
                id: 5, name: "PT. Anugrah Utama Tour", type: "travel",
                coordinates: [-7.939468062853891, 110.25723362458754],
                description: "Perusahaan yang bergerak di bidang pariwisata",
                details: "Menyediakan layanan tour dan travel untuk wisatawan",
                facilities: ["Kantor", "Ruang tunggu", "Area parkir"]
            },
            {
                id: 6, name: "Praktek dr. Ahmad Ali Zulkarnain", type: "klinik",
                coordinates: [-7.940069, 110.257775],
                description: "Klinik untuk layanan kesehatan masyarakat yang disediakan oleh dr. Ahmad Ali",
                details: "Klinik ini menyediakan layanan kesehatan umum dan spesialis",
                facilities: ["Ruang pemeriksaan", "Ruang tunggu", "Apotek"]
            },
            {
                id: 7, name: "Depras Tour", type: "travel",
                coordinates: [-7.941406596307658, 110.2586978061546],
                description: "Perusahaan yang bergerak di bidang pariwisata",
                details: "Menyediakan layanan tour dan travel untuk wisatawan",
                facilities: ["Kantor", "Ruang tunggu", "Area parkir"]
            },
            {
                id: 8, name: "Warung Mie Bogasari꧋ꦮꦫꦸꦁꦩꦶꦪꦺꦧꦺꦴꦒꦱꦫꦶ", type: "kuliner",
                coordinates: [-7.941291, 110.258843],
                description: "Warung mie dengan berbagai pilihan menu",
                details: "Menyediakan mie ayam, mie goreng, dan aneka minuman",
                facilities: ["Ruang makan", "Dapur", "Toilet"]
            },
            {
                id: 9, name: "Bimbingan Belajar Rumah Ilmu", type: "pendidikan",
                coordinates: [-7.940685879542489, 110.26006565475613],
                description: "Tempat bimbingan belajar untuk anak-anak",
                details: "Menyediakan program belajar untuk anak-anak usia dini",
                facilities: ["Ruang kelas", "Perpustakaan", "Ruang bermain"]
            },
            {
                id: 10, name: "Toko Maju", type: "umkm",
                coordinates: [-7.9386401, 110.2569707],
                description: "Toko serba ada untuk kebutuhan sehari-hari",
                details: "Menyediakan berbagai kebutuhan pokok dan sembako",
                facilities: ["Ruang display", "Area parkir", "Toilet"]
            },
            {
                id: 11, name: "PAUD Impress", type: "pendidikan",
                coordinates: [-7.940255, 110.256989],
                description: "Pendidikan Anak Usia Dini",
                details: "PAUD ini menyediakan pendidikan untuk anak usia dini",
                facilities: ["Ruang kelas", "Ruang bermain", "Toilet"]
            },
            {
                id: 12, name: "Bengkel Jok Mobil 'Jiu JOK'", type: "bengkel",
                coordinates: [-7.940359, 110.259258],
                description: "Bengkel untuk perbaikan jok mobil",
                details: "Menyediakan layanan perbaikan dan modifikasi jok mobil",
                facilities: ["Ruang tunggu", "Area parkir", "Peralatan lengkap"]
            },
            {
                id: 13, name: "Joni Jaring", type: "umkm",
                coordinates: [-7.938494, 110.257164],
                description: "Toko jaring bagi nelayan setempat maupun luar daerah",
                details: "Perlengkapan jaring dan alat tangkap ikan",
                facilities: ["Ruang luas", "Area parkir", "Toilet"]
            },
            {
                id: 14, name: "Penggilingan Beras", type: "umkm",
                coordinates: [-7.9387781, 110.2581956],
                description: "Penggilingan beras untuk kebutuhan lokal",
                details: "Menyediakan layanan penggilingan beras untuk petani",
                facilities: ["Ruang penggilingan", "Area parkir", "Toilet"]
            },
            {
                id: 15, name: "Pembuatan Tempe Mbah Noto", type: "umkm",
                coordinates: [-7.9395413, 110.2570753],
                description: "Usaha pembuatan tempe tradisional",
                details: "Menyediakan tempe dengan bahan baku kedelai pilihan",
                facilities: ["Ruang produksi", "Area parkir", "Toilet"]
            },
            {
                id: 16, name: "Warung Sayur Mbah ... ", type: "umkm",
                coordinates: [-7.9387625, 110.2569054],
                description: "Warung sayur dengan berbagai pilihan menu",
                details: "Menyediakan sayur segar dan masakan rumahan",
                facilities: ["Ruang makan", "Dapur", "Toilet"]
            },
            {
                id: 17, name: "Yadi Sablon", type: "umkm",
                coordinates: [-7.9401988, 110.2566446],
                description: "Usaha sablon untuk berbagai kebutuhan",
                details: "Menyediakan layanan sablon kaos, spanduk, dan media promosi lainnya",
                facilities: ["Ruang kerja", "Area parkir", "Toilet"]
            },
            {
                id: 18, name: "Warung Bakmi \"Bu Ami\"", type: "kuliner",
                coordinates: [-7.9403162, 110.2565063],
                description: "Warung bakmi dengan berbagai pilihan menu",
                details: "Menyediakan bakmi dan masakan rumahan",
                facilities: ["Ruang makan", "Dapur", "Toilet"]
            },
            {
                id: 19, name: "Pakan Ternak Berkah Jaya", type: "umkm",
                coordinates: [-7.9380932, 110.2568106],
                description: "Usaha penyediaan pakan ternak",
                details: "Menyediakan berbagai jenis pakan ternak berkualitas",
                facilities: ["Ruang penyimpanan", "Area parkir", "Toilet"]
            },
            {
                id: 20, name: "Giba Jaya (Spesialis Gypsum Dan Konstruksi Baja)", type: "umkm",
                coordinates: [-7.9392165, 110.2566723],
                description: "Usaha penyediaan gypsum dan konstruksi baja",
                details: "Menyediakan berbagai jenis gypsum dan layanan konstruksi baja",
                facilities: ["Ruang penyimpanan", "Area parkir", "Toilet"]
            }
        ];

        // Village boundary coordinates
        this.villageBoundary = [
            [-7.937634, 110.257331], [-7.9380680, 110.2567211], [-7.938239, 110.256346],
            [-7.938281, 110.255930], [-7.938645, 110.255839], [-7.938651, 110.255766],
            [-7.938964, 110.255557], [-7.939302, 110.255498], [-7.939156, 110.254309],
            [-7.9404196, 110.2539277], [-7.9405642, 110.2545943], [-7.9406711, 110.2553117],
            [-7.9402687, 110.2554196], [-7.940481, 110.256823], [-7.940082, 110.256909],
            [-7.9404510, 110.2576225], [-7.9407780, 110.2576733], [-7.9409478, 110.2581050],
            [-7.9411741, 110.2581622], [-7.9413753, 110.2585431], [-7.9417463, 110.2585240],
            [-7.9411364, 110.2597239], [-7.9407466, 110.2602635], [-7.9402813, 110.2603778],
            [-7.9401807, 110.2596795], [-7.9399606, 110.2586827], [-7.9386590, 110.2588161],
            [-7.9386653, 110.2588288], [-7.9383384, 110.2571464]
        ];

        // RT boundaries
        this.rtBoundaries = {
            rt01: {
                name: "RT 02 - Wilayah Utara", population: "110 jiwa", households: "30 KK",
                coordinates: [
                    [-7.937634, 110.257331], [-7.9380680, 110.2567211], [-7.938239, 110.256346],
                    [-7.938281, 110.255930], [-7.938645, 110.255839], [-7.938651, 110.255766],
                    [-7.938964, 110.255557], [-7.939302, 110.255498], [-7.939621, 110.256981],
                    [-7.939004, 110.257072], [-7.938324, 110.257190]
                ]
            },
            rt02: {
                name: "RT 01 - Wilayah Timur", population: "125 jiwa", households: "35 KK",
                coordinates: [
                    [-7.939302, 110.255498], [-7.939156, 110.254309], [-7.9404196, 110.2539277],
                    [-7.9405642, 110.2545943], [-7.9406711, 110.2553117], [-7.9402687, 110.2554196],
                    [-7.940481, 110.256823], [-7.940082, 110.256909], [-7.939601, 110.256965]
                ]
            },
            rt03: {
                name: "RT 03 - Wilayah Selatan", population: "105 jiwa", households: "32 KK",
                coordinates: [
                    [-7.939601, 110.256965], [-7.940082, 110.256909], [-7.9404510, 110.2576225],
                    [-7.9407780, 110.2576733], [-7.9409478, 110.2581050], [-7.9411741, 110.2581622],
                    [-7.9413753, 110.2585431], [-7.9417463, 110.2585240], [-7.9411364, 110.2597239],
                    [-7.9407466, 110.2602635], [-7.9402813, 110.2603778], [-7.9401807, 110.2596795],
                    [-7.9399606, 110.2586827]
                ]
            },
            rt04: {
                name: "RT 04 - Wilayah Barat", population: "110 jiwa", households: "28 KK",
                coordinates: [
                    [-7.9399606, 110.2586827], [-7.9386590, 110.2588161], [-7.9386653, 110.2588288],
                    [-7.9383384, 110.2571464], [-7.939601, 110.256965]
                ]
            }
        };

        // Facilities data
        this.facilities = [
            { icon: "fas fa-mosque", title: "Masjid", description: "2 Masjid Utama", color: "#2c5f41" },
            { icon: "fas fa-school", title: "Pendidikan", description: "PAUD", color: "#4a7c59" },
            { icon: "fas fa-hospital", title: "Kesehatan", description: "Puskesmas Keliling dan Posyandu", color: "#ff6b6b" },
            { icon: "fas fa-road", title: "Infrastruktur", description: "Jalan beraspal dan penerangan", color: "#4ecdc4" },
            { icon: "fas fa-tint", title: "Air Bersih", description: "Sumur bor dan PDAM", color: "#45b7d1" },
            { icon: "fas fa-futbol", title: "Olahraga dan Seni Budaya", description: "Lapangan serbaguna", color: "#f9ca24" }
        ];
    }

    initializeMap() {
        // Initialize Leaflet map
        this.map = L.map('map').setView(this.villageInfo.coordinates, 16);

        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(this.map);

        // Initialize layer groups
        Object.keys(this.mapLayers).forEach(layerKey => {
            const layerConfig = this.mapLayers[layerKey];
            // Only add to map if active is true
            if (layerConfig.active) {
                this.layerGroups[layerKey] = L.layerGroup().addTo(this.map);
            } else {
                this.layerGroups[layerKey] = L.layerGroup();
            }
        });
    }

    loadPointsOfInterest() {
        this.pointsOfInterest.forEach(poi => {
            const layerConfig = this.mapLayers[poi.type];
            if (!layerConfig) return;

            // Create custom icon
            const iconHtml = this.createIconHtml(layerConfig.icon, layerConfig.color);
            const customIcon = L.divIcon({
                html: iconHtml,
                className: 'custom-div-icon',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            // Create marker
            const marker = L.marker(poi.coordinates, { icon: customIcon })
                .bindPopup(this.createPopupContent(poi));

            // Add to appropriate layer group
            this.layerGroups[poi.type].addLayer(marker);
            this.markers.push(marker);
        });
    }

    loadVillageBoundary() {
        this.villageBoundaryLayer = L.polygon(this.villageBoundary, {
            color: '#2c3e50',
            weight: 3,
            fillOpacity: 0.1,
            fillColor: '#3498db'
        }).addTo(this.map);

        this.villageBoundaryLayer.bindPopup(`
            <div class="p-3">
                <h6 class="font-semibold text-gray-900">${this.villageInfo.name}</h6>
                <p class="text-sm text-gray-600">${this.villageInfo.fullAddress}</p>
                <div class="mt-2 text-xs text-gray-500">
                    <div>Populasi: ${this.villageInfo.population}</div>
                    <div>Kepala Keluarga: ${this.villageInfo.households}</div>
                    <div>Luas Area: ${this.villageInfo.area}</div>
                </div>
            </div>
        `);
    }

    loadRTBoundaries() {
        Object.entries(this.rtBoundaries).forEach(([rtKey, rtData]) => {
            const layerConfig = this.mapLayers[rtKey];
            
            const rtLayer = L.polygon(rtData.coordinates, {
                color: layerConfig.color,
                weight: 2,
                fillOpacity: 0.2,
                fillColor: layerConfig.color
            });

            rtLayer.bindPopup(`
                <div class="p-3">
                    <h6 class="font-semibold text-gray-900">${rtData.name}</h6>
                    <div class="mt-2 text-sm text-gray-600">
                        <div>Populasi: ${rtData.population}</div>
                        <div>Kepala Keluarga: ${rtData.households}</div>
                    </div>
                </div>
            `);

            this.rtBoundaryLayers[rtKey] = rtLayer;
            this.layerGroups[rtKey].addLayer(rtLayer);
        });
    }

    setupLayerControls() {
        const rtControlsContainer = document.getElementById('rt-controls');
        const facilityControlsContainer = document.getElementById('facility-controls');
        
        if (!rtControlsContainer || !facilityControlsContainer) return;

        Object.entries(this.mapLayers).forEach(([layerKey, layerConfig]) => {
            // Determine if this is an RT layer or facility layer
            const isRTLayer = layerKey.startsWith('rt');
            const targetContainer = isRTLayer ? rtControlsContainer : facilityControlsContainer;
            
            const controlItem = document.createElement('div');
            controlItem.className = 'flex items-center justify-between p-2 bg-white rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors';
            
            controlItem.innerHTML = `
                <div class="flex items-center space-x-3">
                    <div class="w-4 h-4 rounded-full" style="background-color: ${layerConfig.color}"></div>
                    <span class="text-sm font-medium text-gray-700">${layerConfig.name}</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" ${layerConfig.active ? 'checked' : ''}>
                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            `;

            const checkbox = controlItem.querySelector('input[type="checkbox"]');
            checkbox.addEventListener('change', (e) => {
                if (e.target.checked) {
                    this.map.addLayer(this.layerGroups[layerKey]);
                    this.mapLayers[layerKey].active = true;
                } else {
                    this.map.removeLayer(this.layerGroups[layerKey]);
                    this.mapLayers[layerKey].active = false;
                }
            });

            targetContainer.appendChild(controlItem);
        });
    }

    setupFacilitiesGrid() {
        const facilitiesContainer = document.getElementById('facilities-grid');
        if (!facilitiesContainer) return;

        this.facilities.forEach(facility => {
            const facilityCard = document.createElement('div');
            facilityCard.className = 'p-4 bg-white rounded-xl border border-gray-200 hover:shadow-md transition-shadow';
            
            facilityCard.innerHTML = `
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: ${facility.color}20">
                            <i class="${facility.icon} text-lg" style="color: ${facility.color}"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-gray-900">${facility.title}</h4>
                        <p class="text-xs text-gray-600 mt-1">${facility.description}</p>
                    </div>
                </div>
            `;

            facilitiesContainer.appendChild(facilityCard);
        });
    }

    setupStatsDisplay() {
        // Update village info in the UI
        const villageNameEl = document.getElementById('village-name');
        const villageAddressEl = document.getElementById('village-address');
        const populationEl = document.getElementById('population');
        const householdsEl = document.getElementById('households');
        const areaEl = document.getElementById('area');

        if (villageNameEl) villageNameEl.textContent = this.villageInfo.name;
        if (villageAddressEl) villageAddressEl.textContent = this.villageInfo.fullAddress;
        if (populationEl) populationEl.textContent = this.villageInfo.population;
        if (householdsEl) householdsEl.textContent = this.villageInfo.households;
        if (areaEl) areaEl.textContent = this.villageInfo.area;
    }

    createIconHtml(iconName, color) {
        const iconMap = {
            'home': 'fas fa-home',
            'building': 'fas fa-building',
            'mosque': 'fas fa-mosque',
            'seedling': 'fas fa-seedling',
            'shopping-cart': 'fas fa-shopping-cart',
            'hospital': 'fas fa-hospital',
            'bus': 'fas fa-bus',
            'utensils': 'fas fa-utensils',
            'book': 'fas fa-book',
            'wrench': 'fas fa-wrench',
            'map-pin': 'fas fa-map-pin'
        };

        const iconClass = iconMap[iconName] || 'fas fa-map-marker-alt';
        
        return `
            <div class="w-7 h-7 rounded-full bg-white border-2 flex items-center justify-center shadow-lg" style="border-color: ${color}">
                <i class="${iconClass} text-xs" style="color: ${color}"></i>
            </div>
        `;
    }

    createPopupContent(poi) {
        return `
            <div class="max-w-xs p-3">
                <h6 class="font-semibold text-gray-900 mb-2">${poi.name}</h6>
                <p class="text-sm text-gray-600 mb-3">${poi.description}</p>
                ${poi.details ? `<p class="text-xs text-gray-500 mb-2">${poi.details}</p>` : ''}
                ${poi.facilities && poi.facilities.length > 0 ? `
                    <div class="text-xs text-gray-500">
                        <strong>Fasilitas:</strong>
                        <ul class="list-disc list-inside ml-2 mt-1">
                            ${poi.facilities.map(facility => `<li>${facility}</li>`).join('')}
                        </ul>
                    </div>
                ` : ''}
            </div>
        `;
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new MapsPage();
});

export default MapsPage;
