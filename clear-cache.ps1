# Quick cache clear script for Windows PowerShell
# Run this script to clear all Laravel caches

Write-Host "Clearing Laravel caches..." -ForegroundColor Cyan

php artisan view:clear
php artisan cache:clear
php artisan config:clear
php artisan route:clear

Write-Host "✅ All caches cleared! Refresh your browser." -ForegroundColor Green



