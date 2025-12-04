# Full Project Report — AlgoWeb Coffee POS

Tanggal: 1 Desember 2025

Versi: 1.0

---

**Ringkasan eksekutif**

Aplikasi ini adalah sebuah sistem Point of Sale (POS) untuk kedai/kafe berbasiskan Laravel 12. Fitur utama meliputi katalog menu untuk pelanggan (per meja), keranjang & checkout, dashboard kasir untuk memproses pesanan, dan admin panel untuk manajemen user/menu serta analitik. Perbaikan terbaru menyederhanakan dokumentasi, menyederhanakan UI manajemen user, menghilangkan tombol Edit duplikat di manajemen menu, serta menambahkan Laporan Keuangan di Admin.

---

**Daftar Isi**
- Ringkasan Eksekutif
- Tujuan & Ruang Lingkup
- Teknologi & Dependency
- Arsitektur Sistem
- Diagram UML (Class, Use-case, Sequence)
- Relasi Database (ER Diagram)
- Model dan Deskripsi Tabel
- Rute & API Endpoints
- Alur Fungsional (User Stories)
- UI / UX (Halaman dan Komponen)
- Keamanan & Validasi
- Testing & Quality Assurance
- Deployment & Setup
- Perubahan Terakhir
- Lampiran: PlantUML / SQL

---

## Tujuan & Ruang Lingkup
- Membangun POS sederhana untuk kafe yang memungkinkan:
  - Pelanggan memesan dari perangkat (per meja) tanpa kasir.
  - Kasir memproses pesanan, mengatur status, dan melihat laporan operasional.
  - Admin mengelola user dan menu serta mengakses laporan analitik/keuangan.
- Lingkup: fitur end-to-end minimal termasuk CRUD menu/user, order lifecycle, laporan dan export CSV.

## Teknologi & Dependency
- Framework: Laravel 12
- Bahasa: PHP 8.2.x
- Frontend: Blade templates, Bootstrap 5 (admin), Tailwind (customer bits), Vite
- Database: MySQL (migrasi tersedia)
- Auth: Laravel Breeze
- Testing: PHPUnit (konfigurasi dasar ada)

---

## Arsitektur Sistem (High-level)
- Layered MVC (Models, Controllers, Views)
- Route groups: `admin` (middleware `auth,admin`), `kasir` (middleware `auth,kasir`), publik (customer)
- Services: Business logic berada di Controllers; DB transactions dipakai pada Checkout dan Hapus menu.
- Storage: file upload (menu images) disimpan di disk `public`.

Diagram arsitektur (sederhana):
```
[Browser] --> [Web Server (PHP/Laravel)] --> [Controllers]
Controllers --> [Models] --> [MySQL DB]
Controllers --> [Views (Blade)] --> [Browser]
```

---

## Diagram UML

Catatan: di bawah saya sertakan PlantUML source yang bisa Anda pakai untuk menghasilkan gambar.

### 1) Class Diagram (inti)

```plantuml
@startuml
class User {
  +id
  +name
  +email
  +password
  +role
  +phone
  +created_at
}
class Menu {
  +id
  +name
  +price
  +discount
  +is_active
  +image_path
}
class Category {
  +id
  +name
}
class Order {
  +id
  +order_number
  +customer_name
  +table_id
  +status
  +total_price
  +payment_method
  +estimated_completion_at
}
class OrderDetail {
  +order_id
  +menu_id
  +quantity
  +price
}
class OrderStatus {
  +id
  +order_id
  +status
  +notes
  +status_at
}

User "1" --> "*" Order : creates
Category "1" --> "*" Menu
Menu "*" --> "*" Order : via OrderDetail
Order "1" --> "*" OrderStatus
@enduml
```

### 2) Sequence Diagram: Checkout (customer)

```plantuml
@startuml
actor Customer
Customer -> Web: Browse /meja/{no}
Customer -> Web: Add to cart (AJAX)
Customer -> Web: Checkout (POST /checkout)
Web -> CheckoutController: validate & create Order
CheckoutController -> DB: DB::transaction() create Order, attach menus
DB -> CheckoutController: OK
CheckoutController -> Web: redirect to /order-success or /waiting/{id}
@enduml
```

---

## Relasi Database (ER Diagram)

Ringkasan tabel utama:
- users (id, name, email, password, role, phone, status, last_login_at, timestamps)
- categories (id, name)
- menus (id, category_id, name, description, price, discount, is_active, image_path, timestamps)
- tables (id, table_number)
- orders (id, order_number, customer_name, table_id, status, total_price, payment_method, estimated_completion_at, actual_completion_at, created_at, updated_at)
- order_details (order_id, menu_id, quantity, price)
- order_statuses (id, order_id, status, notes, status_at, changed_by)

