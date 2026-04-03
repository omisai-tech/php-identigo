# PHP-IDENTIGO

[![Latest Version on Packagist](https://img.shields.io/packagist/v/omisai/php-identigo.svg?style=flat-square)](https://packagist.org/packages/omisai/php-identigo)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](https://github.com/sponsors/omisai-tech/LICENSE)
[![Test](https://github.com/omisai-tech/php-identigo/actions/workflows/test.yml/badge.svg)](https://github.com/omisai-tech/php-identigo/actions/workflows/test.yml)
[![PHP Version Require](https://img.shields.io/badge/PHP-%3E%3D8.1-blue?style=flat-square&logo=php)](https://packagist.org/packages/omisai/php-identigo)


The original identiGO's OpenAPI documentation can be found at [https://api.identigo.hu](https://api.identigo.hu).

## Features

- Object-oriented design for easy integration
- Comprehensive test suite with Pest
- Clear documentation for developers

## Requirements

- PHP 8.1 or higher


## Installation

Install the package via Composer:

```bash
composer require omisai/php-identigo
```

## Usage

The package provides object-oriented access to the identiGO API. Here's a quick example:

```php
use Omisai\Identigo\Configuration;
use Omisai\Identigo\Api\AuthenticationApi;

// Initialize configuration
$config = new Configuration();
$config->setAccessToken('your-api-token');

// Create API client
$authApi = new AuthenticationApi(null, $config);

// Make API calls
$response = $authApi->getTokenByHash($request);
```

For detailed information about:
- **API Client Documentation**: See the [docs/Api](docs/Api) folder
- **Data Models**: See the [docs/Model](docs/Model) folder
- **API Endpoints**: Visit the [identiGO API Documentation](https://api.identigo.hu)

## Testing

Run the test suite using Pest:

```bash
composer test
```

## Contributing

Please see [CONTRIBUTING.md](CONTRIBUTING.md) for details on how to contribute to this project.

## Security

Please see [SECURITY.md](.github/SECURITY.md) for details on reporting security vulnerabilities.

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).

## Sponsoring

If you find this package useful, please consider sponsoring the development: [Sponsoring on GitHub](https://github.com/sponsors/omisai-tech)

Your support helps us maintain and improve this open-source project!

## Acknowledgments

- [OpenAPI Generator](https://openapi-generator.tech) for generating the initial codebase
- Tested with [Pest](https://pestphp.com) for a modern testing experience
