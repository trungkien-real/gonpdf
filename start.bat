@echo off
cd /d "%~dp0"
php -d upload_max_filesize=100M -d post_max_size=110M -S localhost:8000 -t public
