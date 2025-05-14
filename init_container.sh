#!/bin/bash

echo "starting redis"
/usr/bin/redis-server &
sleep 2


if redis-cli ping | grep -q "PONG"; then
    echo "Redis started successfully"
else
    echo "Failed to start Redis"
    exit 1
fi

echo "Starting Apache..."

/usr/bin/httpd -D FOREGROUND


