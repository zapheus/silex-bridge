# Silex Service Provider Bridge

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Converts [Silex Service Providers](https://silex.symfony.com/doc/2.0/providers.html#service-providers) to [Zapheus](https://github.com/zapheus/zapheus) providers.

## Installation

Install `Silex Bridge` via [Composer](https://getcomposer.org/):

``` bash
$ composer require zapheus/silex-bridge
```

## Basic usage

``` php
use Acme\Providers\AuthServiceProvider;
use Acme\Providers\RoleServiceProvider;
use Zapheus\Bridge\Silex\BridgeProvider;
use Zapheus\Container\Container;
use Zapheus\Provider\Config;

// Add the service providers to the bridge ---
$items = array(new AuthServiceProvider);

$items[] = new RoleServiceProvider;

$provider = new BridgeProvider($items);
// -------------------------------------------

// Initialize the config and container ----
$config = new Config;

$app = new Container;

$app->set(BridgeProvider::CONFIG, $config);

$app = $provider->register($app);
// ----------------------------------------

$pimple = $app->get(BridgeProvider::CONTAINER);
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/zapheus/silex-bridge/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/zapheus/silex-bridge?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zapheus/silex-bridge.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/zapheus/silex-bridge.svg?style=flat-square

[link-build]: https://github.com/zapheus/silex-bridge/actions
[link-changelog]: https://github.com/zapheus/silex-bridge/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/zapheus/silex-bridge/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/zapheus/silex-bridge
[link-downloads]: https://packagist.org/packages/zapheus/silex-bridge
[link-license]: https://github.com/zapheus/silex-bridge/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/zapheus/silex-bridge
