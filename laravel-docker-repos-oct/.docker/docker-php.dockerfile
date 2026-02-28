FROM php:8.3-apache

MAINTAINER Eyal Levy <eyal.levya@gmail.com>

# Prevent interactive prompts
ENV TZ="Asia/Jerusalem"
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

ENV DEBIAN_FRONTEND noninteractive
ENV NODE_VERSION=25

ENV CUSTOMER_PATH=/var/www/html/oktopost

# make sure apt is up to date
# -f or –fix-broken  By passing this option, the user specifies that apt-get should attempt to correct the system with broken dependencies in place
# -V or –verbose-versions : With this option, apt-get will show full versions for upgraded and installed packages.
RUN apt-get autoremove

# Refreshes the local package index by downloading the latest package lists from the repositories configured in the container
RUN apt-get update -y

# A collection of utility programs related to APT (Advanced Package Tool), 
# including tools that help suppress certain warnings during package 
# installation in non-interactive environments
RUN apt-get install -y apt-utils

# Upgrades all installed packages to their latest versions AND 
# intelligently handles changing dependencies
RUN apt-get dist-upgrade -y

# Install dependencies
# libzip is a C library for reading, creating, and modifying zip archives. 
RUN echo "Install dependencies" 
RUN apt-get install -y \
    git \
    vim \
    htop \
    iputils-ping \
    net-tools \
    openssh-server \
    passwd \
    supervisor \
    zip \
    unzip \
    wget \
    curl \
    redis-tools \
    build-essential \
    libmcrypt-dev \
    default-mysql-client \
    locales \
    jpegoptim \
    optipng \
    pngquant \
    gifsicle \
    apt-transport-https \
    libssl-dev \
    libwebp-dev \
    libonig-dev \
    xdg-utils \
    cron \
    iproute2 \
    # software-properties-common \
    && rm -rf /var/lib/apt/lists/* 

  # php extension bz2 - libbz2-dev
  # php extension zip - zlib1g-dev libzip-dev 
  # php extension gd - libfreetype6-dev libjpeg62-turbo-dev libmcrypt-dev libpng-dev
  # php extension pgsql - libpq-dev
  RUN apt-get update && apt-get install -y \
    libbz2-dev \
    zlib1g-dev \
    libzip-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libmcrypt-dev \
    libpng-dev \
    libpq-dev \
    libjpeg-dev \
    libmagickwand-dev

# RUN	apt-get install -y wkhtmltopdf
# RUN	apt-get install -y npm

# Add the NodeSource repository for the specific version
RUN curl -sL https://deb.nodesource.com/setup_${NODE_VERSION}.x | bash - \
  && apt-get install -y nodejs \
  && apt-get clean

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*  

# Modify `sshd_config`
RUN ls -al /etc
RUN cp  /etc/ssh/sshd_config /etc/ssh/sshd_config.factory-defaults
RUN chmod a-w /etc/ssh/sshd_config.factory-defaults

# ssh
RUN echo 'root:dev' | chpasswd
RUN sed -ri 's/^#?PermitRootLogin\s+.*/PermitRootLogin yes/' /etc/ssh/sshd_config
RUN sed -ri 's/PermitRootLogin prohibit-password/PermitRootLogin yes/' /etc/ssh/sshd_config
RUN sed -ri 's/UsePAM yes/#UsePAM yes/g' /etc/ssh/sshd_config

## use all available CPU cores for compilation
## RUN install-php-extensions @fix_letsencrypt
RUN	docker-php-ext-install -j$(nproc) bz2
RUN	docker-php-ext-install -j$(nproc) gd
RUN	docker-php-ext-install -j$(nproc) exif
RUN	docker-php-ext-install -j$(nproc) mysqli
RUN	docker-php-ext-install -j$(nproc) pcntl
RUN	docker-php-ext-install -j$(nproc) pdo_mysql
RUN	docker-php-ext-install -j$(nproc) pgsql
RUN	docker-php-ext-install -j$(nproc) pdo_pgsql

# Pest
RUN docker-php-ext-install -j$(nproc) sockets

## RUN	docker-php-ext-install -j$(nproc) tokenizer
RUN	docker-php-ext-install -j$(nproc) zip

# Install xdebug
RUN pecl channel-update pecl.php.net

RUN pecl install mongodb redis xdebug-3.3.1 && docker-php-ext-enable mongodb redis xdebug
RUN pecl install imagick
RUN docker-php-ext-enable imagick

