# Fitur Kalkulasi Durasi Kerja

## ✅ Fitur yang Ditambahkan

### 1. Helper Methods di Attendance Model

**File:** `app/Models/Attendance.php`

#### Method 1: `getWorkDurationInMinutesAttribute()`
Menghitung durasi kerja dalam menit (untuk kalkulasi)
```php
// Return: integer (total menit) atau null jika belum check-out
$attendance->work_duration_in_minutes; // contoh: 480 (8 jam)
```

#### Method 2: `getWorkDurationFormattedAttribute()`
Format durasi kerja yang mudah dibaca
```php
// Return: string formatted
$attendance->work_duration_formatted; 
// Output: "8 jam 30 menit" atau "45 menit" atau "-" (jika belum checkout)
```

### 2. Tampilan di Admin Dashboard

**File:** `resources/views/admin/dashboard.blade.php`

**Lokasi:** Tabel "Absensi Hari Ini"

**Kolom Baru:** "Durasi"
- Menampilkan durasi kerja untuk setiap pegawai yang sudah check-out
- Format: "X jam Y menit"
- Jika belum check-out: "-"

**Contoh Display:**
```
| Nama      | Divisi | Check In | Check Out | Durasi          | Status      |
|-----------|--------|----------|-----------|-----------------|-------------|
| John Doe  | IT     | 08:00    | 17:00     | 9 jam 0 menit   | Selesai     |
| Jane Doe  | HR     | 09:15    | -         | -               | Sedang Kerja|
```

### 3. Tampilan di Laporan Admin

**File:** `resources/views/admin/reports.blade.php`

**Fitur Baru:**

#### a) Tabel Summary (Atas)
Kolom baru:
- **Total Jam Kerja** - Total akumulasi jam kerja bulan ini
- **Rata-rata/Hari** - Rata-rata jam kerja per hari

**Contoh:**
```
| Nama      | Divisi | Total Hadir | Total Jam Kerja  | Rata-rata/Hari |
|-----------|--------|-------------|------------------|----------------|
| John Doe  | IT     | 20 hari     | 160 jam 0 menit  | 8 jam 0 menit  |
```

#### b) Detail Per Pegawai (Bawah)
Tabel detail dengan kolom:
- Tanggal
- Check In
- Check Out
- **Durasi Kerja** (dengan highlight)

**Tampilan:**
```
📊 John Doe - IT

| Tanggal    | Check In | Check Out | Durasi Kerja   |
|------------|----------|-----------|----------------|
| 01/06/2026 | 08:00    | 17:00     | 9 jam 0 menit  |
| 02/06/2026 | 08:30    | 17:15     | 8 jam 45 menit |
| 03/06/2026 | 09:00    | 18:00     | 9 jam 0 menit  |
```

### 4. Tampilan di Employee Dashboard

**File:** `resources/views/employee/dashboard.blade.php`

#### a) Card "Absensi Hari Ini"
Tambahan kolom ketiga: **Durasi Kerja**
- Check-In: 08:00:00
- Check-Out: 17:00:00
- **Durasi Kerja: 9 jam 0 menit** (dengan warna biru)

#### b) Tabel Riwayat Absensi
Kolom "Durasi Kerja" dengan format lengkap (jam dan menit)

**Contoh:**
```
| Tanggal      | Check In | Check Out | Durasi Kerja   | Status       |
|--------------|----------|-----------|----------------|--------------|
| 01 Jun 2026  | 08:00    | 17:00     | 9 jam 0 menit  | Tepat Waktu  |
| 02 Jun 2026  | 09:15    | 17:30     | 8 jam 15 menit | Terlambat    |
```

---

## 📐 Cara Kerja Kalkulasi

### Formula Dasar
```php
// Di Attendance Model
$check_in = Carbon instance
$check_out = Carbon instance

// Hitung selisih dalam menit
$totalMinutes = $check_in->diffInMinutes($check_out);

// Convert ke jam dan menit
$hours = floor($totalMinutes / 60);
$minutes = $totalMinutes % 60;

// Format output
return "{$hours} jam {$minutes} menit";
```

### Contoh Kalkulasi

**Case 1: Full day work**
```
Check-In:  08:00:00
Check-Out: 17:00:00
Durasi: 9 jam 0 menit
```

**Case 2: Half day**
```
Check-In:  08:00:00
Check-Out: 12:30:00
Durasi: 4 jam 30 menit
```

**Case 3: Overtime**
```
Check-In:  08:00:00
Check-Out: 20:15:00
Durasi: 12 jam 15 menit
```

**Case 4: Short duration**
```
Check-In:  14:00:00
Check-Out: 14:45:00
Durasi: 45 menit
```

**Case 5: Belum check-out**
```
Check-In:  08:00:00
Check-Out: (null)
Durasi: -
```

---

## 🎯 Use Cases

### 1. Admin Monitoring Real-time
Admin bisa lihat durasi kerja pegawai di dashboard:
- Siapa yang sudah kerja berapa lama hari ini
- Siapa yang masih bekerja (belum check-out)

