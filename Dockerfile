# DynaByte website — Apache + PHP, for Render (or any Docker host).
# Render has no native PHP runtime, so this container is how the site runs there.
FROM php:8.2-apache

# Enable the modules the site actually uses, and let .htaccess do its job
# (AllowOverride is "None" by default in this image — our .htaccess blocking
# config.php / enquiries.log would otherwise be silently ignored).
RUN a2enmod rewrite headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Render assigns a port at runtime via $PORT (commonly 10000) — the
# entrypoint retargets Apache to it. EXPOSE below is just documentation/a
# hint for other Docker hosts; it isn't what Apache actually binds to.
EXPOSE 10000

ENTRYPOINT ["docker-entrypoint.sh"]