# Update the PHP.ini file, enable <? ?> tags and quieten logging.
RUN cp /usr/local/etc/php/php.ini-development /usr/local/etc/php/php.ini-development.bkp
RUN cp /usr/local/etc/php/php.ini-development /usr/local/etc/php/php.ini
RUN cp /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini-production.bkp

RUN sed -i "s/short_open_tag = Off/short_open_tag = On/" /usr/local/etc/php/php.ini
RUN sed -i "s/memory_limit = Off/short_open_tag = On/" /usr/local/etc/php/php.ini

RUN sed -i "s/memory_limit = 128M/memory_limit = 1G/" /usr/local/etc/php/php.ini
RUN sed -i "s/error_reporting = .*$/error_reporting = E_ERROR | E_WARNING | E_PARSE/" /usr/local/etc/php/php.ini
RUN sed -i "s/upload_max_filesize => 2M/upload_max_filesize => 5M/" /usr/local/etc/php/php.ini
RUN sed -i 's|;date.timezone =|date.timezone = Asia/Jerusalem|' /usr/local/etc/php/php.ini

RUN echo "[xdebug]" >> /usr/local/etc/php/php.ini

RUN cat /usr/local/etc/php/php.ini-development

RUN echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
  && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
  && echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
  && echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
  && echo "xdebug.remote_log=/tmp/xdebug.log" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
  && echo 'xdebug.log_level=7' >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
  && echo 'xdebug.idekey=VSCODE' >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

RUN echo "Install composer"

# Get composer:
# -S, --show-error it makes curl show an error message if it fails.
# -s, --silent Use -S, --show-error in addition to this option to disable progress meter but still show error messages.
RUN curl -v https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Double check composer works
# (optional) Update composer:
RUN composer self-update
RUN composer global require "laravel/installer"

# Copy config file for Supervisor (Custom supervisord.conf)
COPY ./supervisord_conf/* /etc/supervisor/conf.d

RUN echo 'if [ -d "$HOME/.composer/vendor/bin" ] ; then\n' >> ~/.bashrc
RUN echo ' PATH="$PATH:$HOME/.composer/vendor/bin"\nfi' >> ~/.bashrc


COPY ./php_conf/crontab.txt /etc/cron.d/custom-cron
COPY ./php_conf/timeout.conf /etc/apache2/conf-available/timeout.conf

RUN chmod 644 /etc/cron.d/custom-cron

# Install Starship Add to ~/.bashrc
COPY ./php_conf/starship.toml /tmp
RUN curl -sS -L -o /tmp/starship.tar.gz \
https://github.com/starship/starship/releases/latest/download/starship-x86_64-unknown-linux-gnu.tar.gz \
&& tar -xzf /tmp/starship.tar.gz -C /usr/local/bin \
&& rm /tmp/starship.tar.gz \
&& chmod +x /usr/local/bin/starship \
&& echo 'eval "$(starship init bash)"' >> ~/.bashrc \
&& mv /tmp/starship.toml ~/.config \
&& ls -al ~/.config

RUN git config --global user.name "Eyal Levy" \
&& git config --global user.email "eyal.levya@gmail.com" \
&& git config --global core.sshCommand "ssh -i ~/.ssh/php_repository" \
&& git config --global --add safe.directory '*' \
&& git config --list

COPY  ./php_conf/aliases.sh /tmp/aliases.sh
RUN cat /tmp/aliases.sh >> ~/.bashrc && rm /tmp/aliases.sh

# Apache2 config
# Manually set up the apache environment variables
ENV APACHE_RUN_USER www-data
ENV APACHE_RUN_GROUP www-data
ENV APACHE_LOG_DIR /var/log/apache2
ENV APACHE_LOCK_DIR /var/lock/apache2
ENV APACHE_PID_FILE /var/run/apache2.pid

# Update the default apache site with the config we created.
COPY ./php_conf/httpd.conf /etc/apache2/sites-available
# RUN chmod 777 /etc/apache2/sites-available/

# Exec once
RUN a2dissite 000-default.conf \
&& a2ensite httpd.conf \
&& a2enmod rewrite \
&& a2enconf timeout \
&& a2enmod proxy \
&& a2enmod proxy_http \
&& a2enmod proxy_wstunnel \
&& a2enmod rewrite \
&& a2enmod headers

EXPOSE 80 8080 5173 9003