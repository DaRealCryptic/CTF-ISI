#!/bin/sh
set -eu

UPLOAD_DIR=/var/www/html/uploads
CLEAN_INTERVAL=10 # shorten for testing

cleanup_uploads() {
    # Delete everything inside uploads but keep the directory itself
    if [ -d "$UPLOAD_DIR" ]; then
        find "$UPLOAD_DIR" -mindepth 1 -maxdepth 1 -exec rm -rf {} + 2>/dev/null || true
    else
        mkdir -p "$UPLOAD_DIR"
    fi
}

cleanup_loop() {
    while true; do
        cleanup_uploads
        sleep "$CLEAN_INTERVAL"
    done
}

cleanup_loop &
exec php -S 0.0.0.0:80 -t /var/www/html
