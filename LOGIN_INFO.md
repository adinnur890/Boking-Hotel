# 🔐 SISTEM LOGIN UNIVERSAL

## ✅ SEMUA ROLE LOGIN DI SATU TEMPAT

**URL Login:** `http://127.0.0.1:8000/login`

### 📋 Role yang Didukung:
1. **Admin** → Redirect ke `/admin/dashboard`
2. **Resepsionis** → Redirect ke `/resepsionis/dashboard`
3. **Owner** → Redirect ke `/owner/dashboard`
4. **Pelanggan** → Redirect ke `/pelanggan/dashboard`

### 🎯 Cara Kerja:
1. User login di `/login` dengan email & password
2. Sistem otomatis mendeteksi role user
3. Redirect otomatis ke dashboard sesuai role

### 📂 File Penting:
- **Controller:** `app/Http/Controllers/AuthController.php`
- **Route:** `routes/web.php` (line 50-56)
- **View:** `resources/views/auth/login.blade.php`

### 🔧 Method Redirect:
```php
private function redirectByRole($role)
{
    switch ($role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'resepsionis':
            return redirect()->route('resepsionis.dashboard');
        case 'owner':
            return redirect()->route('owner.dashboard');
        case 'pelanggan':
            return redirect()->route('pelanggan.dashboard');
        default:
            Auth::logout();
            return redirect()->route('login')->with('error', 'Role tidak dikenali.');
    }
}
```

### ⚠️ CATATAN PENTING:
- ❌ **JANGAN** gunakan `/receptionist/login` lagi (sudah dihapus)
- ✅ **GUNAKAN** `/login` untuk semua role
- ✅ Middleware akan otomatis memproteksi route sesuai role
