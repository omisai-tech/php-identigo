<?php

declare(strict_types=1);

use Omisai\Identigo\FormDataProcessor;
use Omisai\Identigo\Model\Checksum;
use Omisai\Identigo\Model\PartnerTask;
use Omisai\Identigo\Model\PartnerTasks;
use Omisai\Identigo\Model\ValidationError;
use Psr\Http\Message\StreamInterface;

// prepare()

it('prepare returns empty array for empty input', function () {
    $processor = new FormDataProcessor;
    expect($processor->prepare([]))->toBeEmpty();
});

it('prepare skips null values', function () {
    $processor = new FormDataProcessor;
    $result = $processor->prepare(['a' => 'hello', 'b' => null, 'c' => 'world']);

    expect($result)->toHaveKey('a')
        ->and($result)->not->toHaveKey('b')
        ->and($result)->toHaveKey('c');
});

it('prepare resets has_file to false each call', function () {
    $processor = new FormDataProcessor;
    $tmpFile = tmpfile();
    $processor->prepare(['file' => $tmpFile]);
    expect($processor->has_file)->toBeTrue();

    $processor->prepare(['text' => 'hello']);
    expect($processor->has_file)->toBeFalse();

    fclose($tmpFile);
});

it('prepare processes string values', function () {
    $processor = new FormDataProcessor;
    $result = $processor->prepare(['name' => 'John', 'age' => 30]);

    expect($result['name'])->toBe('John')
        ->and($result['age'])->toBe('30');
});

it('prepare processes boolean values', function () {
    $processor = new FormDataProcessor;
    $result = $processor->prepare(['active' => true, 'deleted' => false]);

    expect($result['active'])->toBe('true')
        ->and($result['deleted'])->toBe('false');
});

it('prepare processes resource values and sets has_file', function () {
    $processor = new FormDataProcessor;
    $tmpFile = tmpfile();
    $result = $processor->prepare(['upload' => $tmpFile]);

    expect($processor->has_file)->toBeTrue()
        ->and($result['upload'])->toBeResource();

    fclose($tmpFile);
});

it('prepare processes SplFileObject and sets has_file', function () {
    $processor = new FormDataProcessor;
    $tmpPath = tempnam(sys_get_temp_dir(), 'test');
    file_put_contents($tmpPath, 'test content');
    $splFile = new SplFileObject($tmpPath);

    $result = $processor->prepare(['file' => $splFile]);

    expect($processor->has_file)->toBeTrue()
        ->and($result['file'])->toBeResource();

    $splFile = null;
    unlink($tmpPath);
});

it('prepare processes ModelInterface values', function () {
    $processor = new FormDataProcessor;
    $checksum = new Checksum(['partner_id' => 'uuid-123', 'checksum' => 'sha256abc']);

    $result = $processor->prepare(['data' => $checksum]);

    expect($result['data'])->toBeArray()
        ->and($result['data']['partner_id'])->toBe('uuid-123');
});

it('prepare processes array values', function () {
    $processor = new FormDataProcessor;
    $result = $processor->prepare(['items' => ['a', 'b', 'c']]);

    expect($result['items'])->toBeArray();
});

// flatten()

it('flatten returns empty array for empty input', function () {
    expect(FormDataProcessor::flatten([]))->toBeEmpty();
});

it('flatten with top-level string values (start empty)', function () {
    $result = FormDataProcessor::flatten(['name' => 'John', 'age' => '30']);

    expect($result['name'])->toBe('John')
        ->and($result['age'])->toBe('30');
});

it('flatten with nested associative array', function () {
    $result = FormDataProcessor::flatten(['address' => ['street' => 'Main St', 'city' => 'NYC']], 'data');

    expect($result)->toHaveKey('data[address][street]')
        ->and($result['data[address][street]'])->toBe('Main St');
});

it('flatten with list array', function () {
    $result = FormDataProcessor::flatten(['tags' => ['php', 'test']], 'data');

    expect($result)->toBeArray()
        ->and(count($result))->toBe(2);
});

it('flatten with resource value', function () {
    $tmpFile = tmpfile();
    $result = FormDataProcessor::flatten(['file' => $tmpFile], 'data');

    expect($result)->toHaveKey('data[file]')
        ->and($result['data[file]'])->toBeResource();

    fclose($tmpFile);
});

it('flatten handles deeply nested arrays', function () {
    $result = FormDataProcessor::flatten(['a' => ['b' => ['c' => 'deep']]], 'root');

    expect($result)->toBeArray();
});

// processModel via prepare()

it('processModel handles model with nested model', function () {
    $processor = new FormDataProcessor;
    // Create a model that has another model as a property
    // Use ValidationError which has simple string properties
    $error = new ValidationError(['key' => 'field', 'description' => 'is required']);
    $result = $processor->prepare(['error' => $error]);

    expect($result['error'])->toBeArray()
        ->and($result['error']['key'])->toBe('field');
});

it('processModel skips null property values', function () {
    $processor = new FormDataProcessor;
    $checksum = new Checksum; // partner_id and checksum are null

    $result = $processor->prepare(['checksum' => $checksum]);

    expect($result['checksum'])->toBeArray()
        ->and($result['checksum'])->toBeEmpty();
});

it('processFiles handles StreamInterface', function () {
    $processor = new FormDataProcessor;
    $stream = $this->createMock(StreamInterface::class);

    // Use reflection to call processFiles directly
    $reflection = new ReflectionMethod($processor, 'processFiles');
    $result = $reflection->invoke($processor, [$stream]);

    expect($result[0])->toBe($stream)
        ->and($processor->has_file)->toBeTrue();
});

it('processFiles handles nested array of files', function () {
    $processor = new FormDataProcessor;
    $tmpPath = tempnam(sys_get_temp_dir(), 'test');
    file_put_contents($tmpPath, 'test content');
    $splFile = new SplFileObject($tmpPath);

    $reflection = new ReflectionMethod($processor, 'processFiles');
    $result = $reflection->invoke($processor, [[$splFile]]);

    expect($result[0])->toBeArray();

    $splFile = null;
    unlink($tmpPath);
});

it('makeFormSafe handles generic object iteration', function () {
    $processor = new FormDataProcessor;
    $obj = new stdClass;
    $obj->name = 'test';
    $obj->value = 42;

    $reflection = new ReflectionMethod($processor, 'makeFormSafe');
    $result = $reflection->invoke($processor, $obj);

    expect($result)->toBeArray()
        ->and($result['name'])->toBe('test')
        ->and($result['value'])->toBe('42');
});

it('makeFormSafe handles DateTime values', function () {
    $processor = new FormDataProcessor;
    $dt = new DateTime('2024-01-15T10:30:00+00:00');

    $reflection = new ReflectionMethod($processor, 'makeFormSafe');
    $result = $reflection->invoke($processor, $dt);

    expect($result)->toBeString()
        ->and($result)->toContain('2024-01-15');
});

it('processModel array field in model covers array branch (lines 168-170)', function () {
    $processor = new FormDataProcessor;
    $tasks = new PartnerTasks;
    $tasks->setTasks([new PartnerTask]);

    $result = $processor->prepare(['data' => $tasks]);

    expect($result['data'])->toBeArray()
        ->and($result['data'])->toHaveKey('tasks');
});

it('processModel with bypassed nested model field covers ModelInterface branch (lines 162-164)', function () {
    $processor = new FormDataProcessor;
    $tasks = new PartnerTasks;
    $tasks->offsetSet('tasks', new PartnerTask); // bypass type: single model, not array

    $result = $processor->prepare(['data' => $tasks]);

    expect($result['data'])->toBeArray();
});
