FROM phusion/baseimage:jammy-1.0.0

CMD ["/sbin/my_init"]

RUN add-apt-repository -uy ppa:ondrej/php \
  && apt-get update \
  && DEBIAN_FRONTEND=noninteractive \
  apt-get upgrade -y -o Dpkg::Options::="--force-confold" \
  && DEBIAN_FRONTEND=noninteractive \
  apt-get install -y \
  wget rsync \
  nginx mysql-client \
  git \
  unzip \
  php8.1-fpm php8.1-cli php8.1-curl php8.1-gd php8.1-imagick php8.1-mcrypt php8.1-mysql \
  php8.1-oauth php8.1-zip php8.1-opcache php8.1-mbstring php8.1-soap php8.1-xml \
  php8.1-xmlrpc php8.1-sybase php8.1-redis php8.1-xdebug php8.1-intl php8.1-imap \
  --no-install-recommends \
  && phpenmod opcache \
  && phpenmod redis \
  && phpenmod xdebug \
  && wget -O /tmp/composer-setup.php https://getcomposer.org/installer \
  && php /tmp/composer-setup.php --filename=composer --install-dir=/usr/local/bin \
  && apt-get clean \
  && echo "daemon off;" >> /etc/nginx/nginx.conf \
  && echo 'DAEMON_ARGS="-F --fpm-config /etc/php/8.1/fpm/php-fpm.conf"' > /etc/default/php-fpm8.1 \
  && mkdir -p /etc/service/nginx \
  && mkdir -p /etc/service/php-fpm \
  && mkdir -p /etc/php/8.1/local \
  && mkdir -p /var/www/html/sites \
  && chown -R root:root /var/www \
  && chmod -R go+rX-w /var/www

ADD start-nginx.sh /etc/service/nginx/run
ADD start-php-fpm.sh /etc/service/php-fpm/run
RUN chmod +x /etc/service/nginx/run /etc/service/php-fpm/run

RUN mkdir -p /etc/www-local-config
RUN ln -sf /etc/www-local-config/99-aaa-local.ini /etc/php/8.1/fpm/conf.d/99-aaa-local.ini \
 && ln -sf /etc/www-local-config/99-fpm-local.ini /etc/php/8.1/fpm/conf.d/99-fpm-local.ini \
 && ln -sf /etc/www-local-config/99-aaa-local.ini /etc/php/8.1/cli/conf.d/99-aaa-local.ini \
 && ln -sf /etc/www-local-config/99-cli-local.ini /etc/php/8.1/cli/conf.d/99-cli-local.ini \
 && rm -f /etc/php/8.1/fpm/php-fpm.conf \
 && ln -s /etc/www-local-config/php-fpm.conf /etc/php/8.1/fpm/php-fpm.conf \
 && rm -f /etc/nginx/sites-available/default \
 && ln -sf /etc/www-local-config/default-site.conf /etc/nginx/sites-available/default \
 && mkdir -p /run/php  
  
EXPOSE 80
