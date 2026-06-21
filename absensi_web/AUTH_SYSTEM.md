# Sistem Authentication & Role Management

## Fitur yang Telah Ditambahkan

### 1. Authentication System (Laravel Breeze)
- ✅ Login/Register/Logout
- ✅ Password Reset
- ✅ Email Verification (optional)
- ✅ Session Management

### 2. Role Management
- ✅ **Admin**: Akses penuh (CRUD pegawai, laporan, dashboard)
- ✅ **Employee**: Hanya absensi & lihat riwayat sendiri

### 3. Middleware Protection
- ✅ Admin routes: `/admin/*`
- ✅ Employee routes: `/employee/*`
- ✅ Automatic redirect berdasarkan role setelah login

### 4. Dashboard Views
- ✅ **Admin Dashboard**: Statistik, kelola pegawai, laporan absensi
- ✅ **Employee Dashboard**: Riwayat absensi pribadi, profil

---

## Struktur Routes

### Public Routes
```
GET  /               - Landing page
GET  /login          - Halaman login
POST /login          - Proses login
GET  /register       - Halaman register
POST /register       - Proses register
POST /logout         - Logout
```

### Admin Routes (Middleware: auth, admin)
```
GET  /admin/dashboard                   - Dashboard admin
GET  /admin/employees                   - Daftar pegawai
GET  /admin/employees/create            - Form tambah pegawai
POST /admin/employees                   - Simpan pegawai baru
DELETE /admin/employees/{id}            - Hapus pegawai
GET  /admin/reports                     - Laporan absensi
```

### Employee Routes (Middleware: auth, employee)
```
GET  /employee/dashboard                - Dashboard pegawai
GET  /employee/attendance               - Halaman absensi webcam
POST /employee/attendance/check-in      - Proses check-in
POST /employee/attendance/check-out     - Proses check-out
```

---

## Database Schema

### Tabel: users
```
- id
- name
- email
- password
- role (enum: 'admin', 'employee')
- employee_id (nullable, foreign key ke employees.id)
- timestamps
```

### Relasi
- User `belongsTo` Employee
- Employee `hasOne` User

---

## Akun Default

### Admin Account
```
Email:    admin@absensi.com
Password: admin123
Role:     admin
```

---

## Cara Testing

### 1. Jalankan Server
```bash
cd absensi_web
php artisan serve
```

### 2. Login sebagai Admin
- Buka: `http://localhost:8000/login`
- Email: `admin@absensi.com`
- Password: `admin123`
- Setelah login, akan redirect ke `/admin/dashboard`

### 3. Test Admin Features
- Kelola pegawai di `/admin/employees`
- Tambah pegawai baru (dengan checkbox "Buat Akun User")
- Lihat laporan di `/admin/reports`

### 4. Test Employee Features
- Logout dari admin
- Register sebagai employee baru atau login dengan akun employee
- Akan redirect ke `/employee/dashboard`
- Akses halaman absensi di `/employee/attendance`

---

## Middleware yang Digunakan

### AdminMiddleware
```php
// Melindungi route admin, hanya user dengan role='admin' yang bisa akses
// File: app/Http/Middleware/AdminMiddleware.php
```

### EmployeeMiddleware
```php
// Melindungi route employee, hanya user dengan role='employee' yang bisa akses
// File: app/Http/Middleware/EmployeeMiddleware.php
```

### Registrasi Middleware
```php
// File: bootstrap/app.php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
        'employee' => \App\Http\Middleware\EmployeeMiddleware::class,
    ]);
})
```

---

## File-file Penting

### Controllers
```
app/Http/Controllers/Admin/
├── DashboardController.php
└── EmployeeManagementController.php

app/Http/Controllers/Employee/
├── DashboardController.php
└── AttendanceController.php

app/Http/Controllers/Auth/
├── AuthenticatedSessionController.php (dimodifikasi)
└── RegisteredUserController.php (dimodifikasi)
```

### Views
```
resources/views/admin/
├── dashboard.blade.php
├── reports.blade.php
└── employees/
    ├── index.blade.php
    ├── create.blade.php
    └── edit.blade.php

resources/views/employee/
├── dashboard.blade.php
└── attendance.blade.php
```

### Models
```
app/Models/
├── User.php (ditambahkan role & relasi)
└── Employee.php (ditambahkan relasi)
```

---

## Keamanan

1. **Password Hashing**: Menggunakan bcrypt
2. **CSRF Protection**: Token Laravel otomatis
3. **Middleware Auth**: Semua dashboard dilindungi middleware auth
4. **Role-based Access**: Admin & Employee terpisah
5. **Session Security**: Session regeneration setelah login

---

## Catatan Pengembangan

### Menambahkan Employee dengan Akun
Saat admin menambah employee, ada checkbox "Buat Akun User":
- ✅ Checked: Akan membuat user account untuk employee tersebut
- ❌ Unchecked: Hanya data employee tanpa akun login

### Register Manual
User bisa register manual di `/register`:
- Otomatis role: `employee`
- Tidak terhubung ke data employee (employee_id = null)
- Bisa diupdate manual di database untuk koneksi ke employee

### Role Helper Methods (User Model)
```php
$user->isAdmin()    // true/false
$user->isEmployee() // true/false
$user->employee     // relasi ke Employee
```

---

## Troubleshooting

### Error: Route not found
```bash
php artisan route:clear
php artisan route:cache
```

### Error: Class not found
```bash
composer dump-autoload
```

### Error: View not found
```bash
php artisan view:clear
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

---

## Next Steps / Pengembangan Selanjutnya

1. ✅ Integrasi dengan Python face recognition service
2. ⬜ Email notification untuk absensi
3. ⬜ Export laporan ke Excel/PDF
4. ⬜ Dashboard chart/grafik statistik
5. ⬜ Profile management untuk employee
6. ⬜ Approval system untuk late check-in
7. ⬜ Multi-location support
