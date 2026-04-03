<?php

declare(strict_types=1);

use Omisai\Identigo\Configuration;

beforeEach(function () {
    // Reset the default configuration singleton before each test
    Configuration::setDefaultConfiguration(new Configuration);
});

it('has expected default values', function () {
    $config = new Configuration;

    expect($config->getHost())->toBe('https://api.identigo.hu')
        ->and($config->getUserAgent())->toBe('OpenAPI-Generator/1.0.0/PHP')
        ->and($config->getDebug())->toBeFalse()
        ->and($config->getDebugFile())->toBe('php://output')
        ->and($config->getTempFolderPath())->toBe(sys_get_temp_dir())
        ->and($config->getAccessToken())->toBe('')
        ->and($config->getUsername())->toBe('')
        ->and($config->getPassword())->toBe('')
        ->and($config->getCertFile())->toBeNull()
        ->and($config->getKeyFile())->toBeNull();
});

it('sets and gets api key', function () {
    $config = new Configuration;
    $result = $config->setApiKey('bearer', 'mytoken');

    expect($result)->toBe($config)
        ->and($config->getApiKey('bearer'))->toBe('mytoken');
});

it('returns null for missing api key', function () {
    $config = new Configuration;

    expect($config->getApiKey('nonexistent'))->toBeNull();
});

it('sets and gets api key prefix', function () {
    $config = new Configuration;
    $result = $config->setApiKeyPrefix('bearer', 'Bearer');

    expect($result)->toBe($config)
        ->and($config->getApiKeyPrefix('bearer'))->toBe('Bearer');
});

it('returns null for missing api key prefix', function () {
    $config = new Configuration;

    expect($config->getApiKeyPrefix('nonexistent'))->toBeNull();
});

it('sets and gets access token', function () {
    $config = new Configuration;
    $result = $config->setAccessToken('secret-token');

    expect($result)->toBe($config)
        ->and($config->getAccessToken())->toBe('secret-token');
});

it('sets and gets boolean format for query string', function () {
    $config = new Configuration;
    $result = $config->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);

    expect($result)->toBe($config)
        ->and($config->getBooleanFormatForQueryString())->toBe(Configuration::BOOLEAN_FORMAT_STRING);
});

it('has correct boolean format constants', function () {
    expect(Configuration::BOOLEAN_FORMAT_INT)->toBe('int')
        ->and(Configuration::BOOLEAN_FORMAT_STRING)->toBe('string');
});

it('sets and gets username', function () {
    $config = new Configuration;
    $result = $config->setUsername('user1');

    expect($result)->toBe($config)
        ->and($config->getUsername())->toBe('user1');
});

it('sets and gets password', function () {
    $config = new Configuration;
    $result = $config->setPassword('secret');

    expect($result)->toBe($config)
        ->and($config->getPassword())->toBe('secret');
});

it('sets and gets host', function () {
    $config = new Configuration;
    $result = $config->setHost('https://custom.host');

    expect($result)->toBe($config)
        ->and($config->getHost())->toBe('https://custom.host');
});

it('sets and gets user agent', function () {
    $config = new Configuration;
    $result = $config->setUserAgent('MyApp/1.0');

    expect($result)->toBe($config)
        ->and($config->getUserAgent())->toBe('MyApp/1.0');
});

it('throws when setting non-string user agent', function () {
    $config = new Configuration;
    $config->setUserAgent(123);
})->throws(\InvalidArgumentException::class, 'User-agent must be a string.');

it('sets and gets debug flag', function () {
    $config = new Configuration;
    $result = $config->setDebug(true);

    expect($result)->toBe($config)
        ->and($config->getDebug())->toBeTrue();
});

it('sets and gets debug file', function () {
    $config = new Configuration;
    $result = $config->setDebugFile('/tmp/debug.log');

    expect($result)->toBe($config)
        ->and($config->getDebugFile())->toBe('/tmp/debug.log');
});

it('sets and gets temp folder path', function () {
    $config = new Configuration;
    $result = $config->setTempFolderPath('/tmp/myapp');

    expect($result)->toBe($config)
        ->and($config->getTempFolderPath())->toBe('/tmp/myapp');
});

it('sets and gets cert file', function () {
    $config = new Configuration;
    $result = $config->setCertFile('/path/to/cert.pem');

    expect($result)->toBe($config)
        ->and($config->getCertFile())->toBe('/path/to/cert.pem');
});

