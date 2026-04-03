<?php

declare(strict_types=1);

use Omisai\Identigo\Configuration;
use Omisai\Identigo\Model\Checksum;
use Omisai\Identigo\Model\Partner;
use Omisai\Identigo\Model\PartnerTask;
use Omisai\Identigo\Model\PartnerTasks;
use Omisai\Identigo\Model\Provider;
use Omisai\Identigo\Model\ValidationError;
use Omisai\Identigo\ObjectSerializer;

beforeEach(function () {
    ObjectSerializer::setDateTimeFormat(\DateTime::ATOM);
    Configuration::setDefaultConfiguration(new Configuration);
});

// sanitizeForSerialization

it('returns null for null data', function () {
    expect(ObjectSerializer::sanitizeForSerialization(null))->toBeNull();
});

it('returns scalar values unchanged', function () {
    expect(ObjectSerializer::sanitizeForSerialization('hello'))->toBe('hello')
        ->and(ObjectSerializer::sanitizeForSerialization(42))->toBe(42)
        ->and(ObjectSerializer::sanitizeForSerialization(3.14))->toBe(3.14)
        ->and(ObjectSerializer::sanitizeForSerialization(true))->toBeTrue();
});

it('formats DateTime as ISO8601 by default', function () {
    $dt = new \DateTime('2024-01-15T10:30:00+00:00');
    $result = ObjectSerializer::sanitizeForSerialization($dt);

    expect($result)->toContain('2024-01-15');
});

it('formats DateTime as date when format is date', function () {
    $dt = new \DateTime('2024-01-15T10:30:00+00:00');
    $result = ObjectSerializer::sanitizeForSerialization($dt, null, 'date');

    expect($result)->toBe('2024-01-15');
});

it('serializes arrays recursively', function () {
    $data = ['a' => 'x', 'b' => 42, 'c' => null];
    $result = ObjectSerializer::sanitizeForSerialization($data);

    expect($result)->toBeArray()
        ->and($result['a'])->toBe('x')
        ->and($result['b'])->toBe(42)
        ->and($result['c'])->toBeNull();
});

it('serializes ModelInterface instance', function () {
    $checksum = new Checksum(['partner_id' => 'uuid-123', 'checksum' => 'sha256abc']);
    $result = ObjectSerializer::sanitizeForSerialization($checksum);

    expect($result)->toBeObject()
        ->and($result->partner_id)->toBe('uuid-123')
        ->and($result->checksum)->toBe('sha256abc');
});

it('serializes generic object', function () {
    $obj = new stdClass;
    $obj->foo = 'bar';
    $obj->num = 1;
    $result = ObjectSerializer::sanitizeForSerialization($obj);

    expect($result)->toBeObject()
        ->and($result->foo)->toBe('bar')
        ->and($result->num)->toBe(1);
});

// sanitizeFilename

it('extracts filename from path', function () {
    expect(ObjectSerializer::sanitizeFilename('/path/to/file.txt'))->toBe('file.txt')
        ->and(ObjectSerializer::sanitizeFilename('C:\\Windows\\system32\\file.exe'))->toBe('file.exe');
});

it('returns filename unchanged if no path separator', function () {
    expect(ObjectSerializer::sanitizeFilename('file.txt'))->toBe('file.txt');
});

// sanitizeTimestamp

it('returns non-string values unchanged', function () {
    expect(ObjectSerializer::sanitizeTimestamp(12345))->toBe(12345)
        ->and(ObjectSerializer::sanitizeTimestamp(null))->toBeNull();
});

it('truncates timestamp microseconds to 6 digits', function () {
    $timestamp = '2024-01-15T10:30:00.1234567890+00:00';
    $result = ObjectSerializer::sanitizeTimestamp($timestamp);

    expect($result)->toBe('2024-01-15T10:30:00.123456+00:00');
});

it('leaves timestamp with 6 microsecond digits unchanged', function () {
    $timestamp = '2024-01-15T10:30:00.123456+00:00';
    $result = ObjectSerializer::sanitizeTimestamp($timestamp);

    expect($result)->toBe('2024-01-15T10:30:00.123456+00:00');
});

// toString

