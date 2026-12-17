#!/bin/sh
# Genera config.js con la URL pública de la API
set -e

if [ -n "$API_URL" ]; then
    printf 'window.APP_CONFIG = { API_URL: "%s" };\n' "$API_URL" > /usr/share/nginx/html/config.js
fi
