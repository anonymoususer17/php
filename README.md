# Launchboard

Launchboard is a compact Symfony application that turns a product launch brief into a focused execution plan.

## Run locally

```powershell
composer install
php -S 127.0.0.1:8010 -t public
```

Open `http://127.0.0.1:8010/`. The JSON endpoint is available at `http://127.0.0.1:8010/api/features`.

## Included application capabilities

- Attribute routing and controllers
- Twig server-rendered UI
- Symfony Forms with validation and CSRF protection
- Autowired services and dependency injection
- Session-backed launch plans and flash messages
- JSON API response