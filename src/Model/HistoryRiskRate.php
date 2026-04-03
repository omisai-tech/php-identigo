<?php

namespace Omisai\Identigo\Model;

use ArrayAccess;
use Omisai\Identigo\ObjectSerializer;

class HistoryRiskRate implements \JsonSerializable, ArrayAccess, ModelInterface
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'HistoryRiskRate';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'date' => '\DateTime',
        'new_risk_rate' => 'string',
        'new_risk_rate_title' => 'string',
        'new_risk_rate_reason' => 'string',
        'created_at' => '\DateTime',
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'date' => null,
        'new_risk_rate' => null,
        'new_risk_rate_title' => null,
        'new_risk_rate_reason' => null,
        'created_at' => null,
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var bool[]
     */
    protected static array $openAPINullables = [
        'date' => false,
        'new_risk_rate' => false,
        'new_risk_rate_title' => false,
        'new_risk_rate_reason' => false,
        'created_at' => false,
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
        'date' => 'date',
        'new_risk_rate' => 'new_risk_rate',
        'new_risk_rate_title' => 'new_risk_rate_title',
        'new_risk_rate_reason' => 'new_risk_rate_reason',
        'created_at' => 'created_at',
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'date' => 'setDate',
        'new_risk_rate' => 'setNewRiskRate',
        'new_risk_rate_title' => 'setNewRiskRateTitle',
        'new_risk_rate_reason' => 'setNewRiskRateReason',
        'created_at' => 'setCreatedAt',
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'date' => 'getDate',
        'new_risk_rate' => 'getNewRiskRate',
        'new_risk_rate_title' => 'getNewRiskRateTitle',
        'new_risk_rate_reason' => 'getNewRiskRateReason',
        'created_at' => 'getCreatedAt',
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
        $this->setIfExists('date', $data ?? [], null);
        $this->setIfExists('new_risk_rate', $data ?? [], null);
        $this->setIfExists('new_risk_rate_title', $data ?? [], null);
        $this->setIfExists('new_risk_rate_reason', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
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
     * Gets date
     *
     * @return \DateTime|null
     */
    public function getDate()
    {
        return $this->container['date'];
    }

    /**
     * Sets date
     *
     * @param  \DateTime|null  $date  Kockázati besorolás ideje
     *
     * @return self
     */
    public function setDate($date)
    {
        if (is_null($date)) {
            throw new \InvalidArgumentException('non-nullable date cannot be null');
        }
        $this->container['date'] = $date;

        return $this;
    }

    /**
     * Gets new_risk_rate
     *
     * @return string|null
     */
    public function getNewRiskRate()
    {
        return $this->container['new_risk_rate'];
    }

    /**
     * Sets new_risk_rate
     *
     * @param  string|null  $new_risk_rate  Változás utáni kockázati besorolás
     *
     * @return self
     */
    public function setNewRiskRate($new_risk_rate)
    {
        if (is_null($new_risk_rate)) {
            throw new \InvalidArgumentException('non-nullable new_risk_rate cannot be null');
        }
        $this->container['new_risk_rate'] = $new_risk_rate;

        return $this;
    }

    /**
     * Gets new_risk_rate_title
     *
     * @return string|null
     */
    public function getNewRiskRateTitle()
    {
        return $this->container['new_risk_rate_title'];
    }

    /**
     * Sets new_risk_rate_title
     *
     * @param  string|null  $new_risk_rate_title  Változás utáni kockázati besorolás olvasható megnevezése
     *
     * @return self
     */
    public function setNewRiskRateTitle($new_risk_rate_title)
    {
        if (is_null($new_risk_rate_title)) {
            throw new \InvalidArgumentException('non-nullable new_risk_rate_title cannot be null');
        }
        $this->container['new_risk_rate_title'] = $new_risk_rate_title;

        return $this;
    }

    /**
     * Gets new_risk_rate_reason
     *
     * @return string|null
     */
    public function getNewRiskRateReason()
    {
        return $this->container['new_risk_rate_reason'];
    }

    /**
     * Sets new_risk_rate_reason
     *
     * @param  string|null  $new_risk_rate_reason  Változás utáni kockázati besorolás oka
     *
     * @return self
     */
    public function setNewRiskRateReason($new_risk_rate_reason)
    {
        if (is_null($new_risk_rate_reason)) {
            throw new \InvalidArgumentException('non-nullable new_risk_rate_reason cannot be null');
        }
        $this->container['new_risk_rate_reason'] = $new_risk_rate_reason;

        return $this;
    }

    /**
     * Gets created_at
     *
     * @return \DateTime|null
     */
    public function getCreatedAt()
    {
        return $this->container['created_at'];
    }

    /**
     * Sets created_at
     *
     * @param  \DateTime|null  $created_at  Rögzítés dátuma
     *
     * @return self
     */
    public function setCreatedAt($created_at)
    {
        if (is_null($created_at)) {
            throw new \InvalidArgumentException('non-nullable created_at cannot be null');
        }
        $this->container['created_at'] = $created_at;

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