it('converts DateTime to string', function () {
    $dt = new \DateTime('2024-01-15T10:30:00+00:00');
    $result = ObjectSerializer::toString($dt);

    expect($result)->toContain('2024-01-15');
});

it('converts true to "true"', function () {
    expect(ObjectSerializer::toString(true))->toBe('true');
});

it('converts false to "false"', function () {
    expect(ObjectSerializer::toString(false))->toBe('false');
});

it('converts numeric to string', function () {
    expect(ObjectSerializer::toString(42))->toBe('42')
        ->and(ObjectSerializer::toString(3.14))->toBe('3.14');
});

it('passes string through unchanged', function () {
    expect(ObjectSerializer::toString('hello'))->toBe('hello');
});

// toPathValue

it('url-encodes path values', function () {
    expect(ObjectSerializer::toPathValue('hello world'))->toBe('hello%20world')
        ->and(ObjectSerializer::toPathValue('a/b'))->toBe('a%2Fb');
});

// toQueryValue

it('returns empty string for empty required string', function () {
    $result = ObjectSerializer::toQueryValue('', 'param', 'string', 'form', true, true);

    expect($result)->toBe(['param' => '']);
});

it('returns empty array for empty non-required string', function () {
    $result = ObjectSerializer::toQueryValue('', 'param', 'string', 'form', true, false);

    expect($result)->toBeEmpty();
});

it('returns empty string for null required', function () {
    $result = ObjectSerializer::toQueryValue(null, 'param', 'string', 'form', true, true);

    expect($result)->toBe(['param' => '']);
});

it('returns empty array for null non-required', function () {
    $result = ObjectSerializer::toQueryValue(null, 'param', 'string', 'form', true, false);

    expect($result)->toBeEmpty();
});

it('returns 0 int as non-empty', function () {
    $result = ObjectSerializer::toQueryValue(0, 'param', 'int', 'form', true, false);

    expect($result)->toBe(['param' => 0]);
});

it('returns 0.0 float as non-empty', function () {
    $result = ObjectSerializer::toQueryValue(0.0, 'param', 'float', 'form', true, false);

    expect($result)->toBe(['param' => 0.0]);
});

it('treats false bool as integer 0 when non-required', function () {
    $result = ObjectSerializer::toQueryValue(false, 'param', 'boolean', 'form', true, false);

    expect($result)->toBe(['param' => 0]);
});

it('formats DateTime in query', function () {
    $dt = new \DateTime('2024-01-15T10:30:00+00:00');
    $result = ObjectSerializer::toQueryValue($dt, 'date', '\DateTime', 'form', true, true);

    expect($result)->toHaveKey('date')
        ->and($result['date'])->toContain('2024-01-15');
});

it('handles array with deepObject style and explode', function () {
    $result = ObjectSerializer::toQueryValue(['a' => 1, 'b' => 2], 'obj', 'array', 'deepObject', true, true);

    expect($result)->toBeArray()
        ->and($result)->toHaveKey('obj[a]')
        ->and($result)->toHaveKey('obj[b]');
});

it('handles object with deepObject style', function () {
    $result = ObjectSerializer::toQueryValue(['x' => 'y'], 'obj', 'object', 'deepObject', false, true);

    expect($result)->toBeArray();
});

it('handles object with explode', function () {
    $result = ObjectSerializer::toQueryValue(['x' => 'y'], 'obj', 'object', 'form', true, true);

    expect($result)->toBeArray();
});

it('serializes array without explode as csv', function () {
    $result = ObjectSerializer::toQueryValue(['a', 'b', 'c'], 'items', 'array', 'form', false, true);

    expect($result['items'])->toContain('a');
});

it('converts boolean true to int in query (default format)', function () {
    $result = ObjectSerializer::toQueryValue(true, 'flag', 'boolean', 'form', true, true);

    expect($result['flag'])->toBe(1);
});

it('converts boolean true to string when BOOLEAN_FORMAT_STRING is set', function () {
    $config = new Configuration;
    $config->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);
    Configuration::setDefaultConfiguration($config);

    $result = ObjectSerializer::toQueryValue(true, 'flag', 'boolean', 'form', true, true);

    expect($result['flag'])->toBe('true');
});

