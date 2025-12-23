# Direktori Cafe Indonesia - Temukan Tempat Ngopi Terbaik

Website direktori tempat ngopi dan cafe terbaik di seluruh Indonesia menggunakan data dari OpenStreetMap via Overpass API dengan fitur peta interaktif Leaflet.js.

## 🚀 Fitur Utama

- **Data Cafe dari OpenStreetMap** - Mengambil data cafe di Indonesia menggunakan Overpass API (gratis, tanpa API key)
- **Homepage dengan Map Interaktif** - Jelajahi cafe di seluruh Indonesia dengan Leaflet.js + OpenStreetMap + GPS Geolocation
- **API Endpoint** - RESTful API untuk mengakses data cafe
- **Artisan Command** - Command untuk fetch data cafe dari OSM
- **Responsive Design** - UI modern dengan Tailwind CSS
- **Database SQLite** - Siap production tanpa konfigurasi kompleks

## 🛠️ Tech Stack

- **Framework**: Laravel 12 (Latest)
- **Frontend**: Blade Templates + Tailwind CSS + JavaScript (ES6)
- **Map**: Leaflet.js + OpenStreetMap (GRATIS, tanpa API key)
- **Data Source**: OpenStreetMap via Overpass API
- **Database**: SQLite (default) / MySQL
- **Build Tool**: Vite

## 📋 Prerequisites

- PHP 8.2 atau lebih baru
- Composer
- Node.js & NPM
- Git

## 🚀 Instalasi & Setup

### 1. Clone Repository
```bash
git clone <repository-url>
cd direktori-cafe-indonesia
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node Dependencies
```bash
npm install
```

### 4. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Database Setup
```bash
# Jalankan migration dan seeder
php artisan migrate --seed
```

### 6. Build Assets
```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Jalankan Server
```bash
php artisan serve
```

### 8. Fetch Data Cafe dari OpenStreetMap
```bash
# Jalankan command untuk mengambil data cafe dari OSM
php artisan fetch:cafes-osm
```

### 9. Akses Website
Buka browser dan kunjungi: `http://localhost:8000`

## 📁 Struktur Database

Tabel `cafes`:
- `id` - Primary key
- `osm_id` - OpenStreetMap ID (unique)
- `name` - Nama cafe
- `latitude` - Koordinat latitude
- `longitude` - Koordinat longitude
- `address` - Alamat lengkap (nullable)
- `city` - Kota/lokasi cafe (nullable)
- `created_at` & `updated_at` - Timestamps

## 🌐 OpenStreetMap Integration

Website ini menggunakan data cafe dari OpenStreetMap melalui Overpass API.

### Overpass API Query
```javascript
[out:json][timeout:25];
area["ISO3166-1"="ID"][admin_level=2]->.id;
(
  node["amenity"="cafe"](area.id);
  way["amenity"="cafe"](area.id);
);
out center tags;
```

### Artisan Command
```bash
php artisan fetch:cafes-osm
```

Command ini akan:
- Mengambil data cafe dari Overpass API
- Parsing JSON response
- Menyimpan ke database dengan pencegahan duplikasi berdasarkan `osm_id`
- Menampilkan progress log di terminal

### API Endpoint
```
GET /api/cafes
```

Mengembalikan data cafe dalam format JSON untuk frontend.

## 🎨 Fitur Frontend

### Homepage
- Hero section dengan search
- Filter kota, kategori & rating
- Map interaktif dengan marker cafe
- GPS Geolocation: "Temukan Lokasi Saya"
- User location marker dengan accuracy circle
- Grid cafe populer dengan pagination

### Halaman Cafe
- List cafe dengan pagination
- Filter dan search
- Card design modern
- Responsive layout

### Detail Cafe
- Informasi lengkap cafe
- Map fokus lokasi cafe
- Tombol arahkan ke Google Maps
- Schema markup LocalBusiness
- Cafe serupa

## 🔧 Admin Panel

### Akses Admin
```bash
# Buat admin user (jika belum ada)
php artisan tinker
```
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@direktoricafe.id',
    'password' => bcrypt('password'),
    'email_verified_at' => now(),
]);
```

Login di: `/admin/login`

### Fitur Admin
- Dashboard overview
- CRUD Cafe lengkap
- Upload gambar thumbnail
- Input koordinat manual
- Auto-generate slug
- Validasi form

## 🔍 SEO Features

- Meta title & description dinamis
- Open Graph tags
- Twitter Cards
- Schema.org LocalBusiness markup
- URL slug SEO-friendly
- Heading hierarchy (H1, H2, H3)

## 🗺️ Leaflet Map Integration

- OpenStreetMap tiles (gratis)
- Custom markers dengan popup
- GPS Geolocation dengan "Temukan Lokasi Saya"
- User location marker dengan accuracy circle
- Interactive map dengan zoom & pan
- Responsive map container
- Real GPS coordinates dari database

## 📱 Responsive Design

- Mobile-first approach
- Tailwind CSS utility classes
- Flexbox & Grid layouts
- Smooth transitions
- Modern card designs


## 🧪 Testing

```bash
# Jalankan semua test
php artisan test

# Jalankan test spesifik
php artisan test --filter=NamaTest
```

## 🚀 Deployment

### Production Setup
```bash
# Build assets untuk production
npm run build

# Cache config
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan queue worker jika diperlukan
php artisan queue:work
```

### Environment Variables
```env
APP_NAME="Direktori Cafe Indonesia"
APP_ENV=production
APP_KEY=base64:generated-key
APP_DEBUG=false
APP_URL=https://direktoricafe.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=direktori_cafe
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## 🤝 Contributing

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

## 📞 Contact

- Developer: Rizqy Nurfauzella
- Email: fauzella171@gmail.com
- GitHub: [https://github.com/RizqyNurfauzella](https://github.com/RizqyNurfauzella)
- Website: [direktoricafe.id](https://direktoricafe.id)

## 🙏 Acknowledgments

- [Laravel](https://laravel.com/) - The PHP Framework
- [Tailwind CSS](https://tailwindcss.com/) - Utility-first CSS framework
- [Leaflet](https://leafletjs.com/) - Open-source map library
- [OpenStreetMap](https://www.openstreetmap.org/) - Free map data

---

**Dibuat dengan ❤️ untuk komunitas pecinta kopi Indonesia**
