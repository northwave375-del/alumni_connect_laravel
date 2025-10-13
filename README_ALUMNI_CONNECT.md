# 🚀 Alumni Connect Laravel - All-in-One Manager

## 📖 **Tentang Script Ini**

`alumni_connect.bat` adalah script all-in-one yang menggabungkan semua fungsi manajemen website Alumni Connect Laravel dalam satu interface yang user-friendly. Tidak perlu lagi bingung memilih script mana yang harus dijalankan!

## 🎯 **Cara Penggunaan**

### **Langkah Mudah:**
1. Buka Command Prompt atau Terminal
2. Navigasi ke folder project: `cd c:\laragon\www\alumni_connect_laravel`
3. Jalankan: `alumni_connect.bat`
4. Pilih menu sesuai kebutuhan

## 📋 **Menu yang Tersedia**

### **[1] First Time Setup**
- **Kapan digunakan:** Instalasi pertama kali atau setup lengkap
- **Yang dilakukan:**
  - Setup environment (.env)
  - Install Composer & NPM dependencies
  - Generate application key
  - Clear semua cache
  - Run database migrations
  - Build frontend assets
  - Start development servers

### **[2] Quick Start**
- **Kapan digunakan:** Website sudah pernah disetup, ingin start cepat
- **Yang dilakukan:**
  - Clear cache
  - Build assets
  - Start servers

### **[3] Development Mode**
- **Kapan digunakan:** Development dengan hot reload
- **Yang dilakukan:**
  - Clear cache
  - Start Laravel server
  - Start Vite dev server (hot reload)
  - Auto-refresh saat ada perubahan CSS/JS

### **[4] Fix Layout Issues**
- **Kapan digunakan:** Layout tidak muncul atau tampil lama
- **Yang dilakukan:**
  - Clear semua cache
  - Rebuild assets
  - Start servers dengan proper configuration
  - Panduan troubleshooting browser

### **[5] Database Management**
- **Kapan digunakan:** Kelola database
- **Submenu:**
  - Fresh Migration (reset database)
  - Run Migrations
  - Seed Database
  - Fresh Migration + Seed
  - Rollback Last Migration
  - Reset Database
  - Show Migration Status

### **[6] Force Refresh All**
- **Kapan digunakan:** Masalah cache atau perlu reset total
- **Yang dilakukan:**
  - Clear semua Laravel cache
  - Clear Composer cache
  - Reinstall NPM dependencies
  - Force rebuild assets
  - Generate fresh application key

### **[7] System Information**
- **Kapan digunakan:** Check status sistem
- **Yang ditampilkan:**
  - PHP, Composer, Node.js, NPM versions
  - Laravel version
  - File status (.env, vendor, node_modules, build)
  - Available scripts
  - Default credentials
  - Website URLs

## 🔧 **Troubleshooting**

### **Layout Tidak Muncul/Tampil Lama:**
1. Pilih menu **[4] Fix Layout Issues**
2. Tunggu sampai Vite server fully started
3. Hard refresh browser (Ctrl+F5)
4. Jika masih tidak muncul, coba incognito mode

### **Error Database:**
1. Pilih menu **[5] Database Management**
2. Pilih **[1] Fresh Migration** atau **[4] Fresh Migration + Seed**
3. Check konfigurasi database di file `.env`

### **Error Dependencies:**
1. Pilih menu **[6] Force Refresh All**
2. Script akan reinstall semua dependencies

### **Server Tidak Start:**
1. Check apakah PHP, Composer, Node.js sudah terinstall
2. Pilih menu **[7] System Information** untuk check status
3. Pastikan port 8000 dan 5173 tidak digunakan aplikasi lain

## 🌐 **Akses Website**

Setelah server berjalan:
- **Website Utama:** http://localhost:8000
- **Admin Dashboard:** http://localhost:8000/admin/dashboard
- **Vite Dev Server:** http://localhost:5173

## 👤 **Login Admin Default**

- **Email:** admin@alumniconnect.com
- **Password:** password

## 🎨 **Fitur Layout Modern**

Script ini memastikan layout dashboard menampilkan:
- ✅ Modern gradient cards
- ✅ Hover effects dan animations
- ✅ Better typography dan spacing
- ✅ Responsive design
- ✅ Professional color scheme

## 📁 **File Structure**

```
alumni_connect_laravel/
├── alumni_connect.bat          # 🌟 SCRIPT UTAMA (All-in-One)
├── deploy_production.bat       # Deployment production
├── fix_migration.bat          # Fix migration issues
├── PROSEDUR_MENJALANKAN_WEBSITE_LOCAL.md
├── TROUBLESHOOTING_LAYOUT.md
└── README_ALUMNI_CONNECT.md   # File ini
```

**Catatan:** Semua script development (start_website, quick_start, dev_start, fix_layout, force_refresh, database_setup) telah diintegrasikan ke dalam `alumni_connect.bat`.

## 💡 **Tips Penggunaan**

1. **Untuk Pemula:** Gunakan menu **[1] First Time Setup**
2. **Untuk Development:** Gunakan menu **[3] Development Mode**
3. **Jika Ada Masalah:** Gunakan menu **[4] Fix Layout Issues** atau **[6] Force Refresh All**
4. **Untuk Produksi:** Gunakan menu **[2] Quick Start**

## 🚨 **Catatan Penting**

- Pastikan PHP, Composer, dan Node.js sudah terinstall
- Jangan tutup window server yang terbuka saat development
- Gunakan Ctrl+F5 untuk hard refresh browser jika layout tidak update
- Check console browser (F12) jika ada error JavaScript

## 🆘 **Bantuan**

Jika mengalami masalah:
1. Pilih menu **[7] System Information** untuk check status
2. Baca file `TROUBLESHOOTING_LAYOUT.md`
3. Check log Laravel di `storage/logs/laravel.log`

---

**🎉 Selamat menggunakan Alumni Connect Laravel! Script ini dibuat untuk memudahkan pengelolaan website tanpa ribet!**
