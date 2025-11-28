#!/bin/bash

# 🚀 OWNER DASHBOARD - PRODUCTION DEPLOYMENT SCRIPT
# Usage: bash deploy.sh

echo "╔════════════════════════════════════════════════════════════╗"
echo "║     OWNER DASHBOARD - PRODUCTION DEPLOYMENT                ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""

# Check if running as root
if [ "$EUID" -ne 0 ]; then 
    echo "⚠️  Please run as root or with sudo"
    exit 1
fi

# Step 1: Backup
echo "📦 Step 1: Creating backup..."
DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p /backups/hotel
mysqldump -u root -p hotel_db > /backups/hotel/db_$DATE.sql
tar -czf /backups/hotel/files_$DATE.tar.gz storage/
echo "✅ Backup created: $DATE"
echo ""

# Step 2: Update code
echo "📥 Step 2: Pulling latest code..."
git pull origin main
echo "✅ Code updated"
echo ""

# Step 3: Install dependencies
echo "📦 Step 3: Installing dependencies..."
composer install --optimize-autoloader --no-dev
echo "✅ Dependencies installed"
echo ""

# Step 4: Run migrations
echo "🗄️  Step 4: Running migrations..."
php artisan migrate --force
echo "✅ Migrations completed"
echo ""

# Step 5: Clear & cache
echo "🔄 Step 5: Optimizing..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo "✅ Optimization completed"
echo ""

# Step 6: Set permissions
echo "🔒 Step 6: Setting permissions..."
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
echo "✅ Permissions set"
echo ""

# Step 7: Restart services
echo "🔄 Step 7: Restarting services..."
systemctl restart apache2 || systemctl restart nginx
systemctl restart php8.3-fpm
echo "✅ Services restarted"
echo ""

# Step 8: Verify deployment
echo "🧪 Step 8: Running tests..."
php test-owner-dashboard.php
echo ""

echo "╔════════════════════════════════════════════════════════════╗"
echo "║     DEPLOYMENT COMPLETED SUCCESSFULLY! 🎉                  ║"
echo "╚════════════════════════════════════════════════════════════╝"
echo ""
echo "📝 Next steps:"
echo "   1. Test login: https://yourdomain.com/login"
echo "   2. Access dashboard: https://yourdomain.com/owner/dashboard"
echo "   3. Monitor logs: tail -f storage/logs/laravel.log"
echo ""