SQL contoh excerpt (migrasi singkat):
```sql
CREATE TABLE categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255));
CREATE TABLE menus (id INT AUTO_INCREMENT PRIMARY KEY, category_id INT, name VARCHAR(255), price DECIMAL(10,2), discount DECIMAL(5,2) DEFAULT 0, is_active TINYINT(1) DEFAULT 1, image_path VARCHAR(255), FOREIGN KEY (category_id) REFERENCES categories(id));
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, order_number VARCHAR(50), customer_name VARCHAR(255), table_id INT, status VARCHAR(50), total_price DECIMAL(12,2), payment_method VARCHAR(50), estimated_completion_at DATETIME NULL, actual_completion_at DATETIME NULL, created_at DATETIME, updated_at DATETIME);
CREATE TABLE order_details (order_id INT, menu_id INT, quantity INT, price DECIMAL(10,2), PRIMARY KEY(order_id, menu_id));
CREATE TABLE order_statuses (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT, status VARCHAR(50), notes TEXT, status_at DATETIME, changed_by INT NULL);
```

---

## Model & Deskripsi Tabel (detil)

- User
  - Field: name, email, password, role (admin/kasir), phone, status
  - Fungsi: autentikasi, role-checking

- Menu
  - Field: category_id, name, description, price, discount, is_active, image_path
  - Fungsi: menampilkan catalog, perhitungan final price (price - price*discount/100)

- Order
  - Field: order_number, customer_name, table_id, status, total_price, payment_method, estimated_completion_at, actual_completion_at
  - Fungsi: menyimpan transaksi; hanya menyimpan final_total/total_price saat checkout (harga diambil dari DB untuk mencegah manipulasi)

- OrderDetail
  - Pivot antara order dan menu: menyimpan quantity dan price saat checkout

- OrderStatus
  - Menyimpan histori perubahan status (rejected/accepted/etc) dengan timestamp dan notes

---

## Rute & API Endpoints (ringkasan)

- Public / Customer
  - `GET /` - landing
  - `GET /meja/{no?}` - menu per meja
  - `GET /api/menus` - data menu (AJAX)
  - `POST /cart/add`, `/cart/update`, `/cart/remove` - operasi keranjang
  - `POST /checkout` - create order
  - `GET /waiting/{orderId?}` - waiting (polling status)

- Kasir (middleware: auth, kasir)
  - `GET /kasir/dashboard`
  - `GET /kasir/orders`, `POST /kasir/orders/{id}/accept`, `POST /kasir/orders/{id}/status`, dll.
  - `GET /kasir/revenue` - revenue report

- Admin (middleware: auth, admin)
  - `GET /admin/dashboard`
  - User CRUD: `/admin/users` (GET/POST/PUT/DELETE)
  - Menu CRUD: `/admin/menus` (GET/POST/PUT/DELETE)
  - Reports: `/admin/reports`, `/admin/reports/finance`, `/admin/reports/export-sales`

---

## Alur Fungsional (User Stories utama)

1. Sebagai pelanggan, saya ingin melihat menu per meja, menambahkan item ke keranjang, dan melakukan checkout tanpa interaksi kasir.
2. Sebagai kasir, saya ingin melihat daftar pesanan, menerima/menolak pesanan, menetapkan estimasi waktu, dan menandai pesanan selesai.
3. Sebagai admin, saya ingin mengelola user dan menu, melihat laporan penjualan dan laporan keuangan.

---

## UI / UX

Halaman utama & komponen:
- Customer
  - Menu grid: gambar, nama, harga, tombol '+ Tambah'.
  - Floating cart: ringkasan item, total, checkout modal.
  - Waiting page: status order, timeline, countdown untuk estimasi.

- Kasir
  - Dashboard: cards status (Pending, Accepted, Preparing, Ready), today's revenue, recent orders list.
  - Orders: tabel dengan filter status, aksi (accept, process, ready, complete, reject)
  - History & Revenue: tampilan laporan per bulan & hari.

- Admin
  - Sidebar navigasi (Dashboard, Manajemen User, Manajemen Menu, Laporan, Laporan Keuangan)
  - User list: nama, email, role, kontak, aksi Edit/Hapus (Kolom Status & Last Login **disembunyikan** sesuai permintaan)
  - Menu list: gambar, nama, kategori, harga, diskon, final price, status aktif/nonaktif, aksi Edit (single) & Hapus
  - Laporan: top menus, distribution dan metrik
  - Laporan Keuangan: tampilan harian/bulanan, total revenue, avg per order, top menus, metode pembayaran

