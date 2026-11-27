# Sample App

A minimal PHP and Apache web application running in Docker.

## Requirements

- Docker Engine or Docker Desktop
- Docker Compose v2

## Start

```sh
docker compose up -d --build
```

Open http://localhost:8083 in a browser.

To change the host port, create a local `.env` file with `APP_PORT=8081`.

## Development

Edit `index.php`, then rebuild with `docker compose up -d --build`.

## Logs and shutdown

```sh
docker compose logs -f app
docker compose down
```

This example has no database, authentication, or external dependencies.
