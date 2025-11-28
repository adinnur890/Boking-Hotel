# 🧪 TEST LOGIN UNTUK SEMUA ROLE

## 📝 Cara Test Login:

### 1️⃣ Pastikan Database Sudah Ada User
Jalankan di terminal/cmd:
```bash
php artisan tinker
```

Kemudian cek user yang ada:
```php
User::all(['id', 'name', 'email', 'role']);
```

### 2️⃣ Buat User Test (Jika Belum Ada)

**Admin:**
```php
User::create([
    'name' => 'Admin Test',
    'email' => 'admin@test.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);
```

**Resepsionis:**
```php
User::create([
    'name' => 'Resepsionis Test',
    'email' => 'resepsionis@test.com',
    'password' => bcrypt('password'),
    'role' => 'resepsionis'
]);
```

**Owner:**
```php
User::create([
    'name' => 'Owner Test',
    'email' => 'owner@test.com',
    'password' => bcrypt('password'),
    'role' => 'owner'
]);
```

**Pelanggan:**
```php
User::create([
    'name' => 'Pelanggan Test',
    'email' => 'pelanggan@test.com',
    'password' => bcrypt('password'),
    'role' => 'pelanggan'
]);
```

### 3️⃣ Test Login di Browser

Buka: `http://127.0.0.1:8000/login`

**Test Credentials:**
- **Admin:** admin@test.com / password
- **Resepsionis:** resepsionis@test.com / password
- **Owner:** owner@test.com / password
- **Pelanggan:** pelanggan@test.com / password

### 4️⃣ Expected Results:

| Role | Login URL | Redirect Setelah Login |
|------|-----------|------------------------|
| Admin | `/login` | `/admin/dashboard` |
| Resepsionis | `/login` | `/resepsionis/dashboard` |
| Owner | `/login` | `/owner/dashboard` |
| Pelanggan | `/login` | `/pelanggan/dashboard` |

### ✅ Checklist Test:
- [ ] Admin bisa login di `/login`
- [ ] Resepsionis bisa login di `/login`
- [ ] Owner bisa login di `/login`
- [ ] Pelanggan bisa login di `/login`
- [ ] Setiap role redirect ke dashboard yang benar
- [ ] Logout berfungsi dengan baik

### 🐛 Troubleshooting:

**Problem:** "Email atau password salah"
- Cek apakah user ada di database
- Cek apakah password sudah di-hash dengan bcrypt
- Cek apakah email benar (case sensitive)

**Problem:** "Role tidak dikenali"
- Cek kolom `role` di database
- Pastikan role adalah: admin, resepsionis, owner, atau pelanggan (lowercase)

**Problem:** Redirect ke halaman yang salah
- Cek method `redirectByRole()` di AuthController
- Pastikan route dashboard sudah terdaftar di web.php
