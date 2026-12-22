
# Beheer42 Website

This repository contains the code of the beheer42 website.

## Install

- Install PHP 8.4+
- Install composer and run `composer install`
- Install NPM and run `npm run build`
- Its Laravel, so set every request to go to the index


```
RewriteEngine On
RewriteBase /
RewriteRule ^index\.html$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.html [L]
```

## Debian package

Version tags beginning with `v` build a Debian package and attach it to the GitHub release. The part after `v` must be a valid Debian version. Install it with `sudo apt install ./beheer42_website.deb` on a system providing PHP 8.4 packages.

The application is installed in `/opt/beheer42-website`. Configure a PHP-enabled web server with `/opt/beheer42-website/public` as its document root and route requests to `index.php`. Copy `.env.example` to `.env`, set production values (including database credentials and `APP_DEBUG=false`), then run `php artisan key:generate` and the required database migrations. Install the PHP database extension appropriate for your configuration. Restrict access to `.env`.

The web server user needs write access to `storage` and `bootstrap/cache`; configure ownership or permissions for your deployment and check them again after upgrades. Package upgrades do not replace `.env` or application data in `storage`, but back them up before upgrading. Clear Laravel caches after upgrading if you use cached configuration, routes, or views.

## Security Vulnerabilities

If you discover a security vulnerability within this website, please send an e-mail to [security@beheer42.nl](mailto:security@beheer42.nl). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
