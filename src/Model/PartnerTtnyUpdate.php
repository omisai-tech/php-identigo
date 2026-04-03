<?php

namespace Omisai\Identigo\Model;

use ArrayAccess;
use Omisai\Identigo\ObjectSerializer;

class PartnerTtnyUpdate implements \JsonSerializable, ArrayAccess, ModelInterface
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'PartnerTtnyUpdate';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'ttny_check_result' => 'string',
        'ttny_check_date' => '\DateTime',
        'ttny_check_note' => 'string',
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'ttny_check_result' => null,
        'ttny_check_date' => 'date',
        'ttny_check_note' => null,
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var bool[]
     */
    protected static array $openAPINullables = [
        'ttny_check_result' => false,
        'ttny_check_date' => false,
        'ttny_check_note' => false,
    ];

    /**
     * If a nullable field gets set to null, insert it here
     *
     * @var bool[]
     */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return bool[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param  bool[]  $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'ttny_check_result' => 'ttny_check_result',
        'ttny_check_date' => 'ttny_check_date',
        'ttny_check_note' => 'ttny_check_note',
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'ttny_check_result' => 'setTtnyCheckResult',
        'ttny_check_date' => 'setTtnyCheckDate',
        'ttny_check_note' => 'setTtnyCheckNote',
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'ttny_check_result' => 'getTtnyCheckResult',
        'ttny_check_date' => 'getTtnyCheckDate',
        'ttny_check_note' => 'getTtnyCheckNote',
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }

    public const TTNY_CHECK_RESULT_MATCH = 'MATCH';

    public const TTNY_CHECK_RESULT_DIFFER = 'DIFFER';

    public const TTNY_CHECK_RESULT_NO_NEED = 'NO_NEED';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getTtnyCheckResultAllowableValues()
    {
        return [
            self::TTNY_CHECK_RESULT_MATCH,
            self::TTNY_CHECK_RESULT_DIFFER,
            self::TTNY_CHECK_RESULT_NO_NEED,
        ];
    }

    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param  mixed[]|null  $data  Associated array of property values
     *                              initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('ttny_check_result', $data ?? [], null);
        $this->setIfExists('ttny_check_date', $data ?? [], null);
        $this->setIfExists('ttny_check_note', $data ?? [], null);
    }

    /**
     * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
     * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
     * $this->openAPINullablesSetToNull array
     *
     * @param  mixed  $defaultValue
     */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        $allowedValues = $this->getTtnyCheckResultAllowableValues();
        if (!is_null($this->container['ttny_check_result']) && !in_array($this->container['ttny_check_result'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'ttny_check_result', must be one of '%s'",
                $this->container['ttny_check_result'],
                implode("', '", $allowedValues)
            );
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }

    /**
     * Gets ttny_check_result
     *
     * @return string|null
     */
    public function getTtnyCheckResult()
    {
        return $this->container['ttny_check_result'];
    }

    /**
     * Sets ttny_check_result
     *
     * @param  string|null  $ttny_check_result  TTNY ellenőrzés eredmény (csak adószámos ügyfél esetén)
     *
     * @return self
     */
    public function setTtnyCheckResult($ttny_check_result)
    {
        if (is_null($ttny_check_result)) {
            throw new \InvalidArgumentException('non-nullable ttny_check_result cannot be null');
        }
        $allowedValues = $this->getTtnyCheckResultAllowableValues();
        if (!in_array($ttny_check_result, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'ttny_check_result', must be one of '%s'",
                    $ttny_check_result,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['ttny_check_result'] = $ttny_check_result;

        return $this;
    }

    /**
     * Gets ttny_check_date
     *
     * @return \DateTime|null
     */
    public function getTtnyCheckDate()
    {
        return $this->container['ttny_check_date'];
    }

    /**
     * Sets ttny_check_date
     *
     * @param  \DateTime|null  $ttny_check_date  TTNY lekérdezés/bejelentés dátuma (csak adószámos ügyfél esetén)
     *
     * @return self
     */
    public function setTtnyCheckDate($ttny_check_date)
    {
        if (is_null($ttny_check_date)) {
            throw new \InvalidArgumentException('non-nullable ttny_check_date cannot be null');
        }
        $this->container['ttny_check_date'] = $ttny_check_date;

        return $this;
    }

    /**
     * Gets ttny_check_note
     *
     * @return string|null
     */
    public function getTtnyCheckNote()
    {
        return $this->container['ttny_check_note'];
    }

    /**
     * Sets ttny_check_note
     *
     * @param  string|null  $ttny_check_note  TTNY lekérdezés/bejelentés megjegyzése
     *
     * @return self
     */
    public function setTtnyCheckNote($ttny_check_note)
    {
        if (is_null($ttny_check_note)) {
            throw new \InvalidArgumentException('non-nullable ttny_check_note cannot be null');
        }
        $this->container['ttny_check_note'] = $ttny_check_note;

        return $this;
    }

    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param  int|string  $offset  Offset
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param  int|string  $offset  Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param  int|null  $offset  Offset
     * @param  mixed  $value  Value to be set
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param  int|string  $offset  Offset
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     *               of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}
