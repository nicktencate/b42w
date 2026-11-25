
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

## Security Vulnerabilities

If you discover a security vulnerability within this website, please send an e-mail to [security@beheer42.nl](mailto:security@beheer42.nl). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