Desain & aksesibilitas
- Warna utama: coffee brown; konsisten pada tombol utama.
- Mobile responsive: sidebar collapse, tabel responsif.
- Feedback: alert/flash messages, modal konfirmasi untuk aksi destruktif.

---

## Keamanan & Validasi
- Semua form divalidasi di server-side (controller validations)
- Harga saat checkout diambil dari DB untuk mencegah price manipulation
- CSRF protection (middleware Laravel default)
- Rate limiting: cart & checkout route (throttle middleware)
- File uploads (gambar) divalidasi (tipe, max size) dan disimpan di disk `public`
- XSS: output escaping & safe DOM rendering pada beberapa JS

---

## Testing & QA
- Direkomendasikan test cases:
  - Checkout valid/invalid
  - Keranjang add/update/remove
  - Role-based access: admin/authorized pages
  - Order lifecycle: accept → process → ready → complete
  - Laporan keuangan aggregation
- PHPUnit skeleton ada; dapat menambahkan unit & feature tests untuk controller utama

---

## Deployment & Setup (singkat)
1. Clone repository
2. Install composer dependencies: `composer install`
3. Install node deps & build assets: `npm install` `npm run build`
4. Copy `.env.example` ke `.env` dan konfigurasi DB
5. Run migrations & seeders: `php artisan migrate --seed`
6. Create storage link: `php artisan storage:link`
7. Serve: `php artisan serve`

Contoh pada Windows/Laragon:
```powershell
C:\laragon\bin\php\php-8.2.29-Win32-vs16-x64\php.exe artisan migrate --seed
C:\laragon\bin\php\php-8.2.29-Win32-vs16-x64\php.exe artisan serve
```

---

## Perubahan Terakhir (summary dari permintaan Anda)
- Hapus sebagian besar file dokumentasi `.md`, sisakan `VERIFICATION_GUIDE.md` untuk dokumentasi utama.
- Di `admin.menus.index` hapus tombol Edit duplikat dan modal terkait; hanya gunakan satu aksi Edit (link ke halaman edit).
- Di `admin.users.index` dan `admin.users.edit` sembunyikan informasi `Status` dan `Last Login` (sesuai preferensi).
- Tambah `AdminController::finance()` dan view `admin.finance` untuk laporan keuangan (harian/bulanan), serta route `admin.reports.finance`.

---

## Lampiran

- PlantUML sources: (lihat bagian UML di atas). Anda dapat menggambar diagram menggunakan plantuml.com atau plugin VSCode PlantUML.
- Contoh query SQL untuk laporan sederhana:
```sql
-- Total revenue hari ini
SELECT SUM(total_price) as revenue_today FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'completed';

-- Top menu 10
SELECT m.id, m.name, SUM(od.quantity) as sold
FROM order_details od
JOIN menus m ON m.id = od.menu_id
JOIN orders o ON o.id = od.order_id
WHERE o.status = 'completed'
GROUP BY m.id, m.name
ORDER BY sold DESC
LIMIT 10;
```

---

## Saran Pengembangan (roadmap singkat)
- Tambah activity logging (admin actions) & audit trail
- Integrasi payment gateway (Midtrans/Tripay/dll)
- Inventory & stock control
- CI/CD untuk auto-test & build
- API versioning & dokumentasi OpenAPI

---

## Penutup
Laporan ini dirancang sebagai basis untuk laporan formal atau jurnal. Jika Anda mau, saya bisa:
- Mengonversi bagian ini ke format final untuk lampiran jurnal (mis. menambahkan referensi, metodologi penelitian, metode pengujian eksperimental).
- Membuat diagram gambar (PNG/SVG) dari PlantUML dan menyertakannya di repo.
- Membuat template slide presentasi ringkas.

Mau saya lanjutkan dengan: (pilih salah satu)
- [A] Konversi ke `README.md` atau `REPORT.md` (saya buat file baru) — sudah saya buat `FULL_PROJECT_REPORT.md` di repo.
- [B] Generate gambar UML (PNG) dari PlantUML dan simpan ke folder `docs/`.
- [C] Buatkan draf laporan ilmiah terstruktur lengkap (pendahuluan, metodologi, hasil, diskusi, kesimpulan).
- [D] Tambahkan contoh test cases PHPUnit yang siap dijalankan.

Pilih opsi atau minta kombinasi, saya lanjutkan dan kerjakan langsung di repo.