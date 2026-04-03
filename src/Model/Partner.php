<?php

namespace Omisai\Identigo\Model;

use ArrayAccess;
use Omisai\Identigo\Model\CompanyGroup;
use Omisai\Identigo\Model\Person;
use Omisai\Identigo\Model\Provider;
use Omisai\Identigo\ObjectSerializer;

/**
 * Partner Class Doc Comment
 *
 * @category Class
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements ArrayAccess<string, mixed>
 */
class Partner implements \JsonSerializable, ArrayAccess, ModelInterface
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'Partner';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'partner_id' => 'string',
        'partner_type' => 'string',
        'partner_status' => 'string',
        'contract_start_date' => '\DateTime',
        'contract_end_date' => '\DateTime',
        'partner_name' => 'string',
        'partner_tax_id' => 'string',
        'foreign_owner' => 'bool',
        'partner_id_type' => 'string',
        'partner_id_number' => 'string',
        'partner_id_expiration' => 'string',
        'partner_birth_name' => 'string',
        'partner_birth_place' => 'string',
        'partner_birth_date' => '\DateTime',
        'partner_mother_name' => 'string',
        'partner_nationality' => 'string',
        'partner_nationality2' => 'string',
        'partner_country' => 'string',
        'partner_address' => 'string',
        'partner_pep' => 'bool',
        'partner_pep_by' => 'string',
        'partner_pep_disable_check' => 'bool',
        'partner_pep_type' => 'string',
        'partner_note' => 'string',
        'partner_risk_rate' => 'string',
        'partner_risk_rate_reason' => 'string',
        'partner_risk_rate_last_date' => '\DateTime',
        'partner_risk_rate_next_date' => '\DateTime',
        'ttny_check_result' => 'string',
        'ttny_check_date' => '\DateTime',
        'ttny_check_note' => 'string',
        'checksum' => 'string',
        'use_virtual_office' => 'bool',
        'trusteeship' => 'bool',
        'persons' => '\Omisai\Identigo\Model\Person[]',
        'providers' => '\Omisai\Identigo\Model\Provider[]',
        'company_groups' => '\Omisai\Identigo\Model\CompanyGroup[]',
        'partner_created_at' => 'string',
        'partner_updated_at' => '\DateTime',
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'partner_id' => 'uuid',
        'partner_type' => null,
        'partner_status' => null,
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'partner_name' => null,
        'partner_tax_id' => null,
        'foreign_owner' => null,
        'partner_id_type' => null,
        'partner_id_number' => null,
        'partner_id_expiration' => null,
        'partner_birth_name' => null,
        'partner_birth_place' => null,
        'partner_birth_date' => 'date',
        'partner_mother_name' => null,
        'partner_nationality' => null,
        'partner_nationality2' => null,
        'partner_country' => null,
        'partner_address' => null,
        'partner_pep' => null,
        'partner_pep_by' => null,
        'partner_pep_disable_check' => null,
        'partner_pep_type' => null,
        'partner_note' => null,
        'partner_risk_rate' => null,
        'partner_risk_rate_reason' => null,
        'partner_risk_rate_last_date' => 'date',
        'partner_risk_rate_next_date' => 'date',
        'ttny_check_result' => null,
        'ttny_check_date' => 'date',
        'ttny_check_note' => null,
        'checksum' => null,
        'use_virtual_office' => null,
        'trusteeship' => null,
        'persons' => null,
        'providers' => null,
        'company_groups' => null,
        'partner_created_at' => null,
        'partner_updated_at' => 'date',
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var bool[]
     */
    protected static array $openAPINullables = [
        'partner_id' => false,
        'partner_type' => false,
        'partner_status' => false,
        'contract_start_date' => false,
        'contract_end_date' => false,
        'partner_name' => false,
        'partner_tax_id' => false,
        'foreign_owner' => false,
        'partner_id_type' => false,
        'partner_id_number' => false,
        'partner_id_expiration' => false,
        'partner_birth_name' => false,
        'partner_birth_place' => false,
        'partner_birth_date' => false,
        'partner_mother_name' => false,
        'partner_nationality' => false,
        'partner_nationality2' => false,
        'partner_country' => false,
        'partner_address' => false,
        'partner_pep' => false,
        'partner_pep_by' => false,
        'partner_pep_disable_check' => false,
        'partner_pep_type' => false,
        'partner_note' => false,
        'partner_risk_rate' => false,
        'partner_risk_rate_reason' => false,
        'partner_risk_rate_last_date' => false,
        'partner_risk_rate_next_date' => false,
        'ttny_check_result' => false,
        'ttny_check_date' => false,
        'ttny_check_note' => false,
        'checksum' => false,
        'use_virtual_office' => false,
        'trusteeship' => false,
        'persons' => false,
        'providers' => false,
        'company_groups' => false,
        'partner_created_at' => false,
        'partner_updated_at' => false,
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
        'partner_id' => 'partner_id',
        'partner_type' => 'partner_type',
        'partner_status' => 'partner_status',
        'contract_start_date' => 'contract_start_date',
        'contract_end_date' => 'contract_end_date',
        'partner_name' => 'partner_name',
        'partner_tax_id' => 'partner_tax_id',
        'foreign_owner' => 'foreign_owner',
        'partner_id_type' => 'partner_id_type',
        'partner_id_number' => 'partner_id_number',
        'partner_id_expiration' => 'partner_id_expiration',
        'partner_birth_name' => 'partner_birth_name',
        'partner_birth_place' => 'partner_birth_place',
        'partner_birth_date' => 'partner_birth_date',
        'partner_mother_name' => 'partner_mother_name',
        'partner_nationality' => 'partner_nationality',
        'partner_nationality2' => 'partner_nationality2',
        'partner_country' => 'partner_country',
        'partner_address' => 'partner_address',
        'partner_pep' => 'partner_pep',
        'partner_pep_by' => 'partner_pep_by',
        'partner_pep_disable_check' => 'partner_pep_disable_check',
        'partner_pep_type' => 'partner_pep_type',
        'partner_note' => 'partner_note',
        'partner_risk_rate' => 'partner_risk_rate',
        'partner_risk_rate_reason' => 'partner_risk_rate_reason',
        'partner_risk_rate_last_date' => 'partner_risk_rate_last_date',
        'partner_risk_rate_next_date' => 'partner_risk_rate_next_date',
        'ttny_check_result' => 'ttny_check_result',
        'ttny_check_date' => 'ttny_check_date',
        'ttny_check_note' => 'ttny_check_note',
        'checksum' => 'checksum',
        'use_virtual_office' => 'use_virtual_office',
        'trusteeship' => 'trusteeship',
        'persons' => 'persons',
        'providers' => 'providers',
        'company_groups' => 'company_groups',
        'partner_created_at' => 'partner_created_at',
        'partner_updated_at' => 'partner_updated_at',
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'partner_id' => 'setPartnerId',
        'partner_type' => 'setPartnerType',
        'partner_status' => 'setPartnerStatus',
        'contract_start_date' => 'setContractStartDate',
        'contract_end_date' => 'setContractEndDate',
        'partner_name' => 'setPartnerName',
        'partner_tax_id' => 'setPartnerTaxId',
        'foreign_owner' => 'setForeignOwner',
        'partner_id_type' => 'setPartnerIdType',
        'partner_id_number' => 'setPartnerIdNumber',
        'partner_id_expiration' => 'setPartnerIdExpiration',
        'partner_birth_name' => 'setPartnerBirthName',
        'partner_birth_place' => 'setPartnerBirthPlace',
        'partner_birth_date' => 'setPartnerBirthDate',
        'partner_mother_name' => 'setPartnerMotherName',
        'partner_nationality' => 'setPartnerNationality',
        'partner_nationality2' => 'setPartnerNationality2',
        'partner_country' => 'setPartnerCountry',
        'partner_address' => 'setPartnerAddress',
        'partner_pep' => 'setPartnerPep',
        'partner_pep_by' => 'setPartnerPepBy',
        'partner_pep_disable_check' => 'setPartnerPepDisableCheck',
        'partner_pep_type' => 'setPartnerPepType',
        'partner_note' => 'setPartnerNote',
        'partner_risk_rate' => 'setPartnerRiskRate',
        'partner_risk_rate_reason' => 'setPartnerRiskRateReason',
        'partner_risk_rate_last_date' => 'setPartnerRiskRateLastDate',
        'partner_risk_rate_next_date' => 'setPartnerRiskRateNextDate',
        'ttny_check_result' => 'setTtnyCheckResult',
        'ttny_check_date' => 'setTtnyCheckDate',
        'ttny_check_note' => 'setTtnyCheckNote',
        'checksum' => 'setChecksum',
        'use_virtual_office' => 'setUseVirtualOffice',
        'trusteeship' => 'setTrusteeship',
        'persons' => 'setPersons',
        'providers' => 'setProviders',
        'company_groups' => 'setCompanyGroups',
        'partner_created_at' => 'setPartnerCreatedAt',
        'partner_updated_at' => 'setPartnerUpdatedAt',
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'partner_id' => 'getPartnerId',
        'partner_type' => 'getPartnerType',
        'partner_status' => 'getPartnerStatus',
        'contract_start_date' => 'getContractStartDate',
        'contract_end_date' => 'getContractEndDate',
        'partner_name' => 'getPartnerName',
        'partner_tax_id' => 'getPartnerTaxId',
        'foreign_owner' => 'getForeignOwner',
        'partner_id_type' => 'getPartnerIdType',
        'partner_id_number' => 'getPartnerIdNumber',
        'partner_id_expiration' => 'getPartnerIdExpiration',
        'partner_birth_name' => 'getPartnerBirthName',
        'partner_birth_place' => 'getPartnerBirthPlace',
        'partner_birth_date' => 'getPartnerBirthDate',
        'partner_mother_name' => 'getPartnerMotherName',
        'partner_nationality' => 'getPartnerNationality',
        'partner_nationality2' => 'getPartnerNationality2',
        'partner_country' => 'getPartnerCountry',
        'partner_address' => 'getPartnerAddress',
        'partner_pep' => 'getPartnerPep',
        'partner_pep_by' => 'getPartnerPepBy',
        'partner_pep_disable_check' => 'getPartnerPepDisableCheck',
        'partner_pep_type' => 'getPartnerPepType',
        'partner_note' => 'getPartnerNote',
        'partner_risk_rate' => 'getPartnerRiskRate',
        'partner_risk_rate_reason' => 'getPartnerRiskRateReason',
        'partner_risk_rate_last_date' => 'getPartnerRiskRateLastDate',
        'partner_risk_rate_next_date' => 'getPartnerRiskRateNextDate',
        'ttny_check_result' => 'getTtnyCheckResult',
        'ttny_check_date' => 'getTtnyCheckDate',
        'ttny_check_note' => 'getTtnyCheckNote',
        'checksum' => 'getChecksum',
        'use_virtual_office' => 'getUseVirtualOffice',
        'trusteeship' => 'getTrusteeship',
        'persons' => 'getPersons',
        'providers' => 'getProviders',
        'company_groups' => 'getCompanyGroups',
        'partner_created_at' => 'getPartnerCreatedAt',
        'partner_updated_at' => 'getPartnerUpdatedAt',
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

    public const PARTNER_TYPE_TAX = 'TAX';

    public const PARTNER_TYPE_NOTAX = 'NOTAX';

    public const PARTNER_STATUS_ACTIVE = 'ACTIVE';

    public const PARTNER_STATUS_INACTIVE = 'INACTIVE';

    public const PARTNER_ID_TYPE_SZEMELYI_IGAZOLVANY = 'SZEMELYI_IGAZOLVANY';

    public const PARTNER_ID_TYPE_JOGOSITVANY = 'JOGOSITVANY';

    public const PARTNER_ID_TYPE_UTLEVEL = 'UTLEVEL';

    public const PARTNER_ID_TYPE_KULFOLDI_OKMANY = 'KULFOLDI_OKMANY';

    public const PARTNER_ID_TYPE_EGYEB = 'EGYEB';

    public const PARTNER_PEP_BY_IN_PERSON = 'IN_PERSON';

    public const PARTNER_PEP_BY_RELATIVE = 'RELATIVE';

    public const PARTNER_PEP_BY_FRIEND = 'FRIEND';

    public const PARTNER_PEP_TYPE_A = 'A';

    public const PARTNER_PEP_TYPE_B = 'B';

    public const PARTNER_PEP_TYPE_C = 'C';

    public const PARTNER_PEP_TYPE_D = 'D';

    public const PARTNER_PEP_TYPE_E = 'E';

    public const PARTNER_PEP_TYPE_F = 'F';

    public const PARTNER_PEP_TYPE_G = 'G';

    public const PARTNER_PEP_TYPE_H = 'H';

    public const PARTNER_RISK_RATE_LOW = 'LOW';

    public const PARTNER_RISK_RATE_BASIC = 'BASIC';

    public const PARTNER_RISK_RATE_HIGH = 'HIGH';

    public const PARTNER_RISK_RATE_NO_NEED = 'NO_NEED';

    public const TTNY_CHECK_RESULT_MATCH = 'MATCH';

    public const TTNY_CHECK_RESULT_DIFFER = 'DIFFER';

    public const TTNY_CHECK_RESULT_NO_NEED = 'NO_NEED';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPartnerTypeAllowableValues()
    {
        return [
            self::PARTNER_TYPE_TAX,
            self::PARTNER_TYPE_NOTAX,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPartnerStatusAllowableValues()
    {
        return [
            self::PARTNER_STATUS_ACTIVE,
            self::PARTNER_STATUS_INACTIVE,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPartnerIdTypeAllowableValues()
    {
        return [
            self::PARTNER_ID_TYPE_SZEMELYI_IGAZOLVANY,
            self::PARTNER_ID_TYPE_JOGOSITVANY,
            self::PARTNER_ID_TYPE_UTLEVEL,
            self::PARTNER_ID_TYPE_KULFOLDI_OKMANY,
            self::PARTNER_ID_TYPE_EGYEB,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPartnerPepByAllowableValues()
    {
        return [
            self::PARTNER_PEP_BY_IN_PERSON,
            self::PARTNER_PEP_BY_RELATIVE,
            self::PARTNER_PEP_BY_FRIEND,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getPartnerPepTypeAllowableValues()
    {
        return [
            self::PARTNER_PEP_TYPE_A,
            self::PARTNER_PEP_TYPE_B,
            self::PARTNER_PEP_TYPE_C,
            self::PARTNER_PEP_TYPE_D,
            self::PARTNER_PEP_TYPE_E,
            self::PARTNER_PEP_TYPE_F,
            self::PARTNER_PEP_TYPE_G,
            self::PARTNER_PEP_TYPE_H,
        ];
    }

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
        $this->setIfExists('partner_id', $data ?? [], null);
        $this->setIfExists('partner_type', $data ?? [], null);
        $this->setIfExists('partner_status', $data ?? [], null);
        $this->setIfExists('contract_start_date', $data ?? [], null);
        $this->setIfExists('contract_end_date', $data ?? [], null);
        $this->setIfExists('partner_name', $data ?? [], null);
        $this->setIfExists('partner_tax_id', $data ?? [], null);
        $this->setIfExists('foreign_owner', $data ?? [], null);
        $this->setIfExists('partner_id_type', $data ?? [], null);
        $this->setIfExists('partner_id_number', $data ?? [], null);
        $this->setIfExists('partner_id_expiration', $data ?? [], null);
        $this->setIfExists('partner_birth_name', $data ?? [], null);
        $this->setIfExists('partner_birth_place', $data ?? [], null);
        $this->setIfExists('partner_birth_date', $data ?? [], null);
        $this->setIfExists('partner_mother_name', $data ?? [], null);
        $this->setIfExists('partner_nationality', $data ?? [], null);
        $this->setIfExists('partner_nationality2', $data ?? [], null);
        $this->setIfExists('partner_country', $data ?? [], null);
        $this->setIfExists('partner_address', $data ?? [], null);
        $this->setIfExists('partner_pep', $data ?? [], null);
        $this->setIfExists('partner_pep_by', $data ?? [], null);
        $this->setIfExists('partner_pep_disable_check', $data ?? [], null);
        $this->setIfExists('partner_pep_type', $data ?? [], null);
        $this->setIfExists('partner_note', $data ?? [], null);
        $this->setIfExists('partner_risk_rate', $data ?? [], null);
        $this->setIfExists('partner_risk_rate_reason', $data ?? [], null);
        $this->setIfExists('partner_risk_rate_last_date', $data ?? [], null);
        $this->setIfExists('partner_risk_rate_next_date', $data ?? [], null);
        $this->setIfExists('ttny_check_result', $data ?? [], null);
        $this->setIfExists('ttny_check_date', $data ?? [], null);
        $this->setIfExists('ttny_check_note', $data ?? [], null);
        $this->setIfExists('checksum', $data ?? [], null);
        $this->setIfExists('use_virtual_office', $data ?? [], null);
        $this->setIfExists('trusteeship', $data ?? [], null);
        $this->setIfExists('persons', $data ?? [], null);
        $this->setIfExists('providers', $data ?? [], null);
        $this->setIfExists('company_groups', $data ?? [], null);
        $this->setIfExists('partner_created_at', $data ?? [], null);
        $this->setIfExists('partner_updated_at', $data ?? [], null);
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

        $allowedValues = $this->getPartnerTypeAllowableValues();
        if (!is_null($this->container['partner_type']) && !in_array($this->container['partner_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'partner_type', must be one of '%s'",
                $this->container['partner_type'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getPartnerStatusAllowableValues();
        if (!is_null($this->container['partner_status']) && !in_array($this->container['partner_status'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'partner_status', must be one of '%s'",
                $this->container['partner_status'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['partner_name']) && (mb_strlen($this->container['partner_name']) > 255)) {
            $invalidProperties[] = "invalid value for 'partner_name', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['partner_tax_id']) && (mb_strlen($this->container['partner_tax_id']) > 13)) {
            $invalidProperties[] = "invalid value for 'partner_tax_id', the character length must be smaller than or equal to 13.";
        }

        $allowedValues = $this->getPartnerIdTypeAllowableValues();
        if (!is_null($this->container['partner_id_type']) && !in_array($this->container['partner_id_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'partner_id_type', must be one of '%s'",
                $this->container['partner_id_type'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['partner_id_number']) && (mb_strlen($this->container['partner_id_number']) > 255)) {
            $invalidProperties[] = "invalid value for 'partner_id_number', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['partner_birth_name']) && (mb_strlen($this->container['partner_birth_name']) > 255)) {
            $invalidProperties[] = "invalid value for 'partner_birth_name', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['partner_birth_place']) && (mb_strlen($this->container['partner_birth_place']) > 255)) {
            $invalidProperties[] = "invalid value for 'partner_birth_place', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['partner_mother_name']) && (mb_strlen($this->container['partner_mother_name']) > 255)) {
            $invalidProperties[] = "invalid value for 'partner_mother_name', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['partner_nationality']) && (mb_strlen($this->container['partner_nationality']) > 2)) {
            $invalidProperties[] = "invalid value for 'partner_nationality', the character length must be smaller than or equal to 2.";
        }

        if (!is_null($this->container['partner_nationality']) && (mb_strlen($this->container['partner_nationality']) < 2)) {
            $invalidProperties[] = "invalid value for 'partner_nationality', the character length must be bigger than or equal to 2.";
        }

        if (!is_null($this->container['partner_nationality2']) && (mb_strlen($this->container['partner_nationality2']) > 2)) {
            $invalidProperties[] = "invalid value for 'partner_nationality2', the character length must be smaller than or equal to 2.";
        }

        if (!is_null($this->container['partner_nationality2']) && (mb_strlen($this->container['partner_nationality2']) < 2)) {
            $invalidProperties[] = "invalid value for 'partner_nationality2', the character length must be bigger than or equal to 2.";
        }

        if (!is_null($this->container['partner_country']) && (mb_strlen($this->container['partner_country']) > 2)) {
            $invalidProperties[] = "invalid value for 'partner_country', the character length must be smaller than or equal to 2.";
        }

        if (!is_null($this->container['partner_country']) && (mb_strlen($this->container['partner_country']) < 2)) {
            $invalidProperties[] = "invalid value for 'partner_country', the character length must be bigger than or equal to 2.";
        }

        if (!is_null($this->container['partner_address']) && (mb_strlen($this->container['partner_address']) > 255)) {
            $invalidProperties[] = "invalid value for 'partner_address', the character length must be smaller than or equal to 255.";
        }

        $allowedValues = $this->getPartnerPepByAllowableValues();
        if (!is_null($this->container['partner_pep_by']) && !in_array($this->container['partner_pep_by'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'partner_pep_by', must be one of '%s'",
                $this->container['partner_pep_by'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getPartnerPepTypeAllowableValues();
        if (!is_null($this->container['partner_pep_type']) && !in_array($this->container['partner_pep_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'partner_pep_type', must be one of '%s'",
                $this->container['partner_pep_type'],
                implode("', '", $allowedValues)
            );
        }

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
     * @param  string|null  $partner_id  Ügyfél azonosító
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
     * Gets partner_type
     *
     * @return string|null
     */
    public function getPartnerType()
    {
        return $this->container['partner_type'];
    }

    /**
     * Sets partner_type
     *
     * @param  string|null  $partner_type  Adószámos ügyél (cégek, egyéni vállalkozások, adószámos magánszemélyek, egyéb szervezetek), vagy Adószám nélküli ügyfél (természetes személyek)
     *
     * @return self
     */
    public function setPartnerType($partner_type)
    {
        if (is_null($partner_type)) {
            throw new \InvalidArgumentException('non-nullable partner_type cannot be null');
        }
        $allowedValues = $this->getPartnerTypeAllowableValues();
        if (!in_array($partner_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'partner_type', must be one of '%s'",
                    $partner_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['partner_type'] = $partner_type;

        return $this;
    }

    /**
     * Gets partner_status
     *
     * @return string|null
     */
    public function getPartnerStatus()
    {
        return $this->container['partner_status'];
    }

    /**
     * Sets partner_status
     *
     * @param  string|null  $partner_status  Szerződés jellege / státusza
     *
     * @return self
     */
    public function setPartnerStatus($partner_status)
    {
        if (is_null($partner_status)) {
            throw new \InvalidArgumentException('non-nullable partner_status cannot be null');
        }
        $allowedValues = $this->getPartnerStatusAllowableValues();
        if (!in_array($partner_status, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'partner_status', must be one of '%s'",
                    $partner_status,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['partner_status'] = $partner_status;

        return $this;
    }

    /**
     * Gets contract_start_date
     *
     * @return \DateTime|null
     */
    public function getContractStartDate()
    {
        return $this->container['contract_start_date'];
    }

    /**
     * Sets contract_start_date
     *
     * @param  \DateTime|null  $contract_start_date  Szerződéskötés dátuma
     *
     * @return self
     */
    public function setContractStartDate($contract_start_date)
    {
        if (is_null($contract_start_date)) {
            throw new \InvalidArgumentException('non-nullable contract_start_date cannot be null');
        }
        $this->container['contract_start_date'] = $contract_start_date;

        return $this;
    }

    /**
     * Gets contract_end_date
     *
     * @return \DateTime|null
     */
    public function getContractEndDate()
    {
        return $this->container['contract_end_date'];
    }

    /**
     * Sets contract_end_date
     *
     * @param  \DateTime|null  $contract_end_date  Üzleti kapcsolat megszűnésének időpontja
     *
     * @return self
     */
    public function setContractEndDate($contract_end_date)
    {
        if (is_null($contract_end_date)) {
            throw new \InvalidArgumentException('non-nullable contract_end_date cannot be null');
        }
        $this->container['contract_end_date'] = $contract_end_date;

        return $this;
    }

    /**
     * Gets partner_name
     *
     * @return string|null
     */
    public function getPartnerName()
    {
        return $this->container['partner_name'];
    }

    /**
     * Sets partner_name
     *
     * @param  string|null  $partner_name  Ügyfél neve
     *
     * @return self
     */
    public function setPartnerName($partner_name)
    {
        if (is_null($partner_name)) {
            throw new \InvalidArgumentException('non-nullable partner_name cannot be null');
        }
        if ((mb_strlen($partner_name) > 255)) {
            throw new \InvalidArgumentException('invalid length for $partner_name when calling Partner., must be smaller than or equal to 255.');
        }

        $this->container['partner_name'] = $partner_name;

        return $this;
    }

    /**
     * Gets partner_tax_id
     *
     * @return string|null
     */
    public function getPartnerTaxId()
    {
        return $this->container['partner_tax_id'];
    }

    /**
     * Sets partner_tax_id
     *
     * @param  string|null  $partner_tax_id  Adószám (csak adószámos ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerTaxId($partner_tax_id)
    {
        if (is_null($partner_tax_id)) {
            throw new \InvalidArgumentException('non-nullable partner_tax_id cannot be null');
        }
        if ((mb_strlen($partner_tax_id) > 13)) {
            throw new \InvalidArgumentException('invalid length for $partner_tax_id when calling Partner., must be smaller than or equal to 13.');
        }

        $this->container['partner_tax_id'] = $partner_tax_id;

        return $this;
    }

    /**
     * Gets foreign_owner
     *
     * @return bool|null
     */
    public function getForeignOwner()
    {
        return $this->container['foreign_owner'];
    }

    /**
     * Sets foreign_owner
     *
     * @param  bool|null  $foreign_owner  Külföldi érdekeltségű személy található az adószámos ügyfél tulajdonosai/tényleges tulajdonosai között. (csak adószámos ügyfél esetén)
     *
     * @return self
     */
    public function setForeignOwner($foreign_owner)
    {
        if (is_null($foreign_owner)) {
            throw new \InvalidArgumentException('non-nullable foreign_owner cannot be null');
        }
        $this->container['foreign_owner'] = $foreign_owner;

        return $this;
    }

    /**
     * Gets partner_id_type
     *
     * @return string|null
     */
    public function getPartnerIdType()
    {
        return $this->container['partner_id_type'];
    }

    /**
     * Sets partner_id_type
     *
     * @param  string|null  $partner_id_type  Azonosító okmány típusa. (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerIdType($partner_id_type)
    {
        if (is_null($partner_id_type)) {
            throw new \InvalidArgumentException('non-nullable partner_id_type cannot be null');
        }
        $allowedValues = $this->getPartnerIdTypeAllowableValues();
        if (!in_array($partner_id_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'partner_id_type', must be one of '%s'",
                    $partner_id_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['partner_id_type'] = $partner_id_type;

        return $this;
    }

    /**
     * Gets partner_id_number
     *
     * @return string|null
     */
    public function getPartnerIdNumber()
    {
        return $this->container['partner_id_number'];
    }

    /**
     * Sets partner_id_number
     *
     * @param  string|null  $partner_id_number  Azonosító okmány száma. (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerIdNumber($partner_id_number)
    {
        if (is_null($partner_id_number)) {
            throw new \InvalidArgumentException('non-nullable partner_id_number cannot be null');
        }
        if ((mb_strlen($partner_id_number) > 255)) {
            throw new \InvalidArgumentException('invalid length for $partner_id_number when calling Partner., must be smaller than or equal to 255.');
        }

        $this->container['partner_id_number'] = $partner_id_number;

        return $this;
    }

    /**
     * Gets partner_id_expiration
     *
     * @return string|null
     */
    public function getPartnerIdExpiration()
    {
        return $this->container['partner_id_expiration'];
    }

    /**
     * Sets partner_id_expiration
     *
     * @param  string|null  $partner_id_expiration  Azonosító okmány lejárati dátuma. (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerIdExpiration($partner_id_expiration)
    {
        if (is_null($partner_id_expiration)) {
            throw new \InvalidArgumentException('non-nullable partner_id_expiration cannot be null');
        }
        $this->container['partner_id_expiration'] = $partner_id_expiration;

        return $this;
    }

    /**
     * Gets partner_birth_name
     *
     * @return string|null
     */
    public function getPartnerBirthName()
    {
        return $this->container['partner_birth_name'];
    }

    /**
     * Sets partner_birth_name
     *
     * @param  string|null  $partner_birth_name  Születési név (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerBirthName($partner_birth_name)
    {
        if (is_null($partner_birth_name)) {
            throw new \InvalidArgumentException('non-nullable partner_birth_name cannot be null');
        }
        if ((mb_strlen($partner_birth_name) > 255)) {
            throw new \InvalidArgumentException('invalid length for $partner_birth_name when calling Partner., must be smaller than or equal to 255.');
        }

        $this->container['partner_birth_name'] = $partner_birth_name;

        return $this;
    }

    /**
     * Gets partner_birth_place
     *
     * @return string|null
     */
    public function getPartnerBirthPlace()
    {
        return $this->container['partner_birth_place'];
    }

    /**
     * Sets partner_birth_place
     *
     * @param  string|null  $partner_birth_place  Születési hely (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerBirthPlace($partner_birth_place)
    {
        if (is_null($partner_birth_place)) {
            throw new \InvalidArgumentException('non-nullable partner_birth_place cannot be null');
        }
        if ((mb_strlen($partner_birth_place) > 255)) {
            throw new \InvalidArgumentException('invalid length for $partner_birth_place when calling Partner., must be smaller than or equal to 255.');
        }

        $this->container['partner_birth_place'] = $partner_birth_place;

        return $this;
    }

    /**
     * Gets partner_birth_date
     *
     * @return \DateTime|null
     */
    public function getPartnerBirthDate()
    {
        return $this->container['partner_birth_date'];
    }

    /**
     * Sets partner_birth_date
     *
     * @param  \DateTime|null  $partner_birth_date  Születési idő (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerBirthDate($partner_birth_date)
    {
        if (is_null($partner_birth_date)) {
            throw new \InvalidArgumentException('non-nullable partner_birth_date cannot be null');
        }
        $this->container['partner_birth_date'] = $partner_birth_date;

        return $this;
    }

    /**
     * Gets partner_mother_name
     *
     * @return string|null
     */
    public function getPartnerMotherName()
    {
        return $this->container['partner_mother_name'];
    }

    /**
     * Sets partner_mother_name
     *
     * @param  string|null  $partner_mother_name  Anyja neve (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerMotherName($partner_mother_name)
    {
        if (is_null($partner_mother_name)) {
            throw new \InvalidArgumentException('non-nullable partner_mother_name cannot be null');
        }
        if ((mb_strlen($partner_mother_name) > 255)) {
            throw new \InvalidArgumentException('invalid length for $partner_mother_name when calling Partner., must be smaller than or equal to 255.');
        }

        $this->container['partner_mother_name'] = $partner_mother_name;

        return $this;
    }

    /**
     * Gets partner_nationality
     *
     * @return string|null
     */
    public function getPartnerNationality()
    {
        return $this->container['partner_nationality'];
    }

    /**
     * Sets partner_nationality
     *
     * @param  string|null  $partner_nationality  Nemzetiség, 2 betűs országkód (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerNationality($partner_nationality)
    {
        if (is_null($partner_nationality)) {
            throw new \InvalidArgumentException('non-nullable partner_nationality cannot be null');
        }
        if ((mb_strlen($partner_nationality) > 2)) {
            throw new \InvalidArgumentException('invalid length for $partner_nationality when calling Partner., must be smaller than or equal to 2.');
        }
        if ((mb_strlen($partner_nationality) < 2)) {
            throw new \InvalidArgumentException('invalid length for $partner_nationality when calling Partner., must be bigger than or equal to 2.');
        }

        $this->container['partner_nationality'] = $partner_nationality;

        return $this;
    }

    /**
     * Gets partner_nationality2
     *
     * @return string|null
     */
    public function getPartnerNationality2()
    {
        return $this->container['partner_nationality2'];
    }

    /**
     * Sets partner_nationality2
     *
     * @param  string|null  $partner_nationality2  Nemzetiség - kettős állampolgárság esetén, 2 betűs országkód (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerNationality2($partner_nationality2)
    {
        if (is_null($partner_nationality2)) {
            throw new \InvalidArgumentException('non-nullable partner_nationality2 cannot be null');
        }
        if ((mb_strlen($partner_nationality2) > 2)) {
            throw new \InvalidArgumentException('invalid length for $partner_nationality2 when calling Partner., must be smaller than or equal to 2.');
        }
        if ((mb_strlen($partner_nationality2) < 2)) {
            throw new \InvalidArgumentException('invalid length for $partner_nationality2 when calling Partner., must be bigger than or equal to 2.');
        }

        $this->container['partner_nationality2'] = $partner_nationality2;

        return $this;
    }

    /**
     * Gets partner_country
     *
     * @return string|null
     */
    public function getPartnerCountry()
    {
        return $this->container['partner_country'];
    }

    /**
     * Sets partner_country
     *
     * @param  string|null  $partner_country  Lakcím ország, 2 betűs országkód (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerCountry($partner_country)
    {
        if (is_null($partner_country)) {
            throw new \InvalidArgumentException('non-nullable partner_country cannot be null');
        }
        if ((mb_strlen($partner_country) > 2)) {
            throw new \InvalidArgumentException('invalid length for $partner_country when calling Partner., must be smaller than or equal to 2.');
        }
        if ((mb_strlen($partner_country) < 2)) {
            throw new \InvalidArgumentException('invalid length for $partner_country when calling Partner., must be bigger than or equal to 2.');
        }

        $this->container['partner_country'] = $partner_country;

        return $this;
    }

    /**
     * Gets partner_address
     *
     * @return string|null
     */
    public function getPartnerAddress()
    {
        return $this->container['partner_address'];
    }

    /**
     * Sets partner_address
     *
     * @param  string|null  $partner_address  Lakcím további része (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerAddress($partner_address)
    {
        if (is_null($partner_address)) {
            throw new \InvalidArgumentException('non-nullable partner_address cannot be null');
        }
        if ((mb_strlen($partner_address) > 255)) {
            throw new \InvalidArgumentException('invalid length for $partner_address when calling Partner., must be smaller than or equal to 255.');
        }

        $this->container['partner_address'] = $partner_address;

        return $this;
    }

    /**
     * Gets partner_pep
     *
     * @return bool|null
     */
    public function getPartnerPep()
    {
        return $this->container['partner_pep'];
    }

    /**
     * Sets partner_pep
     *
     * @param  bool|null  $partner_pep  Kiemelt közszereplő (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerPep($partner_pep)
    {
        if (is_null($partner_pep)) {
            throw new \InvalidArgumentException('non-nullable partner_pep cannot be null');
        }
        $this->container['partner_pep'] = $partner_pep;

        return $this;
    }

    /**
     * Gets partner_pep_by
     *
     * @return string|null
     */
    public function getPartnerPepBy()
    {
        return $this->container['partner_pep_by'];
    }

    /**
     * Sets partner_pep_by
     *
     * @param  string|null  $partner_pep_by  Kiemelt közszereplő kapcsolati típusa (csak adószám nélküli ügyfél esetén) IN_PERSON = Kiemelt közszereplő, RELATIVE = Kiemelt közszereplő közeli hozzátartozója, élettársa, FRIEND = Kiemelt közszereplővel közeli kapcsolatban álló személy
     *
     * @return self
     */
    public function setPartnerPepBy($partner_pep_by)
    {
        if (is_null($partner_pep_by)) {
            throw new \InvalidArgumentException('non-nullable partner_pep_by cannot be null');
        }
        $allowedValues = $this->getPartnerPepByAllowableValues();
        if (!in_array($partner_pep_by, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'partner_pep_by', must be one of '%s'",
                    $partner_pep_by,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['partner_pep_by'] = $partner_pep_by;

        return $this;
    }

    /**
     * Gets partner_pep_disable_check
     *
     * @return bool|null
     */
    public function getPartnerPepDisableCheck()
    {
        return $this->container['partner_pep_disable_check'];
    }

    /**
     * Sets partner_pep_disable_check
     *
     * @param  bool|null  $partner_pep_disable_check  Ne alkalmazzon automatikus magas besorolást ha kiemelt közszereplő (csak adószám nélküli ügyfél esetén)
     *
     * @return self
     */
    public function setPartnerPepDisableCheck($partner_pep_disable_check)
    {
        if (is_null($partner_pep_disable_check)) {
            throw new \InvalidArgumentException('non-nullable partner_pep_disable_check cannot be null');
        }
        $this->container['partner_pep_disable_check'] = $partner_pep_disable_check;

        return $this;
    }

    /**
     * Gets partner_pep_type
     *
     * @return string|null
     */
    public function getPartnerPepType()
    {
        return $this->container['partner_pep_type'];
    }

    /**
     * Sets partner_pep_type
     *
     * @param  string|null  $partner_pep_type  Ha kiemelt közsszereplő - mely pont alapján? (csak adószám nélküli ügyfél esetén)  a) államfő, miniszterelnök, kormányfő, miniszter, miniszterhelyettes, államtitkár.  b) országgyűlési képviselő vagy hasonló jogalkotó szerv tagja, nemzetiségi szószóló.  c) politikai párt irányító szervének tagja, politikai párt vezető testületének tagja és tisztségviselője.  d) legfelsőbb bíróság, alkotmánybíróság és olyan magas rangú bírói testület tagja, melynek döntései ellen fellebbezésnek helye nincs, Alkotmánybíróság, ítélőtábla és Kúria tagja.  e) számvevőszék és a központi bank igazgatósági tagja, Állami Számvevőszék elnöke és alelnöke, a Monetáris tanács és a Pénzügyi Stabilitási Tanács tagja.  f) a nagykövet, az ügyvivő és a fegyveres erők magas rangú tisztviselője, rendvédelmi feladatokat ellátó szerv központi szervének vezetője és annak helyettese, valamint a Honvéd Vezérkar főnöke és a Honvéd vezérkar főnökének helyettesei.  g) többségi állami tulajdonú vállalatok igazgatási, irányító vagy felügyelő testületének tagja, a többségi állami tulajdonú vállalkozás ügyvezetője, irányítási vagy felügyeleti jogkörrel rendelkező vezető testületének tagja.  h) nemzetközi szervezet vezetője, vezető helyettese, vezető testületének tagja vagy ezzel egyenértékű feladatot ellátó személy.
     *
     * @return self
     */
    public function setPartnerPepType($partner_pep_type)
    {
        if (is_null($partner_pep_type)) {
            throw new \InvalidArgumentException('non-nullable partner_pep_type cannot be null');
        }
        $allowedValues = $this->getPartnerPepTypeAllowableValues();
        if (!in_array($partner_pep_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'partner_pep_type', must be one of '%s'",
                    $partner_pep_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['partner_pep_type'] = $partner_pep_type;

        return $this;
    }

    /**
     * Gets partner_note
     *
     * @return string|null
     */
    public function getPartnerNote()
    {
        return $this->container['partner_note'];
    }

    /**
     * Sets partner_note
     *
     * @param  string|null  $partner_note  Megjegyzés
     *
     * @return self
     */
    public function setPartnerNote($partner_note)
    {
        if (is_null($partner_note)) {
            throw new \InvalidArgumentException('non-nullable partner_note cannot be null');
        }
        $this->container['partner_note'] = $partner_note;

        return $this;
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
     * @param  string|null  $partner_risk_rate  Kockázati besorolás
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
            throw new \InvalidArgumentException('invalid length for $partner_risk_rate_reason when calling Partner., must be smaller than or equal to 255.');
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
     * Gets checksum
     *
     * @return string|null
     */
    public function getChecksum()
    {
        return $this->container['checksum'];
    }

    /**
     * Sets checksum
     *
     * @param  string|null  $checksum  Ügyfél checksum értéke. Ha változás van az ügyfél, vagy a hozzá kapcsolódó személyek adataiban, akkor ez az érték megváltozik.
     *
     * @return self
     */
    public function setChecksum($checksum)
    {
        if (is_null($checksum)) {
            throw new \InvalidArgumentException('non-nullable checksum cannot be null');
        }
        $this->container['checksum'] = $checksum;

        return $this;
    }

    /**
     * Gets use_virtual_office
     *
     * @return bool|null
     */
    public function getUseVirtualOffice()
    {
        return $this->container['use_virtual_office'];
    }

    /**
     * Sets use_virtual_office
     *
     * @param  bool|null  $use_virtual_office  Az ügyfél székhelye a NAV PEI által nyilvántartott székhelyszolgáltatói címek valamelyikén található.
     *
     * @return self
     */
    public function setUseVirtualOffice($use_virtual_office)
    {
        if (is_null($use_virtual_office)) {
            throw new \InvalidArgumentException('non-nullable use_virtual_office cannot be null');
        }
        $this->container['use_virtual_office'] = $use_virtual_office;

        return $this;
    }

    /**
     * Gets trusteeship
     *
     * @return bool|null
     */
    public function getTrusteeship()
    {
        return $this->container['trusteeship'];
    }

    /**
     * Sets trusteeship
     *
     * @param  bool|null  $trusteeship  Az ügyfél főtevékenysége 6420'08 - Vagyonkezelés (holding).
     *
     * @return self
     */
    public function setTrusteeship($trusteeship)
    {
        if (is_null($trusteeship)) {
            throw new \InvalidArgumentException('non-nullable trusteeship cannot be null');
        }
        $this->container['trusteeship'] = $trusteeship;

        return $this;
    }

    /**
     * Gets persons
     *
     * @return Person[]|null
     */
    public function getPersons()
    {
        return $this->container['persons'];
    }

    /**
     * Sets persons
     *
     * @param  Person[]|null  $persons  persons
     *
     * @return self
     */
    public function setPersons($persons)
    {
        if (is_null($persons)) {
            throw new \InvalidArgumentException('non-nullable persons cannot be null');
        }
        $this->container['persons'] = $persons;

        return $this;
    }

    /**
     * Gets providers
     *
     * @return Provider[]|null
     */
    public function getProviders()
    {
        return $this->container['providers'];
    }

    /**
     * Sets providers
     *
     * @param  Provider[]|null  $providers  Szolgáltatók
     *
     * @return self
     */
    public function setProviders($providers)
    {
        if (is_null($providers)) {
            throw new \InvalidArgumentException('non-nullable providers cannot be null');
        }
        $this->container['providers'] = $providers;

        return $this;
    }

    /**
     * Gets company_groups
     *
     * @return CompanyGroup[]|null
     */
    public function getCompanyGroups()
    {
        return $this->container['company_groups'];
    }

    /**
     * Sets company_groups
     *
     * @param  CompanyGroup[]|null  $company_groups  Ügyfélcsoportok
     *
     * @return self
     */
    public function setCompanyGroups($company_groups)
    {
        if (is_null($company_groups)) {
            throw new \InvalidArgumentException('non-nullable company_groups cannot be null');
        }
        $this->container['company_groups'] = $company_groups;

        return $this;
    }

    /**
     * Gets partner_created_at
     *
     * @return string|null
     */
    public function getPartnerCreatedAt()
    {
        return $this->container['partner_created_at'];
    }

    /**
     * Sets partner_created_at
     *
     * @param  string|null  $partner_created_at  Ügyfél létrehozásának ideje
     *
     * @return self
     */
    public function setPartnerCreatedAt($partner_created_at)
    {
        if (is_null($partner_created_at)) {
            throw new \InvalidArgumentException('non-nullable partner_created_at cannot be null');
        }
        $this->container['partner_created_at'] = $partner_created_at;

        return $this;
    }

    /**
     * Gets partner_updated_at
     *
     * @return \DateTime|null
     */
    public function getPartnerUpdatedAt()
    {
        return $this->container['partner_updated_at'];
    }

    /**
     * Sets partner_updated_at
     *
     * @param  \DateTime|null  $partner_updated_at  Ügyfél utolsó módosításának ideje
     *
     * @return self
     */
    public function setPartnerUpdatedAt($partner_updated_at)
    {
        if (is_null($partner_updated_at)) {
            throw new \InvalidArgumentException('non-nullable partner_updated_at cannot be null');
        }
        $this->container['partner_updated_at'] = $partner_updated_at;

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
