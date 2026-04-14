FROM php:7.1.3-apache

RUN a2enmod rewrite

RUN a2enmod headers

RUN a2enmod expires

# install the PHP extensions we need
RUN apt-get update && apt-get install -y git wget libpng12-dev libjpeg-dev libpq-dev \
	&& rm -rf /var/lib/apt/lists/* \
	&& docker-php-ext-configure gd --with-png-dir=/usr --with-jpeg-dir=/usr \
	&& docker-php-ext-install gd mbstring opcache pdo pdo_mysql pdo_pgsql mysqli zip

RUN docker-php-ext-configure calendar && docker-php-ext-install calendar

# set recommended PHP.ini settings
# see https://secure.php.net/manual/en/opcache.installation.php
RUN { \
		echo 'opcache.memory_consumption=512'; \
		echo 'opcache.interned_strings_buffer=8'; \
		echo 'opcache.max_accelerated_files=40000'; \
		echo 'opcache.revalidate_freq=2'; \
		echo 'opcache.fast_shutdown=1'; \
		echo 'opcache.enable_cli=1'; \
	} > /usr/local/etc/php/conf.d/opcache-recommended.ini

# set extra php.ini settings
RUN { \
		echo 'date.timezone = Europe/Paris'; \
		echo 'upload_max_filesize = 256M'; \
		echo 'post_max_size = 256M'; \
		echo 'memory_limit = 1G'; \
        echo 'SMTP mail.server.com'; \
        echo 'smtp_port 1025'; \
	} > /usr/local/etc/php/conf.d/xtnsio.ini

# add packages
RUN { \
		echo 'deb http://ftp2.fr.debian.org/debian/ jessie main'; \
		echo 'deb-src http://ftp2.fr.debian.org/debian/ jessie main'; \
	} > /etc/apt/sources.list

RUN { \
        echo 'deb http://packages.dotdeb.org jessie all'; \
    } > /etc/apt/sources.list.d/dotdeb.list

RUN wget -O- https://www.dotdeb.org/dotdeb.gpg | apt-key add - \
    && apt-get update

# add mysql package
RUN apt-get update \
  && apt-get -y install mysql-client

# add intl extension
RUN apt-get update && apt-get -y --force-yes install php7.0-intl zlib1g-dev g++ libicu52 libicu-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install intl

# Add mcrypt
#RUN apt-get update
#RUN apt-get install -y libmcrypt-dev
#RUN docker-php-ext-install mcrypt

# add npm
RUN cd ~ \
    && curl -sL https://deb.nodesource.com/setup_8.x | bash - \
    && apt-get install -y nodejs
RUN apt-get -y install bzip2

# Install yarn
RUN apt-get update && apt-get install -y apt-transport-https
RUN curl -sS https://dl.yarnpkg.com/debian/pubkey.gpg | apt-key add -
RUN echo "deb https://dl.yarnpkg.com/debian/ stable main" | tee /etc/apt/sources.list.d/yarn.list
RUN apt-get update && apt-get install yarn

# install bower
RUN npm install --global bower

# install gulp
RUN npm install --global gulp

# add composer
RUN cd ~ \
	&& php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
	&& php composer-setup.php \
	&& php -r "unlink('composer-setup.php');" \
	&& mv composer.phar /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER 1

# Mail tools.
#RUN apt-get update && \
#  apt-get install -f -y && \
#  apt-get install -y ssmtp ssl-cert libgnutls-openssl27 dos2unix && \
#  apt-get clean && \
#  echo 'sendmail_path = "/usr/sbin/ssmtp -t"' > /usr/local/etc/php/conf.d/mail.ini
#COPY ssmtp.conf /etc/ssmtp/ssmtp.conf
#RUN dos2unix /etc/ssmtp/ssmtp.conf

RUN rm -rf /etc/apache2/sites-enabled/*

COPY vhost.conf /etc/apache2/sites-enabled/

VOLUME /var/www/html



