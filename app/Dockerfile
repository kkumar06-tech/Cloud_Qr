FROM amazonlinux:2023

RUN dnf update -y && \
    dnf install -y httpd httpd-tools \
    gcc gcc-c++ make tcl tar gzip curl jemalloc-devel \
    which php php-cli php-fpm php-mbstring php-pear php-devel php-gd --allowerasing


WORKDIR /tmp
RUN curl -O http://download.redis.io/redis-stable.tar.gz && \
    tar xzvf redis-stable.tar.gz
WORKDIR /tmp/redis-stable
RUN make -j$(nproc) && make install


#Install PHP Redis extension
RUN pecl install redis && \
    echo "extension=redis.so" > /etc/php.d/redis.ini

#setting servername
RUN echo "ServerName localhost" >> /etc/httpd/conf/httpd.conf

#document route 
RUN sed -i 's|DocumentRoot "/var/www/html"|DocumentRoot "/var/www/html/cloud-qr/app"|' /etc/httpd/conf/httpd.conf


# Configure PHP-FPM to listen on TCP 127.0.0.1:9000 (instead of socket)
RUN sed -i 's|^listen = .*|listen = 127.0.0.1:9000|' /etc/php-fpm.d/www.conf

# Configure Apache to use PHP-FPM over TCP

RUN echo 'ProxyPassMatch "^/(.*\.php(/.*)?)$" "fcgi://127.0.0.1:9000/var/www/html/cloud-qr/app/"' > /etc/httpd/conf.d/php-fpm.conf

#Copying app files
COPY . /var/www/html/cloud-qr/app/
RUN chown -R apache:apache /var/www/html/cloud-qr
RUN chmod -R 755 /var/www/html/cloud-qr/app/gen_qrcodes

# Create runtime directory for PHP-FPM (in case it's missing at runtime)
RUN mkdir -p /run/php-fpm

EXPOSE 80

# Start Redis and Apache in foreground when container runs
CMD ["sh", "-c", "mkdir -p /run/php-fpm && php-fpm & httpd -DFOREGROUND"]
