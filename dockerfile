FROM php:8.2-apache

# ติดตั้ง extension สำหรับเชื่อมต่อ MySQL ด้วย PDO
RUN docker-php-ext-install pdo pdo_mysql

# เปิดใช้งาน mod_rewrite เผื่อใช้ทำ URL สวยๆ หรือ Router ในอนาคต
RUN a2enmod rewrite