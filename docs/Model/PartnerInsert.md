# # PartnerInsert

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**partner_type** | **string** | Adószámos ügyél (cégek, egyéni vállalkozások, adószámos magánszemélyek, egyéb szervezetek), vagy Adószám nélküli ügyfél (természetes személyek) | [optional]
**partner_status** | **string** | Szerződés jellege / státusza | [optional]
**contract_start_date** | **\DateTime** | Szerződéskötés dátuma | [optional]
**contract_end_date** | **\DateTime** | Üzleti kapcsolat megszűnésének időpontja | [optional]
**partner_name** | **string** | Ügyfél neve | [optional]
**partner_tax_id** | **string** | Adószám (csak adószámos ügyfél esetén) | [optional]
**load_external_data** | **bool** | Képviselőkre, tulajdonosokra vonatkozó adatok betöltése a nyilvános céginformációból (adószámos ügyfél esetén) | [optional]
**foreign_owner** | **bool** | Külföldi érdekeltségű személy található az ügyfél tulajdonosai/tényleges tulajdonosai között. (csak adószámos ügyfél esetén) | [optional]
**partner_id_type** | **string** | Azonosító okmány típusa. (csak adószám nélküli ügyfél esetén) | [optional]
**partner_id_number** | **string** | Azonosító okmány száma. (csak adószám nélküli ügyfél esetén) | [optional]
**partner_id_expiration** | **string** | Azonosító okmány lejárati dátuma. (csak adószám nélküli ügyfél esetén) | [optional]
**partner_birth_name** | **string** | Születési név (csak adószám nélküli ügyfél esetén) | [optional]
**partner_birth_place** | **string** | Születési hely (csak adószám nélküli ügyfél esetén) | [optional]
**partner_birth_date** | **\DateTime** | Születési idő (csak adószám nélküli ügyfél esetén) | [optional]
**partner_mother_name** | **string** | Anyja neve (csak adószám nélküli ügyfél esetén) | [optional]
**partner_nationality** | **string** | Nemzetiség, 2 betűs országkód (csak adószám nélküli ügyfél esetén) | [optional]
**partner_nationality2** | **string** | Nemzetiség - kettős állampolgárság esetén, 2 betűs országkód (csak adószám nélküli ügyfél esetén) | [optional]
**partner_country** | **string** | Lakcím ország, 2 betűs országkód (csak adószám nélküli ügyfél esetén) | [optional]
**partner_address** | **string** | Lakcím további része (csak adószám nélküli ügyfél esetén) | [optional]
**partner_pep** | **bool** | Kiemelt közszereplő (csak adószám nélküli ügyfél esetén) | [optional]
**partner_pep_by** | **string** | Kiemelt közszereplő kapcsolati típusa (csak adószám nélküli ügyfél esetén) IN_PERSON &#x3D; Kiemelt közszereplő, RELATIVE &#x3D; Kiemelt közszereplő közeli hozzátartozója, élettársa, FRIEND &#x3D; Kiemelt közszereplővel közeli kapcsolatban álló személy | [optional]
**partner_pep_disable_check** | **bool** | Ne alkalmazzon automatikus magas besorolást ha kiemelt közszereplő (csak adószám nélküli ügyfél esetén) | [optional]
**partner_pep_type** | **string** | Ha kiemelt közsszereplő - mely pont alapján? (csak adószám nélküli ügyfél esetén)  a) államfő, miniszterelnök, kormányfő, miniszter, miniszterhelyettes, államtitkár.  b) országgyűlési képviselő vagy hasonló jogalkotó szerv tagja, nemzetiségi szószóló.  c) politikai párt irányító szervének tagja, politikai párt vezető testületének tagja és tisztségviselője.  d) legfelsőbb bíróság, alkotmánybíróság és olyan magas rangú bírói testület tagja, melynek döntései ellen fellebbezésnek helye nincs, Alkotmánybíróság, ítélőtábla és Kúria tagja.  e) számvevőszék és a központi bank igazgatósági tagja, Állami Számvevőszék elnöke és alelnöke, a Monetáris tanács és a Pénzügyi Stabilitási Tanács tagja.  f) a nagykövet, az ügyvivő és a fegyveres erők magas rangú tisztviselője, rendvédelmi feladatokat ellátó szerv központi szervének vezetője és annak helyettese, valamint a Honvéd Vezérkar főnöke és a Honvéd vezérkar főnökének helyettesei.  g) többségi állami tulajdonú vállalatok igazgatási, irányító vagy felügyelő testületének tagja, a többségi állami tulajdonú vállalkozás ügyvezetője, irányítási vagy felügyeleti jogkörrel rendelkező vezető testületének tagja.  h) nemzetközi szervezet vezetője, vezető helyettese, vezető testületének tagja vagy ezzel egyenértékű feladatot ellátó személy. | [optional]
**partner_note** | **string** | Megjegyzés | [optional]
**providers** | **string[]** | A partnerhez tartozó szolgáltatók UUID-jai (csak prémium előfizetés esetén) | [optional]
**company_groups** | **string[]** | A partnerhez tartozó ügyfélcsoport UUID-jai (csak prémium előfizetés esetén) | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