it('sets and gets key file', function () {
    $config = new Configuration;
    $result = $config->setKeyFile('/path/to/key.pem');

    expect($result)->toBe($config)
        ->and($config->getKeyFile())->toBe('/path/to/key.pem');
});

it('returns singleton for getDefaultConfiguration', function () {
    $config1 = Configuration::getDefaultConfiguration();
    $config2 = Configuration::getDefaultConfiguration();

    expect($config1)->toBe($config2);
});

it('sets default configuration', function () {
    $custom = new Configuration;
    $custom->setHost('https://custom.example.com');
    Configuration::setDefaultConfiguration($custom);

    expect(Configuration::getDefaultConfiguration())->toBe($custom)
        ->and(Configuration::getDefaultConfiguration()->getHost())->toBe('https://custom.example.com');
});

it('generates debug report', function () {
    $report = Configuration::toDebugReport();

    expect($report)->toContain('PHP SDK')
        ->and($report)->toContain('PHP Version')
        ->and($report)->toContain('Temp Folder Path');
});

it('returns api key with no prefix', function () {
    $config = new Configuration;
    $config->setApiKey('myKey', 'abc123');

    expect($config->getApiKeyWithPrefix('myKey'))->toBe('abc123');
});

it('returns api key with prefix', function () {
    $config = new Configuration;
    $config->setApiKey('bearer', 'mytoken');
    $config->setApiKeyPrefix('bearer', 'Bearer');

    expect($config->getApiKeyWithPrefix('bearer'))->toBe('Bearer mytoken');
});

it('returns null from getApiKeyWithPrefix when api key is not set', function () {
    $config = new Configuration;

    expect($config->getApiKeyWithPrefix('notset'))->toBeNull();
});

it('getHostSettings returns expected structure', function () {
    $config = new Configuration;
    $settings = $config->getHostSettings();

    expect($settings)->toBeArray()
        ->and($settings[0])->toHaveKey('url')
        ->and($settings[0]['url'])->toBe('https://api.identigo.hu');
});

it('getHostString returns url with null variables defaults to empty array', function () {
    $hostSettings = [['url' => 'https://api.example.com', 'description' => 'test']];
    $result = Configuration::getHostString($hostSettings, 0);

    expect($result)->toBe('https://api.example.com');
});

it('getHostString throws on negative hostIndex', function () {
    $hostSettings = [['url' => 'https://api.example.com', 'description' => 'test']];
    Configuration::getHostString($hostSettings, -1);
})->throws(\InvalidArgumentException::class, 'Invalid index');

it('getHostString throws on out-of-bounds hostIndex', function () {
    $hostSettings = [['url' => 'https://api.example.com', 'description' => 'test']];
    Configuration::getHostString($hostSettings, 5);
})->throws(\InvalidArgumentException::class, 'Invalid index');

it('getHostString substitutes user-provided variable', function () {
    $hostSettings = [[
        'url' => 'https://{env}.example.com',
        'description' => 'test',
        'variables' => [
            'env' => ['default_value' => 'prod', 'enum_values' => ['prod', 'dev']],
        ],
    ]];

    $result = Configuration::getHostString($hostSettings, 0, ['env' => 'dev']);

    expect($result)->toBe('https://dev.example.com');
});

it('getHostString uses default_value when variable not provided', function () {
    $hostSettings = [[
        'url' => 'https://{env}.example.com',
        'description' => 'test',
        'variables' => [
            'env' => ['default_value' => 'prod', 'enum_values' => ['prod', 'dev']],
        ],
    ]];

    $result = Configuration::getHostString($hostSettings, 0, []);

    expect($result)->toBe('https://prod.example.com');
});

it('getHostString throws when variable value not in enum', function () {
    $hostSettings = [[
        'url' => 'https://{env}.example.com',
        'description' => 'test',
        'variables' => [
            'env' => ['default_value' => 'prod', 'enum_values' => ['prod', 'dev']],
        ],
    ]];

    Configuration::getHostString($hostSettings, 0, ['env' => 'invalid']);
})->throws(\InvalidArgumentException::class, 'invalid value');

it('getHostFromSettings delegates to getHostString', function () {
    $result = (new Configuration)->getHostFromSettings(0);

    expect($result)->toBe('https://api.identigo.hu');
});
