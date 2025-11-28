FROM ubuntu:22.04

ARG DEBIAN_FRONTEND=noninteractive

RUN apt-get update -y && \
    ACCEPT_EULA=Y apt-get install -y software-properties-common apache2 git nano curl unzip && \
    add-apt-repository ppa:ondrej/php && \
    apt-get update -y && \
    ACCEPT_EULA=Y apt-get upgrade -y && \
    ACCEPT_EULA=Y apt-get install -y \
        php7.2 \
        php7.2-dev \
        php7.2-cli \
        php7.2-mbstring \
        php7.2-curl \
        php7.2-dom \
        php7.2-bz2 \
        php7.2-calendar \
        php7.2-cgi \
        php7.2-exif \
        php7.2-gd \
        php7.2-gettext \
        php7.2-mcrypt \
        php7.2-mysqli \
        php7.2-pdo-dblib \
        php7.2-pdo-mysql \
        php7.2-soap \
        php7.2-sockets \
        libapache2-mod-php7.2 && \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN a2enmod rewrite headers

COPY apache-config.conf /etc/apache2/sites-available/000-default.conf

RUN test -w /etc/apache2/apache2.conf && echo "ServerName docker.localhost" >> /etc/apache2/apache2.conf

RUN sed -i 's/display_errors = Off/display_errors = On/' /etc/php/7.2/apache2/php.ini

RUN apt-get clean && rm -rf /var/lib/apt/lists/

WORKDIR /var/www/html

EXPOSE 80

CMD ["apachectl", "-D", "FOREGROUND"]