### 2. Laporan Bulanan
Admin bisa analisis:
- Total jam kerja setiap pegawai per bulan
- Rata-rata jam kerja per hari
- Pegawai mana yang paling produktif (jam kerja terbanyak)
- Identifikasi anomali (terlalu sedikit/banyak jam kerja)

### 3. Employee Self-Monitoring
Pegawai bisa:
- Lihat durasi kerja hari ini secara real-time
- Review riwayat durasi kerja bulan ini
- Self-evaluate produktivitas

---

## 💡 Format Display

### Kondisi 1: Jam & Menit
```php
// Jika ada jam DAN menit
"8 jam 30 menit"
```

### Kondisi 2: Hanya Jam
```php
// Jika menit = 0
"8 jam"
```

### Kondisi 3: Hanya Menit
```php
// Jika jam = 0
"45 menit"
```

### Kondisi 4: Belum Check-out
```php
// Jika check_out masih null
"-"
```

---

## 🔢 Contoh Kalkulasi di Laporan

### Summary Calculation (Admin Reports)
```php
// Total minutes bulan ini
$totalMinutes = $employee->attendances->sum('work_duration_in_minutes');
// Output: 9600 menit

// Convert ke jam dan menit
$totalHours = floor($totalMinutes / 60);  // 160 jam
$totalMins = $totalMinutes % 60;          // 0 menit

// Display: "160 jam 0 menit"

// Hitung rata-rata per hari
$totalDays = $employee->attendances->where('check_out', '!=', null)->count();
// Output: 20 hari

$avgMinutes = $totalMinutes / $totalDays; // 480 menit/hari
$avgHours = floor($avgMinutes / 60);      // 8 jam
$avgMins = round($avgMinutes % 60);       // 0 menit

// Display: "8 jam 0 menit"
```

---

## 🎨 Visual Styling

### Color Coding
- **Durasi Kerja Normal (7-9 jam)**: Biru (`text-blue-600`)
- **Durasi Kerja di Tabel**: Bold font weight
- **Belum Check-out**: Grey text ("-")

### Positioning
- Admin Dashboard: Kolom tengah tabel
- Employee Dashboard: Card terpisah + kolom tabel
- Laporan Admin: Kolom summary + detail per baris

---

## 📊 Data yang Ditampilkan

### Admin Dashboard
- [x] Durasi per pegawai (tabel hari ini)

### Admin Reports
- [x] Total jam kerja per pegawai (bulan ini)
- [x] Rata-rata jam kerja per hari
- [x] Detail durasi per tanggal (per pegawai)

### Employee Dashboard
- [x] Durasi hari ini (di card "Absensi Hari Ini")
- [x] Durasi per tanggal (di riwayat bulan ini)

---

## 🧪 Testing Scenarios

### Test 1: Normal Work Day
1. Employee check-in 08:00
2. Employee check-out 17:00
3. Expected: "9 jam 0 menit"

### Test 2: Overtime
1. Employee check-in 08:00
2. Employee check-out 20:30
3. Expected: "12 jam 30 menit"

### Test 3: Half Day
1. Employee check-in 08:00
2. Employee check-out 12:00
3. Expected: "4 jam 0 menit"

### Test 4: Short Meeting
1. Employee check-in 14:00
2. Employee check-out 14:30
3. Expected: "30 menit"

### Test 5: Belum Check-out
1. Employee check-in 08:00
2. Belum check-out
3. Expected: "-"

### Test 6: Multiple Days (Report)
1. Day 1: 8 jam
2. Day 2: 9 jam
3. Day 3: 7 jam 30 menit
4. Expected Total: "24 jam 30 menit"
5. Expected Average: "8 jam 10 menit"

---

## 🚀 Integration Points

### Attendance Model
```php
$attendance->work_duration_in_minutes      // raw number untuk kalkulasi
$attendance->work_duration_formatted       // formatted string untuk display
```

### Blade Views
```blade
{{ $attendance->work_duration_formatted }}  // display di view
```

### Controller (tidak perlu modifikasi)
Data otomatis tersedia via Eloquent accessor

---

## ✅ Completion Checklist

- [x] Helper method `work_duration_in_minutes` di model
- [x] Helper method `work_duration_formatted` di model
- [x] Display di Admin Dashboard (tabel hari ini)
- [x] Display di Admin Reports (summary + detail)
- [x] Display di Employee Dashboard (card hari ini)
- [x] Display di Employee History (tabel riwayat)
- [x] Format "X jam Y menit" yang readable
- [x] Handle edge case (belum checkout = "-")
- [x] Handle edge case (hanya jam / hanya menit)
- [x] Kalkulasi total jam kerja bulan ini
- [x] Kalkulasi rata-rata jam kerja per hari

---

## 📝 Notes

1. **Timezone**: Pastikan timezone Laravel sudah diset correct di `config/app.php`
2. **Carbon**: Menggunakan Carbon untuk date manipulation (built-in Laravel)
3. **Performance**: Accessor tidak impact performance karena computed on-the-fly
4. **Database**: TIDAK perlu kolom baru di database, semua calculated dari check_in & check_out

---

**Created:** 2026-06-21  
**Feature:** Work Duration Calculation  
**Status:** ✅ Completed
