# Filament Shop — Laravel 12 + Filament v4

Basit bir e-ticaret **ürün & kategori yönetim paneli** ve **kamuya açık frontend**.
Bu case study, Laravel & Filament temel yetkinliklerini göstermek için hazırlanmıştır.

## ✨ Özellikler

### Admin (Filament)
- **Kategoriler**: Listele, oluştur, düzenle, sil  
  - Listede: `name`, `is_active` (ikon)  
  - Formda: `name`, `slug` (oto-üretim), `is_active`
- **Ürünler**: Listele, oluştur, düzenle, sil  
  - Listede: `name`, `category.name`, `price` (para), `stock_quantity`, `is_active`  
  - **Arama**: ürün adı  
  - **Filtreler**: kategori, aktif/pasif  
  - **Sıralama**: fiyat, stok  
  - **Toplu işlem**: aktif/pasif yap
- **Dashboard**  
  - Toplam Ürün, Toplam Kategori (stats)  
  - Son 5 günde eklenen ürün grafiği (line chart)  
  - Stok adedine göre **Top 5 ürün** (table widget)

### Public Frontend (Blade)
- **`/`**: Featured (`is_featured = true`) **ve** aktif (`is_active = true`) ürünler listelenir  
- **`/categories/{slug}`**: Slug’a göre kategori bulunur, **aktif ürünler** listelenir

---

## 🧩 Teknolojiler
- **Laravel 12**, **PHP 8.2+**, **Composer**
- **Filament v4** (admin panel & widgets)
- **SQLite** (basit kurulum için)
- **Blade** (frontend)
- (Opsiyonel) **Tailwind CSS** CDN (hızlı stil için)

---

## 🚀 Kurulum

> Gereklilikler: PHP 8.2+, Composer, Node.js 18+, Git

```bash
git clone <REPO_URL>
cd filament-shop

# PHP bağımlılıkları
composer install

# .env dosyası
cp .env.example .env

# Uygulama anahtarı
php artisan key:generate

# Veritabanı ayarı (SQLite)
# .env içinde:
# DB_CONNECTION=sqlite
# ve aşağıdaki dosyayı oluşturun:
# database/database.sqlite

# Migrasyon + örnek veri
php artisan migrate --seed

# Geliştirme sunucusu
php artisan serve  # http://127.0.0.1:8000

## 🔑 Kullanım
- Admin panel: http://127.0.0.1:8000/admin  
- Kullanıcı: `betultemell13@gmail.com` / `1230`  

## 📜 License
This project is open-sourced under the MIT license.