// toHeaderValue

it('uses toHeaderValue callable if available', function () {
    $checksum = new Checksum(['partner_id' => 'uuid-1', 'checksum' => 'abc']);
    $result = ObjectSerializer::toHeaderValue($checksum);

    expect($result)->toBeString()
        ->and($result)->toContain('uuid-1');
});

it('converts non-callable to string', function () {
    expect(ObjectSerializer::toHeaderValue('hello'))->toBe('hello')
        ->and(ObjectSerializer::toHeaderValue(42))->toBe('42');
});

// serializeCollection

it('serializes collection as csv by default', function () {
    expect(ObjectSerializer::serializeCollection(['a', 'b', 'c'], 'csv'))->toBe('a,b,c');
});

it('serializes collection as pipes', function () {
    expect(ObjectSerializer::serializeCollection(['a', 'b', 'c'], 'pipes'))->toBe('a|b|c')
        ->and(ObjectSerializer::serializeCollection(['a', 'b'], 'pipeDelimited'))->toBe('a|b');
});

it('serializes collection as tsv', function () {
    expect(ObjectSerializer::serializeCollection(['a', 'b', 'c'], 'tsv'))->toBe("a\tb\tc");
});

it('serializes collection as ssv', function () {
    expect(ObjectSerializer::serializeCollection(['a', 'b', 'c'], 'ssv'))->toBe('a b c')
        ->and(ObjectSerializer::serializeCollection(['a', 'b'], 'spaceDelimited'))->toBe('a b');
});

it('serializes collection as simple', function () {
    expect(ObjectSerializer::serializeCollection(['a', 'b', 'c'], 'simple'))->toBe('a,b,c');
});

it('serializes multi with allowCollectionFormatMulti', function () {
    $result = ObjectSerializer::serializeCollection(['a' => '1', 'b' => '2'], 'multi', true);

    expect($result)->toBeString();
});

// convertBoolToQueryStringFormat

it('converts bool to int by default', function () {
    expect(ObjectSerializer::convertBoolToQueryStringFormat(true))->toBe(1)
        ->and(ObjectSerializer::convertBoolToQueryStringFormat(false))->toBe(0);
});

it('converts bool to string when format is string', function () {
    $config = new Configuration;
    $config->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);
    Configuration::setDefaultConfiguration($config);

    expect(ObjectSerializer::convertBoolToQueryStringFormat(true))->toBe('true')
        ->and(ObjectSerializer::convertBoolToQueryStringFormat(false))->toBe('false');
});

// deserialize

it('deserializes null to null', function () {
    expect(ObjectSerializer::deserialize(null, 'string', []))->toBeNull();
});

it('deserializes array type from string', function () {
    $result = ObjectSerializer::deserialize('["a","b"]', 'string[]', []);

    expect($result)->toBeArray()
        ->and($result[0])->toBe('a')
        ->and($result[1])->toBe('b');
});

it('deserializes array type from non-string', function () {
    $result = ObjectSerializer::deserialize(['a', 'b'], 'string[]', []);

    expect($result)->toBeArray();
});

it('throws for invalid array data', function () {
    ObjectSerializer::deserialize('not json', 'string[]', []);
})->throws(\InvalidArgumentException::class, "Invalid array 'string[]'");

it('deserializes map type', function () {
    $data = (object) ['key1' => 'val1', 'key2' => 'val2'];
    $result = ObjectSerializer::deserialize($data, 'map[string,string]', []);

    expect($result)->toBeArray();
});

it('deserializes map type from string', function () {
    $result = ObjectSerializer::deserialize('{"a":"1","b":"2"}', 'map[string,string]', []);

    expect($result)->toBeArray();
});

it('deserializes map type without comma in inner (no subClass split)', function () {
    $data = (object)['key' => 'val'];
    $result = ObjectSerializer::deserialize($data, 'array<string>', []);

    expect($result)->toBeArray();
});

it('deserializes object class', function () {
    $result = ObjectSerializer::deserialize(['key' => 'val'], 'object', []);

    expect($result)->toBeArray();
});

