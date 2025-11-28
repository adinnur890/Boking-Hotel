# 🚀 OWNER DASHBOARD - PRODUCTION DEPLOYMENT CHECKLIST

## ✅ PRE-DEPLOYMENT CHECKLIST

### 1. Environment Configuration
```bash
# Copy .env.example to .env
cp .env.example .env

# Update production settings
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database credentials
DB_CONNECTION=mysql
DB_HOST=your_production_host
DB_PORT=3306
DB_DATABASE=hotel_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

# Session & Cache
SESSION_DRIVER=database
CACHE_DRIVER=file
QUEUE_CONNECTION=database
```

### 2. Security Settings
```bash
# Generate new APP_KEY
php artisan key:generate

# Set secure session settings
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

### 3. Database Migration
```bash
# Backup existing database first!
mysqldump -u username -p hotel_db > backup_$(date +%Y%m%d).sql

# Run migrations
php artisan migrate --force

# Verify tables
php artisan tinker --execute="DB::select('SHOW TABLES')"
```

### 4. File Permissions
```bash
# Set correct permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Verify writable
ls -la storage/
```

### 5. Optimize Performance
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

---

## 🔒 SECURITY CHECKLIST

### Required Changes:
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Generate new `APP_KEY`
- [ ] Use HTTPS (SSL certificate)
- [ ] Enable secure cookies
- [ ] Update CORS settings
- [ ] Change default passwords
- [ ] Disable directory listing
- [ ] Set proper file permissions

### .htaccess Security (Apache)
```apache
# Add to public/.htaccess
<IfModule mod_headers.c>
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-Content-Type-Options "nosniff"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>
```

---

## 📊 DATABASE CHECKLIST

### Verify Tables:
```sql
-- Check all required tables exist
SHOW TABLES LIKE 'reservasis';
SHOW TABLES LIKE 'checkouts';
SHOW TABLES LIKE 'kamars';
SHOW TABLES LIKE 'users';
SHOW TABLES LIKE 'tipe_kamars';
SHOW TABLES LIKE 'resepsionis';

-- Verify owner users
SELECT id, name, email, role FROM users WHERE role = 'owner';

-- Check data integrity
SELECT COUNT(*) FROM checkouts;
SELECT COUNT(*) FROM reservasis;
SELECT COUNT(*) FROM kamars;
```

### Database Optimization:
```sql
-- Add indexes for performance
CREATE INDEX idx_checkouts_created_at ON checkouts(created_at);
CREATE INDEX idx_reservasis_status ON reservasis(status);
CREATE INDEX idx_kamars_status ON kamars(status);
CREATE INDEX idx_users_role ON users(role);

-- Optimize tables
OPTIMIZE TABLE checkouts, reservasis, kamars, users;
```

---

## 🌐 WEB SERVER CONFIGURATION

### Apache Configuration:
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/hotel/public
    
    <Directory /var/www/hotel/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/hotel_error.log
    CustomLog ${APACHE_LOG_DIR}/hotel_access.log combined
</VirtualHost>

# Redirect HTTP to HTTPS
<VirtualHost *:80>
    ServerName yourdomain.com
    Redirect permanent / https://yourdomain.com/
</VirtualHost>

<VirtualHost *:443>
    ServerName yourdomain.com
    DocumentRoot /var/www/hotel/public
    
    SSLEngine on
    SSLCertificateFile /path/to/cert.pem
    SSLCertificateKeyFile /path/to/key.pem
    
    <Directory /var/www/hotel/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Nginx Configuration:
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name yourdomain.com;
    root /var/www/hotel/public;
    
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 🧪 POST-DEPLOYMENT TESTING

### 1. Smoke Tests:
```bash
# Test homepage
curl -I https://yourdomain.com

# Test owner login
curl -X POST https://yourdomain.com/login \
  -d "email=owner@example.com&password=yourpassword"

# Test dashboard (with session)
curl https://yourdomain.com/owner/dashboard
```

### 2. Manual Testing:
- [ ] Login as owner
- [ ] Access dashboard
- [ ] View revenue metrics
- [ ] Check charts rendering
- [ ] Test financial reports
- [ ] Export to Excel
- [ ] Export to PDF
- [ ] View staff management
- [ ] Logout

### 3. Performance Testing:
```bash
# Run the test script
php test-owner-dashboard.php

# Check query performance
# All queries should be < 50ms in production
```

---

## 📱 MONITORING SETUP

### Laravel Logs:
```bash
# Monitor logs in real-time
tail -f storage/logs/laravel.log

# Check for errors
grep "ERROR" storage/logs/laravel.log

# Set up log rotation
# Add to /etc/logrotate.d/laravel
/var/www/hotel/storage/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
}
```

### Database Monitoring:
```sql
-- Check slow queries
SHOW VARIABLES LIKE 'slow_query_log';
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 1;

-- Monitor connections
SHOW PROCESSLIST;
SHOW STATUS LIKE 'Threads_connected';
```

---

## 🔄 BACKUP STRATEGY

### Automated Backup Script:
```bash
#!/bin/bash
# backup.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/hotel"

# Database backup
mysqldump -u username -p'password' hotel_db > $BACKUP_DIR/db_$DATE.sql

# Files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/hotel/storage

# Keep only last 7 days
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete

echo "Backup completed: $DATE"
```

### Cron Job:
```bash
# Add to crontab
crontab -e

# Daily backup at 2 AM
0 2 * * * /path/to/backup.sh >> /var/log/hotel_backup.log 2>&1
```

---

## 🚨 ROLLBACK PLAN

### If Deployment Fails:
```bash
# 1. Restore database
mysql -u username -p hotel_db < backup_YYYYMMDD.sql

# 2. Restore files
tar -xzf files_backup.tar.gz -C /var/www/hotel/

# 3. Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 4. Restart services
sudo systemctl restart apache2
# or
sudo systemctl restart nginx
sudo systemctl restart php8.3-fpm
```

---

## ✅ FINAL VERIFICATION

### Production Checklist:
- [ ] SSL certificate installed
- [ ] HTTPS redirect working
- [ ] Database optimized
- [ ] Caching enabled
- [ ] Logs monitored
- [ ] Backups automated
- [ ] Error pages customized
- [ ] Performance tested
- [ ] Security headers set
- [ ] Owner can login
- [ ] Dashboard loads < 2s
- [ ] All features working
- [ ] Mobile responsive
- [ ] Charts rendering
- [ ] Export working

---

## 📞 SUPPORT CONTACTS

**Emergency Contacts:**
- Database Admin: [contact]
- Server Admin: [contact]
- Developer: [contact]

**Monitoring URLs:**
- Dashboard: https://yourdomain.com/owner/dashboard
- Health Check: https://yourdomain.com/health
- Status Page: [if available]

---

## 🎉 DEPLOYMENT COMPLETE!

**Post-Deployment:**
1. ✅ Verify all tests pass
2. ✅ Monitor logs for 24 hours
3. ✅ Check performance metrics
4. ✅ Notify stakeholders
5. ✅ Document any issues

**System Status: LIVE** 🚀

---

*Last Updated: 2025-01-21*
*Version: 1.0.0*
