# Sample App

Minimal PHP/Apache application with MariaDB, login, registration and admin user management.

## Start

Requires Docker Engine or Docker Desktop with Compose v2.

```sh
docker compose up -d --build
```

Open http://localhost:8083. Register the first account locally: it becomes the administrator. Subsequent accounts are ordinary users. Administrators can change other users' roles and enable or disable their accounts. The users table is initialized automatically.

## Configuration

Optional local .env (not committed):

```ini
APP_PORT=8083
DB_PASSWORD=replace_with_local_password
DB_ROOT_PASSWORD=replace_with_local_root_password
```

Set database passwords before the first startup. Changing these values later does not automatically change credentials in an existing MariaDB volume.

## Development

Edit src/index.php directly. The src directory is bind-mounted into Apache, so PHP edits need no rebuild. MariaDB data persists in the db_data named volume; the database port is not published.

```sh
docker compose logs -f
docker compose down
```

Do not run docker compose down -v unless you intend to erase the database.

This is a local development example, not a production authentication system. Register the initial admin before exposing the app to others. Use strong database credentials, HTTPS, login rate limiting and additional operational safeguards before public deployment.
