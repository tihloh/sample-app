# Sample App

Minimal PHP 8.4 / PHP-FPM, Nginx and MariaDB application with login, registration and admin user management.

## Start or upgrade

Requires Docker Engine or Docker Desktop with Compose v2.

```sh
git pull
docker compose --env-file .inv down
docker compose --env-file .inv up -d --build
```

Open http://localhost:8083. Register the first account locally: it becomes the administrator. Subsequent accounts are ordinary users. Administrators can change other users' roles and enable or disable their accounts. The users table is initialized automatically.

## Configuration

The .inv file contains local development defaults. Compose reads it explicitly with --env-file .inv. For private overrides, copy it to .inv.local (ignored by Git) and use --env-file .inv.local instead.

Set database passwords before the first startup. Changing these values later does not automatically change credentials in an existing MariaDB volume.

## Development

Edit src/index.php directly. Both Nginx and PHP-FPM bind-mount the same src directory, so PHP edits need no rebuild. Nginx listens on host port 8083 by default and forwards PHP requests to app:9000. MariaDB data persists in the existing db_data named volume; neither MariaDB nor PHP-FPM publishes a host port.

## Troubleshooting

```sh
docker compose --env-file .inv ps -a
docker compose --env-file .inv exec app ls -la /var/www/html
docker compose --env-file .inv logs --tail=50 app nginx
```

PHP-FPM must see a readable index.php before Nginx starts. If the mounted directory is empty, verify src/index.php exists on the host and check Docker drive/file-sharing access. A mapped Windows network drive may not be accessible to the Docker engine; switching web servers does not resolve an inaccessible bind mount. Use a local drive if necessary.

Do not run docker compose down -v unless you intend to erase the database.

This is a local development example, not a production authentication system. Register the initial admin before exposing the app to others. Use strong database credentials, HTTPS, login rate limiting and additional operational safeguards before public deployment.
