# Gas Tracking

A web application for tracking gas cylinder lending, returns and billing at a university chemistry department. Replaces a legacy MS Access database that tracked around 190 active cylinders across multiple research groups.

## What it does

The Chemistry stores team lends gas cylinders (nitrogen, argon, helium, oxygen, hydrogen and others) to research groups and external departments. Each cylinder is tracked by a physical numbered tag attached to its neck. When a cylinder is emptied and exchanged for a full one, the tag transfers to the new cylinder.

The system handles ordering, tag assignment, tracking outstanding cylinders, processing returns, and generating billing data for end-of-month cross-charging between budget centres.

Stores staff manage day-to-day operations. Budget holders (academics) can see charges against their budget centres. Finance staff run recharging reports.

## Tech stack

- Laravel 12, PHP 8.4
- Livewire 4 for reactive components
- [Flux UI Pro](https://fluxui.dev/) for the component library (requires a licence)
- Tailwind CSS v4
- MySQL database
- University SSO authentication via Keycloak
- Redis for caching and queues (Laravel Horizon)

## Prerequisites

- [Lando](https://lando.dev/) for local development
- A Flux UI Pro licence (from [fluxui.dev](https://fluxui.dev/))
- Composer

## Getting started

```bash
git clone git@github.com:ohnotnow/gas-tracking.git
cd gas-tracking
composer install
cp .env.example .env
lando start
lando mfs
```

The `lando mfs` command drops the database, runs all migrations and seeds it with test data. The `.env.example` is pre-configured for lando local development.

Once running, log in with:
- **Username:** admin2x
- **Password:** secret

Some useful lando commands:

```bash
lando artisan ...      # Run artisan commands
lando composer ...     # Run composer commands
lando npm ...          # Run npm commands
```

## Running tests

```bash
php artisan test --compact
```

Tests use an in-memory SQLite database via the `RefreshDatabase` trait, so no database setup is needed.

To run a specific test file:

```bash
php artisan test --compact --filter=CategoryTest
```

## Contributing

1. Clone the repo and follow the getting started steps above
2. Create a feature branch
3. Make your changes and write tests
4. Run `php artisan test --compact` to check everything passes
5. Run `vendor/bin/pint` to fix code style
6. Open a pull request

## Licence

MIT. See [LICENSE](LICENSE) for details.
