#!/bin/bash

echo "🚀 Deploying Redwave Maldives to Railway..."

# Build assets
echo "📦 Building frontend assets..."
npm run build

# Clear Laravel caches
echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
echo "⚡ Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
echo "📊 Running database migrations..."
php artisan migrate --force

# Seed data if needed
echo "🌱 Seeding database..."
php artisan db:seed --force

echo "✅ Deployment preparation complete!"
echo "🌐 Your app is ready for Railway deployment"