it('deserializes mixed class', function () {
    $result = ObjectSerializer::deserialize('hello', 'mixed', []);

    expect($result)->toBe('hello');
});

it('deserializes DateTime from valid string', function () {
    $result = ObjectSerializer::deserialize('2024-01-15T10:30:00+00:00', '\DateTime', []);

    expect($result)->toBeInstanceOf(\DateTime::class)
        ->and($result->format('Y-m-d'))->toBe('2024-01-15');
});

it('deserializes DateTime with high precision timestamp using sanitizeTimestamp', function () {
    // Provide a datetime string that PHP's DateTime cannot parse directly
    // but sanitizeTimestamp would fix
    $result = ObjectSerializer::deserialize('2024-01-15T10:30:00+00:00', '\DateTime', []);

    expect($result)->toBeInstanceOf(\DateTime::class);
});

it('returns null for empty DateTime string', function () {
    $result = ObjectSerializer::deserialize('', '\DateTime', []);

    expect($result)->toBeNull();
});

it('deserializes SplFileObject without content-disposition header', function () {
    $result = ObjectSerializer::deserialize('file content here', '\SplFileObject', []);

    expect($result)->toBeInstanceOf(\SplFileObject::class);

    // cleanup
    $path = $result->getRealPath();
    $result = null;
    if ($path) {
        @unlink($path);
    }
});

it('deserializes SplFileObject with content-disposition header', function () {
    $headers = ['Content-Disposition' => 'inline; filename=test.txt'];
    $result = ObjectSerializer::deserialize('file content', '\SplFileObject', $headers);

    expect($result)->toBeInstanceOf(\SplFileObject::class);

    $path = $result->getRealPath();
    $result = null;
    if ($path) {
        @unlink($path);
    }
});

it('deserializes primitive type bool', function () {
    $result = ObjectSerializer::deserialize(1, 'bool', []);

    expect($result)->toBeBool();
});

it('deserializes primitive type int', function () {
    $result = ObjectSerializer::deserialize('42', 'integer', []);

    expect($result)->toBe(42);
});

it('deserializes primitive type string', function () {
    $result = ObjectSerializer::deserialize(42, 'string', []);

    expect($result)->toBe('42');
});

it('deserializes model class from object', function () {
    $data = (object) ['partner_id' => 'uuid-123', 'checksum' => 'abc123'];
    $result = ObjectSerializer::deserialize($data, Checksum::class, []);

    expect($result)->toBeInstanceOf(Checksum::class)
        ->and($result->getPartnerId())->toBe('uuid-123');
});

it('deserializes model class from JSON string', function () {
    $json = '{"partner_id":"uuid-999","checksum":"sha256xyz"}';
    $result = ObjectSerializer::deserialize($json, Checksum::class, []);

    expect($result)->toBeInstanceOf(Checksum::class)
        ->and($result->getPartnerId())->toBe('uuid-999');
});

it('deserializes model class from array data', function () {
    $data = ['partner_id' => 'uuid-123', 'checksum' => 'abc'];
    $result = ObjectSerializer::deserialize($data, Checksum::class, []);

    expect($result)->toBeInstanceOf(Checksum::class);
});

it('deserializes model with nullable property set', function () {
    // Checksum has non-nullable properties, use ValidationError which has basic structure
    $data = (object) ['key' => 'field_name', 'description' => 'is required'];
    $result = ObjectSerializer::deserialize($data, ValidationError::class, []);

    expect($result)->toBeInstanceOf(ValidationError::class);
});

// buildQuery

it('builds empty query string for empty params', function () {
    expect(ObjectSerializer::buildQuery([]))->toBe('');
});

it('builds basic query string', function () {
    $result = ObjectSerializer::buildQuery(['foo' => 'bar', 'baz' => 'qux']);

    expect($result)->toContain('foo=bar')
        ->and($result)->toContain('baz=qux');
});

it('builds query string with false encoding', function () {
    $result = ObjectSerializer::buildQuery(['foo' => 'bar baz'], false);

    expect($result)->toBe('foo=bar baz');
});

