# Prosedur Menjalankan Website Alumni Connect di Local

## 📋 Persyaratan Sistem

Pastikan Anda telah menginstall:
- **PHP** (versi 8.1 atau lebih tinggi)
- **Composer** (untuk mengelola dependencies PHP)
- **Node.js & NPM** (untuk mengelola dependencies frontend)
- **Database** (SQLite sudah dikonfigurasi secara default, atau MySQL/PostgreSQL)
- **Git** (untuk version control)

## 🚀 Cara Menjalankan Website (SUPER MUDAH!)

### 🎯 **All-in-One Script (DIREKOMENDASIKAN)**

**Cukup jalankan SATU script untuk semua kebutuhan:**

1. **Buka Command Prompt atau Terminal**
2. **Navigasi ke folder project:**
   ```cmd
   cd c:\laragon\www\alumni_connect_laravel
   ```

3. **Jalankan script all-in-one:**
   ```cmd
   alumni_connect.bat
   ```

4. **Pilih menu sesuai kebutuhan:**
   - **[1] First Time Setup** - Untuk instalasi pertama kali
   - **[2] Quick Start** - Untuk start cepat (sudah pernah setup)
   - **[3] Development Mode** - Dengan hot reload untuk development
   - **[4] Fix Layout Issues** - Jika ada masalah tampilan
   - **[5] Database Management** - Kelola database
   - **[6] Force Refresh All** - Reset semua cache
   - **[7] System Information** - Lihat info sistem

### 🎨 **Fitur All-in-One Script:**
- **User-Friendly Menu** - Tidak perlu mengingat nama script
- **Error Handling** - Validasi setiap langkah
- **Auto-Detection** - Deteksi otomatis kebutuhan sistem
- **Comprehensive** - Semua fungsi dalam satu tempat
- **Guided Process** - Panduan step-by-step

## 🔧 Cara Manual (Step by Step)

### Langkah 1: Persiapan Environment

1. **Copy file environment:**
   ```cmd
   copy .env.example .env
   ```

2. **Install dependencies PHP:**
   ```cmd
   composer install
   ```

3. **Install dependencies JavaScript:**
   ```cmd
   npm install
   ```

### Langkah 2: Konfigurasi Aplikasi

1. **Generate application key:**
   ```cmd
   php artisan key:generate
   ```

2. **Buat storage link:**
   ```cmd
   php artisan storage:link
   ```

3. **Clear cache:**
   ```cmd
   php artisan config:clear
   php artisan cache:clear
   php artisan view:clear
   php artisan route:clear
   ```

### Langkah 3: Setup Database

1. **Jalankan migrasi:**
   ```cmd
   php artisan migrate
   ```

2. **Seed database (opsional):**
   ```cmd
   php artisan db:seed
   ```

   Atau gunakan script database:
   ```cmd
   database_setup.bat
   ```

### Langkah 4: Build Assets & Jalankan Server

1. **Build frontend assets:**
   ```cmd
   npm run build
   ```

2. **Jalankan Laravel server:**
   ```cmd
   php artisan serve
   ```

3. **Jalankan Vite dev server (terminal terpisah):**
   ```cmd
   npm run dev
   ```

## 🌐 Akses Website

- **Website Utama:** http://localhost:8000
- **Vite Dev Server:** http://localhost:5173 (untuk hot reloading)

## 👤 Kredensial Default

Setelah seeding database:
- **Email:** admin@alumniconnect.com
- **Password:** password

## 🛠️ Script yang Tersedia

### 🌟 **UTAMA: `alumni_connect.bat`** 
**All-in-One Script yang menggabungkan semua fungsi:**

#### **Menu Utama:**
1. **First Time Setup** - Instalasi lengkap pertama kali
2. **Quick Start** - Start cepat untuk yang sudah setup
3. **Development Mode** - Mode development dengan hot reload
4. **Fix Layout Issues** - Perbaiki masalah tampilan
5. **Database Management** - Kelola database dengan submenu
6. **Force Refresh All** - Reset total semua cache
7. **System Information** - Info sistem dan status

#### **Keunggulan All-in-One Script:**
- ✅ **Tidak Membingungkan** - Satu script untuk semua
- ✅ **Menu Interaktif** - Pilih sesuai kebutuhan
- ✅ **Error Handling** - Validasi dan retry otomatis
- ✅ **User Guidance** - Panduan jelas di setiap langkah
- ✅ **Auto-Detection** - Deteksi kebutuhan sistem
- ✅ **Comprehensive** - Semua fungsi terintegrasi

### 📁 **Script Lainnya:**
- `deploy_production.bat` - Deployment ke production
- `fix_migration.bat` - Fix migration issues

**💡 Gunakan `alumni_connect.bat` untuk semua kebutuhan development dan management!**

## 🔍 Troubleshooting

### Masalah Umum:

1. **Error "artisan file not found"**
   - Pastikan Anda berada di direktori project yang benar
   - Jalankan: `cd c:\laragon\www\alumni_connect_laravel`

2. **Error database connection**
   - Periksa konfigurasi database di file `.env`
   - Default menggunakan SQLite (tidak perlu setup database terpisah)

3. **Error dependencies**
   - Jalankan: `composer install` dan `npm install`
   - Pastikan PHP dan Node.js sudah terinstall

4. **Port sudah digunakan**
   - Laravel server: `php artisan serve --port=8001`
   - Vite server akan otomatis mencari port yang tersedia

5. **Permission error**
   - Jalankan Command Prompt sebagai Administrator
   - Atau ubah permission folder storage dan bootstrap/cache

### Perintah Pembersihan Cache:

```cmd
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan optimize:clear
```

## 📁 Struktur Project

```
alumni_connect_laravel/
├── app/                    # Kode aplikasi Laravel
├── database/              # Migrasi dan seeder
├── public/                # File publik (CSS, JS, gambar)
├── resources/             # Views, assets mentah
├── routes/                # Definisi route
├── storage/               # File storage dan cache
├── .env                   # Konfigurasi environment
├── start_website.bat      # Script auto setup
├── quick_start.bat        # Script quick start
└── database_setup.bat     # Script database management
```

## 💡 Tips Pengembangan

1. **Hot Reloading:** Gunakan `npm run dev` untuk auto-refresh saat mengubah frontend
2. **Debug Mode:** Pastikan `APP_DEBUG=true` di file `.env` untuk development
3. **Log Files:** Cek `storage/logs/laravel.log` untuk error debugging
4. **Database GUI:** Gunakan tools seperti phpMyAdmin atau DBeaver untuk mengelola database

## 🆘 Bantuan Lebih Lanjut

Jika mengalami masalah, periksa:
- Log Laravel di `storage/logs/`
- Browser console untuk error JavaScript
- Terminal output untuk error PHP/Composer/NPM

---

**Selamat mengembangkan! 🎉**
