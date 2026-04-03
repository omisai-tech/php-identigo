<?php

namespace Omisai\Identigo\Model;

use ArrayAccess;
use Omisai\Identigo\ObjectSerializer;

class PartnerRiskUpdate implements \JsonSerializable, ArrayAccess, ModelInterface
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'PartnerRiskUpdate';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'partner_risk_rate' => 'string',
        'partner_risk_rate_reason' => 'string',
        'partner_risk_rate_last_date' => '\DateTime',
        'partner_risk_rate_next_date' => '\DateTime',
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'partner_risk_rate' => null,
        'partner_risk_rate_reason' => null,
        'partner_risk_rate_last_date' => 'date',
        'partner_risk_rate_next_date' => 'date',
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var bool[]
     */
    protected static array $openAPINullables = [
        'partner_risk_rate' => false,
        'partner_risk_rate_reason' => false,
        'partner_risk_rate_last_date' => false,
        'partner_risk_rate_next_date' => false,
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
        'partner_risk_rate' => 'partner_risk_rate',
        'partner_risk_rate_reason' => 'partner_risk_rate_reason',
        'partner_risk_rate_last_date' => 'partner_risk_rate_last_date',
        'partner_risk_rate_next_date' => 'partner_risk_rate_next_date',
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'partner_risk_rate' => 'setPartnerRiskRate',
        'partner_risk_rate_reason' => 'setPartnerRiskRateReason',
        'partner_risk_rate_last_date' => 'setPartnerRiskRateLastDate',
        'partner_risk_rate_next_date' => 'setPartnerRiskRateNextDate',
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'partner_risk_rate' => 'getPartnerRiskRate',
        'partner_risk_rate_reason' => 'getPartnerRiskRateReason',
        'partner_risk_rate_last_date' => 'getPartnerRiskRateLastDate',
        'partner_risk_rate_next_date' => 'getPartnerRiskRateNextDate',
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

    public const PARTNER_RISK_RATE_LOW = 'LOW';

    public const PARTNER_RISK_RATE_BASIC = 'BASIC';

    public const PARTNER_RISK_RATE_HIGH = 'HIGH';

    public const PARTNER_RISK_RATE_NO_NEED = 'NO_NEED';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPartnerRiskRateAllowableValues()
    {
        return [
            self::PARTNER_RISK_RATE_LOW,
            self::PARTNER_RISK_RATE_BASIC,
            self::PARTNER_RISK_RATE_HIGH,
            self::PARTNER_RISK_RATE_NO_NEED,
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
        $this->setIfExists('partner_risk_rate', $data ?? [], null);
        $this->setIfExists('partner_risk_rate_reason', $data ?? [], null);
        $this->setIfExists('partner_risk_rate_last_date', $data ?? [], null);
        $this->setIfExists('partner_risk_rate_next_date', $data ?? [], null);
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

        $allowedValues = $this->getPartnerRiskRateAllowableValues();
        if (!is_null($this->container['partner_risk_rate']) && !in_array($this->container['partner_risk_rate'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'partner_risk_rate', must be one of '%s'",
                $this->container['partner_risk_rate'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['partner_risk_rate_reason']) && (mb_strlen($this->container['partner_risk_rate_reason']) > 255)) {
            $invalidProperties[] = "invalid value for 'partner_risk_rate_reason', the character length must be smaller than or equal to 255.";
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
     * Gets partner_risk_rate
     *
     * @return string|null
     */
    public function getPartnerRiskRate()
    {
        return $this->container['partner_risk_rate'];
    }

    /**
     * Sets partner_risk_rate
     *
     * @param  string|null  $partner_risk_rate  Új Kockázati besorolás
     *
     * @return self
     */
    public function setPartnerRiskRate($partner_risk_rate)
    {
        if (is_null($partner_risk_rate)) {
            throw new \InvalidArgumentException('non-nullable partner_risk_rate cannot be null');
        }
        $allowedValues = $this->getPartnerRiskRateAllowableValues();
        if (!in_array($partner_risk_rate, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'partner_risk_rate', must be one of '%s'",
                    $partner_risk_rate,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['partner_risk_rate'] = $partner_risk_rate;

        return $this;
    }

    /**
     * Gets partner_risk_rate_reason
     *
     * @return string|null
     */
    public function getPartnerRiskRateReason()
    {
        return $this->container['partner_risk_rate_reason'];
    }

    /**
     * Sets partner_risk_rate_reason
     *
     * @param  string|null  $partner_risk_rate_reason  Besorolás oka
     *
     * @return self
     */
    public function setPartnerRiskRateReason($partner_risk_rate_reason)
    {
        if (is_null($partner_risk_rate_reason)) {
            throw new \InvalidArgumentException('non-nullable partner_risk_rate_reason cannot be null');
        }
        if ((mb_strlen($partner_risk_rate_reason) > 255)) {
            throw new \InvalidArgumentException('invalid length for $partner_risk_rate_reason when calling PartnerRiskUpdate., must be smaller than or equal to 255.');
        }

        $this->container['partner_risk_rate_reason'] = $partner_risk_rate_reason;

        return $this;
    }

    /**
     * Gets partner_risk_rate_last_date
     *
     * @return \DateTime|null
     */
    public function getPartnerRiskRateLastDate()
    {
        return $this->container['partner_risk_rate_last_date'];
    }

    /**
     * Sets partner_risk_rate_last_date
     *
     * @param  \DateTime|null  $partner_risk_rate_last_date  Utolsó kockázati besorolás dátuma
     *
     * @return self
     */
    public function setPartnerRiskRateLastDate($partner_risk_rate_last_date)
    {
        if (is_null($partner_risk_rate_last_date)) {
            throw new \InvalidArgumentException('non-nullable partner_risk_rate_last_date cannot be null');
        }
        $this->container['partner_risk_rate_last_date'] = $partner_risk_rate_last_date;

        return $this;
    }

    /**
     * Gets partner_risk_rate_next_date
     *
     * @return \DateTime|null
     */
    public function getPartnerRiskRateNextDate()
    {
        return $this->container['partner_risk_rate_next_date'];
    }

    /**
     * Sets partner_risk_rate_next_date
     *
     * @param  \DateTime|null  $partner_risk_rate_next_date  A következő felülvizsgálat javasolt időpontja
     *
     * @return self
     */
    public function setPartnerRiskRateNextDate($partner_risk_rate_next_date)
    {
        if (is_null($partner_risk_rate_next_date)) {
            throw new \InvalidArgumentException('non-nullable partner_risk_rate_next_date cannot be null');
        }
        $this->container['partner_risk_rate_next_date'] = $partner_risk_rate_next_date;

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