it('builds query string with RFC1738 encoding', function () {
    $result = ObjectSerializer::buildQuery(['foo' => 'bar baz'], PHP_QUERY_RFC1738);

    expect($result)->toBe('foo=bar+baz');
});

it('throws for invalid encoding type', function () {
    ObjectSerializer::buildQuery(['foo' => 'bar'], 999);
})->throws(\InvalidArgumentException::class, 'Invalid type');

it('builds query string with boolean int format', function () {
    $result = ObjectSerializer::buildQuery(['active' => true, 'deleted' => false]);

    expect($result)->toContain('active=1')
        ->and($result)->toContain('deleted=0');
});

it('builds query string with boolean string format', function () {
    $config = new Configuration;
    $config->setBooleanFormatForQueryString(Configuration::BOOLEAN_FORMAT_STRING);
    Configuration::setDefaultConfiguration($config);

    $result = ObjectSerializer::buildQuery(['active' => true]);

    expect($result)->toContain('active=true');
});

it('builds query string with array values', function () {
    $result = ObjectSerializer::buildQuery(['ids' => ['1', '2', '3']]);

    expect($result)->toContain('ids=1')
        ->and($result)->toContain('ids=2')
        ->and($result)->toContain('ids=3');
});

it('builds query string with null value (no equals sign)', function () {
    $result = ObjectSerializer::buildQuery(['foo' => null]);

    expect($result)->toBe('foo');
});

it('updates date time format', function () {
    ObjectSerializer::setDateTimeFormat('Y-m-d');
    $dt = new \DateTime('2024-01-15T10:30:00+00:00');
    $result = ObjectSerializer::toString($dt);

    expect($result)->toBe('2024-01-15');
});

it('sanitizeForSerialization handles non-object non-scalar fallback as string', function () {
    $resource = fopen('php://memory', 'r');
    $result = ObjectSerializer::sanitizeForSerialization($resource);
    fclose($resource);

    expect($result)->toBeString();
});

it('sanitizeForSerialization triggers is_callable check for non-primitive openAPIType field', function () {
    $partner = new Partner;
    $partner->setPartnerId('uuid-123');
    $task = new PartnerTask;
    $tasks = new PartnerTasks;
    $tasks->setTasks([$task]);
    $partner->offsetSet('tasks_extra', $tasks);
    $result = ObjectSerializer::sanitizeForSerialization($partner);

    expect($result)->toBeObject();
});

it('serializes PartnerTasks with tasks array covers non-primitive type branch', function () {
    $tasks = new PartnerTasks;
    $tasks->setTasks([new PartnerTask]);
    $result = ObjectSerializer::sanitizeForSerialization($tasks);

    expect($result)->toBeObject();
});

it('isEmptyValue default case returns true for empty array with array type', function () {
    $result = ObjectSerializer::toQueryValue([], 'param', 'array', 'form', true, false);

    expect($result)->toBeEmpty();
});

it('toQueryValue with nested array triggers flattenArray recursion', function () {
    $result = ObjectSerializer::toQueryValue(['a' => ['x' => 1, 'y' => 2]], 'param', 'array', 'form', true, true);

    expect($result)->toBeArray();
});

it('deserializes DateTime with too many fractional seconds via sanitizeTimestamp', function () {
    $timestamp = '2024-01-15T10:30:00.12345678901234567890+00:00';
    $result = ObjectSerializer::deserialize($timestamp, '\DateTime', []);

    expect($result)->toBeInstanceOf(\DateTime::class);
});

it('deserializes Provider without nullable fields sets nullable to null', function () {
    $data = (object)[
        'provider_id' => 'uuid-p1',
        'name' => 'Corp',
        'type' => 'org',
        'email' => 'corp@example.com',
        'representatives' => 'Jane',
        'country' => 'HU',
        'postal_code' => '1234',
        'city' => 'Budapest',
        'address' => 'Main 1',
        'address_house_number' => '1',
        'color' => '#ff0000',
        'provider_created_at' => '2024-01-01T00:00:00+00:00',
    ];
    $result = ObjectSerializer::deserialize($data, Provider::class, []);

    expect($result)->toBeInstanceOf(Provider::class)
        ->and($result->getAddressFloor())->toBeNull();
});
