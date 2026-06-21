# Quick Start - Testing Authentication System

## 🚀 Langkah Testing

### 1. Start Laravel Server
```bash
cd absensi_web
php artisan serve
```

Server akan berjalan di: `http://localhost:8000`

---

### 2. Test Login Admin

**URL:** http://localhost:8000/login

**Credentials:**
```
Email:    admin@absensi.com
Password: admin123
```

**Expected Result:**
- ✅ Login berhasil
- ✅ Redirect ke `/admin/dashboard`
- ✅ Tampil statistik: Total Pegawai, Hadir Hari Ini, dll
- ✅ Tampil tabel absensi hari ini

---

### 3. Test Admin Features

#### a) Kelola Pegawai
**URL:** http://localhost:8000/admin/employees

**Test:**
1. Klik "Tambah Pegawai Baru"
2. Isi form:
   - Nama: John Doe
   - Email: john@example.com
   - Divisi: IT
   - Upload foto wajah (JPEG/PNG)
   - ✅ Check "Buat Akun User untuk pegawai ini"
   - Password: password123
3. Submit

**Expected Result:**
- ✅ Pegawai tersimpan
- ✅ Wajah terdeteksi oleh Python service
- ✅ User account terbuat dengan role 'employee'

#### b) Lihat Laporan
**URL:** http://localhost:8000/admin/reports

**Expected Result:**
- ✅ Tampil daftar pegawai
- ✅ Tampil total absensi bulan ini per pegawai

---

### 4. Test Employee Features

#### a) Logout dari Admin
1. Klik tombol "Log Out" di pojok kanan atas
2. Akan redirect ke landing page

#### b) Login sebagai Employee
**URL:** http://localhost:8000/login

**Credentials:** (gunakan employee yang baru dibuat)
```
Email:    john@example.com
Password: password123
```

**Expected Result:**
- ✅ Login berhasil
- ✅ Redirect ke `/employee/dashboard`
- ✅ Tampil profil pegawai
- ✅ Tampil riwayat absensi

#### c) Test Absensi
**URL:** http://localhost:8000/employee/attendance

**Test Check-In:**
1. Klik tombol "Izinkan Kamera"
2. Browser akan minta permission kamera
3. Wajah akan terdeteksi di webcam
4. Klik "Check In"
5. Selfie diambil dan dikirim ke server

**Expected Result:**
- ✅ Wajah dikenali
- ✅ Check-in berhasil
- ✅ Redirect ke dashboard dengan pesan sukses

**Test Check-Out:**
1. Kembali ke `/employee/attendance`
2. Sekarang tombol berubah jadi "Check Out"
3. Klik "Check Out"

**Expected Result:**
- ✅ Check-out berhasil
- ✅ Durasi kerja dihitung

---

### 5. Test Register Manual

#### a) Logout dari Employee
Klik "Log Out"

#### b) Register User Baru
**URL:** http://localhost:8000/register

**Form:**
```
Name:     Jane Doe
Email:    jane@example.com
Password: password123
Confirm:  password123
```

**Expected Result:**
- ✅ Register berhasil
- ✅ Auto login
- ✅ Role otomatis: 'employee'
- ✅ Redirect ke `/employee/dashboard`

**Note:** User ini BELUM terhubung ke data employee, jadi:
- ❌ Tidak bisa absensi (karena tidak ada face encoding)
- ✅ Bisa akses dashboard (tapi kosong)

---

### 6. Test Middleware Protection

#### Test 1: Employee akses Admin route
**Scenario:** Login sebagai employee, coba akses `/admin/dashboard`

**Expected Result:**
- ✅ Forbidden / Redirect ke employee dashboard
- ✅ Middleware 'admin' block akses

#### Test 2: Admin akses Employee route
**Scenario:** Login sebagai admin, coba akses `/employee/dashboard`

**Expected Result:**
- ✅ Forbidden / Redirect ke admin dashboard
- ✅ Middleware 'employee' block akses

#### Test 3: Guest akses Protected route
**Scenario:** Logout, coba akses `/admin/dashboard` atau `/employee/dashboard`

**Expected Result:**
- ✅ Redirect ke `/login`
- ✅ Middleware 'auth' block akses

---

## 🔍 Verification Checklist

### ✅ Authentication
- [ ] Login admin berhasil
- [ ] Login employee berhasil
- [ ] Register user baru berhasil
- [ ] Logout berhasil
- [ ] Password hashing bekerja

### ✅ Authorization (Middleware)
- [ ] Admin bisa akses `/admin/*`
- [ ] Employee TIDAK bisa akses `/admin/*`
- [ ] Employee bisa akses `/employee/*`
- [ ] Admin TIDAK bisa akses `/employee/*`
- [ ] Guest redirect ke `/login`

### ✅ Admin Features
- [ ] Dashboard tampil statistik
- [ ] List pegawai tampil
- [ ] Tambah pegawai berhasil
- [ ] Tambah pegawai + user account berhasil
- [ ] Hapus pegawai berhasil
- [ ] Laporan tampil data

### ✅ Employee Features
- [ ] Dashboard tampil profil & riwayat
- [ ] Halaman absensi webcam bekerja
- [ ] Check-in berhasil (perlu Python service jalan)
- [ ] Check-out berhasil
- [ ] Hanya bisa lihat data sendiri

### ✅ Integration
- [ ] Face recognition service terkoneksi
- [ ] Photo upload & storage bekerja
- [ ] Database relasi bekerja (User ↔ Employee)

---

## 🐛 Troubleshooting

### Python Service Not Running
```bash
cd python_service
python main.py
```

### Laravel Storage Not Working
```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### Clear Cache
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### Reset Database & Reseed
```bash
php artisan migrate:fresh
php artisan db:seed --class=AdminUserSeeder
```

---

## 📊 Test Data

Setelah testing, database akan berisi:

**users table:**
```
1. admin@absensi.com (role: admin)
2. john@example.com   (role: employee, linked ke employee)
3. jane@example.com   (role: employee, not linked)
```

**employees table:**
```
1. John Doe (email: john@example.com, has user account)
```

**attendances table:**
```
(Check-in & check-out records dari testing)
```

---

## ✅ Success Criteria

**Sistem dianggap berhasil jika:**

1. ✅ Admin bisa login dan akses penuh
2. ✅ Employee bisa login dan akses terbatas
3. ✅ Middleware protection bekerja
4. ✅ CRUD pegawai bekerja
5. ✅ Absensi webcam bekerja (dengan Python service)
6. ✅ Dashboard menampilkan data yang benar
7. ✅ Role-based redirect bekerja

**All done! 🎉**
