<?php

namespace Omisai\Identigo\Model;

use ArrayAccess;
use Omisai\Identigo\ObjectSerializer;

class Provider implements \JsonSerializable, ArrayAccess, ModelInterface
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = 'Provider';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'provider_id' => 'string',
        'name' => 'string',
        'type' => 'string',
        'email' => 'string',
        'representatives' => 'string',
        'country' => 'string',
        'postal_code' => 'string',
        'city' => 'string',
        'address' => 'string',
        'address_type' => 'string',
        'address_house_number' => 'string',
        'address_floor' => 'string',
        'address_door' => 'string',
        'vat_number' => 'string',
        'company_reg_number' => 'string',
        'contract_type' => 'string',
        'contract_subject' => 'string',
        'contract_length' => 'string',
        'contract_circumstance' => 'string',
        'contract_information' => 'string',
        'color' => 'string',
        'provider_created_at' => 'string',
        'provider_updated_at' => '\DateTime',
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'provider_id' => 'uuid',
        'name' => null,
        'type' => null,
        'email' => 'email',
        'representatives' => null,
        'country' => null,
        'postal_code' => null,
        'city' => null,
        'address' => null,
        'address_type' => null,
        'address_house_number' => null,
        'address_floor' => null,
        'address_door' => null,
        'vat_number' => null,
        'company_reg_number' => null,
        'contract_type' => null,
        'contract_subject' => null,
        'contract_length' => null,
        'contract_circumstance' => null,
        'contract_information' => null,
        'color' => null,
        'provider_created_at' => null,
        'provider_updated_at' => 'date',
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var bool[]
     */
    protected static array $openAPINullables = [
        'provider_id' => false,
        'name' => false,
        'type' => false,
        'email' => false,
        'representatives' => false,
        'country' => false,
        'postal_code' => false,
        'city' => false,
        'address' => false,
        'address_type' => false,
        'address_house_number' => false,
        'address_floor' => true,
        'address_door' => true,
        'vat_number' => false,
        'company_reg_number' => false,
        'contract_type' => true,
        'contract_subject' => true,
        'contract_length' => true,
        'contract_circumstance' => true,
        'contract_information' => true,
        'color' => false,
        'provider_created_at' => false,
        'provider_updated_at' => false,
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
        'provider_id' => 'provider_id',
        'name' => 'name',
        'type' => 'type',
        'email' => 'email',
        'representatives' => 'representatives',
        'country' => 'country',
        'postal_code' => 'postal_code',
        'city' => 'city',
        'address' => 'address',
        'address_type' => 'address_type',
        'address_house_number' => 'address_house_number',
        'address_floor' => 'address_floor',
        'address_door' => 'address_door',
        'vat_number' => 'vat_number',
        'company_reg_number' => 'company_reg_number',
        'contract_type' => 'contract_type',
        'contract_subject' => 'contract_subject',
        'contract_length' => 'contract_length',
        'contract_circumstance' => 'contract_circumstance',
        'contract_information' => 'contract_information',
        'color' => 'color',
        'provider_created_at' => 'provider_created_at',
        'provider_updated_at' => 'provider_updated_at',
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'provider_id' => 'setProviderId',
        'name' => 'setName',
        'type' => 'setType',
        'email' => 'setEmail',
        'representatives' => 'setRepresentatives',
        'country' => 'setCountry',
        'postal_code' => 'setPostalCode',
        'city' => 'setCity',
        'address' => 'setAddress',
        'address_type' => 'setAddressType',
        'address_house_number' => 'setAddressHouseNumber',
        'address_floor' => 'setAddressFloor',
        'address_door' => 'setAddressDoor',
        'vat_number' => 'setVatNumber',
        'company_reg_number' => 'setCompanyRegNumber',
        'contract_type' => 'setContractType',
        'contract_subject' => 'setContractSubject',
        'contract_length' => 'setContractLength',
        'contract_circumstance' => 'setContractCircumstance',
        'contract_information' => 'setContractInformation',
        'color' => 'setColor',
        'provider_created_at' => 'setProviderCreatedAt',
        'provider_updated_at' => 'setProviderUpdatedAt',
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'provider_id' => 'getProviderId',
        'name' => 'getName',
        'type' => 'getType',
        'email' => 'getEmail',
        'representatives' => 'getRepresentatives',
        'country' => 'getCountry',
        'postal_code' => 'getPostalCode',
        'city' => 'getCity',
        'address' => 'getAddress',
        'address_type' => 'getAddressType',
        'address_house_number' => 'getAddressHouseNumber',
        'address_floor' => 'getAddressFloor',
        'address_door' => 'getAddressDoor',
        'vat_number' => 'getVatNumber',
        'company_reg_number' => 'getCompanyRegNumber',
        'contract_type' => 'getContractType',
        'contract_subject' => 'getContractSubject',
        'contract_length' => 'getContractLength',
        'contract_circumstance' => 'getContractCircumstance',
        'contract_information' => 'getContractInformation',
        'color' => 'getColor',
        'provider_created_at' => 'getProviderCreatedAt',
        'provider_updated_at' => 'getProviderUpdatedAt',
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

    public const ADDRESS_TYPE_ALULJARO = 'aluljaro';

    public const ADDRESS_TYPE_AROK = 'arok';

    public const ADDRESS_TYPE_ATJARO = 'atjaro';

    public const ADDRESS_TYPE_BOKOR = 'bokor';

    public const ADDRESS_TYPE_BASTYA = 'bastya';

    public const ADDRESS_TYPE_CSATORNA = 'csatorna';

    public const ADDRESS_TYPE_DOMB = 'domb';

    public const ADDRESS_TYPE_DULO = 'dulo';

    public const ADDRESS_TYPE_DULOUT = 'dulout';

    public const ADDRESS_TYPE_ER = 'er';

    public const ADDRESS_TYPE_ERDO = 'erdo';

    public const ADDRESS_TYPE_FASOR = 'fasor';

    public const ADDRESS_TYPE_FOLYAM = 'folyam';

    public const ADDRESS_TYPE_FOLYO = 'folyo';

    public const ADDRESS_TYPE_FORDULO = 'fordulo';

    public const ADDRESS_TYPE_GAT = 'gat';

    public const ADDRESS_TYPE_HATARSOR = 'hatarsor';

    public const ADDRESS_TYPE_HATARUT = 'hatarut';

    public const ADDRESS_TYPE_HEGY = 'hegy';

    public const ADDRESS_TYPE_HID = 'hid';

    public const ADDRESS_TYPE_KAPU = 'kapu';

    public const ADDRESS_TYPE_KERT = 'kert';

    public const ADDRESS_TYPE_KILATO = 'kilato';

    public const ADDRESS_TYPE_KORTER = 'korter';

    public const ADDRESS_TYPE_KOROND = 'korond';

    public const ADDRESS_TYPE_KORUT = 'korut';

    public const ADDRESS_TYPE_KOZ = 'koz';

    public const ADDRESS_TYPE_KOZUT = 'kozut';

    public const ADDRESS_TYPE_LAKOPARK = 'lakopark';

    public const ADDRESS_TYPE_LAKOTELEP = 'lakotelep';

    public const ADDRESS_TYPE_LEJTO = 'lejto';

    public const ADDRESS_TYPE_LIGET = 'liget';

    public const ADDRESS_TYPE_LEPCSO = 'lepcso';

    public const ADDRESS_TYPE_MELYUT = 'melyut';

    public const ADDRESS_TYPE_OCEAN = 'ocean';

    public const ADDRESS_TYPE_OBOL = 'obol';

    public const ADDRESS_TYPE_OSVENY = 'osveny';

    public const ADDRESS_TYPE_PARK = 'park';

    public const ADDRESS_TYPE_PART = 'part';

    public const ADDRESS_TYPE_PATAK = 'patak';

    public const ADDRESS_TYPE_PUSZTA = 'puszta';

    public const ADDRESS_TYPE_RAKPART = 'rakpart';

    public const ADDRESS_TYPE_SOR = 'sor';

    public const ADDRESS_TYPE_SUGARUT = 'sugarut';

    public const ADDRESS_TYPE_SZIGET = 'sziget';

    public const ADDRESS_TYPE_SZOROS = 'szoros';

    public const ADDRESS_TYPE_SETAUT = 'setaut';

    public const ADDRESS_TYPE_SETANY = 'setany';

    public const ADDRESS_TYPE_TAG = 'tag';

    public const ADDRESS_TYPE_TANYA = 'tanya';

    public const ADDRESS_TYPE_TELEP = 'telep';

    public const ADDRESS_TYPE_TENGER = 'tenger';

    public const ADDRESS_TYPE_TERE = 'tere';

    public const ADDRESS_TYPE_TO = 'to';

    public const ADDRESS_TYPE_UDVAR = 'udvar';

    public const ADDRESS_TYPE_UTCA = 'utca';

    public const ADDRESS_TYPE_UT = 'ut';

    public const ADDRESS_TYPE_UTJA = 'utja';

    public const ADDRESS_TYPE_UDULOPARK = 'udulopark';

    public const ADDRESS_TYPE_VOLGY = 'volgy';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getAddressTypeAllowableValues()
    {
        return [
            self::ADDRESS_TYPE_ALULJARO,
            self::ADDRESS_TYPE_AROK,
            self::ADDRESS_TYPE_ATJARO,
            self::ADDRESS_TYPE_BOKOR,
            self::ADDRESS_TYPE_BASTYA,
            self::ADDRESS_TYPE_CSATORNA,
            self::ADDRESS_TYPE_DOMB,
            self::ADDRESS_TYPE_DULO,
            self::ADDRESS_TYPE_DULOUT,
            self::ADDRESS_TYPE_ER,
            self::ADDRESS_TYPE_ERDO,
            self::ADDRESS_TYPE_FASOR,
            self::ADDRESS_TYPE_FOLYAM,
            self::ADDRESS_TYPE_FOLYO,
            self::ADDRESS_TYPE_FORDULO,
            self::ADDRESS_TYPE_GAT,
            self::ADDRESS_TYPE_HATARSOR,
            self::ADDRESS_TYPE_HATARUT,
            self::ADDRESS_TYPE_HEGY,
            self::ADDRESS_TYPE_HID,
            self::ADDRESS_TYPE_KAPU,
            self::ADDRESS_TYPE_KERT,
            self::ADDRESS_TYPE_KILATO,
            self::ADDRESS_TYPE_KORTER,
            self::ADDRESS_TYPE_KOROND,
            self::ADDRESS_TYPE_KORUT,
            self::ADDRESS_TYPE_KOZ,
            self::ADDRESS_TYPE_KOZUT,
            self::ADDRESS_TYPE_LAKOPARK,
            self::ADDRESS_TYPE_LAKOTELEP,
            self::ADDRESS_TYPE_LEJTO,
            self::ADDRESS_TYPE_LIGET,
            self::ADDRESS_TYPE_LEPCSO,
            self::ADDRESS_TYPE_MELYUT,
            self::ADDRESS_TYPE_OCEAN,
            self::ADDRESS_TYPE_OBOL,
            self::ADDRESS_TYPE_OSVENY,
            self::ADDRESS_TYPE_PARK,
            self::ADDRESS_TYPE_PART,
            self::ADDRESS_TYPE_PATAK,
            self::ADDRESS_TYPE_PUSZTA,
            self::ADDRESS_TYPE_RAKPART,
            self::ADDRESS_TYPE_SOR,
            self::ADDRESS_TYPE_SUGARUT,
            self::ADDRESS_TYPE_SZIGET,
            self::ADDRESS_TYPE_SZOROS,
            self::ADDRESS_TYPE_SETAUT,
            self::ADDRESS_TYPE_SETANY,
            self::ADDRESS_TYPE_TAG,
            self::ADDRESS_TYPE_TANYA,
            self::ADDRESS_TYPE_TELEP,
            self::ADDRESS_TYPE_TENGER,
            self::ADDRESS_TYPE_TERE,
            self::ADDRESS_TYPE_TO,
            self::ADDRESS_TYPE_UDVAR,
            self::ADDRESS_TYPE_UTCA,
            self::ADDRESS_TYPE_UT,
            self::ADDRESS_TYPE_UTJA,
            self::ADDRESS_TYPE_UDULOPARK,
            self::ADDRESS_TYPE_VOLGY,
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
        $this->setIfExists('provider_id', $data ?? [], null);
        $this->setIfExists('name', $data ?? [], null);
        $this->setIfExists('type', $data ?? [], null);
        $this->setIfExists('email', $data ?? [], null);
        $this->setIfExists('representatives', $data ?? [], null);
        $this->setIfExists('country', $data ?? [], null);
        $this->setIfExists('postal_code', $data ?? [], null);
        $this->setIfExists('city', $data ?? [], null);
        $this->setIfExists('address', $data ?? [], null);
        $this->setIfExists('address_type', $data ?? [], null);
        $this->setIfExists('address_house_number', $data ?? [], null);
        $this->setIfExists('address_floor', $data ?? [], null);
        $this->setIfExists('address_door', $data ?? [], null);
        $this->setIfExists('vat_number', $data ?? [], null);
        $this->setIfExists('company_reg_number', $data ?? [], null);
        $this->setIfExists('contract_type', $data ?? [], null);
        $this->setIfExists('contract_subject', $data ?? [], null);
        $this->setIfExists('contract_length', $data ?? [], null);
        $this->setIfExists('contract_circumstance', $data ?? [], null);
        $this->setIfExists('contract_information', $data ?? [], null);
        $this->setIfExists('color', $data ?? [], null);
        $this->setIfExists('provider_created_at', $data ?? [], null);
        $this->setIfExists('provider_updated_at', $data ?? [], null);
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

        $allowedValues = $this->getAddressTypeAllowableValues();
        if (!is_null($this->container['address_type']) && !in_array($this->container['address_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'address_type', must be one of '%s'",
                $this->container['address_type'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['vat_number']) && (mb_strlen($this->container['vat_number']) > 8)) {
            $invalidProperties[] = "invalid value for 'vat_number', the character length must be smaller than or equal to 8.";
        }

        if (!is_null($this->container['vat_number']) && (mb_strlen($this->container['vat_number']) < 8)) {
            $invalidProperties[] = "invalid value for 'vat_number', the character length must be bigger than or equal to 8.";
        }

        if (!is_null($this->container['company_reg_number']) && (mb_strlen($this->container['company_reg_number']) > 12)) {
            $invalidProperties[] = "invalid value for 'company_reg_number', the character length must be smaller than or equal to 12.";
        }

        if (!is_null($this->container['contract_type']) && (mb_strlen($this->container['contract_type']) > 255)) {
            $invalidProperties[] = "invalid value for 'contract_type', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['contract_subject']) && (mb_strlen($this->container['contract_subject']) > 255)) {
            $invalidProperties[] = "invalid value for 'contract_subject', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['contract_length']) && (mb_strlen($this->container['contract_length']) > 255)) {
            $invalidProperties[] = "invalid value for 'contract_length', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['contract_circumstance']) && (mb_strlen($this->container['contract_circumstance']) > 255)) {
            $invalidProperties[] = "invalid value for 'contract_circumstance', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['contract_information']) && (mb_strlen($this->container['contract_information']) > 255)) {
            $invalidProperties[] = "invalid value for 'contract_information', the character length must be smaller than or equal to 255.";
        }

        if (!is_null($this->container['color']) && !preg_match("/^(#(?:[0-9a-f]{2}){2,4}|#[0-9a-f]{3}|(?:rgba?|hsla?)\\((?:\\d+%?(?:deg|rad|grad|turn)?(?:,|\\s)+){2,3}[\\s\/]*[\\d\\.]+%?\\))$/", $this->container['color'])) {
            $invalidProperties[] = "invalid value for 'color', must be conform to the pattern /^(#(?:[0-9a-f]{2}){2,4}|#[0-9a-f]{3}|(?:rgba?|hsla?)\\((?:\\d+%?(?:deg|rad|grad|turn)?(?:,|\\s)+){2,3}[\\s\/]*[\\d\\.]+%?\\))$/.";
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
     * Gets provider_id
     *
     * @return string|null
     */
    public function getProviderId()
    {
        return $this->container['provider_id'];
    }

    /**
     * Sets provider_id
     *
     * @param  string|null  $provider_id  Szolgáltató azonosítója
     *
     * @return self
     */
    public function setProviderId($provider_id)
    {
        if (is_null($provider_id)) {
            throw new \InvalidArgumentException('non-nullable provider_id cannot be null');
        }
        $this->container['provider_id'] = $provider_id;

        return $this;
    }

    /**
     * Gets name
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
     * Sets name
     *
     * @param  string|null  $name  Szolgáltató neve
     *
     * @return self
     */
    public function setName($name)
    {
        if (is_null($name)) {
            throw new \InvalidArgumentException('non-nullable name cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * Gets type
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
     * Sets type
     *
     * @param  string|null  $type  Szolgáltató típusa. Az alábbi értékek választhatók:  - \"1\": Befektetési szolgáltató – Pénzügyi befektetésekkel kapcsolatos szolgáltatások - \"2\": Biztosítási szolgáltató – Biztosítási termékek nyújtása - \"3\": Árutőzsdei szolgáltató – Árutőzsdei ügyleteket bonyolító szolgáltató - \"4\": Ingatlan tulajdonjoga átruházásának, bérleti jogának üzletszerű közvetítését végző – Ingatlan adásvétel és bérbeadás közvetítése - \"5\": Saját tulajdonú ingatlan üzletszerű adásvételét végző – Saját ingatlanok értékesítését végző szolgáltató - \"6\": Könyvvizsgálói tevékenységet végző – Pénzügyi beszámolók auditálása - \"7\": Könyvviteli (könyvelői) tevékenységet végző – Könyvviteli és számviteli szolgáltatások - \"8\": Adószakértői, adótanácsadói tevékenységet végző – Adótanácsadói és adószakértői szolgáltatások - \"9\": Árukereskedő – Kereskedelmi tevékenység áruk értékesítésével - \"10\": Ügyvéd – Jogi szolgáltatások nyújtása - \"11\": Közjegyző – Hivatalos közjegyzői tevékenységek - \"12\": Bizalmi vagyonkezelő – Vagyonkezelési szolgáltatások bizalmi alapon - \"13\": Virtuális fizetőeszköz váltó platform – Kriptovaluták váltása és kezelése - \"14\": Letétkezelő pénztárca-szolgáltató – Kriptotárcák biztonságos kezelése - \"15\": Székhelyszolgáltató – Székhely biztosítása vállalkozások számára
     *
     * @return self
     */
    public function setType($type)
    {
        if (is_null($type)) {
            throw new \InvalidArgumentException('non-nullable type cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * Gets email
     *
     * @return string|null
     */
    public function getEmail()
    {
        return $this->container['email'];
    }

    /**
     * Sets email
     *
     * @param  string|null  $email  Email
     *
     * @return self
     */
    public function setEmail($email)
    {
        if (is_null($email)) {
            throw new \InvalidArgumentException('non-nullable email cannot be null');
        }
        $this->container['email'] = $email;

        return $this;
    }

    /**
     * Gets representatives
     *
     * @return string|null
     */
    public function getRepresentatives()
    {
        return $this->container['representatives'];
    }

    /**
     * Sets representatives
     *
     * @param  string|null  $representatives  Képviselők
     *
     * @return self
     */
    public function setRepresentatives($representatives)
    {
        if (is_null($representatives)) {
            throw new \InvalidArgumentException('non-nullable representatives cannot be null');
        }
        $this->container['representatives'] = $representatives;

        return $this;
    }

    /**
     * Gets country
     *
     * @return string|null
     */
    public function getCountry()
    {
        return $this->container['country'];
    }

    /**
     * Sets country
     *
     * @param  string|null  $country  Székhely - 2 betűs országkód
     *
     * @return self
     */
    public function setCountry($country)
    {
        if (is_null($country)) {
            throw new \InvalidArgumentException('non-nullable country cannot be null');
        }
        $this->container['country'] = $country;

        return $this;
    }

    /**
     * Gets postal_code
     *
     * @return string|null
     */
    public function getPostalCode()
    {
        return $this->container['postal_code'];
    }

    /**
     * Sets postal_code
     *
     * @param  string|null  $postal_code  Székhely - irányítószám
     *
     * @return self
     */
    public function setPostalCode($postal_code)
    {
        if (is_null($postal_code)) {
            throw new \InvalidArgumentException('non-nullable postal_code cannot be null');
        }
        $this->container['postal_code'] = $postal_code;

        return $this;
    }

    /**
     * Gets city
     *
     * @return string|null
     */
    public function getCity()
    {
        return $this->container['city'];
    }

    /**
     * Sets city
     *
     * @param  string|null  $city  Székhely - város
     *
     * @return self
     */
    public function setCity($city)
    {
        if (is_null($city)) {
            throw new \InvalidArgumentException('non-nullable city cannot be null');
        }
        $this->container['city'] = $city;

        return $this;
    }

    /**
     * Gets address
     *
     * @return string|null
     */
    public function getAddress()
    {
        return $this->container['address'];
    }

    /**
     * Sets address
     *
     * @param  string|null  $address  Székhely - közterület neve
     *
     * @return self
     */
    public function setAddress($address)
    {
        if (is_null($address)) {
            throw new \InvalidArgumentException('non-nullable address cannot be null');
        }
        $this->container['address'] = $address;

        return $this;
    }

    /**
     * Gets address_type
     *
     * @return string|null
     */
    public function getAddressType()
    {
        return $this->container['address_type'];
    }

    /**
     * Sets address_type
     *
     * @param  string|null  $address_type  Székhely - közterület jellege
     *
     * @return self
     */
    public function setAddressType($address_type)
    {
        if (is_null($address_type)) {
            throw new \InvalidArgumentException('non-nullable address_type cannot be null');
        }
        $allowedValues = $this->getAddressTypeAllowableValues();
        if (!in_array($address_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'address_type', must be one of '%s'",
                    $address_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['address_type'] = $address_type;

        return $this;
    }

    /**
     * Gets address_house_number
     *
     * @return string|null
     */
    public function getAddressHouseNumber()
    {
        return $this->container['address_house_number'];
    }

    /**
     * Sets address_house_number
     *
     * @param  string|null  $address_house_number  Székhely - házszám
     *
     * @return self
     */
    public function setAddressHouseNumber($address_house_number)
    {
        if (is_null($address_house_number)) {
            throw new \InvalidArgumentException('non-nullable address_house_number cannot be null');
        }
        $this->container['address_house_number'] = $address_house_number;

        return $this;
    }

    /**
     * Gets address_floor
     *
     * @return string|null
     */
    public function getAddressFloor()
    {
        return $this->container['address_floor'];
    }

    /**
     * Sets address_floor
     *
     * @param  string|null  $address_floor  Székely - emelet
     *
     * @return self
     */
    public function setAddressFloor($address_floor)
    {
        if (is_null($address_floor)) {
            array_push($this->openAPINullablesSetToNull, 'address_floor');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('address_floor', $nullablesSetToNull);
            if ($index !== false) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['address_floor'] = $address_floor;

        return $this;
    }

    /**
     * Gets address_door
     *
     * @return string|null
     */
    public function getAddressDoor()
    {
        return $this->container['address_door'];
    }

    /**
     * Sets address_door
     *
     * @param  string|null  $address_door  Székely - ajtó
     *
     * @return self
     */
    public function setAddressDoor($address_door)
    {
        if (is_null($address_door)) {
            array_push($this->openAPINullablesSetToNull, 'address_door');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('address_door', $nullablesSetToNull);
            if ($index !== false) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['address_door'] = $address_door;

        return $this;
    }

    /**
     * Gets vat_number
     *
     * @return string|null
     */
    public function getVatNumber()
    {
        return $this->container['vat_number'];
    }

    /**
     * Sets vat_number
     *
     * @param  string|null  $vat_number  Adószám
     *
     * @return self
     */
    public function setVatNumber($vat_number)
    {
        if (is_null($vat_number)) {
            throw new \InvalidArgumentException('non-nullable vat_number cannot be null');
        }
        if ((mb_strlen($vat_number) > 8)) {
            throw new \InvalidArgumentException('invalid length for $vat_number when calling Provider., must be smaller than or equal to 8.');
        }
        if ((mb_strlen($vat_number) < 8)) {
            throw new \InvalidArgumentException('invalid length for $vat_number when calling Provider., must be bigger than or equal to 8.');
        }

        $this->container['vat_number'] = $vat_number;

        return $this;
    }

    /**
     * Gets company_reg_number
     *
     * @return string|null
     */
    public function getCompanyRegNumber()
    {
        return $this->container['company_reg_number'];
    }

    /**
     * Sets company_reg_number
     *
     * @param  string|null  $company_reg_number  Cégjegyzékszám
     *
     * @return self
     */
    public function setCompanyRegNumber($company_reg_number)
    {
        if (is_null($company_reg_number)) {
            throw new \InvalidArgumentException('non-nullable company_reg_number cannot be null');
        }
        if ((mb_strlen($company_reg_number) > 12)) {
            throw new \InvalidArgumentException('invalid length for $company_reg_number when calling Provider., must be smaller than or equal to 12.');
        }

        $this->container['company_reg_number'] = $company_reg_number;

        return $this;
    }

    /**
     * Gets contract_type
     *
     * @return string|null
     */
    public function getContractType()
    {
        return $this->container['contract_type'];
    }

    /**
     * Sets contract_type
     *
     * @param  string|null  $contract_type  Szerződés típusa
     *
     * @return self
     */
    public function setContractType($contract_type)
    {
        if (is_null($contract_type)) {
            array_push($this->openAPINullablesSetToNull, 'contract_type');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('contract_type', $nullablesSetToNull);
            if ($index !== false) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        if (!is_null($contract_type) && (mb_strlen($contract_type) > 255)) {
            throw new \InvalidArgumentException('invalid length for $contract_type when calling Provider., must be smaller than or equal to 255.');
        }

        $this->container['contract_type'] = $contract_type;

        return $this;
    }

    /**
     * Gets contract_subject
     *
     * @return string|null
     */
    public function getContractSubject()
    {
        return $this->container['contract_subject'];
    }

    /**
     * Sets contract_subject
     *
     * @param  string|null  $contract_subject  Szerződés tárgya
     *
     * @return self
     */
    public function setContractSubject($contract_subject)
    {
        if (is_null($contract_subject)) {
            array_push($this->openAPINullablesSetToNull, 'contract_subject');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('contract_subject', $nullablesSetToNull);
            if ($index !== false) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        if (!is_null($contract_subject) && (mb_strlen($contract_subject) > 255)) {
            throw new \InvalidArgumentException('invalid length for $contract_subject when calling Provider., must be smaller than or equal to 255.');
        }

        $this->container['contract_subject'] = $contract_subject;

        return $this;
    }

    /**
     * Gets contract_length
     *
     * @return string|null
     */
    public function getContractLength()
    {
        return $this->container['contract_length'];
    }

    /**
     * Sets contract_length
     *
     * @param  string|null  $contract_length  szerződés időtartama\"
     *
     * @return self
     */
    public function setContractLength($contract_length)
    {
        if (is_null($contract_length)) {
            array_push($this->openAPINullablesSetToNull, 'contract_length');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('contract_length', $nullablesSetToNull);
            if ($index !== false) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        if (!is_null($contract_length) && (mb_strlen($contract_length) > 255)) {
            throw new \InvalidArgumentException('invalid length for $contract_length when calling Provider., must be smaller than or equal to 255.');
        }

        $this->container['contract_length'] = $contract_length;

        return $this;
    }

    /**
     * Gets contract_circumstance
     *
     * @return string|null
     */
    public function getContractCircumstance()
    {
        return $this->container['contract_circumstance'];
    }

    /**
     * Sets contract_circumstance
     *
     * @param  string|null  $contract_circumstance  Teljesítés körülményei (hely, idő, mód)
     *
     * @return self
     */
    public function setContractCircumstance($contract_circumstance)
    {
        if (is_null($contract_circumstance)) {
            array_push($this->openAPINullablesSetToNull, 'contract_circumstance');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('contract_circumstance', $nullablesSetToNull);
            if ($index !== false) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        if (!is_null($contract_circumstance) && (mb_strlen($contract_circumstance) > 255)) {
            throw new \InvalidArgumentException('invalid length for $contract_circumstance when calling Provider., must be smaller than or equal to 255.');
        }

        $this->container['contract_circumstance'] = $contract_circumstance;

        return $this;
    }

    /**
     * Gets contract_information
     *
     * @return string|null
     */
    public function getContractInformation()
    {
        return $this->container['contract_information'];
    }

    /**
     * Sets contract_information
     *
     * @param  string|null  $contract_information  Információ az üzleti kapcsolat céljáról és tervezett jellegéről
     *
     * @return self
     */
    public function setContractInformation($contract_information)
    {
        if (is_null($contract_information)) {
            array_push($this->openAPINullablesSetToNull, 'contract_information');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('contract_information', $nullablesSetToNull);
            if ($index !== false) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        if (!is_null($contract_information) && (mb_strlen($contract_information) > 255)) {
            throw new \InvalidArgumentException('invalid length for $contract_information when calling Provider., must be smaller than or equal to 255.');
        }

        $this->container['contract_information'] = $contract_information;

        return $this;
    }

    /**
     * Gets color
     *
     * @return string|null
     */
    public function getColor()
    {
        return $this->container['color'];
    }

    /**
     * Sets color
     *
     * @param  string|null  $color  Szín
     *
     * @return self
     */
    public function setColor($color)
    {
        if (is_null($color)) {
            throw new \InvalidArgumentException('non-nullable color cannot be null');
        }

        if ((!preg_match("/^(#(?:[0-9a-f]{2}){2,4}|#[0-9a-f]{3}|(?:rgba?|hsla?)\\((?:\\d+%?(?:deg|rad|grad|turn)?(?:,|\\s)+){2,3}[\\s\/]*[\\d\\.]+%?\\))$/", ObjectSerializer::toString($color)))) {
            throw new \InvalidArgumentException("invalid value for \$color when calling Provider., must conform to the pattern /^(#(?:[0-9a-f]{2}){2,4}|#[0-9a-f]{3}|(?:rgba?|hsla?)\\((?:\\d+%?(?:deg|rad|grad|turn)?(?:,|\\s)+){2,3}[\\s\/]*[\\d\\.]+%?\\))$/.");
        }

        $this->container['color'] = $color;

        return $this;
    }

    /**
     * Gets provider_created_at
     *
     * @return string|null
     */
    public function getProviderCreatedAt()
    {
        return $this->container['provider_created_at'];
    }

    /**
     * Sets provider_created_at
     *
     * @param  string|null  $provider_created_at  Szolgáltató létrehozásának ideje
     *
     * @return self
     */
    public function setProviderCreatedAt($provider_created_at)
    {
        if (is_null($provider_created_at)) {
            throw new \InvalidArgumentException('non-nullable provider_created_at cannot be null');
        }
        $this->container['provider_created_at'] = $provider_created_at;

        return $this;
    }

    /**
     * Gets provider_updated_at
     *
     * @return \DateTime|null
     */
    public function getProviderUpdatedAt()
    {
        return $this->container['provider_updated_at'];
    }

    /**
     * Sets provider_updated_at
     *
     * @param  \DateTime|null  $provider_updated_at  Szolgáltató utolsó módosításának ideje
     *
     * @return self
     */
    public function setProviderUpdatedAt($provider_updated_at)
    {
        if (is_null($provider_updated_at)) {
            throw new \InvalidArgumentException('non-nullable provider_updated_at cannot be null');
        }
        $this->container['provider_updated_at'] = $provider_updated_at;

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
