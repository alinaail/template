@echo off
echo 🚀 Deploying Redwave Maldives to Railway...

echo 📦 Building frontend assets...
call npm run build

echo 🧹 Clearing caches...
call php artisan cache:clear
call php artisan config:clear
call php artisan route:clear
call php artisan view:clear

echo ⚡ Optimizing for production...
call php artisan config:cache
call php artisan route:cache
call php artisan view:cache

echo 📊 Running database migrations...
call php artisan migrate --force

echo 🌱 Seeding database...
call php artisan db:seed --force

echo ✅ Deployment preparation complete!
echo 🌐 Your app is ready for Railway deployment