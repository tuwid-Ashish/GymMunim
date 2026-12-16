# Deploying GymMunim (live demo)

For a Linux server with Docker and Caddy installed on the host.

```
Internet -> Caddy (80/443) -> 127.0.0.1:3300 -> web
                              worker and scheduler run beside it
                              all data lives in the "storage" volume
```

## First install

1. Add a DNS `A` record for the domain, pointing to the server.
2. Get the code and settings:

   ```bash
   git clone https://github.com/tuwid-Ashish/GymMunim.git ~/gymmunim
   cd ~/gymmunim
   cp deploy/env.production.example .env
   sed -i "s|^APP_KEY=.*|APP_KEY=base64:$(openssl rand -base64 32)|" .env
   chmod 600 .env
   ```

3. Build and start (the first start also loads the sample data):

   ```bash
   docker compose build web
   docker compose up -d
   docker compose ps
   ```

4. Add to `/etc/caddy/Caddyfile`:

   ```
   gym.zarexa.tech {
       encode zstd gzip
       reverse_proxy 127.0.0.1:3300
   }
   ```

   Then `sudo caddy validate --config /etc/caddy/Caddyfile && sudo systemctl reload caddy`.

## Update

```bash
cd ~/gymmunim && git pull && docker compose build web && docker compose up -d
```

## Backups

`sh deploy/backup.sh` writes to `~/backups/gymmunim`. Run it daily from cron:

```
30 1 * * * sh /home/opc/gymmunim/deploy/backup.sh
```

Copy the backups off the server now and then.

## Logs

```bash
docker compose logs --tail=100 web worker scheduler
```

## Real gym installations

Use a separate folder, port, domain and volume per gym, with `DEMO_MODE=false`.
Never point a real gym at the demo's volume: the demo reset erases the database.
