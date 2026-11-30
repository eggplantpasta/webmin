#!/bin/bash
set -e

ROOT_DIR=$(git rev-parse --show-toplevel)

php -S localhost:8080 \
    -c "${ROOT_DIR}/config/php.ini" \
    -t "${ROOT_DIR}/public"
