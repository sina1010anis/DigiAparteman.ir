FROM registry-de.runflare.run/public/laravel-apache2-php82:2024-10-21

COPY  --chown=www:www-data composer.json /var/www



RUN composer install --no-autoloader --no-dev --no-scripts



COPY --chown=www:www-data . /var/www



RUN chmod -R ug+w /var/www/storage

RUN chmod -R ug+w /var/www/bootstrap/cache



RUN npm install



RUN npm run build



EXPOSE 80



CMD ["supervisord", "-c", "/etc/supervisord.conf"]
