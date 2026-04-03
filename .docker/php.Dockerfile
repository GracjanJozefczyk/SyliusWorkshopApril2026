FROM ghcr.io/sylius/sylius-php:8.3-fixuid-xdebug-alpine

ARG PHP_MEMORY_LIMIT=4G
ARG PHP_MAX_EXECUTION_TIME=300

USER root

RUN printf "memory_limit=%s\n" "$PHP_MEMORY_LIMIT" > /usr/local/etc/php/conf.d/zz-memory-limit.ini

RUN printf "memory_limit=%s\nmax_execution_time=%s\nmax_input_time=%s\n" \
    "$PHP_MEMORY_LIMIT" "$PHP_MAX_EXECUTION_TIME" "$PHP_MAX_EXECUTION_TIME" \
    > /usr/local/etc/php/conf.d/zz-runtime.ini

RUN printf "request_terminate_timeout=%ss\n" "$PHP_MAX_EXECUTION_TIME" \
    > /usr/local/etc/php-fpm.d/zz-timeout.conf \
