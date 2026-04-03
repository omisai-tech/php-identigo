<?php

namespace Omisai\Identigo\Model;

use ArrayAccess;
use Omisai\Identigo\ObjectSerializer;

class Person implements \JsonSerializable, ArrayAccess, ModelInterface
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'Person';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'person_id' => 'string',
        'partner_id' => 'string',
        'person_type' => 'string',
        'person_name' => 'string',
        'person_id_type' => 'string',
        'person_id_number' => 'string',
        'person_id_expiration' => 'string',
        'person_birth_name' => 'string',
        'person_birth_place' => 'string',
        'person_birth_date' => '\DateTime',
        'person_mother_name' => 'string',
        'person_nationality' => 'string',
        'person_nationality2' => 'string',
        'person_country' => 'string',
        'person_address' => 'string',
        'person_ownership_extent' => 'string',
        'person_ownership_type' => 'string',
        'person_pep' => 'bool',
        'person_pep_by' => 'string',
        'person_pep_disable_check' => 'bool',
        'person_pep_type' => 'string',
        'person_owner_company' => 'bool',
        'person_created_at' => 'string',
        'person_updated_at' => '\DateTime',
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'person_id' => 'uuid',
        'partner_id' => 'uuid',
        'person_type' => null,
        'person_name' => null,
        'person_id_type' => null,
        'person_id_number' => null,
        'person_id_expiration' => null,
        'person_birth_name' => null,
        'person_birth_place' => null,
        'person_birth_date' => 'date',
        'person_mother_name' => null,
        'person_nationality' => null,
        'person_nationality2' => null,
        'person_country' => null,
        'person_address' => null,
        'person_ownership_extent' => null,
        'person_ownership_type' => null,
        'person_pep' => null,
        'person_pep_by' => null,
        'person_pep_disable_check' => null,
        'person_pep_type' => null,
        'person_owner_company' => null,
        'person_created_at' => null,
        'person_updated_at' => 'date',
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var bool[]
     */
    protected static array $openAPINullables = [
        'person_id' => false,
        'partner_id' => false,
        'person_type' => false,
        'person_name' => false,
        'person_id_type' => false,
        'person_id_number' => false,
        'person_id_expiration' => false,
        'person_birth_name' => false,
        'person_birth_place' => false,
        'person_birth_date' => false,
        'person_mother_name' => false,
        'person_nationality' => false,
        'person_nationality2' => false,
        'person_country' => false,
        'person_address' => false,
        'person_ownership_extent' => false,
        'person_ownership_type' => false,
        'person_pep' => false,
        'person_pep_by' => false,
        'person_pep_disable_check' => false,
        'person_pep_type' => false,
        'person_owner_company' => false,
        'person_created_at' => false,
        'person_updated_at' => false,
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
        'person_id' => 'person_id',
        'partner_id' => 'partner_id',
        'person_type' => 'person_type',
        'person_name' => 'person_name',
        'person_id_type' => 'person_id_type',
        'person_id_number' => 'person_id_number',
        'person_id_expiration' => 'person_id_expiration',
        'person_birth_name' => 'person_birth_name',
        'person_birth_place' => 'person_birth_place',
        'person_birth_date' => 'person_birth_date',
        'person_mother_name' => 'person_mother_name',
        'person_nationality' => 'person_nationality',
        'person_nationality2' => 'person_nationality2',
        'person_country' => 'person_country',
        'person_address' => 'person_address',
        'person_ownership_extent' => 'person_ownership_extent',
        'person_ownership_type' => 'person_ownership_type',
        'person_pep' => 'person_pep',
        'person_pep_by' => 'person_pep_by',
        'person_pep_disable_check' => 'person_pep_disable_check',
        'person_pep_type' => 'person_pep_type',
        'person_owner_company' => 'person_owner_company',
        'person_created_at' => 'person_created_at',
        'person_updated_at' => 'person_updated_at',
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'person_id' => 'setPersonId',
        'partner_id' => 'setPartnerId',
        'person_type' => 'setPersonType',
        'person_name' => 'setPersonName',
        'person_id_type' => 'setPersonIdType',
        'person_id_number' => 'setPersonIdNumber',
        'person_id_expiration' => 'setPersonIdExpiration',
        'person_birth_name' => 'setPersonBirthName',
        'person_birth_place' => 'setPersonBirthPlace',
        'person_birth_date' => 'setPersonBirthDate',
        'person_mother_name' => 'setPersonMotherName',
        'person_nationality' => 'setPersonNationality',
        'person_nationality2' => 'setPersonNationality2',
        'person_country' => 'setPersonCountry',
        'person_address' => 'setPersonAddress',
        'person_ownership_extent' => 'setPersonOwnershipExtent',
        'person_ownership_type' => 'setPersonOwnershipType',
        'person_pep' => 'setPersonPep',
        'person_pep_by' => 'setPersonPepBy',
        'person_pep_disable_check' => 'setPersonPepDisableCheck',
        'person_pep_type' => 'setPersonPepType',
        'person_owner_company' => 'setPersonOwnerCompany',
        'person_created_at' => 'setPersonCreatedAt',
        'person_updated_at' => 'setPersonUpdatedAt',
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'person_id' => 'getPersonId',
        'partner_id' => 'getPartnerId',
        'person_type' => 'getPersonType',
        'person_name' => 'getPersonName',
        'person_id_type' => 'getPersonIdType',
        'person_id_number' => 'getPersonIdNumber',
        'person_id_expiration' => 'getPersonIdExpiration',
        'person_birth_name' => 'getPersonBirthName',
        'person_birth_place' => 'getPersonBirthPlace',
        'person_birth_date' => 'getPersonBirthDate',
        'person_mother_name' => 'getPersonMotherName',
        'person_nationality' => 'getPersonNationality',
        'person_nationality2' => 'getPersonNationality2',
        'person_country' => 'getPersonCountry',
        'person_address' => 'getPersonAddress',
        'person_ownership_extent' => 'getPersonOwnershipExtent',
        'person_ownership_type' => 'getPersonOwnershipType',
        'person_pep' => 'getPersonPep',
        'person_pep_by' => 'getPersonPepBy',
        'person_pep_disable_check' => 'getPersonPepDisableCheck',
        'person_pep_type' => 'getPersonPepType',
        'person_owner_company' => 'getPersonOwnerCompany',
        'person_created_at' => 'getPersonCreatedAt',
        'person_updated_at' => 'getPersonUpdatedAt',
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

    public const PERSON_TYPE_OWNER = 'OWNER';

    public const PERSON_TYPE_REPRESENTATIVE = 'REPRESENTATIVE';

    public const PERSON_TYPE_BENEFICIAL_OWNER = 'BENEFICIAL_OWNER';

    public const PERSON_ID_TYPE_SZEMELYI_IGAZOLVANY = 'SZEMELYI_IGAZOLVANY';

    public const PERSON_ID_TYPE_JOGOSITVANY = 'JOGOSITVANY';

    public const PERSON_ID_TYPE_UTLEVEL = 'UTLEVEL';

    public const PERSON_ID_TYPE_KULFOLDI_OKMANY = 'KULFOLDI_OKMANY';

    public const PERSON_ID_TYPE_EGYEB = 'EGYEB';

    public const PERSON_PEP_BY_IN_PERSON = 'IN_PERSON';

    public const PERSON_PEP_BY_RELATIVE = 'RELATIVE';

    public const PERSON_PEP_BY_FRIEND = 'FRIEND';

    public const PERSON_PEP_TYPE_A = 'A';

    public const PERSON_PEP_TYPE_B = 'B';

    public const PERSON_PEP_TYPE_C = 'C';

    public const PERSON_PEP_TYPE_D = 'D';

    public const PERSON_PEP_TYPE_E = 'E';

    public const PERSON_PEP_TYPE_F = 'F';

    public const PERSON_PEP_TYPE_G = 'G';

    public const PERSON_PEP_TYPE_H = 'H';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPersonTypeAllowableValues()
    {
        return [
            self::PERSON_TYPE_OWNER,
            self::PERSON_TYPE_REPRESENTATIVE,
            self::PERSON_TYPE_BENEFICIAL_OWNER,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPersonIdTypeAllowableValues()
    {
        return [
            self::PERSON_ID_TYPE_SZEMELYI_IGAZOLVANY,
            self::PERSON_ID_TYPE_JOGOSITVANY,
            self::PERSON_ID_TYPE_UTLEVEL,
            self::PERSON_ID_TYPE_KULFOLDI_OKMANY,
            self::PERSON_ID_TYPE_EGYEB,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPersonPepByAllowableValues()
    {
        return [
            self::PERSON_PEP_BY_IN_PERSON,
            self::PERSON_PEP_BY_RELATIVE,
            self::PERSON_PEP_BY_FRIEND,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPersonPepTypeAllowableValues()
    {
        return [
            self::PERSON_PEP_TYPE_A,
            self::PERSON_PEP_TYPE_B,
            self::PERSON_PEP_TYPE_C,
            self::PERSON_PEP_TYPE_D,
            self::PERSON_PEP_TYPE_E,
            self::PERSON_PEP_TYPE_F,
            self::PERSON_PEP_TYPE_G,
            self::PERSON_PEP_TYPE_H,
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
        $this->setIfExists('person_id', $data ?? [], null);
        $this->setIfExists('partner_id', $data ?? [], null);
        $this->setIfExists('person_type', $data ?? [], null);
        $this->setIfExists('person_name', $data ?? [], null);
        $this->setIfExists('person_id_type', $data ?? [], null);
        $this->setIfExists('person_id_number', $data ?? [], null);
        $this->setIfExists('person_id_expiration', $data ?? [], null);
        $this->setIfExists('person_birth_name', $data ?? [], null);
        $this->setIfExists('person_birth_place', $data ?? [], null);
        $this->setIfExists('person_birth_date', $data ?? [], null);
        $this->setIfExists('person_mother_name', $data ?? [], null);
        $this->setIfExists('person_nationality', $data ?? [], null);
        $this->setIfExists('person_nationality2', $data ?? [], null);
        $this->setIfExists('person_country', $data ?? [], null);
        $this->setIfExists('person_address', $data ?? [], null);
        $this->setIfExists('person_ownership_extent', $data ?? [], null);
        $this->setIfExists('person_ownership_type', $data ?? [], null);
        $this->setIfExists('person_pep', $data ?? [], null);
        $this->setIfExists('person_pep_by', $data ?? [], null);
        $this->setIfExists('person_pep_disable_check', $data ?? [], null);
        $this->setIfExists('person_pep_type', $data ?? [], null);
        $this->setIfExists('person_owner_company', $data ?? [], null);
        $this->setIfExists('person_created_at', $data ?? [], null);
        $this->setIfExists('person_updated_at', $data ?? [], null);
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

        $allowedValues = $this->getPersonTypeAllowableValues();
        if (!is_null($this->container['person_type']) && !in_array($this->container['person_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'person_type', must be one of '%s'",
                $this->container['person_type'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['person_name']) && (mb_strlen($this->container['person_name']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_name', the character length must be smaller than or equal to 255.";
        }

        $allowedValues = $this->getPersonIdTypeAllowableValues();
        if (!is_null($this->container['person_id_type']) && !in_array($this->container['person_id_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'person_id_type', must be one of '%s'",
                $this->container['person_id_type'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['person_id_number']) && (mb_strlen($this->container['person_id_number']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_id_number', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['person_birth_name']) && (mb_strlen($this->container['person_birth_name']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_birth_name', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['person_birth_place']) && (mb_strlen($this->container['person_birth_place']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_birth_place', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['person_mother_name']) && (mb_strlen($this->container['person_mother_name']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_mother_name', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['person_nationality']) && (mb_strlen($this->container['person_nationality']) > 2)) {
            $invalidProperties[] = "invalid value for 'person_nationality', the character length must be smaller than or equal to 2.";
        }

        if (!is_null($this->container['person_nationality']) && (mb_strlen($this->container['person_nationality']) < 2)) {
            $invalidProperties[] = "invalid value for 'person_nationality', the character length must be bigger than or equal to 2.";
        }

        if (!is_null($this->container['person_nationality2']) && (mb_strlen($this->container['person_nationality2']) > 2)) {
            $invalidProperties[] = "invalid value for 'person_nationality2', the character length must be smaller than or equal to 2.";
        }

        if (!is_null($this->container['person_nationality2']) && (mb_strlen($this->container['person_nationality2']) < 2)) {
            $invalidProperties[] = "invalid value for 'person_nationality2', the character length must be bigger than or equal to 2.";
        }

        if (!is_null($this->container['person_country']) && (mb_strlen($this->container['person_country']) > 2)) {
            $invalidProperties[] = "invalid value for 'person_country', the character length must be smaller than or equal to 2.";
        }

        if (!is_null($this->container['person_country']) && (mb_strlen($this->container['person_country']) < 2)) {
            $invalidProperties[] = "invalid value for 'person_country', the character length must be bigger than or equal to 2.";
        }

        if (!is_null($this->container['person_address']) && (mb_strlen($this->container['person_address']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_address', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['person_ownership_extent']) && (mb_strlen($this->container['person_ownership_extent']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_ownership_extent', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['person_ownership_type']) && (mb_strlen($this->container['person_ownership_type']) > 255)) {
            $invalidProperties[] = "invalid value for 'person_ownership_type', the character length must be smaller than or equal to 255.";
        }

        $allowedValues = $this->getPersonPepByAllowableValues();
        if (!is_null($this->container['person_pep_by']) && !in_array($this->container['person_pep_by'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'person_pep_by', must be one of '%s'",
                $this->container['person_pep_by'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getPersonPepTypeAllowableValues();
        if (!is_null($this->container['person_pep_type']) && !in_array($this->container['person_pep_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'person_pep_type', must be one of '%s'",
                $this->container['person_pep_type'],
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
     * Gets person_id
     *
     * @return string|null
     */
    public function getPersonId()
    {
        return $this->container['person_id'];
    }

    /**
     * Sets person_id
     *
     * @param  string|null  $person_id  Személy azonosítója
     *
     * @return self
     */
    public function setPersonId($person_id)
    {
        if (is_null($person_id)) {
            throw new \InvalidArgumentException('non-nullable person_id cannot be null');
        }
        $this->container['person_id'] = $person_id;

        return $this;
    }

    /**
     * Gets partner_id
     *
     * @return string|null
     */
    public function getPartnerId()
    {
        return $this->container['partner_id'];
    }

    /**
     * Sets partner_id
     *
     * @param  string|null  $partner_id  Ügyfél azonosítója
     *
     * @return self
     */
    public function setPartnerId($partner_id)
    {
        if (is_null($partner_id)) {
            throw new \InvalidArgumentException('non-nullable partner_id cannot be null');
        }
        $this->container['partner_id'] = $partner_id;

        return $this;
    }

    /**
     * Gets person_type
     *
     * @return string|null
     */
    public function getPersonType()
    {
        return $this->container['person_type'];
    }

    /**
     * Sets person_type
     *
     * @param  string|null  $person_type  Személy típusa (meghatalmazott / képviselő / tulajdonos / tényleges tulajdonos)
     *
     * @return self
     */
    public function setPersonType($person_type)
    {
        if (is_null($person_type)) {
            throw new \InvalidArgumentException('non-nullable person_type cannot be null');
        }
        $allowedValues = $this->getPersonTypeAllowableValues();
        if (!in_array($person_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'person_type', must be one of '%s'",
                    $person_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['person_type'] = $person_type;

        return $this;
    }

    /**
     * Gets person_name
     *
     * @return string|null
     */
    public function getPersonName()
    {
        return $this->container['person_name'];
    }

    /**
     * Sets person_name
     *
     * @param  string|null  $person_name  Személy neve
     *
     * @return self
     */
    public function setPersonName($person_name)
    {
        if (is_null($person_name)) {
            throw new \InvalidArgumentException('non-nullable person_name cannot be null');
        }
        if ((mb_strlen($person_name) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_name when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_name'] = $person_name;

        return $this;
    }

    /**
     * Gets person_id_type
     *
     * @return string|null
     */
    public function getPersonIdType()
    {
        return $this->container['person_id_type'];
    }

    /**
     * Sets person_id_type
     *
     * @param  string|null  $person_id_type  Azonosító okmány típusa. (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPersonIdType($person_id_type)
    {
        if (is_null($person_id_type)) {
            throw new \InvalidArgumentException('non-nullable person_id_type cannot be null');
        }
        $allowedValues = $this->getPersonIdTypeAllowableValues();
        if (!in_array($person_id_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'person_id_type', must be one of '%s'",
                    $person_id_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['person_id_type'] = $person_id_type;

        return $this;
    }

    /**
     * Gets person_id_number
     *
     * @return string|null
     */
    public function getPersonIdNumber()
    {
        return $this->container['person_id_number'];
    }

    /**
     * Sets person_id_number
     *
     * @param  string|null  $person_id_number  Azonosító okmány száma (képviselő/meghatalmazott és tulajdonos esetén)
     *
     * @return self
     */
    public function setPersonIdNumber($person_id_number)
    {
        if (is_null($person_id_number)) {
            throw new \InvalidArgumentException('non-nullable person_id_number cannot be null');
        }
        if ((mb_strlen($person_id_number) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_id_number when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_id_number'] = $person_id_number;

        return $this;
    }

    /**
     * Gets person_id_expiration
     *
     * @return string|null
     */
    public function getPersonIdExpiration()
    {
        return $this->container['person_id_expiration'];
    }

    /**
     * Sets person_id_expiration
     *
     * @param  string|null  $person_id_expiration  Azonosító okmány lejárati dátuma (képviselő/meghatalmazott és tulajdonos esetén)
     *
     * @return self
     */
    public function setPersonIdExpiration($person_id_expiration)
    {
        if (is_null($person_id_expiration)) {
            throw new \InvalidArgumentException('non-nullable person_id_expiration cannot be null');
        }
        $this->container['person_id_expiration'] = $person_id_expiration;

        return $this;
    }

    /**
     * Gets person_birth_name
     *
     * @return string|null
     */
    public function getPersonBirthName()
    {
        return $this->container['person_birth_name'];
    }

    /**
     * Sets person_birth_name
     *
     * @param  string|null  $person_birth_name  Születési név
     *
     * @return self
     */
    public function setPersonBirthName($person_birth_name)
    {
        if (is_null($person_birth_name)) {
            throw new \InvalidArgumentException('non-nullable person_birth_name cannot be null');
        }
        if ((mb_strlen($person_birth_name) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_birth_name when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_birth_name'] = $person_birth_name;

        return $this;
    }

    /**
     * Gets person_birth_place
     *
     * @return string|null
     */
    public function getPersonBirthPlace()
    {
        return $this->container['person_birth_place'];
    }

    /**
     * Sets person_birth_place
     *
     * @param  string|null  $person_birth_place  Születési hely
     *
     * @return self
     */
    public function setPersonBirthPlace($person_birth_place)
    {
        if (is_null($person_birth_place)) {
            throw new \InvalidArgumentException('non-nullable person_birth_place cannot be null');
        }
        if ((mb_strlen($person_birth_place) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_birth_place when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_birth_place'] = $person_birth_place;

        return $this;
    }

    /**
     * Gets person_birth_date
     *
     * @return \DateTime|null
     */
    public function getPersonBirthDate()
    {
        return $this->container['person_birth_date'];
    }

    /**
     * Sets person_birth_date
     *
     * @param  \DateTime|null  $person_birth_date  Születési idő
     *
     * @return self
     */
    public function setPersonBirthDate($person_birth_date)
    {
        if (is_null($person_birth_date)) {
            throw new \InvalidArgumentException('non-nullable person_birth_date cannot be null');
        }
        $this->container['person_birth_date'] = $person_birth_date;

        return $this;
    }

    /**
     * Gets person_mother_name
     *
     * @return string|null
     */
    public function getPersonMotherName()
    {
        return $this->container['person_mother_name'];
    }

    /**
     * Sets person_mother_name
     *
     * @param  string|null  $person_mother_name  Anyja neve (képviselő/meghatalmazott és tulajdonos esetén)
     *
     * @return self
     */
    public function setPersonMotherName($person_mother_name)
    {
        if (is_null($person_mother_name)) {
            throw new \InvalidArgumentException('non-nullable person_mother_name cannot be null');
        }
        if ((mb_strlen($person_mother_name) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_mother_name when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_mother_name'] = $person_mother_name;

        return $this;
    }

    /**
     * Gets person_nationality
     *
     * @return string|null
     */
    public function getPersonNationality()
    {
        return $this->container['person_nationality'];
    }

    /**
     * Sets person_nationality
     *
     * @param  string|null  $person_nationality  Nemzetiség, 2 betűs országkód
     *
     * @return self
     */
    public function setPersonNationality($person_nationality)
    {
        if (is_null($person_nationality)) {
            throw new \InvalidArgumentException('non-nullable person_nationality cannot be null');
        }
        if ((mb_strlen($person_nationality) > 2)) {
            throw new \InvalidArgumentException('invalid length for $person_nationality when calling Person., must be smaller than or equal to 2.');
        }
        if ((mb_strlen($person_nationality) < 2)) {
            throw new \InvalidArgumentException('invalid length for $person_nationality when calling Person., must be bigger than or equal to 2.');
        }

        $this->container['person_nationality'] = $person_nationality;

        return $this;
    }

    /**
     * Gets person_nationality2
     *
     * @return string|null
     */
    public function getPersonNationality2()
    {
        return $this->container['person_nationality2'];
    }

    /**
     * Sets person_nationality2
     *
     * @param  string|null  $person_nationality2  Nemzetiség - kettős állampolgárság esetén, 2 betűs országkód
     *
     * @return self
     */
    public function setPersonNationality2($person_nationality2)
    {
        if (is_null($person_nationality2)) {
            throw new \InvalidArgumentException('non-nullable person_nationality2 cannot be null');
        }
        if ((mb_strlen($person_nationality2) > 2)) {
            throw new \InvalidArgumentException('invalid length for $person_nationality2 when calling Person., must be smaller than or equal to 2.');
        }
        if ((mb_strlen($person_nationality2) < 2)) {
            throw new \InvalidArgumentException('invalid length for $person_nationality2 when calling Person., must be bigger than or equal to 2.');
        }

        $this->container['person_nationality2'] = $person_nationality2;

        return $this;
    }

    /**
     * Gets person_country
     *
     * @return string|null
     */
    public function getPersonCountry()
    {
        return $this->container['person_country'];
    }

    /**
     * Sets person_country
     *
     * @param  string|null  $person_country  Lakcím ország, 2 betűs országkód
     *
     * @return self
     */
    public function setPersonCountry($person_country)
    {
        if (is_null($person_country)) {
            throw new \InvalidArgumentException('non-nullable person_country cannot be null');
        }
        if ((mb_strlen($person_country) > 2)) {
            throw new \InvalidArgumentException('invalid length for $person_country when calling Person., must be smaller than or equal to 2.');
        }
        if ((mb_strlen($person_country) < 2)) {
            throw new \InvalidArgumentException('invalid length for $person_country when calling Person., must be bigger than or equal to 2.');
        }

        $this->container['person_country'] = $person_country;

        return $this;
    }

    /**
     * Gets person_address
     *
     * @return string|null
     */
    public function getPersonAddress()
    {
        return $this->container['person_address'];
    }

    /**
     * Sets person_address
     *
     * @param  string|null  $person_address  Lakcím további része
     *
     * @return self
     */
    public function setPersonAddress($person_address)
    {
        if (is_null($person_address)) {
            throw new \InvalidArgumentException('non-nullable person_address cannot be null');
        }
        if ((mb_strlen($person_address) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_address when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_address'] = $person_address;

        return $this;
    }

    /**
     * Gets person_ownership_extent
     *
     * @return string|null
     */
    public function getPersonOwnershipExtent()
    {
        return $this->container['person_ownership_extent'];
    }

    /**
     * Sets person_ownership_extent
     *
     * @param  string|null  $person_ownership_extent  Tulajdoni hányad (tényleges tulajdonos esetén)
     *
     * @return self
     */
    public function setPersonOwnershipExtent($person_ownership_extent)
    {
        if (is_null($person_ownership_extent)) {
            throw new \InvalidArgumentException('non-nullable person_ownership_extent cannot be null');
        }
        if ((mb_strlen($person_ownership_extent) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_ownership_extent when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_ownership_extent'] = $person_ownership_extent;

        return $this;
    }

    /**
     * Gets person_ownership_type
     *
     * @return string|null
     */
    public function getPersonOwnershipType()
    {
        return $this->container['person_ownership_type'];
    }

    /**
     * Sets person_ownership_type
     *
     * @param  string|null  $person_ownership_type  Tulajdonosi érdekeltség jellege (tényleges tulajdonos esetén)
     *
     * @return self
     */
    public function setPersonOwnershipType($person_ownership_type)
    {
        if (is_null($person_ownership_type)) {
            throw new \InvalidArgumentException('non-nullable person_ownership_type cannot be null');
        }
        if ((mb_strlen($person_ownership_type) > 255)) {
            throw new \InvalidArgumentException('invalid length for $person_ownership_type when calling Person., must be smaller than or equal to 255.');
        }

        $this->container['person_ownership_type'] = $person_ownership_type;

        return $this;
    }

    /**
     * Gets person_pep
     *
     * @return bool|null
     */
    public function getPersonPep()
    {
        return $this->container['person_pep'];
    }

    /**
     * Sets person_pep
     *
     * @param  bool|null  $person_pep  Kiemelt közszereplő (tényleges tulajdonos esetén)
     *
     * @return self
     */
    public function setPersonPep($person_pep)
    {
        if (is_null($person_pep)) {
            throw new \InvalidArgumentException('non-nullable person_pep cannot be null');
        }
        $this->container['person_pep'] = $person_pep;

        return $this;
    }

    /**
     * Gets person_pep_by
     *
     * @return string|null
     */
    public function getPersonPepBy()
    {
        return $this->container['person_pep_by'];
    }

    /**
     * Sets person_pep_by
     *
     * @param  string|null  $person_pep_by  Kiemelt közszereplő kapcsolati típusa (tényleges tulajdonos esetén). IN_PERSON = Kiemelt közszereplő, RELATIVE = Kiemelt közszereplő közeli hozzátartozója, élettársa, FRIEND = Kiemelt közszereplővel közeli kapcsolatban álló személy
     *
     * @return self
     */
    public function setPersonPepBy($person_pep_by)
    {
        if (is_null($person_pep_by)) {
            throw new \InvalidArgumentException('non-nullable person_pep_by cannot be null');
        }
        $allowedValues = $this->getPersonPepByAllowableValues();
        if (!in_array($person_pep_by, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'person_pep_by', must be one of '%s'",
                    $person_pep_by,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['person_pep_by'] = $person_pep_by;

        return $this;
    }

    /**
     * Gets person_pep_disable_check
     *
     * @return bool|null
     */
    public function getPersonPepDisableCheck()
    {
        return $this->container['person_pep_disable_check'];
    }

    /**
     * Sets person_pep_disable_check
     *
     * @param  bool|null  $person_pep_disable_check  Ne alkalmazzon automatikus magas besorolást ha kiemelt közszereplő a tényleges tulajdonos
     *
     * @return self
     */
    public function setPersonPepDisableCheck($person_pep_disable_check)
    {
        if (is_null($person_pep_disable_check)) {
            throw new \InvalidArgumentException('non-nullable person_pep_disable_check cannot be null');
        }
        $this->container['person_pep_disable_check'] = $person_pep_disable_check;

        return $this;
    }

    /**
     * Gets person_pep_type
     *
     * @return string|null
     */
    public function getPersonPepType()
    {
        return $this->container['person_pep_type'];
    }

    /**
     * Sets person_pep_type
     *
     * @param  string|null  $person_pep_type  Ha kiemelt közsszereplő - mely pont alapján? (tényleges tulajdonos esetén)  a) államfő, miniszterelnök, kormányfő, miniszter, miniszterhelyettes, államtitkár.  b) országgyűlési képviselő vagy hasonló jogalkotó szerv tagja, nemzetiségi szószóló.  c) politikai párt irányító szervének tagja, politikai párt vezető testületének tagja és tisztségviselője.  d) legfelsőbb bíróság, alkotmánybíróság és olyan magas rangú bírói testület tagja, melynek döntései ellen fellebbezésnek helye nincs, Alkotmánybíróság, ítélőtábla és Kúria tagja.  e) számvevőszék és a központi bank igazgatósági tagja, Állami Számvevőszék elnöke és alelnöke, a Monetáris tanács és a Pénzügyi Stabilitási Tanács tagja.  f) a nagykövet, az ügyvivő és a fegyveres erők magas rangú tisztviselője, rendvédelmi feladatokat ellátó szerv központi szervének vezetője és annak helyettese, valamint a Honvéd Vezérkar főnöke és a Honvéd vezérkar főnökének helyettesei.  g) többségi állami tulajdonú vállalatok igazgatási, irányító vagy felügyelő testületének tagja, a többségi állami tulajdonú vállalkozás ügyvezetője, irányítási vagy felügyeleti jogkörrel rendelkező vezető testületének tagja.  h) nemzetközi szervezet vezetője, vezető helyettese, vezető testületének tagja vagy ezzel egyenértékű feladatot ellátó személy.
     *
     * @return self
     */
    public function setPersonPepType($person_pep_type)
    {
        if (is_null($person_pep_type)) {
            throw new \InvalidArgumentException('non-nullable person_pep_type cannot be null');
        }
        $allowedValues = $this->getPersonPepTypeAllowableValues();
        if (!in_array($person_pep_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'person_pep_type', must be one of '%s'",
                    $person_pep_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['person_pep_type'] = $person_pep_type;

        return $this;
    }

    /**
     * Gets person_owner_company
     *
     * @return bool|null
     */
    public function getPersonOwnerCompany()
    {
        return $this->container['person_owner_company'];
    }

    /**
     * Sets person_owner_company
     *
     * @param  bool|null  $person_owner_company  Cég tulajdonos (tulajdonos esetén). Abban az esetben van megadva, ha az ügyfél cég tulajdonosa nem természetes személy, hanem egy (magyar vagy külföldi) gazdasági társaság.
     *
     * @return self
     */
    public function setPersonOwnerCompany($person_owner_company)
    {
        if (is_null($person_owner_company)) {
            throw new \InvalidArgumentException('non-nullable person_owner_company cannot be null');
        }
        $this->container['person_owner_company'] = $person_owner_company;

        return $this;
    }

    /**
     * Gets person_created_at
     *
     * @return string|null
     */
    public function getPersonCreatedAt()
    {
        return $this->container['person_created_at'];
    }

    /**
     * Sets person_created_at
     *
     * @param  string|null  $person_created_at  Személy létrehozásának ideje
     *
     * @return self
     */
    public function setPersonCreatedAt($person_created_at)
    {
        if (is_null($person_created_at)) {
            throw new \InvalidArgumentException('non-nullable person_created_at cannot be null');
        }
        $this->container['person_created_at'] = $person_created_at;

        return $this;
    }

    /**
     * Gets person_updated_at
     *
     * @return \DateTime|null
     */
    public function getPersonUpdatedAt()
    {
        return $this->container['person_updated_at'];
    }

    /**
     * Sets person_updated_at
     *
     * @param  \DateTime|null  $person_updated_at  Személy utolsó módosításának ideje
     *
     * @return self
     */
    public function setPersonUpdatedAt($person_updated_at)
    {
        if (is_null($person_updated_at)) {
            throw new \InvalidArgumentException('non-nullable person_updated_at cannot be null');
        }
        $this->container['person_updated_at'] = $person_updated_at;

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
