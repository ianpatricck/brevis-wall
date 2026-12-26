FROM dunglas/frankenphp:1.12-php8.5 AS builder

RUN install-php-extensions \
	gd \
	intl \
	zip \
	opcache

ARG USER=appuser
ARG USER_ID=1000
ARG GROUP_ID=1000

RUN \
    groupadd -g ${GROUP_ID} ${USER} && \
    useradd -m -u ${USER_ID} -g ${GROUP_ID} ${USER};

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp
RUN chown -R ${USER}:${USER} /config/caddy /data/caddy

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

RUN mkdir -p /app && chown -R ${USER}:${USER} /app

COPY --chown=${USER}:${USER} . /app

USER ${USER}

RUN composer install --no-interaction --optimize-autoloader
RUN composer api:generate
