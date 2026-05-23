# Peta Digital Padukuhan Samparan

Selamat datang di proyek Peta Digital Padukuhan Samparan! Ini adalah website profil dan media promosi digital untuk desa kecil Samparan yang terletak di Caturharjo, Pandak, Bantul, Yogyakarta.

## 📍 Tentang Proyek

Proyek ini dibuat sebagai bagian dari Program Kerja Keilmuan KKN untuk membantu memperkenalkan potensi dan keindahan Padukuhan Samparan melalui peta digital interaktif yang menggunakan OpenStreetMap (OSM) dengan teknologi Leaflet.js.

## ✨ Fitur Utama

- **Peta Digital Interaktif**: Menggunakan Leaflet.js dengan data OpenStreetMap
- **Kategorisasi Lokasi**: 
  - 🏠 Pemukiman
  - 🏢 Fasilitas Umum
  - 🌾 Area Pertanian
  - 📸 Potensi Wisata
- **Profil Desa Lengkap**: Informasi demografi dan sejarah
- **Galeri Foto**: Dokumentasi kegiatan dan pemandangan desa
- **Informasi Fasilitas**: Detail lengkap infrastruktur desa
- **Responsive Design**: Dapat diakses dari berbagai perangkat
- **Search Functionality**: Pencarian lokasi dengan mudah

## 🛠️ Teknologi yang Digunakan

- **HTML5** - Struktur website
- **CSS3** - Styling dan animasi
- **JavaScript (ES6+)** - Interaktivitas dan logika
- **Bootstrap 5** - Framework CSS untuk responsive design
- **Leaflet.js** - Library untuk peta interaktif
- **OpenStreetMap** - Sumber data peta
- **Font Awesome** - Ikon-ikon yang menarik

## 📁 Struktur Proyek

```
Maps Padukuhan/
├── index.html              # Halaman utama
├── css/
│   └── style.css           # Styling kustom
├── js/
│   ├── data.js            # Data lokasi dan informasi desa
│   ├── map.js             # Fungsi-fungsi peta
│   └── main.js            # Logika utama aplikasi
├── images/
│   ├── gallery/           # Folder galeri foto
│   └── [foto-foto POI]    # Foto lokasi-lokasi penting
└── README.md              # Dokumentasi proyek
```

## 🚀 Cara Menjalankan

1. **Download atau Clone** proyek ini
2. **Buka file `index.html`** di browser web
3. **Pastikan koneksi internet** tersedia untuk memuat peta OSM
4. **Jelajahi fitur-fitur** yang tersedia

## 📝 Kustomisasi Data

### Mengubah Informasi Desa
Edit file `js/data.js` pada bagian `villageInfo`:

```javascript
const villageInfo = {
    name: "Padukuhan Samparan",
    fullAddress: "Caturharjo, Pandak, Bantul, DIY",
    coordinates: [-7.9147, 110.2914], // Koordinat GPS
    population: "450 jiwa",
    // ... data lainnya
};
```

### Menambah Lokasi Baru
Tambahkan data ke array `pointsOfInterest` di file `js/data.js`:

```javascript
{
    id: 11,
    name: "Nama Lokasi",
    type: "facilities", // residential, facilities, agriculture, tourism
    coordinates: [-7.9999, 110.9999],
    description: "Deskripsi singkat",
    details: "Penjelasan lengkap",
    facilities: ["Fasilitas 1", "Fasilitas 2"],
    image: "images/nama-file.jpg"
}
```

### Menambah Foto Galeri
Tambahkan foto ke folder `images/gallery/` dan update array `gallery` di `js/data.js`.

## 🎨 Kustomisasi Tampilan

### Mengubah Warna Tema
Edit variabel CSS di file `css/style.css`:

```css
:root {
    --primary-color: #2c5f41;    /* Warna utama */
    --secondary-color: #4a7c59;  /* Warna sekunder */
    --accent-color: #8fbc8f;     /* Warna aksen */
}
```

### Mengganti Background Hero
Ganti URL background di class `.hero-section` di file `css/style.css`.

## 📱 Fitur Responsive

Website ini telah dioptimalkan untuk berbagai ukuran layar:
- 💻 Desktop (1200px+)
- 💻 Laptop (992px - 1199px)
- 📱 Tablet (768px - 991px)
- 📱 Mobile (< 768px)

## 🗺️ Fitur Peta

### Layer Control
- Toggle visibility layer berdasarkan kategori
- Kontrol legend untuk pemahaman yang mudah
- Fullscreen mode untuk pengalaman yang lebih baik

### Marker Interaktif
- Popup informatif untuk setiap lokasi
- Link ke Google Maps untuk navigasi
- Detail modal dengan informasi lengkap

### Search Functionality
- Pencarian berdasarkan nama lokasi
- Pencarian berdasarkan deskripsi
- Hasil pencarian dengan highlighting

## 📧 Kontak & Support

Untuk pertanyaan, saran, atau kontribusi:
- **Email**: samparan.caturharjo@gmail.com
- **Lokasi**: Caturharjo, Pandak, Bantul, DIY

## 🤝 Kontribusi

Kami menyambut kontribusi untuk meningkatkan kualitas proyek ini:

1. Fork proyek ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 Lisensi

Proyek ini dibuat untuk kepentingan pendidikan dan pengembangan masyarakat desa. Dapat digunakan dan dimodifikasi dengan menyebutkan sumber.

## 🙏 Acknowledgments

- Tim KKN Universitas yang telah mendukung proyek ini
- Masyarakat Padukuhan Samparan atas kerjasama dan dukungannya
- OpenStreetMap community untuk data peta yang luar biasa
- Leaflet.js untuk library peta yang powerful dan mudah digunakan

---

**Dibuat dengan ❤️ untuk kemajuan Padukuhan Samparan**

*Program Kerja Keilmuan KKN - 2025*
