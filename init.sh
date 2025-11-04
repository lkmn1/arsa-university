#!/bin/bash
set -e

# Import the database
mysql -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" < /docker-entrypoint-initdb.d/database.sql

echo "Database imported successfully!"