FROM php:8.2-apache

# Salin file proyek
COPY . /var/www/html/

# Ubah port Apache agar mengikuti port dari Railway ($PORT)
RUN sed -i 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf && \
    sed -i 's/:80>/:${PORT}>/g' /etc/apache2/sites-available/000-default.conf

# Atur permission
RUN chown -R www-data:www-data /var/www/html