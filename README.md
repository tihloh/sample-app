# Sample App

Minimal PHP/Apache application with MariaDB, login, registration and admin user management.

## Start

Requires Docker Engine or Docker Desktop with Compose v2.

```sh
docker compose --env-file .inv up -d --build
```

Open http://localhost:8083. Register the first account locally: it becomes the administrator. Subsequent accounts are ordinary users. Administrators can change other users' roles and enable or disable their accounts. The users table is initialized automatically.

## Configuration

The committed .inv file contains local development defaults. Compose reads it explicitly with --env-file .inv. For private overrides, copy it to .inv.local (ignored by Git) and use --env-file .inv.local instead:

```ini
APP_PORT=8083
DB_PASSWORD=replace_with_local_password
DB_ROOT_PASSWORD=replace_with_local_root_password
```

Set database passwords before the first startup. Changing these values later does not automatically change credentials in an existing MariaDB volume.

## Apache 403 troubleshooting

Run git pull from the repository and verify src/index.php exists. The bind mount must point to the actual source directory; Compose now refuses to silently create a missing directory.

```sh
docker compose --env-file .inv up -d --build --force-recreate app
docker compose exec app ls -la /var/www/html
docker compose logs --tail=50 app
```

If index.php exists but Apache reports permission denied, ensure the container can read the file and traverse the source directory. On Docker Desktop check the project's drive/file-sharing access. Do not delete the database volume.

## Development

Edit src/index.php directly. The src directory is bind-mounted into Apache, so PHP edits need no rebuild. MariaDB data persists in the db_data named volume; the database port is not published.

```sh
docker compose logs -f
docker compose down
```

Do not run docker compose down -v unless you intend to erase the database.

This is a local development example, not a production authentication system. Register the initial admin before exposing the app to others. Use strong database credentials, HTTPS, login rate limiting and additional operational safeguards before public deployment.
