# 🚀 Panduan Setup & Deploy Docker - Bank Sampah

Setup Docker ini sudah siap pakai (Production-Ready) untuk aplikasi Laravel + MySQL 8.0 + Nginx + Queue Worker.

---

## 🛠️ Layanan dalam Docker Compose

1. **`app`**: Service PHP 8.3-FPM (Laravel). Otomatis menjalankan optimasi cache dan migrasi database.
2. **`web`**: Nginx Web Server (Port `8080`).
3. **`db`**: MySQL 8.0 Database Server (Port `3306`). Data disimpan persisten di Docker Volume `db_data`.
4. **`queue`**: Laravel Queue Worker untuk menangani background jobs.

---

## ⚡ Cara Menjalankan (Quick Start)

### 1. Salin File Konfigurasi Environment
Salin file `.env.docker.example` ke `.env`:
```bash
cp .env.docker.example .env
```

### 2. Generate Application Key
Jika belum ada `APP_KEY` di `.env`, jalankan:
```bash
php artisan key:generate
```
*(Atau Anda bisa isi nilai `APP_KEY` di file `.env` secara manual)*

### 3. Build & Jalankan Container
Jalankan perintah berikut di terminal:
```bash
docker compose up -d --build
```

Aplikasi dapat diakses di: **`http://localhost:8080`**

---

## 🔧 Perintah-Perintah Berguna

### 📄 Melihat Status Container:
```bash
docker compose ps
```

### 📑 Melihat Log Aplikasi / Database:
```bash
docker compose logs -f
```

### 💾 Jalankan Migrasi Database Manual (jika perlu):
```bash
docker compose exec app php artisan migrate
```

### ⚙️ Jalankan Command Artisan Lainnya:
```bash
docker compose exec app php artisan <perintah>
```

### 🛑 Menghentikan Container:
```bash
docker compose down
```

### 🧹 Menghentikan & Menghapus Volume Data (Reset Database):
```bash
docker compose down -v
```

---

## 📝 Catatan Penting
- **Keamanan Production**: Sebelum dideploy ke server publik (VPS/Cloud), pastikan mengubah `DB_PASSWORD` & `DB_ROOT_PASSWORD` di file `.env`.
- **Port Web**: Jika port `8080` sudah digunakan, Anda bisa mengubah `HTTP_PORT=8080` di file `.env` ke port lain (misal `HTTP_PORT=80`).
